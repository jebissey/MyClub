<?php

declare(strict_types=1);

namespace app\apis;

use DateTime;
use Throwable;
use app\enums\ApplicationError;
use app\enums\Period;
use app\enums\TimeOfDay;
use app\exceptions\EmailException;
use app\exceptions\QueryException;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\helpers\WebApp;
use app\modules\Common\services\EventService;
use app\models\AlertRecipientDataHelper;
use app\models\AttributeDataHelper;
use app\models\EventDataHelper;
use app\models\LanguagesDataHelper;
use app\models\MessageWriteDataHelper;
use app\models\ParticipantDataHelper;
use app\models\PersonDataHelper;
use app\modules\Common\services\EmailService;
use app\modules\Common\valueObjects\ApiResponse;
use app\modules\Common\valueObjects\EmailMessage;
use app\modules\Common\valueObjects\EventDetailRow;
use app\modules\Event\valueObjects\EventParticipant;
use app\modules\Notifications\services\EventNotificationService;

/**
 * @phpstan-import-type EventParticipantShape from EventParticipant
 */
final class EventApi extends AbstractApi
{
    public function __construct(
        Application $application,
        private readonly AttributeDataHelper $attributeDataHelper,
        private readonly EventDataHelper $eventDataHelper,
        private readonly EventService $eventService,
        private readonly ParticipantDataHelper $participantDataHelper,
        private readonly MessageWriteDataHelper $messageWriteDataHelper,
        private readonly EmailService $emailService,
        private readonly AlertRecipientDataHelper $alertRecipientDataHelper,
        private readonly EventNotificationService $eventNotificationService,
        ConnectedUser $connectedUser,
        PersonDataHelper $personDataHelper,
        LanguagesDataHelper $languagesDataHelper
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function deleteEvent(int $id): void
    {
        if (!$this->eventDataHelper->eventExists($id)) {
            $this->renderJsonBadRequest("Event ({$id}) doesn't exist", __FILE__, __LINE__);
            return;
        }
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isEventManager(), __FILE__, __LINE__)) {
            try {
                $this->eventDataHelper->removeParticipant($id, $this->connectedUser->getUserId());
                $apiResponse = new ApiResponse(true, ApplicationError::Ok->value);
                $this->renderJson($apiResponse->data, $apiResponse->success, $apiResponse->responseCode);
            } catch (Throwable $e) {
                $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
            }
        }
    }

    public function duplicateEvent(int $id): void
    {
        if (!$this->eventDataHelper->eventExists($id)) {
            $this->renderJsonBadRequest("Event ({$id}) doesn't exist", __FILE__, __LINE__);
            return;
        }
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isEventManager(), __FILE__, __LINE__)) {
            try {
                $modeString = To::str(
                    WebApp::getFiltered('mode', array_column(Period::cases(), 'value'), $this->input->query()),
                    Period::Today->value
                );
                $apiResponse = $this->eventService->duplicateEvent(
                    $id,
                    $this->application->getConnectedUser()->person->id ?? 0,
                    Period::from($modeString)
                );
                $this->renderJson($apiResponse->data, $apiResponse->success, $apiResponse->responseCode);
            } catch (Throwable $e) {
                $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
            }
        }
    }

    public function getEvent(int $id): void
    {
        if (!$this->eventDataHelper->eventExists($id)) {
            $this->renderJsonBadRequest("Event ({$id}) doesn't exist", __FILE__, __LINE__);
            return;
        }
        if ($this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isEventManager(), __FILE__, __LINE__)) {
            try {
                $apiResponse = new ApiResponse(true, ApplicationError::Ok->value, [
                    'event' => $this->eventDataHelper->getEvent($id),
                    'attributes' => $this->attributeDataHelper->getEventAttributes($id),
                ]);
                $this->renderJson($apiResponse->data, $apiResponse->success, $apiResponse->responseCode, $apiResponse->message ?? '');
            } catch (Throwable $e) {
                $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
            }
        }
    }

    public function saveEvent(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isEventManager(), __FILE__, __LINE__)) {
            try {
                $data = $this->getJsonInput();
                $isCreate = ($data['formMode'] ?? '') === 'create';
                $eventId = $this->eventDataHelper->update($data, $this->connectedUser->getUserId());

                if ($isCreate && $eventId > 0) {
                    $event = $this->eventDataHelper->getEvent($eventId);
                    $this->eventNotificationService->notifyNewEvent(
                        $event,
                        $this->connectedUser->getUserId()
                    );
                }

                $this->renderJsonOk();
            } catch (QueryException $e) {
                $this->renderJsonBadRequest($e->getMessage(), $e->getFile(), $e->getLine());
            } catch (Throwable $e) {
                $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
            }
        }
    }

    public function sendEmails(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isEventManager(), __FILE__, __LINE__)) {
            $data = $this->getJsonInput();
            $eventId = To::int($data['EventId'] ?? null);
            if ($eventId === 0) {
                $this->renderJsonError("Missing EvendId data", __FILE__, __LINE__);
                return;
            }
            try {
                $event = $this->eventDataHelper->getEvent($eventId);
                $apiResponse = $this->sendEventEmails(
                    $event,
                    To::str($data['Title'] ?? null),
                    To::str($data['Body'] ?? null),
                    To::str($data['Recipients'] ?? null)
                );
                $this->renderJson($apiResponse->data, $apiResponse->success, $apiResponse->responseCode, $apiResponse->message ?? '');
            } catch (QueryException $e) {
                $this->renderJsonBadRequest($e->getMessage(), $e->getFile(), $e->getLine());
            } catch (Throwable $e) {
                $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
            }
        }
    }

    #region Private functions
    private function sendEventEmails(EventDetailRow $event, string $title, string $body, string $recipients): ApiResponse
    {
        if ($recipients === 'registered') {
            $participants = [];
            foreach ($this->participantDataHelper->getEventParticipants($event->id) as $row) {
                if ($row->email === null || $row->email === '') {
                    continue;
                }
                // Contacts have no person id: they keep the 0 used by the 'all' branch
                $participants[] = new EventParticipant(personId: $row->personId ?? 0, email: $row->email);
            }
        } elseif ($recipients === 'unregistered') {
            $participants = []; //_TODO_
        } elseif ($recipients === 'all') {
            /** @var list<object{PersonId: int|string, Email: string|null}> $rows */
            $rows = $this->alertRecipientDataHelper->getInterestedPeople(
                $this->eventDataHelper->getEventGroup($event->id),
                $event->idEventType,
                (new DateTime($event->startTime))->format('N') - 1,
                TimeOfDay::fromDateTime($event->startTime)->value
            );
            $participants = $this->toEmailParticipants($rows);
        } else {
            return new ApiResponse(false, ApplicationError::BadRequest->value, [], "Invalid recipients ($recipients)");
        }

        if ($participants) {
            $root = Application::$root;
            $eventLink = $root . '/event/' . $event->id;
            $unsubscribeLink = $root . '/user/preferences';

            /** @var object{Email: string|null}|false $eventCreatorRow */
            $eventCreatorRow = $this->dataHelper->get('Individual', ['Id' => $event->createdBy], 'Email');
            $eventCreatorEmail = $eventCreatorRow !== false ? $eventCreatorRow->Email : null;

            if ($eventCreatorEmail === null || $eventCreatorEmail === '') {
                return new ApiResponse(
                    false,
                    ApplicationError::BadRequest->value,
                    [],
                    'Invalid Email in file ' . __FILE__ . ' at line ' . __LINE__
                );
            }
            $ccList = $this->messageWriteDataHelper->addWebAppMessages($event->id, $participants, $title . "\n\n" . $body);
            $link = htmlspecialchars($eventLink, ENT_QUOTES, 'UTF-8');
            $htmlBody = nl2br(htmlspecialchars($body, ENT_QUOTES, 'UTF-8')) . "<br>" .
                '<a href="' . $link . '">' . $link . '</a><br><br>' .
                "Pour ne plus recevoir ce type de message vous pouvez mettre à jour vos préférences<br>" .
                '<a href="' . htmlspecialchars($unsubscribeLink, ENT_QUOTES, 'UTF-8') . '">Se désinscrire</a>';
            try {
                $emailMessage = new EmailMessage(
                    from: $eventCreatorEmail,
                    to: $eventCreatorEmail,
                    subject: $title,
                    body: $htmlBody,
                    isHtml: true,
                    cc: $ccList
                );
                $result = $this->emailService->send($emailMessage);

                return new ApiResponse($result, $result ? ApplicationError::Ok->value : ApplicationError::Error->value);
            } catch (EmailException $e) {
                return new ApiResponse(
                    false,
                    ApplicationError::BadRequest->value,
                    [],
                    "Error {$e->getCode()} in {$e->getFile()} at {$e->getLine()}: {$e->getMessage()}"
                );
            }
        }
        return new ApiResponse(false, ApplicationError::BadRequest->value, [], 'No participant');
    }

    /**
     * @param list<EventParticipantShape> $rows
     * @return list<EventParticipant>
     */
    private function toEmailParticipants(array $rows): array
    {
        $participants = [];
        foreach ($rows as $row) {
            $participant = EventParticipant::fromStdClass($row);
            if ($participant !== null) {
                $participants[] = $participant;
            }
        }
        return $participants;
    }
    #endregion
}

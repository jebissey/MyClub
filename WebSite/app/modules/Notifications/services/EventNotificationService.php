<?php

declare(strict_types=1);

namespace app\modules\Notifications\services;

use DateTime;
use app\enums\TimeOfDay;
use app\helpers\NotificationSender;
use app\helpers\PersonPreferences;
use app\helpers\To;
use app\models\DataHelper;
use app\models\EventParticipationDataHelper;
use app\models\LanguagesDataHelper;
use app\modules\Common\valueObjects\EventDetailRow;

final class EventNotificationService
{
    public function __construct(
        private readonly DataHelper $dataHelper,
        private readonly EventParticipationDataHelper $eventParticipationDataHelper,
        private readonly NotificationSender $notificationSender,
        private readonly PersonPreferences $personPreferences,
        private readonly LanguagesDataHelper $languagesDataHelper,
    ) {
    }

    public function notifyNewEvent(EventDetailRow $event, int $excludePersonId = 0): void
    {
        $recipients = $this->resolveRecipients(
            primaryKey: 'newEvent',
            ifPreferencesKey: 'newEventIfPreferences',
            ifRegisteredKey: null,
            event: $event,
            excludePersonId: $excludePersonId,
        );

        if ($recipients === []) {
            return;
        }

        $this->notificationSender->sendToRecipients($recipients, [
            'title' => $this->translate('user.notifications.push.new_event.title'),
            'body'  => $this->translate('user.notifications.push.new_event.body', [
                'summary' => $event->summary,
            ]),
            'url'   => '/event/' . $event->id,
            'data'  => [
                'url'     => '/event/' . $event->id,
                'eventId' => $event->id,
                'kind'    => 'newEvent',
            ],
        ]);
    }

    public function notifyRegistration(EventDetailRow $event, int $actorPersonId): void
    {
        $recipients = $this->resolveRecipients(
            primaryKey: 'eventRegistration',
            ifPreferencesKey: 'eventRegistrationIfPreferences',
            ifRegisteredKey: 'eventRegistrationIfRegistered',
            event: $event,
            excludePersonId: $actorPersonId,
        );

        if ($recipients === []) {
            return;
        }

        $this->notificationSender->sendToRecipients($recipients, [
            'title' => $this->translate('user.notifications.push.event_registration.title'),
            'body'  => $this->translate('user.notifications.push.event_registration.body', [
                'summary' => $event->summary,
            ]),
            'url'   => '/event/' . $event->id,
            'data'  => [
                'url'     => '/event/' . $event->id,
                'eventId' => $event->id,
                'kind'    => 'eventRegistration',
            ],
        ]);
    }

    public function notifyUnregistration(EventDetailRow $event, int $actorPersonId): void
    {
        $recipients = $this->resolveRecipients(
            primaryKey: 'eventUnregistration',
            ifPreferencesKey: 'eventUnregistrationIfPreferences',
            ifRegisteredKey: 'eventUnregistrationIfRegistered',
            event: $event,
            excludePersonId: $actorPersonId,
        );

        if ($recipients === []) {
            return;
        }

        $this->notificationSender->sendToRecipients($recipients, [
            'title' => $this->translate('user.notifications.push.event_unregistration.title'),
            'body'  => $this->translate('user.notifications.push.event_unregistration.body', [
                'summary' => $event->summary,
            ]),
            'url'   => '/event/' . $event->id,
            'data'  => [
                'url'     => '/event/' . $event->id,
                'eventId' => $event->id,
                'kind'    => 'eventUnregistration',
            ],
        ]);
    }

    /**
     * @param array<string, string> $params
     */
    private function translate(string $key, array $params = []): string
    {
        $text = $this->languagesDataHelper->translate($key);
        if ($params === []) {
            return $text;
        }

        $replacements = [];
        foreach ($params as $name => $value) {
            $replacements['{' . $name . '}'] = $value;
        }

        return strtr($text, $replacements);
    }

    /**
     * @return list<int>
     */
    private function resolveRecipients(
        string $primaryKey,
        ?string $ifPreferencesKey,
        ?string $ifRegisteredKey,
        EventDetailRow $event,
        int $excludePersonId,
    ): array {
        $members = $this->dataHelper->gets(
            'Member',
            ['Inactivated' => 0],
            'Id, Notifications, Preferences, Availabilities'
        );

        $dayOfWeek = null;
        $timeOfDay = '';
        if ($event->startTime !== '') {
            $dayOfWeek = (int) (new DateTime($event->startTime))->format('N') - 1;
            $timeOfDay = TimeOfDay::fromDateTime($event->startTime)->value;
        }

        $recipients = [];
        foreach ($members as $member) {
            $memberId = To::int($member->Id);
            if ($memberId === 0 || $memberId === $excludePersonId) {
                continue;
            }

            $prefs = $this->decodeNotifications(
                is_string($member->Notifications ?? null) ? $member->Notifications : null
            );
            if ($prefs === null || ($prefs['noNotification'] ?? null) === 'on') {
                continue;
            }

            if (($prefs[$primaryKey] ?? null) !== 'on') {
                continue;
            }

            $preferencesJson = is_string($member->Preferences ?? null)
                ? $member->Preferences
                : null;
            $availabilitiesJson = is_string($member->Availabilities ?? null)
                ? $member->Availabilities
                : null;

            if (
                $ifPreferencesKey !== null
                && ($prefs[$ifPreferencesKey] ?? null) === 'on'
                && !$this->personPreferences->isPersonInterested(
                    $preferencesJson,
                    $availabilitiesJson,
                    $event->idEventType,
                    $dayOfWeek,
                    $timeOfDay
                )
            ) {
                continue;
            }

            if (
                $ifRegisteredKey !== null
                && ($prefs[$ifRegisteredKey] ?? null) === 'on'
                && !$this->eventParticipationDataHelper->isAlreadyRegistered($memberId, $event->id)
            ) {
                continue;
            }

            $recipients[] = $memberId;
        }

        return $recipients;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodeNotifications(?string $json): ?array
    {
        if ($json === null || $json === '') {
            return null;
        }
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return null;
        }

        /** @var array<string, mixed> $decoded */
        return $decoded;
    }
}

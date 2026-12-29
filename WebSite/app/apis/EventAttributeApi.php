<?php

declare(strict_types=1);

namespace app\apis;

use app\modules\Event\valueObjects\AttributesPayload;
use Throwable;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\models\AttributeDataHelper;
use app\models\LanguagesDataHelper;
use app\models\PersonDataHelper;
use app\modules\Event\viewModels\AttributesListViewModel;

final class EventAttributeApi extends AbstractApi
{
    public function __construct(
        Application $application,
        private readonly AttributeDataHelper $attributeDataHelper,
        ConnectedUser $connectedUser,
        LanguagesDataHelper $languagesDataHelper,
        PersonDataHelper $personDataHelper
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function createAttribute(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isEventDesigner(), __FILE__, __LINE__)) {
            return;
        }

        try {
            $raw = $this->getJsonInput();

            /** @var array{name?: string, detail?: string, color?: string} $data */
            $data = [
                'name' => To::str($raw['name'] ?? null),
                'detail' => To::str($raw['detail'] ?? null),
                'color' => To::str($raw['color'] ?? null),
            ];

            [$response, $statusCode] = $this->attributeDataHelper->insert($data);
            $this->renderJsonResult(null, $response['success'], $statusCode, $response['message'] ?? '');
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    public function deleteAttribute(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isEventDesigner(), __FILE__, __LINE__)) {
            return;
        }

        try {
            [$response, $statusCode] = $this->attributeDataHelper->deleteAttribute($id);
            $this->renderJsonResult(null, $response['success'], $statusCode, $response['message'] ?? '');
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    public function getAttributes(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        try {
            $this->render(
                'Event/views/attributes-list_partial.latte',
                new AttributesListViewModel($this->attributeDataHelper->getAttributes())
            );
        } catch (Throwable $e) {
            http_response_code(500);
            echo "<div class='alert alert-danger'>Erreur : " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }

    public function getAttributesByEventType(int $eventTypeId): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        if ($this->dataHelper->get('EventType', ['Id' => $eventTypeId], 'Id') === false) {
            $this->renderJsonBadRequest("Unknown event type {$eventTypeId}", __FILE__, __LINE__);
            return;
        }
        try {
            $this->renderJsonPayload(new AttributesPayload($this->attributeDataHelper->getAttributesOf($eventTypeId)));
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    public function updateAttribute(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isEventDesigner(), __FILE__, __LINE__)) {
            return;
        }

        try {
            $raw = $this->getJsonInput();

            /** @var array{id: int, name: string, detail: string, color: string} $data */
            $data = [
                'id' => To::int($raw['id'] ?? null),
                'name' => To::str($raw['name'] ?? null),
                'detail' => To::str($raw['detail'] ?? null),
                'color' => To::str($raw['color'] ?? null),
            ];

            $this->attributeDataHelper->update($data);
            $this->renderJsonOk();
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }
}

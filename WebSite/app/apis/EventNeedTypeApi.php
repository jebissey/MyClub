<?php

declare(strict_types=1);

namespace app\apis;

use app\modules\Event\valueObjects\NeedOptionsPayload;
use Throwable;
use app\enums\ApplicationError;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\helpers\WebApp;
use app\models\LanguagesDataHelper;
use app\models\NeedDataHelper;
use app\models\NeedTypeDataHelper;
use app\models\PersonDataHelper;
use app\modules\Common\valueObjects\ApiResponse;

final class EventNeedTypeApi extends AbstractApi
{
    public function __construct(
        Application $application,
        private readonly NeedDataHelper $needDataHelper,
        private readonly NeedTypeDataHelper $needTypeDataHelper,
        ConnectedUser $connectedUser,
        LanguagesDataHelper $languagesDataHelper,
        PersonDataHelper $personDataHelper
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function deleteNeedType(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isEventDesigner(), __FILE__, __LINE__)) {
            return;
        }

        try {
            $apiResponse = $this->doDeleteNeedType($id);
            $this->renderJsonResult(null, $apiResponse->success, $apiResponse->responseCode, $apiResponse->message ?? '');
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    public function saveNeedType(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isEventDesigner(), __FILE__, __LINE__)) {
            return;
        }

        $data = $this->getJsonInput();
        $name = To::str($data['name'] ?? null);
        if ($name === '') {
            $this->renderJsonBadRequest('Missing parameter name', __FILE__, __LINE__);
            return;
        }
        try {
            $this->needTypeDataHelper->insertOrUpdate(
                To::int($data['id'] ?? null),
                $name
            );
            $this->renderJsonOk();
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    public function getNeedsByNeedType(int $id): void
    {
        try {
            $needs = $this->needDataHelper->needsforNeedType($id);
            $this->renderJsonPayload(new NeedOptionsPayload($needs));
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    #region Private functions
    private function doDeleteNeedType(int $id): ApiResponse
    {
        $countNeeds = $this->needDataHelper->countForNeedType($id);
        if ($countNeeds > 0) {
            return new ApiResponse(
                false,
                ApplicationError::BadRequest->value,
                [],
                'Ce type de besoin est associé à ' . $countNeeds . ' besoin(s) et ne peut pas être supprimé'
            );
        }
        $result =  $this->dataHelper->delete('NeedType', ['Id' => $id]);
        return new ApiResponse(true, ApplicationError::Ok->value, ['result' => $result]);
    }
}

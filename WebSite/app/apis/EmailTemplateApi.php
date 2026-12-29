<?php

declare(strict_types=1);

namespace app\apis;

use Throwable;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\To;
use app\models\LanguagesDataHelper;
use app\models\PersonDataHelper;
use app\modules\Common\valueObjects\EmailTemplatesPayload;
use app\modules\Common\services\EmailTemplateService;

final class EmailTemplateApi extends AbstractApi
{
    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        PersonDataHelper $personDataHelper,
        private readonly EmailTemplateService $emailTemplateService,
        LanguagesDataHelper $languagesDataHelper,
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function getTemplates(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isCommunicationManager(), __FILE__, __LINE__)) {
            return;
        }

        try {
            $this->renderJsonPayload(new EmailTemplatesPayload(
                templates: $this->emailTemplateService->getTemplates(),
                placeholders: $this->emailTemplateService->getPlaceholders(),
            ));
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }

    public function saveTemplate(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isCommunicationManager(), __FILE__, __LINE__)) {
            return;
        }

        try {
            $data = $this->getJsonInput();
            $saved = $this->emailTemplateService->save(
                To::str($data['key'] ?? null),
                To::str($data['subject'] ?? null),
                To::str($data['body'] ?? null),
            );

            if (!$saved) {
                $this->renderJsonBadRequest('Invalid email template', __FILE__, __LINE__);
                return;
            }
            $this->renderJsonOk();
        } catch (Throwable $e) {
            $this->renderJsonError($e->getMessage(), $e->getFile(), $e->getLine());
        }
    }
}

<?php

declare(strict_types=1);

namespace app\modules\Common\services;

use app\helpers\WebApp;
use app\models\ContactDataHelper;
use app\modules\Common\valueObjects\EventRegistrationRow;

/**
 * Sends an event registration link to a contact.
 */
final class RegistrationLinkService
{
    public function __construct(
        private readonly ContactDataHelper $contactDataHelper,
        private readonly EmailService $emailService,
        private readonly EmailTemplateService $emailTemplateService,
    ) {
    }

    public function send(
        string $adminEmail,
        string $name,
        string $emailContact,
        EventRegistrationRow $event
    ): bool {
        $token = $this->contactDataHelper->issueRegistrationToken($emailContact, $name);
        $link  = WebApp::getBaseUrl() . "event/{$event->id}/{$token}";

        $emailMessage = $this->emailTemplateService->build(
            templateKey: 'registration_link',
            vars: [
                'name'         => $name,
                'eventSummary' => $event->summary,
                'link'         => $link,
            ],
            to:   $emailContact,
            from: $adminEmail,
            isHtml: false,
        );

        return $this->emailService->send($emailMessage);
    }
}

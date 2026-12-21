<?php

declare(strict_types=1);

namespace app\modules\Article\services;

use app\models\AlertRecipientDataHelper;
use app\modules\Article\valueObjects\ArticleAlertInfo;
use app\modules\Common\services\EmailTemplateService;

/**
 * Builds the "new article" alert e-mail. Sending it is the caller's job.
 */
final readonly class ArticleAlertService
{
    public function __construct(
        private AlertRecipientDataHelper $alertRecipientDataHelper,
        private EmailTemplateService $emailTemplateService,
        private string $baseUrl,
    ) {
    }

    /**
     * Resolves the recipients, then builds the alert.
     *
     * Side effect: AlertRecipientDataHelper::getPersonWantedToBeAlerted() records
     * one Message per recipient, whether or not the e-mail is eventually sent.
     */
    public function prepare(int $articleId, string $authorEmail): ArticleAlertInfo
    {
        $recipients = $this->alertRecipientDataHelper->getPersonWantedToBeAlerted($articleId);

        return $this->compose($articleId, $authorEmail, $recipients);
    }

    /**
     * Pure composition: no database access.
     *
     * @param list<string> $recipients
     */
    private function compose(int $articleId, string $authorEmail, array $recipients): ArticleAlertInfo
    {
        $message = $this->emailTemplateService->build(
            templateKey: 'article_alert',
            from: $authorEmail,
            to: $authorEmail,
            vars: [
                'articleLink'     => $this->baseUrl . '/article/' . $articleId,
                'unsubscribeLink' => $this->baseUrl . '/user/preferences',
                'root'            => $this->baseUrl,
            ],
            isHtml: false,
            cc: $recipients,
        );

        return new ArticleAlertInfo(
            message: $message,
            recipientCount: count($recipients),
        );
    }
}

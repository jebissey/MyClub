<?php

declare(strict_types=1);

namespace app\modules\Common\services;

use app\models\LanguagesDataHelper;
use app\modules\Common\valueObjects\EmailMessage;

/**
 * Builds EmailMessage instances from Languages templates (email.{key}.subject / .body)
 * with {placeholder} substitution.
 */
class EmailTemplateService
{
    public function __construct(
        private readonly LanguagesDataHelper $languagesDataHelper,
    ) {
    }

    /**
     * @param array<string, string> $vars
     * @param list<string> $cc
     * @param list<string> $bcc
     */
    public function build(
        string $templateKey,
        ?string $from,
        string $to,
        array $vars = [],
        bool $isHtml = false,
        array $cc = [],
        array $bcc = [],
        ?string $replyTo = null,
    ): EmailMessage {
        $subject = $this->render("email.{$templateKey}.subject", $vars);
        $body    = $this->render("email.{$templateKey}.body", $vars);

        return new EmailMessage(
            from: $from,
            to: $to,
            subject: $subject,
            body: $body,
            isHtml: $isHtml,
            cc: $cc,
            bcc: $bcc,
            replyTo: $replyTo,
        );
    }

    /**
     * @param array<string, string> $vars
     */
    private function render(string $languageKey, array $vars): string
    {
        $text = $this->languagesDataHelper->translate($languageKey);

        foreach ($vars as $name => $value) {
            $text = str_replace('{' . $name . '}', $value, $text);
        }

        return $text;
    }
}

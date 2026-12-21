<?php

declare(strict_types=1);

namespace app\modules\Common\services;

use app\models\LanguagesDataHelper;
use app\modules\Common\valueObjects\EmailMessage;

/**
 * Builds EmailMessage instances from Languages templates (email.{key}.subject / .body)
 * with {placeholder} substitution.
 */
final class EmailTemplateService
{
    /** Editable templates: available placeholders, and the one the e-mail cannot do without. */
    private const TEMPLATES = [
        'registration_link' => ['placeholders' => ['name', 'eventSummary', 'link'], 'required' => 'link'],
        'forgot_password'   => ['placeholders' => ['link'], 'required' => 'link'],
        'event_invitation'  => [
            'placeholders' => ['nickname', 'eventSummary', 'description', 'location', 'date', 'time', 'link'],
            'required'     => 'link',
        ],
        'article_alert'     => [
            'placeholders' => ['articleLink', 'unsubscribeLink', 'root'],
            'required'     => 'articleLink',
        ],
    ];

    public function __construct(
        private readonly LanguagesDataHelper $languagesDataHelper,
    ) {
    }

    /**
     * @param array<string, string> $vars
     * @param list<string> $cc
     */
    public function build(
        string $templateKey,
        ?string $from,
        string $to,
        array $vars = [],
        array $cc = [],
    ): EmailMessage {
        $subject = $this->render("email.{$templateKey}.subject", $vars);
        $body    = $this->render("email.{$templateKey}.body", $vars);

        return new EmailMessage(
            from: $from,
            to: $to,
            subject: $subject,
            body: $body,
            cc: $cc,
        );
    }

    /**
     * Templates in the current language, for the editor.
     *
     * @return list<array{key: string, label: string, subject: string, body: string, placeholders: list<string>, required: string}>
     */
    public function getTemplates(): array
    {
        $templates = [];
        foreach (self::TEMPLATES as $key => $definition) {
            $templates[] = [
                'key'          => $key,
                'label'        => $this->languagesDataHelper->translate("communication.email_templates.{$key}"),
                'subject'      => $this->languagesDataHelper->translate("email.{$key}.subject"),
                'body'         => $this->languagesDataHelper->translate("email.{$key}.body"),
                'placeholders' => $definition['placeholders'],
                'required'     => $definition['required'],
            ];
        }

        return $templates;
    }

    /**
     * Every placeholder used by at least one template, with its explanation, sorted by name.
     *
     * @return list<array{name: string, description: string}>
     */
    public function getPlaceholders(): array
    {
        $names = array_unique(array_merge(...array_column(self::TEMPLATES, 'placeholders')));
        sort($names);

        return array_map(fn(string $name): array => [
            'name'        => $name,
            'description' => $this->languagesDataHelper->translate("communication.email_templates.placeholder.{$name}"),
        ], $names);
    }

    /**
     * Saves a template in the current language.
     * Returns false for an unknown key, an empty field or a missing required placeholder.
     */
    public function save(string $key, string $subject, string $body): bool
    {
        $definition = self::TEMPLATES[$key] ?? null;
        if (
            $definition === null
            || trim($subject) === ''
            || !str_contains($body, '{' . $definition['required'] . '}')
        ) {
            return false;
        }

        return $this->languagesDataHelper->updateByName("email.{$key}.subject", trim($subject))
            && $this->languagesDataHelper->updateByName("email.{$key}.body", $body);
    }

    /**
     * @param array<string, string> $vars
     */
    private function render(string $languageKey, array $vars): string
    {
        $text = $this->languagesDataHelper->translate($languageKey);

        $replacements = [];
        foreach ($vars as $name => $value) {
            $replacements['{' . $name . '}'] = $value;
        }

        // Single pass: a placeholder found inside a value is left untouched
        return strtr($text, $replacements);
    }
}

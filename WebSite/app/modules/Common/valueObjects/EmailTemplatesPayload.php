<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

final readonly class EmailTemplatesPayload implements JsonPayload
{
    /**
     * @param list<EmailTemplateItem> $templates
     * @param list<EmailPlaceholder> $placeholders
     */
    public function __construct(
        public array $templates,
        public array $placeholders,
    ) {
    }
}

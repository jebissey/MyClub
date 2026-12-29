<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

final readonly class EmailTemplateItem implements JsonPayload
{
    /** @param list<string> $placeholders */
    public function __construct(
        public string $key,
        public string $label,
        public string $subject,
        public string $body,
        public array $placeholders,
        public string $required,
    ) {
    }
}

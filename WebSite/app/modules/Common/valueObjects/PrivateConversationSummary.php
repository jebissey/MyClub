<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

final readonly class PrivateConversationSummary
{
    public function __construct(
        public int $personId,
        public string $label,
    ) {
    }
}

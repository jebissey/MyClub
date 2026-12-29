<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

final readonly class EmailPlaceholder implements JsonPayload
{
    public function __construct(
        public string $name,
        public string $description,
    ) {
    }
}

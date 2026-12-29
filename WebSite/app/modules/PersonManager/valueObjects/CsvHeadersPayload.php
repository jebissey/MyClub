<?php

declare(strict_types=1);

namespace app\modules\PersonManager\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class CsvHeadersPayload implements JsonPayload
{
    /** @param array<int, string|null> $headers */
    public function __construct(
        public array $headers,
    ) {
    }
}

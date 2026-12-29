<?php

declare(strict_types=1);

namespace app\modules\VisitorInsights\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class DurationTrendPoint implements JsonPayload
{
    public function __construct(
        public string $label,
        public ?int $avgDuration,
        public int $count,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace app\modules\VisitorInsights\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class DurationBucket implements JsonPayload
{
    public function __construct(
        public string $tranche,
        public int $count,
        public bool $isHighlighted,
    ) {
    }
}

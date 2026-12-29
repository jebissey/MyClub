<?php

declare(strict_types=1);

namespace app\modules\VisitorInsights\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class CreationTimeDistributionPayload implements JsonPayload
{
    /** @param list<DurationBucket> $distribution */
    public function __construct(
        public array $distribution,
    ) {
    }
}

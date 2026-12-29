<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class EventNeedsPayload implements JsonPayload
{
    /** @param list<EventNeedDetailRow> $needs */
    public function __construct(
        public array $needs,
    ) {
    }
}

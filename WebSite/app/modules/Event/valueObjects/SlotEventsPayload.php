<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class SlotEventsPayload implements JsonPayload
{
    /** @param list<SlotEventRow> $events */
    public function __construct(
        public array $events,
    ) {
    }
}

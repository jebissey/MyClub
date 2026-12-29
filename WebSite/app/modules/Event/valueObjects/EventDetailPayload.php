<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\modules\Common\valueObjects\EventAttributeRow;
use app\modules\Common\valueObjects\EventDetailRow;
use app\modules\Common\valueObjects\JsonPayload;

final readonly class EventDetailPayload implements JsonPayload
{
    /** @param list<EventAttributeRow> $attributes */
    public function __construct(
        public EventDetailRow $event,
        public array $attributes,
    ) {
    }
}

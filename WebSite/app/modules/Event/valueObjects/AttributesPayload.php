<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\modules\Common\valueObjects\EventTypeAttributeRow;
use app\modules\Common\valueObjects\JsonPayload;

final readonly class AttributesPayload implements JsonPayload
{
    /** @param list<EventTypeAttributeRow> $attributes */
    public function __construct(
        public array $attributes,
    ) {
    }
}

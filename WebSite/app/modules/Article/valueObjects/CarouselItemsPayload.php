<?php

declare(strict_types=1);

namespace app\modules\Article\valueObjects;

use app\modules\Common\valueObjects\CarouselItemRow;
use app\modules\Common\valueObjects\JsonPayload;

final readonly class CarouselItemsPayload implements JsonPayload
{
    /** @param list<CarouselItemRow> $items */
    public function __construct(
        public array $items,
    ) {
    }
}

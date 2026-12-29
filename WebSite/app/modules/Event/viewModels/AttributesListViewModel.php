<?php

declare(strict_types=1);

namespace app\modules\Event\viewModels;

use app\modules\Common\valueObjects\EventAttributeRow;

final readonly class AttributesListViewModel
{
    /** @param list<EventAttributeRow> $attributes */
    public function __construct(
        public array $attributes,
    ) {
    }
}

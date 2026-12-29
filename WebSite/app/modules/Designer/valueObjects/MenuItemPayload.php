<?php

declare(strict_types=1);

namespace app\modules\Designer\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class MenuItemPayload implements JsonPayload
{
    public function __construct(
        public ?MenuItemDetail $item,
    ) {
    }
}

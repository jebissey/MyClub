<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class UpdatedNeed implements JsonPayload
{
    public function __construct(
        public int $id,
        public int|float $providedQuantity,
        public int|float $requiredQuantity,
        public int|float $percentage,
    ) {
    }
}

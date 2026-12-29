<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class UpdatedNeedPayload implements JsonPayload
{
    public function __construct(
        public ?UpdatedNeed $updatedNeed,
    ) {
    }
}

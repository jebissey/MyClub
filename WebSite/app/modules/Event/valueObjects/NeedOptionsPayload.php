<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class NeedOptionsPayload implements JsonPayload
{
    /** @param list<NeedOptionRow> $needs */
    public function __construct(
        public array $needs,
    ) {
    }
}

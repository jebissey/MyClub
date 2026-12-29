<?php

declare(strict_types=1);

namespace app\modules\Event\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class SlotEventRow implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $date,
        public string $startTime,
        public int $durationMinutes,
        public string $summary,
        public int $participantCount,
    ) {
    }
}

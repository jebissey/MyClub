<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class RankingRow implements JsonPayload
{
    public function __construct(
        public string $name,
        public int $score,
        public ?int $seconds,
    ) {
    }
}

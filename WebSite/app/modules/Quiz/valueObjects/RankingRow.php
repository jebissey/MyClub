<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

final readonly class RankingRow
{
    public function __construct(
        public string $name,
        public int $score,
        public ?int $seconds,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class QuizFinalState implements QuizState, JsonPayload
{
    public string $phase;

    /** @param list<RankingRow>|null $ranking live games only */
    public function __construct(
        public int $score,
        public int $maxScore,
        public ?array $ranking = null,
    ) {
        $this->phase = 'finished';
    }
}

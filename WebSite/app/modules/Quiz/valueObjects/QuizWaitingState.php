<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class QuizWaitingState implements QuizState, JsonPayload
{
    public string $phase;

    public function __construct(
        public int $participants,
    ) {
        $this->phase = 'waiting';
    }
}

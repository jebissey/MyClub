<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class QuizJoinState implements QuizState, JsonPayload
{
    public string $phase;

    public function __construct(
        public bool $needName,
        public bool $canJoin,
        public bool $live,
    ) {
        $this->phase = 'join';
    }
}

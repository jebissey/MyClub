<?php

declare(strict_types=1);

namespace app\modules\Quiz\viewModels;

use app\modules\Quiz\valueObjects\QuizRow;
use app\modules\Common\viewModels\LayoutViewModel;

final readonly class QuizPlayViewModel extends LayoutViewModel
{
    /** @param array<string, mixed> $layoutParams Full output of Params::getAll() */
    public function __construct(
        public QuizRow $quiz,
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/quizzes',
            btnPlus: false,
        );
    }
}

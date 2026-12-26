<?php

declare(strict_types=1);

namespace app\modules\Quiz\viewModels;

use app\modules\Quiz\valueObjects\QuizRow;
use app\modules\Common\viewModels\LayoutViewModel;

final readonly class QuizAvailableViewModel extends LayoutViewModel
{
    /**
     * @param list<QuizRow> $quizzes
     * @param array<string, mixed> $layoutParams Full output of Params::getAll()
     */
    public function __construct(
        public array $quizzes,
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/',
            btnPlus: false,
        );
    }
}

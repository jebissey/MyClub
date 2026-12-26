<?php

declare(strict_types=1);

namespace app\modules\Quiz\viewModels;

use app\modules\Quiz\valueObjects\QuizRow;
use app\modules\Quiz\valueObjects\RankingRow;
use app\modules\Common\viewModels\LayoutViewModel;

final readonly class QuizResultsViewModel extends LayoutViewModel
{
    /**
     * @param list<RankingRow> $ranking
     * @param array<int, string> $untimedQuestions Labels by question number
     * @param array<string, mixed> $layoutParams Full output of Params::getAll()
     */
    public function __construct(
        public QuizRow $quiz,
        public array $ranking,
        public array $untimedQuestions,
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/quiz',
            btnPlus: false,
        );
    }
}

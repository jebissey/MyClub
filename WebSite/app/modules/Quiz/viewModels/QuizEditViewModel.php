<?php

declare(strict_types=1);

namespace app\modules\Quiz\viewModels;

use app\modules\Common\valueObjects\IdNameRow;
use app\modules\Quiz\valueObjects\QuestionData;
use app\modules\Quiz\valueObjects\QuizRow;
use app\modules\Common\viewModels\LayoutViewModel;

final readonly class QuizEditViewModel extends LayoutViewModel
{
    /**
     * @param list<QuestionData> $questions
     * @param list<IdNameRow> $groups
     * @param array<string, mixed> $layoutParams Full output of Params::getAll()
     */
    public function __construct(
        public ?QuizRow $quiz,
        public string $action,
        public array $questions,
        public array $groups,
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

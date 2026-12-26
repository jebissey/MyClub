<?php

declare(strict_types=1);

namespace app\modules\Quiz\services;

use app\models\QuizDataHelper;
use app\models\QuizParticipationDataHelper;
use app\modules\Quiz\valueObjects\RankingRow;

final class QuizRanking
{
    public function __construct(
        private readonly QuizDataHelper $quizDataHelper,
        private readonly QuizParticipationDataHelper $participationDataHelper,
        private readonly QuizScorer $scorer,
    ) {
    }

    /**
     * @return list<RankingRow> Best score first, then the fastest
     */
    public function get(int $idQuiz): array
    {
        $questions = $this->quizDataHelper->getQuestions($idQuiz);
        $responses = $this->participationDataHelper->getResponses($idQuiz);

        $ranking = [];
        foreach ($this->participationDataHelper->getByQuiz($idQuiz) as $participation) {
            $score = 0;
            foreach ($questions as $question) {
                $response = $responses[$participation->id][$question->id] ?? null;
                $score += $this->scorer->points($response->answerIds ?? [], $question->correctIds());
            }
            $seconds = $participation->finishedAt === null
                ? null
                : $participation->finishedAt - $participation->startedAt;
            $ranking[] = new RankingRow($participation->name, $score, $seconds);
        }

        usort(
            $ranking,
            static fn(RankingRow $a, RankingRow $b): int
                => [$b->score, $a->seconds ?? PHP_INT_MAX] <=> [$a->score, $b->seconds ?? PHP_INT_MAX]
        );

        return $ranking;
    }
}

<?php

declare(strict_types=1);

namespace app\modules\Quiz\services;

/**
 * Points of one question:
 * -1 at least one wrong box, 0 nothing checked, 1 only right boxes but some missing, 2 exactly right.
 */
final class QuizScorer
{
    public const MAX_POINTS = 2;

    /**
     * @param list<int> $selected
     * @param list<int> $correct
     */
    public function points(array $selected, array $correct): int
    {
        if ($selected === []) {
            return 0;
        }
        if (array_diff($selected, $correct) !== []) {
            return -1;
        }

        return array_diff($correct, $selected) === [] ? self::MAX_POINTS : 1;
    }
}

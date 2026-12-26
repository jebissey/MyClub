<?php

declare(strict_types=1);

namespace tests\modules\Quiz;

use PHPUnit\Framework\TestCase;
use app\modules\Quiz\services\QuizScorer;

class QuizScorerTest extends TestCase
{
    public function testPoints(): void
    {
        $scorer = new QuizScorer();

        $this->assertSame(-1, $scorer->points([1, 3], [1, 2]));
        $this->assertSame(0, $scorer->points([], [1, 2]));
        $this->assertSame(1, $scorer->points([2], [1, 2]));
        $this->assertSame(2, $scorer->points([2, 1], [1, 2]));
    }
}

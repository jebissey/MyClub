<?php

declare(strict_types=1);

namespace app\modules\BreakingNews\valueObjects;

final readonly class BreakingNewsDraw
{
    /**
     * @param BreakingNewsRow|null $news News to display, null when none was drawn
     * @param string|null $cookieValue New visitor counters, null when unchanged
     */
    public function __construct(
        public ?BreakingNewsRow $news,
        public ?string $cookieValue,
    ) {
    }
}

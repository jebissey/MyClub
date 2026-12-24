<?php

declare(strict_types=1);

namespace app\modules\BreakingNews\services;

use app\helpers\MyClubDateTime;
use app\models\BreakingNewsDataHelper;
use app\modules\BreakingNews\valueObjects\BreakingNewsDraw;

/**
 * Draws the breaking news to show to a visitor. The number of displays already seen is read
 * from the database for an identified individual, and from a cookie, a JSON object
 * {newsId: count}, for this browser.
 */
final readonly class BreakingNewsSelector
{
    public function __construct(private BreakingNewsDataHelper $breakingNewsDataHelper)
    {
    }

    public function draw(?int $memberId, ?int $individualId, ?string $cookie): BreakingNewsDraw
    {
        $decoded = json_decode($cookie ?? '', true);
        $seen = is_array($decoded) ? $decoded : [];

        $stored = $individualId === null ? [] : $this->breakingNewsDataHelper->getDisplayCounts($individualId);
        $activeNews = $this->breakingNewsDataHelper->getActiveFor($memberId, MyClubDateTime::nowLocal());

        foreach ($activeNews as $news) {
            $count = $seen[$news->id] ?? 0;
            $count = max(is_int($count) ? $count : 0, $stored[$news->id] ?? 0);
            if ($count >= $news->maxDisplays) {
                continue;
            }

            $displayed = random_int(1, max(1, $news->probability)) === 1;
            $this->breakingNewsDataHelper->countAttempt($news->id, $individualId, $displayed);

            if ($displayed) {
                $seen[$news->id] = $count + 1;

                return new BreakingNewsDraw($news, json_encode($seen, JSON_THROW_ON_ERROR));
            }
        }

        return new BreakingNewsDraw(null, null);
    }
}

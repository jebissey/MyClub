<?php

declare(strict_types=1);

namespace app\modules\BreakingNews\viewModels;

use app\modules\BreakingNews\valueObjects\BreakingNewsAudienceRow;
use app\modules\BreakingNews\valueObjects\BreakingNewsRow;
use app\modules\Common\viewModels\LayoutViewModel;

final readonly class BreakingNewsListViewModel extends LayoutViewModel
{
    /**
     * @param list<BreakingNewsRow> $newsList
     * @param array<int, list<BreakingNewsAudienceRow>> $audiences
     * @param array<string, mixed> $layoutParams Full output of Params::getAll()
     */
    public function __construct(
        public array $newsList,
        public array $audiences,
        public int $memberId,
        public string $now,
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/redactor',
            btnPlus: true,
            btnPlusUrl: '/breakingNews/create',
            contextualHelp: true,
        );
    }
}

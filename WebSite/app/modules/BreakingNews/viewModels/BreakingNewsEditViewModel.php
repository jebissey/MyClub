<?php

declare(strict_types=1);

namespace app\modules\BreakingNews\viewModels;

use app\enums\BreakingNewsDurationUnit;
use app\modules\BreakingNews\valueObjects\BreakingNewsRow;
use app\modules\Common\valueObjects\IdNameRow;
use app\modules\Common\viewModels\LayoutViewModel;

final readonly class BreakingNewsEditViewModel extends LayoutViewModel
{
    /** @var list<BreakingNewsDurationUnit> */
    public array $units;

    /**
     * @param string $startTime Local date in datetime-local format
     * @param list<IdNameRow> $groups
     * @param array<string, mixed> $layoutParams Full output of Params::getAll()
     */
    public function __construct(
        public ?BreakingNewsRow $news,
        public string $action,
        public string $startTime,
        public array $groups,
        array $layoutParams = []
    ) {
        $this->units = BreakingNewsDurationUnit::cases();

        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/breakingNews',
            btnPlus: false,
        );
    }
}

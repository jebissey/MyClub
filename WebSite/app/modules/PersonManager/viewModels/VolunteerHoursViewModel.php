<?php

declare(strict_types=1);

namespace app\modules\PersonManager\viewModels;

use app\modules\Common\viewModels\LayoutViewModel;
use app\modules\PersonManager\valueObjects\VolunteerHoursRow;

final readonly class VolunteerHoursViewModel extends LayoutViewModel
{
    /**
     * @param list<VolunteerHoursRow> $rows
     * @param array<string, mixed> $layoutParams Full output of Params::getAll().
     */
    public function __construct(
        public array $rows,
        public float $grandTotal,
        public string $fromDate,
        public string $toDate,
        public int $grandTotalEvents,
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/personManager',
            btnPlus: false,
        );
    }
}

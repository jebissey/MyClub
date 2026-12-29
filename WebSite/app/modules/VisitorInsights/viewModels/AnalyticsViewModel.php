<?php

declare(strict_types=1);

namespace app\modules\VisitorInsights\viewModels;

use app\modules\Common\viewModels\LayoutViewModel;
use app\modules\VisitorInsights\valueObjects\HourlyTrafficRow;

final readonly class AnalyticsViewModel extends LayoutViewModel
{
    /**
     * @param array<string, array<int, int|string>> $osData
     * @param array<string, array<int, int|string>> $browserData
     * @param array<string, array<int, int|string>> $screenResolutionData
     * @param array<string, array<int, int|string>> $typeData
     * @param array{first: string, prev: string, current: string, next: string, last: string} $nav
     * @param list<HourlyTrafficRow> $hourlyTraffic
     * @param array<string, mixed> $layoutParams
     */
    public function __construct(
        public array $osData,
        public array $browserData,
        public array $screenResolutionData,
        public array $typeData,
        public array $hourlyTraffic,
        public string $period,
        public array $nav,
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/admin',
            btnPlus: false,
        );
    }
}

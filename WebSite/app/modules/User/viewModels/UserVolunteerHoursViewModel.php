<?php

declare(strict_types=1);

namespace app\modules\User\viewModels;

use app\modules\Common\viewModels\LayoutViewModel;
use app\modules\User\valueObjects\UserVolunteerHoursRow;

final readonly class UserVolunteerHoursViewModel extends LayoutViewModel
{
    /**
     * @param list<UserVolunteerHoursRow> $rows
     * @param array<string, mixed> $layoutParams Full output of Params::getAll().
     */
    public function __construct(
        public array $rows,
        public float $grandTotal,
        public string $fromDate,
        public string $toDate,
        public string $exportLabel,
        array $layoutParams = []
    ) {
        $baseArgs = self::baseArgsFrom($layoutParams);
        $baseArgs['page'] = 'userVolunteerHours';

        parent::__construct(
            ...$baseArgs,
            btnHistoryBack: true,
            btnParent: '/user',
            btnPlus: false,
        );
    }
}

<?php

declare(strict_types=1);

namespace app\modules\Games\Leapfrog\viewModels;

use app\modules\Common\valueObjects\MenuItemWithParentRow;
use app\modules\Common\viewModels\LayoutViewModel;

final readonly class LeapfrogViewModel extends LayoutViewModel
{
    /**
     * @param list<MenuItemWithParentRow> $navItems
     * @param array<string, mixed> $layoutParams
     */
    public function __construct(
        public array $navItems,
        public string $sessionId,
        array $layoutParams,
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnPlus: false,
            btnHistoryBack: true,
            btnParent: '/',
            contextualHelp: true,
        );
    }
}

<?php

declare(strict_types=1);

namespace app\modules\Common\services;

use app\helpers\To;
use app\models\AuthorizationDataHelper;
use app\models\DataHelper;
use app\models\MenuItemDataHelper;
use app\modules\Common\valueObjects\MenuItemWithParentRow;

final class NavItemsProvider
{
    public function __construct(
        private readonly MenuItemDataHelper $menuItemDataHelper,
        private readonly AuthorizationDataHelper $authorizationDataHelper,
        private readonly DataHelper $dataHelper,
    ) {
    }

    /**
     * Menu items visible to the given user, or every item when $all is true.
     *
     * @return list<MenuItemWithParentRow>
     */
    public function get(?string $email, bool $all = false): array
    {
        $navItems = $this->menuItemDataHelper->getMenuItemsWithParent($all ? null : 'navbar');

        if (!$all) {
            $navItems = $this->filterVisible($navItems, $email);
        }

        $groupNames = $this->getActiveGroupNames();

        return array_map(
            static fn(MenuItemWithParentRow $item): MenuItemWithParentRow => $item->withGroupName(
                $item->idGroup !== null ? ($groupNames[$item->idGroup] ?? null) : null
            ),
            $navItems
        );
    }

    /**
     * @param list<MenuItemWithParentRow> $navItems
     * @return list<MenuItemWithParentRow>
     */
    private function filterVisible(array $navItems, ?string $email): array
    {
        if ($email === null) {
            return array_values(array_filter(
                $navItems,
                static fn(MenuItemWithParentRow $item): bool => $item->isVisibleToAnonymous()
            ));
        }

        $userGroups = $this->authorizationDataHelper->getUserGroups($email);

        return array_values(array_filter(
            $navItems,
            static fn(MenuItemWithParentRow $item): bool => $item->isVisibleToMember($userGroups)
        ));
    }

    /**
     * @return array<int, string> Group name indexed by group id
     */
    private function getActiveGroupNames(): array
    {
        $names = [];
        foreach ($this->dataHelper->gets('Group', ['Inactivated' => 0], '*') as $group) {
            $names[To::int($group->Id)] = To::str($group->Name);
        }

        return $names;
    }
}

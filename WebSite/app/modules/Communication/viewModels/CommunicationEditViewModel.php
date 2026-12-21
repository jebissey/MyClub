<?php

declare(strict_types=1);

namespace app\modules\Communication\viewModels;

use app\modules\Common\viewModels\LayoutViewModel;

final readonly class CommunicationEditViewModel extends LayoutViewModel
{
    /**
     * @param list<object{Id: int|string, Name: string}> $groups
     * @param list<mixed> $navItems
     * @param array<string, mixed> $layoutParams
     */
    public function __construct(
        public array $groups,
        public array $navItems,
        public ?string $smtpFrom,
        public ?int $connectedPersonId,
        public string $contactEmail,
        public string $emailFromName = '',
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnPlus: false,
            btnParent: null,
        );
    }
}

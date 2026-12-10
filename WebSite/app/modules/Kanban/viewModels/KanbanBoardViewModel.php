<?php

declare(strict_types=1);

namespace app\modules\Kanban\viewModels;

use app\modules\Common\viewModels\LayoutViewModel;
use app\modules\Kanban\valueObjects\KanbanCardTypeRow;

final readonly class KanbanBoardViewModel extends LayoutViewModel
{
    /**
     * @param list<object{Id: int, Title: string, Detail: string}> $projects
     * @param list<array{icon: string, label: string}> $columns
     * @param list<KanbanCardTypeRow> $cardTypes
     * @param array<string, mixed> $filters
     * @param array<string, mixed> $layoutParams
     */
    public function __construct(
        public int $personId,
        public array $projects,
        public array $columns,
        public ?int $selectedProjectId,
        public array $cardTypes,
        public array $filters,
        public ?bool $isOwner,
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/designer',
            btnPlus: false,
        );
    }
}

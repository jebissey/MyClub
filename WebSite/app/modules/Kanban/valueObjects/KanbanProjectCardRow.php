<?php

declare(strict_types=1);

namespace app\modules\Kanban\valueObjects;

use JsonSerializable;
use app\modules\Common\valueObjects\JsonPayload;

/**
 * @phpstan-type KanbanProjectCardRowShape object{
 *     Id: int|string,
 *     Title: string,
 *     Detail: string,
 *     IdKanbanCardType: int|string,
 *     Label: string,
 *     CurrentStatus: string,
 * }
 */
final readonly class KanbanProjectCardRow implements JsonSerializable, JsonPayload
{
    public function __construct(
        public int $id,
        public string $title,
        public string $detail,
        public int $idKanbanCardType,
        public string $label,
        public string $currentStatus,
    ) {
    }

    /**
     * @param KanbanProjectCardRowShape $row
     */
    public static function fromStdClass(object $row): self
    {
        return new self(
            id: (int) $row->Id,
            title: $row->Title,
            detail: $row->Detail,
            idKanbanCardType: (int) $row->IdKanbanCardType,
            label: $row->Label,
            currentStatus: $row->CurrentStatus,
        );
    }

    /**
     * @return array<string, int|string>
     */
    public function jsonSerialize(): array
    {
        /** @var array<string, int|string> $properties */
        $properties = get_object_vars($this);

        return $properties;
    }
}

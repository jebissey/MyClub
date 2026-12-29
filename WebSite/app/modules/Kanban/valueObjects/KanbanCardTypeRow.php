<?php

declare(strict_types=1);

namespace app\modules\Kanban\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

/**
 * @phpstan-type KanbanCardTypeRowShape object{
 *     Id: int|string,
 *     Label: string,
 *     Detail: string,
 *     Color: string,
 * }
 */
final readonly class KanbanCardTypeRow implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $label,
        public string $detail,
        public string $color,
    ) {
    }

    /**
     * @param KanbanCardTypeRowShape $row
     */
    public static function fromStdClass(object $row): self
    {
        return new self(
            id: (int) $row->Id,
            label: $row->Label,
            detail: $row->Detail,
            color: $row->Color,
        );
    }
}

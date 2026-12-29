<?php

declare(strict_types=1);

namespace app\modules\Designer\valueObjects;

use stdClass;
use app\helpers\To;
use app\modules\Common\valueObjects\JsonPayload;

/** A menu item as edited in the designer modal. */
final readonly class MenuItemDetail implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $what,
        public string $type,
        public ?string $label,
        public ?string $icon,
        public ?string $url,
        public ?int $parentId,
        public int $position,
        public ?int $idGroup,
        public int $forMembers,
        public int $forContacts,
        public int $forAnonymous,
    ) {
    }

    public static function fromStdClass(stdClass $row): self
    {
        return new self(
            id: To::int($row->Id),
            what: To::str($row->What),
            type: To::str($row->Type),
            label: isset($row->Label) ? To::str($row->Label) : null,
            icon: isset($row->Icon) ? To::str($row->Icon) : null,
            url: isset($row->Url) ? To::str($row->Url) : null,
            parentId: isset($row->ParentId) ? To::int($row->ParentId) : null,
            position: To::int($row->Position),
            idGroup: isset($row->IdGroup) ? To::int($row->IdGroup) : null,
            forMembers: To::int($row->ForMembers),
            forContacts: To::int($row->ForContacts),
            forAnonymous: To::int($row->ForAnonymous),
        );
    }
}

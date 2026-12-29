<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

final readonly class GroupMembersPayload implements JsonPayload
{
    /** @param list<GroupMember> $items */
    public function __construct(
        public array $items,
    ) {
    }
}

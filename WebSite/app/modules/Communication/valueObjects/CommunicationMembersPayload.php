<?php

declare(strict_types=1);

namespace app\modules\Communication\valueObjects;

use app\modules\Common\valueObjects\JsonPayload;

final readonly class CommunicationMembersPayload implements JsonPayload
{
    /** @param list<CommunicationMember> $members */
    public function __construct(
        public array $members,
    ) {
    }
}

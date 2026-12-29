<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

final readonly class ActiveUsersPayload implements JsonPayload
{
    /** @param list<ActiveUser> $users */
    public function __construct(
        public array $users,
        public bool $hasNewMessages,
    ) {
    }
}

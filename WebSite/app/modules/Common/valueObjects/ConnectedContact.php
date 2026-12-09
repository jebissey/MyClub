<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

/**
 * A recognized contact (non-member): an Individual with a Contact row and no Member row.
 * Kept apart from Person on purpose, so that a contact never passes a member check.
 */
final readonly class ConnectedContact
{
    public function __construct(
        public int $id,
        public string $email,
        public string $name,
    ) {
    }
}

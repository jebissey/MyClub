<?php

declare(strict_types=1);

namespace app\modules\Common\valueObjects;

use app\helpers\To;

/** Only what the group lists display: any signed in member can read them. */
final readonly class GroupMember implements JsonPayload
{
    public function __construct(
        public int $id,
        public string $firstName,
        public string $lastName,
        public string $email,
    ) {
    }

    public static function fromStdClass(object $row): self
    {
        /** @var object{Id: int|string, FirstName: string, LastName: string, Email: string} $row */
        return new self(
            id: To::int($row->Id),
            firstName: To::str($row->FirstName),
            lastName: To::str($row->LastName),
            email: To::str($row->Email),
        );
    }
}

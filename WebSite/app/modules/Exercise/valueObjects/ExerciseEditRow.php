<?php

declare(strict_types=1);

namespace app\modules\Exercise\valueObjects;

use app\helpers\To;

final readonly class ExerciseEditRow
{
    public function __construct(
        public string $content,
        public string $title,
        public string $detail,
        public int $createdBy,
        public ?int $idGroup,
        public bool $onlyForMembers,
    ) {
    }

    public static function fromStdClass(object $row): self
    {
        $data = get_object_vars($row);
        $idGroup = $data['IdGroup'] ?? null;

        return new self(
            content: To::str($data['Content'] ?? null),
            title: To::str($data['Title'] ?? null),
            detail: To::str($data['Detail'] ?? null),
            createdBy: To::int($data['CreatedBy'] ?? null),
            idGroup: $idGroup === null ? null : To::int($idGroup),
            onlyForMembers: To::int($data['OnlyForMembers'] ?? null) === 1,
        );
    }
}

<?php

declare(strict_types=1);

namespace app\modules\Article\valueObjects;

final class ArticleUpdate
{
    public function __construct(
        public readonly string $title,
        public readonly string $content,
        public readonly ?int $publishedBy,
        public readonly ?int $groupId,
        public readonly int $membersOnly,
    ) {
    }
}

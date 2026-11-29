<?php

declare(strict_types=1);

namespace app\modules\Article\valueObjects;

final readonly class ArticleUpdate
{
    public function __construct(
        public string $title,
        public string $content,
        public ?int $publishedBy,
        public ?int $groupId,
        public int $membersOnly,
    ) {
    }
}

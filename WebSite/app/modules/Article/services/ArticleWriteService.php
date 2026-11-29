<?php

declare(strict_types=1);

namespace app\modules\Article\services;

use app\helpers\Backup;
use app\models\ArticleDataHelper;
use app\modules\Article\valueObjects\ArticleUpdate;

final class ArticleWriteService
{
    public function __construct(
        private readonly ArticleDataHelper $articleDataHelper,
        private readonly Backup $backup,
    ) {
    }

    public function changeOwner(int $articleId, int $newOwnerId): bool
    {
        return $this->backupIfSaved($this->articleDataHelper->setOwner($articleId, $newOwnerId));
    }

    /**
     * @param string|null $spotlightedUntil Spotlight end date, or null when the spotlight is not requested
     */
    public function publish(int $articleId, ?int $publisherId, ?string $spotlightedUntil): bool
    {
        if ($spotlightedUntil !== null) {
            $this->articleDataHelper->setSpotlightArticle($articleId, $spotlightedUntil);
        }

        return $this->backupIfSaved($this->articleDataHelper->setPublisher($articleId, $publisherId));
    }

    public function update(int $articleId, ArticleUpdate $update): bool
    {
        return $this->backupIfSaved($this->articleDataHelper->updateContent($articleId, $update));
    }

    private function backupIfSaved(bool $saved): bool
    {
        if ($saved) {
            $this->backup->save();
        }

        return $saved;
    }
}

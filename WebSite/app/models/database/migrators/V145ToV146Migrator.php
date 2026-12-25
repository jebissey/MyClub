<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V145ToV146Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Breaking news: on screen duration, content shown alone on the whole page
ALTER TABLE "BreakingNews" ADD COLUMN "DisplaySeconds" INTEGER NOT NULL DEFAULT 60
    CHECK ("DisplaySeconds" BETWEEN 1 AND 120);

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('breaking_news.field.display_seconds', 'On screen (seconds)', 'Affichage à l’écran (secondes)', 'Czas na ekranie (sekundy)');

DELETE FROM Languages WHERE Name = 'breaking_news.label';

UPDATE Languages SET
    en_US = REPLACE(REPLACE(en_US, 'for one minute', 'for 1 to 120 seconds'),
        '<code>maxDisplays</code> (1 to 1000).', '<code>maxDisplays</code> (1 to 1000), <code>displaySeconds</code> (1 to 120).'),
    fr_FR = REPLACE(REPLACE(fr_FR, 'affichée une minute', 'affichée de 1 à 120 secondes'),
        '<code>maxDisplays</code> (1 à 1000).', '<code>maxDisplays</code> (1 à 1000), <code>displaySeconds</code> (1 à 120).'),
    pl_PL = REPLACE(REPLACE(pl_PL, 'przez minutę', 'przez 1 do 120 sekund'),
        '<code>maxDisplays</code> (od 1 do 1000).', '<code>maxDisplays</code> (od 1 do 1000), <code>displaySeconds</code> (od 1 do 120).')
WHERE Name = 'Help_/breakingNews' OR Name LIKE 'designer.routes.help.BreakingNewsController.%';
SQL);

        return 146;
    }
}

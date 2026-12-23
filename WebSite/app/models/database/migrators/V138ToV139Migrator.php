<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V138ToV139Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- ============================================================
-- Article show page: creator actions dropdown (mobile)
-- ============================================================
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('article.show.actions',
 'Actions',
 'Actions',
 'Akcje'),
('article.show.edit',
 'Edit article',
 'Modifier l''article',
 'Edytuj artykuł');

SQL);

        return 139;
    }
}

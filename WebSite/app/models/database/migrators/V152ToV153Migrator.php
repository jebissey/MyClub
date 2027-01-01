<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V152ToV153Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Peak hours chart: human visitors split into connected and anonymous visitors
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('visitor_insights.analytics.connected_visitors',
    'Signed-in visitors',
    'Visiteurs connectés',
    'Zalogowani odwiedzający'),
('visitor_insights.analytics.anonymous_visitors',
    'Anonymous visitors',
    'Visiteurs anonymes',
    'Anonimowi odwiedzający');
DELETE FROM Languages WHERE Name = 'visitor_insights.analytics.humans';
SQL);

        return 153;
    }
}

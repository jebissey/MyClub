<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V154ToV155Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        // One row per declared host, built from the /api/lastVersion calls.
        // Host is the raw "url" query parameter, or the IP address when none was provided.
        $pdoForLog->exec('DROP VIEW IF EXISTS installation_list_view');

        $pdoForLog->exec(<<<'SQL'
CREATE VIEW installation_list_view AS
WITH calls AS (
    SELECT IpAddress, CreatedAt, Message,
        CASE WHEN INSTR(Uri, 'url=') > 0 THEN SUBSTR(Uri, INSTR(Uri, 'url=') + 4) END AS urlTail,
        CASE WHEN INSTR(Uri, 'cv=') > 0 THEN SUBSTR(Uri, INSTR(Uri, 'cv=') + 3) END AS cvTail
    FROM Log
    WHERE Uri LIKE '/api/lastVersion%'
      AND IFNULL(Message, '') <> 'OK' -- each call is logged twice
), parsed AS (
    SELECT IpAddress, CreatedAt, Message,
        COALESCE(SUBSTR(urlTail, 1, INSTR(urlTail || '&', '&') - 1), IpAddress) AS Host,
        SUBSTR(cvTail, 1, INSTR(cvTail || '&', '&') - 1) AS version
    FROM calls
)
SELECT Host,
    GROUP_CONCAT(DISTINCT version) AS webappVersions,
    GROUP_CONCAT(DISTINCT Message) AS phpVersions,
    CASE
        WHEN julianday('now') - julianday(MAX(CreatedAt)) < 7  THEN 'active'
        WHEN julianday('now') - julianday(MAX(CreatedAt)) < 30 THEN 'recent'
        ELSE 'inactive'
    END AS status,
    MAX(CreatedAt) AS lastCheck,
    COUNT(*) AS checkCount
FROM parsed
GROUP BY Host, CASE WHEN Host LIKE '%localhost%' THEN IpAddress ELSE '' END;
SQL);

        return 155;
    }
}

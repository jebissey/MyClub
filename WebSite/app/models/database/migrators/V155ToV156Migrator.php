<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V155ToV156Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Notice shown in a private conversation when the other member no longer accepts private messages
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('chat.private.not_accepting',
'This member no longer accepts private messages. You can still read your previous messages, '
|| 'but you can no longer write to them.',
'Ce membre n’accepte plus les messages privés. Vous pouvez relire vos échanges, '
|| 'mais vous ne pouvez plus lui écrire.',
'Ten członek nie akceptuje już prywatnych wiadomości. Możesz nadal czytać poprzednie wiadomości, '
|| 'ale nie możesz już do niego pisać.');
SQL);

        return 156;
    }
}

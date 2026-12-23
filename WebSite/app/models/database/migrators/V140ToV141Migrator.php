<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V140ToV141Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Align confirm_send with the JS i18n helper placeholders ({count} instead of %d)
UPDATE Languages SET
    en_US = 'You are about to send this message to <strong>{count}</strong> recipient(s) in BCC.',
    fr_FR = 'Vous êtes sur le point d''envoyer ce message à <strong>{count}</strong> destinataire(s) en copie cachée (BCC).',
    pl_PL = 'Zamierzasz wysłać tę wiadomość do <strong>{count}</strong> odbiorców w ukrytej kopii (BCC).'
WHERE Name = 'communication.email.confirm_send';
SQL);

        return 141;
    }
}

<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V117ToV118Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Remember me: one token per browser or device (hash only), instead of the single Member.Token.
-- The owner is an Individual, so that both members and contacts can use it
CREATE TABLE "RememberToken" (
    "Id"        INTEGER PRIMARY KEY,
    "IdIndividual" INTEGER NOT NULL,
    "TokenHash" TEXT    NOT NULL UNIQUE,
    "CreatedAt" TEXT    NOT NULL DEFAULT current_timestamp,
    "ExpiresAt" TEXT    NOT NULL,
    FOREIGN KEY ("IdIndividual") REFERENCES "Individual" ("Id") ON DELETE CASCADE
);
CREATE INDEX "idx_RememberToken_IdIndividual" ON "RememberToken" ("IdIndividual");

-- Old remember-me tokens (stored in clear text, without TokenCreatedAt) are no longer used:
-- remembered members have to sign in once more
UPDATE Member SET Token = NULL WHERE Token IS NOT NULL AND TokenCreatedAt IS NULL;
SQL);

        return 118;
    }
}

<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V129ToV130Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Private messages (MP): each member chooses whether other members may write to them
ALTER TABLE Member ADD COLUMN AcceptPrivateMessages INTEGER NOT NULL DEFAULT 0;

-- One conversation per pair of members: PersonIdA is always the smaller id,
-- so that (A, B) and (B, A) cannot both exist
CREATE TABLE "PrivateConversation" (
    "Id"        INTEGER PRIMARY KEY,
    "PersonIdA" INTEGER NOT NULL,
    "PersonIdB" INTEGER NOT NULL,
    "CreatedAt" TEXT    NOT NULL DEFAULT current_timestamp,
    CHECK ("PersonIdA" < "PersonIdB"),
    UNIQUE ("PersonIdA", "PersonIdB"),
    FOREIGN KEY ("PersonIdA") REFERENCES "Member" ("Id") ON DELETE CASCADE,
    FOREIGN KEY ("PersonIdB") REFERENCES "Member" ("Id") ON DELETE CASCADE
);
CREATE INDEX "idx_PrivateConversation_PersonIdB" ON "PrivateConversation" ("PersonIdB");

-- A message belongs to exactly one of: article, event, group, private conversation
ALTER TABLE Message ADD COLUMN "PrivateConversationId" INTEGER REFERENCES "PrivateConversation" ("Id") ON DELETE CASCADE;
CREATE INDEX "idx_Message_PrivateConversationId" ON "Message" ("PrivateConversationId");

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('presentation.edit.acceptPrivateMessages', 
    'Accept private messages from other members', 
    'Accepter les messages privés des autres membres', 
    'Akceptuj prywatne wiadomości od innych członków'),
('presentation.edit.acceptPrivateMessages.hint', 
    'Other members will see a Message button on your presentation.', 
    'Les autres membres verront un bouton Message sur votre présentation.', 
    'Inni członkowie zobaczą przycisk Wiadomość na Twojej prezentacji.'),
('user.presentation.send_message', 'Message', 'Message', 'Wiadomość');

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.UserPresentationController.showPrivateChat', 
    'Opens the private conversation with a member who accepts private messages, and creates it if needed.', 
    'Ouvre la conversation privée avec un membre qui accepte les messages privés, et la crée si nécessaire.', 
    'Otwiera prywatną rozmowę z członkiem, który akceptuje prywatne wiadomości, i tworzy ją w razie potrzeby.');
SQL);

        return 130;
    }
}

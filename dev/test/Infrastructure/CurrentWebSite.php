<?php

declare(strict_types=1);

namespace test\Infrastructure;

use InvalidArgumentException;
use PDO;
use PDOException;
use RuntimeException;
use Throwable;

final class CurrentWebSite
{
    private const TEMPLATE_RELATIVE = '/app/models/database/MyClub.sqlite';
    private const LAST_TEST_COPY = 'lastMyClubTest.sqlite';

    /** Folder (relative to the site data directory) holding the uploaded media. */
    private const MEDIA_RELATIVE = '/media';

    /** Smallest valid PNG (1x1 pixel), used wherever a real image is needed. */
    private const TINY_PNG_BASE64 =
        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    /** Individuals owning a message with an image (see the "Messages per user" seed). */
    private const MESSAGE_IMAGE_OWNER_IDS = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 100];

    public static function backup(string $dbWebSitePath): bool
    {
        if (!file_exists($dbWebSitePath)) {
            return false;
        }

        $destination = self::backupPath($dbWebSitePath);
        return copy($dbWebSitePath, $destination);
    }

    public static function remove(string $dbWebSitePath): bool
    {
        if (!file_exists($dbWebSitePath)) {
            return true;
        }

        return unlink($dbWebSitePath);
    }

    public static function restore(string $dbWebSitePath): bool
    {
        self::removeMediaFixtures($dbWebSitePath);

        if (file_exists($dbWebSitePath)) {
            self::copyTest($dbWebSitePath);
        }

        $backupPath = self::backupPath($dbWebSitePath);
        if (!file_exists($backupPath)) {
            return false;
        }

        return copy($backupPath, $dbWebSitePath);
    }

    /**
     * Copy the template DB from app/models/database into WebSite/data,
     * then seed groups, authorizations, individuals and members for tests.
     */
    public static function installFresh(string $dbWebSitePath): void
    {
        $templatePath = self::templatePath();
        if (!file_exists($templatePath)) {
            throw new InvalidArgumentException("Template database not found: {$templatePath}");
        }

        $directory = dirname($dbWebSitePath);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException("Cannot create database directory: {$directory}");
        }

        if (!copy($templatePath, $dbWebSitePath)) {
            throw new RuntimeException(
                "Failed to copy template database from {$templatePath} to {$dbWebSitePath}"
            );
        }

        self::seedTestData($dbWebSitePath);
        self::installMediaFixtures($dbWebSitePath);
    }

    // -------------------------------------------------------------------------
    // Private
    // -------------------------------------------------------------------------

    private static function copyTest(string $dbWebSitePath): bool
    {
        $destination = __DIR__ . '/../Database/' . self::LAST_TEST_COPY;
        return copy($dbWebSitePath, $destination);
    }

    /**
     * Files the seeded rows and the route tests rely on. The SQL seed only knows their names
     * (SharedFile.Item, Message.ImagePath, ...): without the files on disk the handlers answer
     * "file not found" (400) instead of doing their job.
     *
     * @return array<string, string> path relative to the media folder => file content
     */
    private static function mediaFixtures(): array
    {
        $png = (string) base64_decode(self::TINY_PNG_BASE64, true);

        $fixtures = [
            // GET /game/karaoke/files/zz
            'karaoke/zz.mp3' => 'karaoke fixture',
            // SharedFile row (token 1) and GET /media/2026/01/zz
            '2026/01/zz' => 'shared file fixture',
            // POST /api/media/delete/2026/01/deletable
            '2026/01/deletable' => 'deletable file fixture',
            // POST /api/media/shareFile, /removeShare and GET /api/media/isShared
            '2026/01/sharable' => 'sharable file fixture',
            // POST /api/media/delete/2026/01/simulation-deletable (simulation step)
            '2026/01/simulation-deletable' => 'deletable file fixture for the simulation',
            // POST /api/media/editImage
            '2026/01/editable.png' => $png,
        ];

        // Message.ImagePath of the "delete-image" messages (2000 + Individual.Id)
        foreach (self::MESSAGE_IMAGE_OWNER_IDS as $id) {
            $fixtures["2026/12/message-image-{$id}.png"] = $png;
        }

        return $fixtures;
    }

    private static function mediaDirectory(string $dbWebSitePath): string
    {
        return dirname($dbWebSitePath) . self::MEDIA_RELATIVE;
    }

    private static function installMediaFixtures(string $dbWebSitePath): void
    {
        $mediaDirectory = self::mediaDirectory($dbWebSitePath);

        foreach (self::mediaFixtures() as $relativePath => $content) {
            $path = $mediaDirectory . '/' . $relativePath;
            $directory = dirname($path);
            if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
                throw new RuntimeException("Cannot create media directory: {$directory}");
            }
            if (file_put_contents($path, $content) === false) {
                throw new RuntimeException("Cannot write media fixture: {$path}");
            }
        }
    }

    /**
     * Removes the fixtures that are still there (the tests delete some of them) and the folders
     * left empty, so that a real site that was backed up keeps its own media untouched.
     */
    private static function removeMediaFixtures(string $dbWebSitePath): void
    {
        $mediaDirectory = self::mediaDirectory($dbWebSitePath);

        foreach (array_keys(self::mediaFixtures()) as $relativePath) {
            $path = $mediaDirectory . '/' . $relativePath;
            if (is_file($path)) {
                unlink($path);
            }
            // Only empty folders are removed: rmdir() fails silently on the others
            $directory = dirname($path);
            while ($directory !== $mediaDirectory && str_starts_with($directory, $mediaDirectory)) {
                if (!is_dir($directory) || !@rmdir($directory)) {
                    break;
                }
                $directory = dirname($directory);
            }
        }
    }

    private static function backupPath(string $dbWebSitePath): string
    {
        return __DIR__ . '/../Database/' . basename($dbWebSitePath);
    }

    private static function templatePath(): string
    {
        return MYCLUB_WEBSITE_DIR . self::TEMPLATE_RELATIVE;
    }

    private static function seedTestData(string $dbWebSitePath): void
    {
        try {
            $pdo = new PDO('sqlite:' . $dbWebSitePath, options: [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Cannot open site database for seeding: ' . $e->getMessage(),
                0,
                $e
            );
        }

        $pdo->exec('PRAGMA foreign_keys = OFF');
        $pdo->beginTransaction();

        try {
            $pdo->exec(<<<'SQL'
INSERT INTO "Group" VALUES
 (2,'Human ressources',0,0),
 (3,'Events',0,0),
 (4,'Redactor',0,0),
 (5,'Editor',0,0),
 (6,'Home designer',0,0),
 (7,'Event designer',0,0),
 (8,'Visitor insights',0,0),
 (9,'Menu designer',0,0),
 (10,'Kanban designer',0,0),
 (11,'Translator',0,0),
 (12,'Communication manager',0,0),
 (13,'Loan designer',0,0),
 (14,'Loan manager',0,0),
 (15,'Exercice designer',0,0),
 (16,'Backup',0,0),
 (17,'Cipher',0,0),
 (18,'Quiz manager',0,0),
 (99,'Deleteble group',0,0);

INSERT INTO "GroupAuthorization" VALUES
 (2,2,2),
 (3,3,3),
 (4,4,4),
 (5,5,5),
 (6,6,6),
 (7,7,7),
 (8,8,8),
 (9,9,9),
 (10,10,10),
 (11,11,11),
 (12,12,12),
 (13,13,13),
 (14,14,14),
 (15,15,15),
 (16,16,16),
 (17,17,17),
 (18,18,18);
 

INSERT INTO "Individual" VALUES
 (2,'Member','personmanager@myclub.foo','Person','Manager',NULL,NULL,NULL,'2026-09-29 07:26:43'),
 (3,'Member','eventmanager@myclub.foo','Event','Manager',NULL,NULL,NULL,'2026-09-29 07:26:43'),
 (4,'Member','redactor@myclub.foo','Redactor','Manager',NULL,NULL,NULL,'2026-09-29 07:26:44'),
 (5,'Member','editor@myclub.foo','Editor','Manager',NULL,NULL,NULL,'2026-09-29 07:26:44'),
 (6,'Member','homedesigner@myclub.foo','Home','Designer',NULL,NULL,NULL,'2026-09-29 07:26:44'),
 (7,'Member','eventdesigner@myclub.foo','Event','Designer',NULL,NULL,NULL,'2026-09-29 07:26:44'),
 (8,'Member','visitorinsights@myclub.foo','Visitor','Insights',NULL,NULL,NULL,'2026-09-29 07:26:45'),
 (9,'Member','menudesigner@myclub.foo','Navbar','Designer',NULL,NULL,NULL,'2026-09-29 07:26:45'),
 (10,'Member','kanbandesigner@myclub.foo','Kanban','Designer',NULL,NULL,NULL,'2026-09-29 07:26:45'),
 (11,'Member','translator@myclub.foo','Translator','Manager',NULL,NULL,NULL,'2026-09-29 07:26:46'),
 (12,'Member','communicationmanager@myclub.foo','Communication','Manager',NULL,NULL,NULL,'2026-09-29 07:26:46'),
 (13,'Member','loandesigner@myclub.foo','Loan','Designer',NULL,NULL,NULL,'2026-09-29 07:26:46'),
 (14,'Member','loanmanager@myclub.foo','Loan','Manager',NULL,NULL,NULL,'2026-09-29 07:26:46'),
 (15,'Member','exercisedesigner@myclub.foo','Exercise','Designer',NULL,NULL,NULL,'2026-09-29 07:26:47'),
 (16,'Member','backup@myclub.foo','Backup','Manager',NULL,NULL,NULL,'2026-10-09 13:33:00'),
 (17,'Member','cipher@myclub.foo','Cipher','Manager',NULL,NULL,NULL,'2026-12-22 14:54:00'),
 (18,'Member','quizmanager@myclub.foo','Quiz','Manager',NULL,NULL,NULL,'2026-12-26 10:00:00'),
 (99,'Member','foo@myclub.foo','fake','user',NULL,NULL,NULL,'2026-10-09 13:33:00');

INSERT INTO "Member" VALUES
 (2,'9ec71e403dace1e462f2d788450fcae3492e8c759a78e3e036b1cab1c6a77281',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:43',0,NULL,'2026-09-29 07:29:40',NULL,NULL,NULL,0,0,'',NULL,NULL,'{}',0),
 (3,'a52bfdaec7d0f794c82cedb8e4761532853c62aed72346f0dc7465eb31bfae69',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:43',0,NULL,'2026-09-29 07:29:40',NULL,NULL,NULL,0,0,'',NULL,NULL,'{}',0),
 (4,'28f5bbf0cf07213e91923715c8d2e6a79090274806b5662ef573afd6c38bf070',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:44',0,NULL,'2026-09-29 07:29:41',NULL,NULL,NULL,0,0,'',NULL,NULL,'{}',0),
 (5,'4bbb0d3f52d9de9702ae9bd320a10ae7b481380f752dc073d4e92a9e1f60f526',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:44',0,NULL,'2026-09-29 07:29:41',NULL,NULL,NULL,0,0,'',NULL,NULL,'{}',0),
 (6,'17ef3a46b95ea65576fa50f23bb5317c2d6970236f715728e69d53671e24f8e2',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:44',0,NULL,'2026-09-29 07:29:42',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (7,'10ea3df33a3cfd1547352762c0d8beee6e6cfd0af984c55e7d8950720fd6ccbe',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:44',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (8,'780158a1778f3eea579eeb5952c26647fe8883d75ea05cc14e4268331349beb4',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:45',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (9,'70aae30959a97e359e090b21cd9283f2bd9cd09dd4af44926850289da9557abe',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:45',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (10,'95fc140275c9e2b8deabc7c21c62264403003e9386c7d9b23c98e66fc55a24e6',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:45',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (11,'5b9be38734c6ba49946961a441d7e24f3c5303f252d4699e3022461a7af107b7',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:46',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (12,'b1330d491756f1259358d3fbd283da22a8109fc901be575a241fe3cc6c50b23e',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:46',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (13,'edb3acb0e5a20eb0c6b21a403ee427c01c4f12b7a81466d9caf57fd9aa6de97b',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:46',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (14,'9c50f9ef79a4b371317c5923c286b0695222ddfecd4695ba5e7ec0f548587154',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:46',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (15,'a3ec9066e25deb463d5b90a2a87c364dfc89665bde799720b0d50177ed67d9c4',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:47',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (16,'0400cbf4ca27bf6a40c7c304d74e550c3ac09a89fdcf6aeac24df22cb97e58d4',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:47',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (17,'1670903845e10318c678b90586634fc3e67b9edbe3b80c415b5b3b3132b2819b',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:47',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (18,'50de4bbf323e748fc5cc4eb1fedebbf72c8f500632bc188f09f36d735f7e3937',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:47',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0),
 (99,'?',NULL,NULL,'no',NULL,NULL,NULL,0,0,NULL,'2026-09-29 07:26:47',0,NULL,'2026-09-29 07:29:39',NULL,NULL,'',0,0,'',NULL,NULL,'{}',0);

INSERT INTO "MemberGroup" VALUES
 (3,2,2),
 (4,3,3),
 (5,4,4),
 (6,5,5),
 (7,6,6),
 (8,7,7),
 (9,8,8),
 (10,9,9),
 (11,10,10),
 (12,11,11),
 (13,12,12),
 (14,13,13),
 (15,14,14),
 (16,15,15),
 (17,16,16),
 (18,17,17),
 (19,18,18),
 -- Member 99: remove tests (100, 101 = route tests, 102 = simulation)
 (100,99,15),
 (101,99,16),
 (102,99,14);

-- Articles 1 and 2 belong to redactor (Individual 4); no other test edits article 10 (order / survey creation).
-- Article 3 and deletable draft 11 belong to user@myclub.foo (Individual 100, created by the simulations):
-- only the creator can edit an article.
INSERT INTO "Article" VALUES
 (1,'Title 1','Content 1',4,'2026-10-01 18:41:29',4,NULL,'2026-10-01 18:41:29',1,'fr_FR'),
 (2,'Title 2','Content 2',4,'2026-10-01 18:41:29',4,NULL,'2026-10-01 18:41:29',0,'fr_FR'),
 (10,'Title 10','Content 10',4,'2026-10-01 18:41:29',4,NULL,'2026-10-01 18:41:29',1,'fr_FR'),
 (3,'Title 3','Content 3',100,'2026-10-01 18:41:29',100,NULL,'2026-10-01 18:41:29',1,'fr_FR'),
 (11,'Title 11','Content 11',100,'2026-10-01 18:41:29',NULL,NULL,'2026-10-01 18:41:29',1,'fr_FR');

INSERT INTO "Attribute" VALUES
 (1,'Attribute name','Attribute detail','#2d2a2a'),
 (2,'Attribute deletable','Attribute detail','#2d2a2a');

INSERT INTO "Design" (Id, IdPerson) VALUES (1,1);

-- Event 3 belongs to user@myclub.foo: only the creator can edit an event
INSERT INTO "Event"
  (Id, Summary, Description, Location, StartTime, Duration,
   IdEventType, CreatedBy, MaxParticipants, Audience, LastUpdate, Canceled)
VALUES
 (1,'Event summary','Event description','Event location','2026-12-31T08:30:00',3600,
  1,1,0,'ClubMembersOnly','2026-10-02 08:23:45',0),
 (2,'Event summary','Event deletable','Event location','2026-12-31T08:30:00',3600,
  1,1,0,'ClubMembersOnly','2026-10-02 08:23:45',0),
 (3,'Event summary 3','Event description 3','Event location','2026-12-31T09:30:00',3600,
  1,100,0,'ClubMembersOnly','2026-10-02 08:23:45',0);

INSERT INTO "EventAttribute" VALUES (1,1,1);
INSERT INTO "EventType" VALUES (1,'EventType1',0,NULL);
INSERT INTO "EventTypeAttribute" VALUES (1,1,1);

INSERT INTO "Need" VALUES
 (1,'🍶','water',1,1),
 (2,'🍶','deletable',0,1);

-- 2 = deletable (route tests), 3 = deletable (simulation)
INSERT INTO "NeedType" VALUES
 (1,'NeedType1'),
 (2,'NeedType deletable'),
 (3,'NeedType simulation deletable');

INSERT INTO "Settings" VALUES
 (11,'Home_LatestArticlesCount',5),
 (12,'Home_FeaturedArticleId',1);

-- 1 = reservation tests, 99 = deletable (route tests), 100 = deletable (simulation)
INSERT INTO "LoanItem" (Id, Name, Description, Type, Quantity, IsActive) VALUES
 (1,'Test item','Item for automated reservation tests','both',100,1),
 (99,'Deletable item','Item for deletion test','both',1,1),
 (100,'Simulation deletable item','Item for the deletion step','both',1,1);

-- 1 = GET/cancel tests of user@myclub.foo (set back to 'active' by the Query of a simulation step),
-- 2 = GET test (its owner must exist in the route phase),
-- 1000 + Individual.Id = one reservation per member for the cancel tests
INSERT INTO "LoanReservation" (Id, ItemId, UserId, ReservationDate, StartTime, EndTime, QuantityReserved, Status)
VALUES
 (1,1,100,'2026-12-15','10:00','12:00',1,'active'),
 (2,1,2,'2030-01-15','14:00','16:00',1,'active')
UNION ALL
SELECT 1000 + Id, 1, Id, '2030-01-16', '10:00', '12:00', 1, 'active' FROM "Individual" WHERE Id BETWEEN 1 AND 18;

-- Breaking news, all in the future so that no page displays them: only the author can change one.
-- redactor (4): 1 = edit tests, 2 = deletable (route tests)
-- user@myclub.foo (100): 3 = edit, 4 = deletable (simulation)
INSERT INTO "BreakingNews" (Id, Title, Content, CreatedBy, StartTime, Duration) VALUES
 (1,'News title 1','News content 1',4,'2030-01-01 00:00:00',86400),
 (2,'News deletable','News content 2',4,'2030-01-01 00:00:00',86400),
 (3,'News title 3','News content 3',100,'2030-01-01 00:00:00',86400),
 (4,'News simulation deletable','News content 4',100,'2030-01-01 00:00:00',86400);

-- Quizzes. quizManager (18): 1 = route tests (edit, play, API), 2 = deletable, 3 = live.
-- user@myclub.foo (100): 4 = edit and play, 5 = deletable, 6 = live (simulations)
INSERT INTO "Quiz"
  (Id, Title, CreatedBy, Mode, Duration, OnlyForMembers, IsActive, RegistrationStart, RegistrationEnd)
VALUES
 (1,'Quiz 1',18,'deferred',3600,0,1,NULL,NULL),
 (2,'Quiz deletable',18,'deferred',600,0,0,NULL,NULL),
 (3,'Quiz live',18,'live',600,0,1,'2020-01-01 00:00:00','2099-01-01 00:00:00'),
 (4,'Quiz 4',100,'deferred',3600,0,1,NULL,NULL),
 (5,'Quiz simulation deletable',100,'deferred',600,0,0,NULL,NULL),
 (6,'Quiz simulation live',100,'live',600,0,1,'2020-01-01 00:00:00','2099-01-01 00:00:00');
INSERT INTO "QuizQuestion" (Id, IdQuiz, Position, Label, Duration)
SELECT Id, Id, 0, 'Question', CASE WHEN Mode = 'live' THEN 30 ELSE 0 END FROM "Quiz";
INSERT INTO "QuizAnswer" (Id, IdQuestion, Position, Label, IsCorrect)
SELECT 2 * Id - 1, Id, 0, 'Right', 1 FROM "Quiz"
UNION ALL
SELECT 2 * Id, Id, 1, 'Wrong', 0 FROM "Quiz";

-- Order and survey of article 1 (/api/order/reply/1 and /api/survey/reply/1)
INSERT INTO "Order" (Id, Question, Options, IdArticle, ClosingDate, Visibility)
VALUES (1, 'Question commande', '["option1","option2"]', 1, '2026-12-31', 'all');

INSERT INTO "Survey" (Id, Question, Options, IdArticle, ClosingDate, Visibility)
VALUES (1, 'Question sondage', '["option1","option2"]', 1, '2026-12-31', 'all');

-- 1 belongs to exerciseDesigner (15): GET/delete/save tests
-- 2 belongs to user@myclub.foo: /exercise/edit/2 and /exercise/save/2
INSERT INTO "Exercise" (Id, Title, Detail, Content, CreatedBy, LastUpdate, IdGroup, OnlyForMembers) VALUES
 (1,'Exercise title','Exercise detail',
  '[{"prep":{"title":"Preparation","text":"","image":"","sound":"","duration":0},"exercise":{"duration":60}},{"prep":{"title":"Preparation","text":"","image":"","sound":"","duration":0},"exercise":{"duration":60}}]',
  15,'2026-10-01 18:41:29',NULL,1),
 (2,'Exercise title 2','Exercise detail 2',
  '[{"prep":{"title":"Preparation","text":"","image":"","sound":"","duration":0},"exercise":{"duration":60}},{"prep":{"title":"Preparation","text":"","image":"","sound":"","duration":0},"exercise":{"duration":60}}]',
  100,'2026-10-01 18:41:29',NULL,1);

-- Kanban owned by kanbanDesigner (10); 99 = deletable
INSERT INTO "KanbanProject" (Id, Title, Detail, IdPerson) VALUES (1,'Project 1','Detail',10),(99,'Deletable project','Detail',10);
INSERT INTO "KanbanCardType" (Id, Label, Detail, IdKanbanProject, Color) VALUES (1,'Card type 1','Detail',1,'bg-warning-subtle'),(99,'Deletable card type','Detail',1,'bg-warning-subtle');
INSERT INTO "KanbanCard" (Id, Title, Detail, IdKanbanCardType) VALUES (1,'Card 1','Detail',1),(99,'Deletable card','Detail',1);
INSERT INTO "KanbanCardStatus" (Id, IdKanbanCard, What, Remark, LastUpdate) VALUES (1,1,'Created','',CURRENT_TIMESTAMP),(99,99,'Created','',CURRENT_TIMESTAMP);

-- Carousel item on article 1 (created by redactor, Id 4)
INSERT INTO "Carousel" (Id, IdArticle, Item) VALUES (1,1,'media.file');

-- Loan records (borrower/lender are existing individuals):
-- 1 = return test, 2 = cancel test (route tests), 3 = return test, 4 = cancel test (simulation)
INSERT INTO "LoanRecord" (Id, ItemId, BorrowerId, LenderId, LoanDate, DueDate, QuantityLent, Status) VALUES
 (1,1,2,14,'2030-01-01','2030-12-31',1,'active'),
 (2,1,2,14,'2030-01-01','2030-12-31',1,'active'),
 (3,1,2,14,'2030-01-01','2030-12-31',1,'active'),
 (4,1,2,14,'2030-01-01','2030-12-31',1,'active');

-- Participants on event 1 (updateSupply needs a registered user; /event/1/register is idempotent)
INSERT INTO "Participant" (IdEvent, IdIndividual) SELECT 1, Id FROM "Individual" WHERE Id BETWEEN 1 AND 18;

-- Messages per member: 1000+Id (delete), 2000+Id (delete-image, with image), 3000+Id (update);
-- 1100/2100/3100 for user 100
INSERT INTO "Message" (Id, EventId, PersonId, Text, "From", ImagePath)
SELECT 1000 + Id, 1, Id, 'To delete', 'User', NULL FROM "Individual" WHERE Id BETWEEN 1 AND 18
UNION ALL
SELECT 2000 + Id, 1, Id, 'With image', 'User', '/data/media/2026/12/message-image-' || Id || '.png' FROM "Individual" WHERE Id BETWEEN 1 AND 18
UNION ALL
SELECT 3000 + Id, 1, Id, 'To update', 'User', NULL FROM "Individual" WHERE Id BETWEEN 1 AND 18
UNION ALL
VALUES
 (1100,1,100,'To delete','User',NULL),
 (2100,1,100,'With image','User','/data/media/2026/12/message-image-100.png'),
 (3100,1,100,'To update','User',NULL);

-- Shared file token used by GET /media/sharedFile/1 (member-only = 0)
INSERT INTO "SharedFile" (Id, Item, IdGroup, OnlyForMembers, Token) VALUES (1,'2026/01/zz',NULL,0,'1');

-- Presentation page and setPassword tokens
UPDATE "Member" SET InPresentationDirectory = 1 WHERE Id = 1;
UPDATE "Member" SET Token = lower(printf('%032x', 4096 + Id)), TokenCreatedAt = CURRENT_TIMESTAMP
 WHERE Id BETWEEN 1 AND 18 OR Id = 99;

SQL);

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw new RuntimeException('Failed to seed test data: ' . $e->getMessage(), 0, $e);
        } finally {
            $pdo->exec('PRAGMA foreign_keys = ON');
        }
    }
}

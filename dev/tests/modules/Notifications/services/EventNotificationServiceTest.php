<?php

declare(strict_types=1);

namespace tests\modules\Notifications\services;

use PDO;
use ReflectionClass;
use ReflectionMethod;
use app\enums\EventAudience;
use app\helpers\NotificationSender;
use app\helpers\PersonPreferences;
use app\models\DataHelper;
use app\models\EventParticipationDataHelper;
use app\models\LanguagesDataHelper;
use app\modules\Common\valueObjects\EventDetailRow;
use app\modules\Notifications\services\EventNotificationService;
use tests\models\DataHelperTestCase;
use tests\support\DataHelperFactory;


final class EventNotificationServiceTest extends DataHelperTestCase
{
    // -------------------------------------------------------------------------
    // Schema coverage (CI data-helper checker)
    // -------------------------------------------------------------------------

    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        // EventNotificationService::resolveRecipients()
        //   $this->dataHelper->gets('Member', ['Inactivated' => 0],
        //       'Id, Notifications, Preferences, Availabilities')
        $this->assertColumnsExist($pdo, 'Member', [
            'Id',
            'Inactivated',
            'Notifications',
            'Preferences',
            'Availabilities',
        ]);

        // EventParticipationDataHelper::isAlreadyRegistered()
        //   $this->get('Participant', ['IdIndividual' => ..., 'IdEvent' => ...], 'Id')
        $this->assertColumnsExist($pdo, 'Participant', [
            'Id',
            'IdEvent',
            'IdIndividual',
        ]);
    }

    // -------------------------------------------------------------------------
    // Unit tests (in-memory SQLite)
    // -------------------------------------------------------------------------

    private PDO $pdo;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec(<<<'SQL'
            CREATE TABLE Member (
                Id INTEGER PRIMARY KEY,
                Inactivated INTEGER NOT NULL DEFAULT 0,
                Notifications TEXT,
                Preferences TEXT,
                Availabilities TEXT
            );
            CREATE TABLE Participant (
                Id INTEGER PRIMARY KEY,
                IdEvent INTEGER NOT NULL,
                IdIndividual INTEGER NOT NULL,
                InvitedBy INTEGER,
                InvitedAt TEXT
            );
            CREATE TABLE ParticipantSupply (
                Id INTEGER PRIMARY KEY,
                IdParticipant INTEGER NOT NULL
            );
        SQL);
    }

    private function makeEvent(
        int $id = 1,
        string $summary = 'Sortie club',
        int $idEventType = 10,
        string $startTime = '2026-06-15 14:00:00',
    ): EventDetailRow {
        return new EventDetailRow(
            id: $id,
            summary: $summary,
            description: '',
            location: '',
            startTime: $startTime,
            duration: 2,
            idEventType: $idEventType,
            createdBy: 99,
            maxParticipants: 0,
            audience: EventAudience::ForClubMembersOnly,
            lastUpdate: '2026-01-01 00:00:00',
            canceled: 0,
            eventTypeName: 'Sortie',
        );
    }

    /**
     * @param array<string, mixed>|null $notifications
     */
    private function givenMember(
        int $id,
        ?array $notifications = null,
        bool $inactivated = false,
        ?string $preferences = null,
        ?string $availabilities = null,
    ): void {
        $this->pdo->prepare(
            'INSERT INTO Member (Id, Inactivated, Notifications, Preferences, Availabilities)
             VALUES (?, ?, ?, ?, ?)'
        )->execute([
            $id,
            (int) $inactivated,
            $notifications === null ? null : json_encode($notifications, JSON_THROW_ON_ERROR),
            $preferences,
            $availabilities,
        ]);
    }

    private function givenRegistration(int $individualId, int $eventId): void
    {
        $this->pdo->prepare(
            'INSERT INTO Participant (IdEvent, IdIndividual) VALUES (?, ?)'
        )->execute([$eventId, $individualId]);
    }


private function makeService(?PersonPreferences $personPreferences = null): EventNotificationService
{
    /** @var DataHelper $dataHelper */
    $dataHelper = DataHelperFactory::create(DataHelper::class, $this->pdo);
    /** @var EventParticipationDataHelper $participation */
    $participation = DataHelperFactory::create(EventParticipationDataHelper::class, $this->pdo);

    /** @var NotificationSender $sender */
    $sender = (new ReflectionClass(NotificationSender::class))->newInstanceWithoutConstructor();

    /** @var LanguagesDataHelper $languages */
    $languages = (new ReflectionClass(LanguagesDataHelper::class))->newInstanceWithoutConstructor();

    $personPreferences ??= new PersonPreferences($dataHelper);

    return new EventNotificationService(
        $dataHelper,
        $participation,
        $sender,
        $personPreferences,
        $languages, // ← 5ᵉ paramètre
    );
}

    /**
     * @return list<int>
     */
    private function resolve(
        EventNotificationService $service,
        string $primaryKey,
        ?string $ifPreferencesKey,
        ?string $ifRegisteredKey,
        EventDetailRow $event,
        int $excludePersonId = 0,
    ): array {
        $method = new ReflectionMethod(EventNotificationService::class, 'resolveRecipients');
        $method->setAccessible(true);

        /** @var list<int> $ids */
        $ids = $method->invoke(
            $service,
            $primaryKey,
            $ifPreferencesKey,
            $ifRegisteredKey,
            $event,
            $excludePersonId,
        );

        sort($ids);

        return $ids;
    }

    public function testResolveNewEventReturnsOptedInActiveMembers(): void
    {
        $this->givenMember(1, ['newEvent' => 'on']);
        $this->givenMember(2, ['newEvent' => 'on']);
        $this->givenMember(3, ['updatedArticle' => 'on']);
        $this->givenMember(4, ['newEvent' => 'on'], inactivated: true);

        $ids = $this->resolve(
            $this->makeService(),
            'newEvent',
            null,
            null,
            $this->makeEvent(),
        );

        $this->assertSame([1, 2], $ids);
    }

    public function testResolveNewEventExcludesActor(): void
    {
        $this->givenMember(1, ['newEvent' => 'on']);
        $this->givenMember(2, ['newEvent' => 'on']);

        $ids = $this->resolve(
            $this->makeService(),
            'newEvent',
            null,
            null,
            $this->makeEvent(),
            excludePersonId: 1,
        );

        $this->assertSame([2], $ids);
    }

    public function testResolveNewEventSkipsWhenNoNotificationIsOn(): void
    {
        $this->givenMember(1, [
            'noNotification' => 'on',
            'newEvent' => 'on',
        ]);

        $ids = $this->resolve(
            $this->makeService(),
            'newEvent',
            null,
            null,
            $this->makeEvent(),
        );

        $this->assertSame([], $ids);
    }

    public function testResolveNewEventRespectsIfPreferencesFilter(): void
    {
        $this->givenMember(
            1,
            ['newEvent' => 'on', 'newEventIfPreferences' => 'on'],
            preferences: null,
        );
        $this->givenMember(
            2,
            ['newEvent' => 'on', 'newEventIfPreferences' => 'on'],
            preferences: json_encode(['eventTypes' => ['99' => ['available' => 'on']]], JSON_THROW_ON_ERROR),
        );
        $this->givenMember(3, ['newEvent' => 'on']);

        $ids = $this->resolve(
            $this->makeService(),
            'newEvent',
            'newEventIfPreferences',
            null,
            $this->makeEvent(idEventType: 10),
        );

        $this->assertSame([1, 3], $ids);
    }

    public function testResolveNewEventDoesNothingWhenNobodyOptedIn(): void
    {
        $this->givenMember(1, []);
        $this->givenMember(2, null);

        $ids = $this->resolve(
            $this->makeService(),
            'newEvent',
            null,
            null,
            $this->makeEvent(),
        );

        $this->assertSame([], $ids);
    }

    public function testResolveRegistrationReturnsOptedInMembersExcludingActor(): void
    {
        $this->givenMember(1, ['eventRegistration' => 'on']);
        $this->givenMember(2, ['eventRegistration' => 'on']);
        $this->givenMember(10, ['eventRegistration' => 'on']);

        $ids = $this->resolve(
            $this->makeService(),
            'eventRegistration',
            null,
            null,
            $this->makeEvent(),
            excludePersonId: 10,
        );

        $this->assertSame([1, 2], $ids);
    }

    public function testResolveRegistrationIfRegisteredOnlyIncludesRegisteredMembers(): void
    {
        $event = $this->makeEvent(id: 5);

        $this->givenMember(1, [
            'eventRegistration' => 'on',
            'eventRegistrationIfRegistered' => 'on',
        ]);
        $this->givenMember(2, [
            'eventRegistration' => 'on',
            'eventRegistrationIfRegistered' => 'on',
        ]);
        $this->givenMember(3, ['eventRegistration' => 'on']);

        $this->givenRegistration(1, 5);

        $ids = $this->resolve(
            $this->makeService(),
            'eventRegistration',
            null,
            'eventRegistrationIfRegistered',
            $event,
            excludePersonId: 99,
        );

        $this->assertSame([1, 3], $ids);
    }

    public function testResolveUnregistrationReturnsOptedInMembers(): void
    {
        $this->givenMember(1, ['eventUnregistration' => 'on']);
        $this->givenMember(2, ['eventUnregistration' => 'on']);

        $ids = $this->resolve(
            $this->makeService(),
            'eventUnregistration',
            null,
            null,
            $this->makeEvent(),
        );

        $this->assertSame([1, 2], $ids);
    }

    public function testResolveUnregistrationIfRegisteredOnlyIncludesRegisteredMembers(): void
    {
        $event = $this->makeEvent(id: 7);

        $this->givenMember(1, [
            'eventUnregistration' => 'on',
            'eventUnregistrationIfRegistered' => 'on',
        ]);
        $this->givenMember(2, [
            'eventUnregistration' => 'on',
            'eventUnregistrationIfRegistered' => 'on',
        ]);

        $this->givenRegistration(2, 7);

        $ids = $this->resolve(
            $this->makeService(),
            'eventUnregistration',
            null,
            'eventUnregistrationIfRegistered',
            $event,
            excludePersonId: 1,
        );

        $this->assertSame([2], $ids);
    }

    public function testResolveUnregistrationDoesNothingWithoutOptIn(): void
    {
        $this->givenMember(1, ['newEvent' => 'on']);

        $ids = $this->resolve(
            $this->makeService(),
            'eventUnregistration',
            null,
            null,
            $this->makeEvent(),
        );

        $this->assertSame([], $ids);
    }
}

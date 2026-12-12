<?php

declare(strict_types=1);

namespace tests\models;

class VolunteerHoursDataHelperTest extends DataHelperTestCase
{
    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        // getHoursByEventManager() — name of the volunteer
        $this->assertColumnsExist($pdo, 'Individual', [
            'Id',
            'LastName',
            'FirstName',
        ]);

        // getHoursByEventManager() — inactive members are excluded
        $this->assertColumnsExist($pdo, 'Member', [
            'Id',
            'Inactivated',
        ]);

        // getHoursByEventManager() — hours come from the events created by the member
        $this->assertColumnsExist($pdo, 'Event', [
            'Id',
            'StartTime',
            'Duration',
            'CreatedBy',
            'Canceled',
        ]);

        // getHoursByEventManager() — the creator must be one of the participants
        $this->assertColumnsExist($pdo, 'Participant', [
            'IdEvent',
            'IdIndividual',
        ]);

        // getHoursByEventManager() — event managers are found through their groups
        $this->assertColumnsExist($pdo, 'MemberGroup', [
            'IdMember',
            'IdGroup',
        ]);

        $this->assertColumnsExist($pdo, 'GroupAuthorization', [
            'IdGroup',
            'IdAuthorization',
        ]);

        $this->assertColumnsExist($pdo, 'Authorization', [
            'Id',
            'Name',
        ]);
    }
}

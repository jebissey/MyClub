<?php

declare(strict_types=1);

namespace tests\models;

class PrivateConversationDataHelperTest extends DataHelperTestCase
{
    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        // findOrCreate(), getOtherParticipantId()
        $this->assertColumnsExist($pdo, 'PrivateConversation', [
            'Id',
            'PersonIdA',
            'PersonIdB',
        ]);

        // canPost()
        $this->assertColumnsExist($pdo, 'Member', [
            'Id',
            'Inactivated',
            'AcceptPrivateMessages',
        ]);
    }
}

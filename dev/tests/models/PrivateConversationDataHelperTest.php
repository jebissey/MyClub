<?php

declare(strict_types=1);

namespace tests\models;

class PrivateConversationDataHelperTest extends DataHelperTestCase
{
    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        // findOrCreate(), getOtherParticipantId(), getConversationsOf()
        $this->assertColumnsExist($pdo, 'PrivateConversation', [
            'Id',
            'PersonIdA',
            'PersonIdB',
            'CreatedAt',
        ]);

        // canPost()
        $this->assertColumnsExist($pdo, 'Member', [
            'Id',
            'Inactivated',
            'AcceptPrivateMessages',
        ]);

        // getConversationsOf()
        $this->assertColumnsExist($pdo, 'Message', [
            'PrivateConversationId',
            'LastUpdate',
        ]);
        $this->assertColumnsExist($pdo, 'Individual', [
            'Id',
            'FirstName',
            'LastName',
            'NickName',
        ]);
    }
}

<?php

declare(strict_types=1);

namespace tests\models;

class PrivateConversationDataHelperTest extends DataHelperTestCase
{
    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        // findOrCreate(), findExisting(), getOtherParticipantId(), getConversationsOf()
        $this->assertColumnsExist($pdo, 'PrivateConversation', [
            'Id',
            'PersonIdA',
            'PersonIdB',
            'CreatedAt',
        ]);

        // acceptsPrivateMessages(), canPost()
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

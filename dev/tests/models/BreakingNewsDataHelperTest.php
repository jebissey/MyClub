<?php

declare(strict_types=1);

namespace tests\models;

use app\models\BreakingNewsDataHelper;

class BreakingNewsDataHelperTest extends DataHelperTestCase
{
    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        $this->assertColumnsExist($pdo, 'BreakingNews', [
            'Id', 'Title', 'Content', 'CreatedBy', 'StartTime', 'Duration',
            'IdGroup', 'OnlyForMembers', 'Probability', 'MaxDisplays', 'DisplaySeconds',
        ]);
        $this->assertColumnsExist($pdo, 'BreakingNewsIndividual', [
            'IdBreakingNews', 'IdIndividual', 'AttemptCount', 'DisplayCount',
        ]);
    }

    public function testQueriesAreValid(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        /** @var BreakingNewsDataHelper $helper */
        $helper = $this->makeHelper(BreakingNewsDataHelper::class, $pdo);

        $this->assertSame([], $helper->getAll());
        $this->assertSame([], $helper->getActiveFor(null, '2027-01-01 00:00:00'));
        $this->assertSame([], $helper->getActiveFor(1, '2027-01-01 00:00:00'));
        $this->assertNull($helper->find(1));
        $helper->countAttempt(1, null, true);
        $helper->countAttempt(1, null, false);
        $helper->countAttempt(1, 1, true);
        $this->assertSame([1 => 1], $helper->getDisplayCounts(1));
        $this->assertCount(2, $helper->getAudiences()[1]);
        $helper->remove(1);
        $this->assertSame([], $helper->getAudiences());
    }
}

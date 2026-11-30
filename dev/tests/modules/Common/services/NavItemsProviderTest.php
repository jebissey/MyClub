<?php

declare(strict_types=1);

namespace tests\modules\Common\services;

use tests\models\DataHelperTestCase;

class NavItemsProviderTest extends DataHelperTestCase
{
    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        // Group : gets('Group', ['Inactivated' => 0], '*') in getActiveGroupNames()
        $this->assertColumnsExist($pdo, 'Group', [
            'Id',
            'Name',
            'Inactivated',
        ]);
    }
}
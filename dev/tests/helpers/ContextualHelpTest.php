<?php

declare(strict_types=1);

namespace tests\helpers;

use PHPUnit\Framework\TestCase;
use app\helpers\ContextualHelp;

final class ContextualHelpTest extends TestCase
{
    public function testKeyIsTheHelpPathWithoutTheHelpSuffix(): void
    {
        $this->assertSame('Help_/backupAll', ContextualHelp::keyFromHelpPath('/backupAll/help'));
        $this->assertSame('Help_/loan/designer', ContextualHelp::keyFromHelpPath('/loan/designer/help'));
    }

    public function testHomePageHelpHasARootKey(): void
    {
        $this->assertSame('Help_/', ContextualHelp::keyFromHelpPath('/help'));
    }

    public function testTrailingSlashIsIgnored(): void
    {
        $this->assertSame('Help_/user/account', ContextualHelp::keyFromHelpPath('/user/account/help/'));
    }

    public function testNumericSegmentsAreDroppedLikeInTheNavbarLink(): void
    {
        $this->assertSame('Help_/event', ContextualHelp::keyFromHelpPath('/event/12/help'));
        $this->assertSame('Help_/article/comments', ContextualHelp::keyFromHelpPath('/article/7/comments/help'));
    }

    public function testNumberInsideAWordIsKept(): void
    {
        $this->assertSame('Help_/page2', ContextualHelp::keyFromHelpPath('/page2/help'));
    }

    public function testPathWithoutHelpSuffixIsKeptAsIs(): void
    {
        $this->assertSame('Help_/backupAll', ContextualHelp::keyFromHelpPath('/backupAll'));
    }
}

<?php

declare(strict_types=1);

namespace tests\helpers;

use PHPUnit\Framework\TestCase;
use app\helpers\VirtualEmail;

final class VirtualEmailTest extends TestCase
{
    public function testDetectsVirtualAddress(): void
    {
        $this->assertTrue(VirtualEmail::isVirtual('les-simpson_bart@myclub.foo'));
    }

    public function testDetectionIgnoresCaseAndSurroundingSpaces(): void
    {
        $this->assertTrue(VirtualEmail::isVirtual('  Bart@MyClub.FOO '));
    }

    public function testRealAddressIsNotVirtual(): void
    {
        $this->assertFalse(VirtualEmail::isVirtual('les-simpson@tv.com'));
    }

    public function testLookAlikeDomainIsNotVirtual(): void
    {
        $this->assertFalse(VirtualEmail::isVirtual('bart@notmyclub.foo'));
        $this->assertFalse(VirtualEmail::isVirtual('bart@myclub.foo.evil.com'));
    }

    public function testRemoveVirtualKeepsRealAddressesOnly(): void
    {
        $this->assertSame(
            ['a@tv.com', 'b@tv.com'],
            VirtualEmail::removeVirtual(['a@tv.com', 'x@myclub.foo', 'b@tv.com'])
        );
    }
}

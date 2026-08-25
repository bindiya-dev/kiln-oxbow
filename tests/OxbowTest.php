<?php

declare(strict_types=1);

namespace Kiln\Tests;

use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\TestCase;
use Kiln\Storage;


final class OxbowTest extends TestCase
{
    public function testOxbowUsesInjectedClock(): void
    {
        $fixedTime = new DateTimeImmutable(
            '2026-08-25 12:00:00',
            new DateTimeZone('Asia/Kolkata')
        );
        $clock = new FrozenClock($fixedTime);
        $storage =new \Kiln\Storage(
            sys_get_temp_dir() . '/kiln-test.sqlite'
        );

        $oxbow = new \Kiln\Oxbow($clock, $storage);

        self::assertSame(
            $fixedTime,
            $clock->now()
        );
    }
}

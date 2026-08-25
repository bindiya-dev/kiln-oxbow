<?php

declare(strict_types=1);

namespace Kiln\Tests;

use Kiln\Clock;

final class FrozenClock implements Clock
{
    public function __construct(
        private readonly \DateTimeImmutable $time
    ) {
    }

    public function now(): \DateTimeImmutable
    {
        return $this->time;
    }
}
<?php

declare(strict_types=1);

namespace Kiln;

interface Clock
{
    public function now(): \DateTimeImmutable;

}
<?php

declare(strict_types=1);

namespace Kiln;

final class Oxbow
{
    // creating a constructor that takes a Clock and Storage as dependencies
    public function __construct(
        private readonly Clock $clock,
        private readonly Storage $storage
    ) {
    }
}
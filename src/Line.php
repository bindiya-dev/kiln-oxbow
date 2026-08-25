<?php

declare(strict_types=1);

namespace Kiln;

final readonly class Line
{
    public function __construct(
        public string $sku,
        public int $qty,
    ) {
    }
}
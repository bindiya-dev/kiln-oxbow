<?php

declare(strict_types=1);

namespace Kiln\Oxbow;

final class Engine
{
    public function __construct(
        private readonly Clock $clock,
        private readonly IdIssuer $idIssuer,
        private readonly Storage $storage,
    ) {
    }

    public function createOrder(array $lines): Order
    {
        $id = $this->idIssuer->issue();
        $createdAt = $this->clock->now();

        return new Order($id, $createdAt, $lines);
    }
}
<?php

declare(strict_types=1);

namespace Kiln;

interface IdIssuer
{
    public function issue(): string;
}
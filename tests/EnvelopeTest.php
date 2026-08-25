<?php

declare(strict_types=1);

namespace Kiln\Tests;

use Kiln\Envelope;
use PHPUnit\Framework\TestCase;

final class EnvelopeTest  extends TestCase
{
    public function testItEncodesAndDecodesEnvelope(): void
    {
        $payload = 'id=0|order=ORD-9|priority=EMBER|sku1=8|qty1=1|sku2=MUG|qty2=2';

        $envelope = Envelope::encode(
            'OXBOW_OPENED',
            1756103400,
            $payload
        );

        $decoded = Envelope::decode($envelope);

        self::assertSame('OXBOW_OPENED', $decoded['type']);
        self::assertSame(1756103400, $decoded['timestamp']);
        self::assertSame($payload, $decoded['payload']);
    }

    public function testItRejectsInvalidHeader(): void
    {
        $this->expectException(\RuntimeException::class);

        Envelope::decode(
            "WRONG\nOXBOW_OPENED\n1756103400\n5\nhello\n"
        );
    }

    public function testItRejectsInvalidLength(): void
    {
        $this->expectException(\RuntimeException::class);

        Envelope::decode(
            "KILN1\nOXBOW_OPENED\n1756103400\n10\nhello\n"
        );
    }
}



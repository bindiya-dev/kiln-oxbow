<?php

namespace Kiln;

final class Envelope{

    public static function encode(string $type, int $timestamp, string $payload): string
    {
        $length = strlen($payload);
        return implode("\n", [
            'KILN1',
            $type,
            (string) $timestamp,
            (string) $length,
            $payload,
        ]) . "\n";
    }

    /** 
     * @return array{type: string, timestamp: int, payload: string} */

    public static function decode(string $document): array
    {
        if (!str_starts_with($document, "KILN1\n")) {
            throw new \RuntimeException('Invalid Kiln envelope.');
        }

        $lines = explode("\n", $document, 5);

        // Validate the number of lines
        if (count($lines) !== 5) {
            throw new \RuntimeException('Invalid Kiln envelope.');
        }

        [, $type, $timestamp, $length, $payload] = $lines;

        // Validate timestamp
        if (!ctype_digit($timestamp)) {
            throw new \RuntimeException('Invalid timestamp.');
        }

        // Validate payload length
        if (!ctype_digit($length)) {
            throw new \RuntimeException('Invalid payload length.');
        }

        $expectedLength = (int) $length;
        // start with new line
        if (str_ends_with($payload, "\n")) {
            $payload = substr($payload, 0, -1);
        }
        // String length mismatch check
        if (strlen($payload) !== $expectedLength) {
            throw new \RuntimeException('Payload length mismatch.');
        }

        return [
            'type' => $type,
            'timestamp' => (int) $timestamp,
            'payload' => $payload,
        ];
    }


}
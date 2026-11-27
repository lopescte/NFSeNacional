<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Http;

final readonly class TransportResponse
{
    /** @param array<string, list<string>> $headers */
    public function __construct(public int $statusCode, public array $headers, public string $body) {}
}


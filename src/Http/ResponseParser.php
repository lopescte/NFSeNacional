<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Http;

use JsonException;
use RuntimeException;

final class ResponseParser
{
    /** @return array<string, mixed> */
    public function json(TransportResponse $response): array
    {
        try {
            $decoded = json_decode($response->body, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('Resposta JSON inválida da NFS-e Nacional.', 0, $exception);
        }
        if (!is_array($decoded)) {
            throw new RuntimeException('A resposta JSON não contém um objeto ou lista.');
        }
        return $decoded;
    }
}


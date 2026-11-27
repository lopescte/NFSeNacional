<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Http;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Lopescte\NfseNacional\Exceptions\TransportException;
use RuntimeException;

final readonly class GuzzleTransport implements TransportInterface
{
    /** @param array<string, mixed> $requestOptions */
    public function __construct(private ClientInterface $client, private array $requestOptions = [])
    {
        if (($requestOptions['verify'] ?? true) === false) {
            throw new RuntimeException('A verificação TLS não pode ser desativada.');
        }
    }

    public function request(string $method, string $url, array $headers = [], ?string $body = null): TransportResponse
    {
        $options = $this->requestOptions;
        $options['headers'] = $headers;
        if ($body !== null) {
            $options['body'] = $body;
        }
        $options['http_errors'] = false;
        try {
            $response = $this->client->request($method, $url, $options);
        } catch (GuzzleException $exception) {
            throw new TransportException('Falha de transporte ao acessar a NFS-e Nacional.', in_array(strtoupper($method), ['POST', 'PUT', 'PATCH'], true), $exception);
        }
        return new TransportResponse($response->getStatusCode(), $response->getHeaders(), (string) $response->getBody());
    }
}


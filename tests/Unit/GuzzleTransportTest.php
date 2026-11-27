<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Tests\Unit;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Lopescte\NfseNacional\Http\GuzzleTransport;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class GuzzleTransportTest extends TestCase
{
    public function testReturnsResponseWithoutThrowingOnHttpError(): void
    {
        $mock = new MockHandler([new Response(422, ['Content-Type' => 'application/json'], '{"erro":"fixture"}')]);
        $transport = new GuzzleTransport(new Client(['handler' => HandlerStack::create($mock)]));
        $response = $transport->request('POST', 'https://example.invalid/nfse', ['Content-Type' => 'application/json'], '{}');
        self::assertSame(422, $response->statusCode);
        self::assertSame('{"erro":"fixture"}', $response->body);
    }

    public function testRefusesDisabledTlsVerification(): void
    {
        $this->expectException(RuntimeException::class);
        new GuzzleTransport(new Client(), ['verify' => false]);
    }
}


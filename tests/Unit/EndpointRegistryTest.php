<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Tests\Unit;

use InvalidArgumentException;
use Lopescte\NfseNacional\Config\EndpointRegistry;
use Lopescte\NfseNacional\Config\Environment;
use PHPUnit\Framework\TestCase;

final class EndpointRegistryTest extends TestCase
{
    public function testOfficialRestrictedProductionEndpoint(): void
    {
        $registry = EndpointRegistry::officialRestrictedProduction();

        self::assertSame(Environment::RESTRICTED_PRODUCTION, $registry->environment);
        self::assertSame(
            'https://sefin.producaorestrita.nfse.gov.br/API/SefinNacional/nfse',
            $registry->get('issue'),
        );
    }
    public function testRejectsNonHttpsEndpoint(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new EndpointRegistry(Environment::PRODUCTION, 'fixture', 'https://example.invalid/source', ['issue' => 'http://example.invalid']);
    }

    public function testOfficialProductionUsesCapturedHttpsContract(): void
    {
        $registry = EndpointRegistry::officialProduction();
        self::assertSame('https://sefin.nfse.gov.br/SefinNacional/nfse', $registry->get('issue'));
    }
}


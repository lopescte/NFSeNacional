<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Tests\Unit;

use Lopescte\NfseNacional\Config\Environment;
use Lopescte\NfseNacional\Config\SchemaRegistry;
use PHPUnit\Framework\TestCase;

final class SchemaRegistryTest extends TestCase
{
    public function testResolvesDifferentEnvironmentFiles(): void
    {
        $registry = new SchemaRegistry();
        $production = $registry->schema(Environment::PRODUCTION, '1.01', 'DPS');
        $restricted = $registry->schema(Environment::RESTRICTED_PRODUCTION, '1.01', 'DPS');
        self::assertFileExists($production);
        self::assertFileExists($restricted);
        self::assertNotSame(realpath($production), realpath($restricted));
    }

    public function testProductionAcceptsNumericDpsSeries(): void
    {
        $path = (new SchemaRegistry())->schema(Environment::PRODUCTION, '1.01', 'tiposSimples');
        $schema = new \DOMDocument();
        self::assertTrue($schema->load($path));
        $element = $schema->createElementNS('http://www.w3.org/2001/XMLSchema', 'xs:element');
        $element->setAttribute('name', 'SerieTeste');
        $element->setAttribute('type', 'TSSerieDPS');
        $schema->documentElement->appendChild($element);

        $document = new \DOMDocument();
        $document->loadXML('<SerieTeste xmlns="http://www.sped.fazenda.gov.br/nfse">00001</SerieTeste>');
        self::assertTrue($document->schemaValidateSource($schema->saveXML()));
    }
}


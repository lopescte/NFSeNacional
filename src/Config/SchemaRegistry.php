<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Config;

use InvalidArgumentException;
use RuntimeException;

final readonly class SchemaRegistry
{
    public function __construct(private string $resourcesRoot = __DIR__ . '/../../resources') {}

    public function schema(Environment $environment, string $version, string $document): string
    {
        if (preg_match('/^[0-9]+\.[0-9]+$/', $version) !== 1 || preg_match('/^[A-Za-z]+$/', $document) !== 1) {
            throw new InvalidArgumentException('Versão ou documento de schema inválido.');
        }
        $directory = $environment === Environment::PRODUCTION ? 'production' : 'restricted-production';
        $fileVersion = $document === 'CNC' ? '1.00' : $version;
        $path = $this->resourcesRoot . '/schemas/' . $directory . '/' . $version . '/' . $document . '_v' . $fileVersion . '.xsd';
        if (!is_file($path) || !is_readable($path)) {
            throw new RuntimeException('Schema oficial não encontrado: ' . $path);
        }
        return $path;
    }
}


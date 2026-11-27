<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Import;

use DateTimeImmutable;
use InvalidArgumentException;
use RuntimeException;

final readonly class SourceArtifact
{
    public function __construct(
        public string $identifier,
        public string $version,
        public string $url,
        public string $sha256,
        public DateTimeImmutable $importedAt,
        public ?DateTimeImmutable $publishedAt = null,
    ) {
        if ($identifier === '' || $version === '') {
            throw new InvalidArgumentException('Identificador e versão da fonte são obrigatórios.');
        }
        if (!str_starts_with($url, 'https://') || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException('A fonte deve usar uma URL HTTPS válida.');
        }
        if (preg_match('/^[a-f0-9]{64}$/', $sha256) !== 1) {
            throw new InvalidArgumentException('SHA-256 inválido.');
        }
    }

    public static function fromFile(string $path, string $identifier, string $version, string $url, ?DateTimeImmutable $publishedAt = null): self
    {
        if (!is_file($path) || !is_readable($path)) {
            throw new RuntimeException('Arquivo de fonte inexistente ou ilegível.');
        }
        $hash = hash_file('sha256', $path);
        if ($hash === false) {
            throw new RuntimeException('Não foi possível calcular o SHA-256 da fonte.');
        }
        return new self($identifier, $version, $url, $hash, new DateTimeImmutable(), $publishedAt);
    }

    public function assertFileMatches(string $path): void
    {
        $actual = hash_file('sha256', $path);
        if ($actual === false || !hash_equals($this->sha256, $actual)) {
            throw new RuntimeException('O arquivo não corresponde ao SHA-256 registrado.');
        }
    }
}


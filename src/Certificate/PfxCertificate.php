<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Certificate;

use DateTimeImmutable;
use RuntimeException;

final readonly class PfxCertificate implements CertificateInterface
{
    private string $certificate;
    private string $privateKey;
    private DateTimeImmutable $expiration;

    private function __construct(string $certificate, string $privateKey, DateTimeImmutable $expiration)
    {
        $this->certificate = $certificate;
        $this->privateKey = $privateKey;
        $this->expiration = $expiration;
    }

    public static function fromFile(string $path, string $password): self
    {
        $contents = @file_get_contents($path);
        if ($contents === false) {
            throw new RuntimeException('Não foi possível ler o certificado PFX.');
        }
        $certificates = [];
        if (!openssl_pkcs12_read($contents, $certificates, $password)) {
            throw new RuntimeException('PFX ou senha inválidos.');
        }
        $parsed = openssl_x509_parse($certificates['cert']);
        if (!is_array($parsed) || !isset($parsed['validTo_time_t'])) {
            throw new RuntimeException('Não foi possível determinar a validade do certificado.');
        }
        $expiration = (new DateTimeImmutable())->setTimestamp((int) $parsed['validTo_time_t']);

        return new self($certificates['cert'], $certificates['pkey'], $expiration);
    }

    public function certificatePem(): string { return $this->certificate; }
    public function privateKeyPem(): string { return $this->privateKey; }
    public function expiresAt(): DateTimeImmutable { return $this->expiration; }
}


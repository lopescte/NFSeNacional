<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Certificate;

interface CertificateInterface
{
    public function certificatePem(): string;
    public function privateKeyPem(): string;
    public function expiresAt(): \DateTimeImmutable;
}


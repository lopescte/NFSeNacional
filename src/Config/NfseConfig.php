<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Config;

use InvalidArgumentException;

final readonly class NfseConfig
{
    public function __construct(
        public Environment $environment,
        public string $layoutVersion,
        public int $connectTimeoutSeconds = 10,
        public int $requestTimeoutSeconds = 30,
    ) {
        if (trim($layoutVersion) === '') {
            throw new InvalidArgumentException('A versão do leiaute é obrigatória.');
        }
        if ($connectTimeoutSeconds < 1 || $requestTimeoutSeconds < 1) {
            throw new InvalidArgumentException('Os timeouts devem ser positivos.');
        }
    }
}


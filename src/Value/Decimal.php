<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Value;

use InvalidArgumentException;

final readonly class Decimal
{
    public string $value;

    public function __construct(string $value, int $scale = 2)
    {
        if ($scale < 0 || $scale > 10) {
            throw new InvalidArgumentException('Escala decimal inválida.');
        }
        $pattern = $scale === 0 ? '/^-?\d+$/' : '/^-?\d+\.\d{' . $scale . '}$/';
        if (preg_match($pattern, $value) !== 1) {
            throw new InvalidArgumentException('Valor decimal deve usar ponto e a escala exata.');
        }
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}


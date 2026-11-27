<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\DTO;
final readonly class DpsIdentifier
{
    public string $value;
    public function __construct(string $municipalityCode, string $registrationType, string $federalRegistration, string $series, string $number)
    {
        if (!preg_match('/^\d{7}$/', $municipalityCode)) throw new \InvalidArgumentException('Município emissor inválido.');
        if (!in_array($registrationType, ['1', '2'], true)) throw new \InvalidArgumentException('Tipo de inscrição inválido.');
        if (!ctype_digit($federalRegistration) || !in_array(strlen($federalRegistration), [11, 14], true)) throw new \InvalidArgumentException('Inscrição federal inválida.');
        if (!ctype_digit($series) || strlen($series) > 5 || (int)$series > 49999) throw new \InvalidArgumentException('Série própria inválida.');
        if (!ctype_digit($number) || (int)$number < 1 || strlen($number) > 15) throw new \InvalidArgumentException('Número da DPS inválido.');
        $this->value = 'DPS'.$municipalityCode.$registrationType.str_pad($federalRegistration,14,'0',STR_PAD_LEFT).str_pad($series,5,'0',STR_PAD_LEFT).str_pad($number,15,'0',STR_PAD_LEFT);
    }
    public function __toString(): string { return $this->value; }
}

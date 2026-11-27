<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Config;

use InvalidArgumentException;

final readonly class EndpointRegistry
{
    /** @param array<string, string> $endpoints */
    public function __construct(
        public Environment $environment,
        public string $sourceVersion,
        public string $sourceUrl,
        private array $endpoints,
    ) {
        if ($endpoints === []) {
            throw new InvalidArgumentException('Ao menos um endpoint oficial deve ser informado.');
        }
        foreach ($endpoints as $name => $url) {
            if ($name === '' || filter_var($url, FILTER_VALIDATE_URL) === false || !str_starts_with($url, 'https://')) {
                throw new InvalidArgumentException('Endpoint inválido ou sem HTTPS: ' . $name);
            }
        }
    }

    public function get(string $name): string
    {
        return $this->endpoints[$name]
            ?? throw new InvalidArgumentException('Endpoint não registrado: ' . $name);
    }

    public static function officialProduction(): self
    {
        $base = 'https://sefin.nfse.gov.br/SefinNacional';
        return new self(
            Environment::PRODUCTION,
            'v1-capturado-20261111',
            $base . '/swagger/docs/v1',
            [
                'issue' => $base . '/nfse',
                'query_dps' => $base . '/dps',
                'query_nfse' => $base . '/nfse',
                'events' => $base . '/nfse',
                'municipal_parameters' => $base . '/ParametrosMunicipais',
                'danfse' => $base . '/DANFSe',
            ],
        );
    }

    public static function officialRestrictedProduction(): self
    {
        $base = 'https://sefin.producaorestrita.nfse.gov.br/API/SefinNacional';
        return new self(
            Environment::RESTRICTED_PRODUCTION,
            'portal-oficial-20260820',
            'https://www.gov.br/nfse/pt-br/biblioteca/documentacao-tecnica/apis-prod-restrita-e-producao',
            [
                'issue' => $base . '/nfse',
                'query_dps' => $base . '/dps',
                'query_nfse' => $base . '/nfse',
                'events' => $base . '/nfse',
                'municipal_parameters' => $base . '/ParametrosMunicipais',
                'danfse' => $base . '/DANFSe',
            ],
        );
    }
}


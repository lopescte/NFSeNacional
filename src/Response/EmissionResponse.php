<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Response;
final readonly class EmissionResponse
{
    public function __construct(public bool $success, public int $httpStatus, public ?string $dpsId, public ?string $accessKey, public ?string $nfseXml, public array $errors, public array $warnings, public array $raw) {}
}

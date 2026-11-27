<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Xml;

final readonly class XmlValidationResult
{
    /** @param list<string> $errors */
    public function __construct(public bool $valid, public array $errors) {}
}


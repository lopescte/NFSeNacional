<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Xml;

use DOMDocument;

final class XmlValidator
{
    public function validate(string $xml, string $schemaPath): XmlValidationResult
    {
        $previous = libxml_use_internal_errors(true);
        libxml_clear_errors();
        try {
            $document = new DOMDocument();
            $loaded = $document->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS);
            $valid = $loaded && $document->schemaValidate($schemaPath, LIBXML_NONET);
            $errors = [];
            foreach (libxml_get_errors() as $error) {
                $errors[] = trim(sprintf('linha %d, coluna %d: %s', $error->line, $error->column, $error->message));
            }
            return new XmlValidationResult($valid, $errors);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }
}


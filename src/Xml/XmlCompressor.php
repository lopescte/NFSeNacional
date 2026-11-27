<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Xml;

use RuntimeException;

final class XmlCompressor
{
    public function gzipBase64(string $xml): string
    {
        $compressed = gzencode($xml, 9, ZLIB_ENCODING_GZIP);
        if ($compressed === false) {
            throw new RuntimeException('Falha ao compactar XML.');
        }
        return base64_encode($compressed);
    }

    public function decodeGzipBase64(string $payload): string
    {
        $binary = base64_decode($payload, true);
        $xml = $binary === false ? false : gzdecode($binary);
        if ($xml === false) {
            throw new RuntimeException('Payload GZip/Base64 inválido.');
        }
        return $xml;
    }
}


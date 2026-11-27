<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Tests\Unit;

use Lopescte\NfseNacional\Xml\XmlCompressor;
use PHPUnit\Framework\TestCase;

final class XmlCompressorTest extends TestCase
{
    public function testRoundTrip(): void
    {
        $xml = '<?xml version="1.0"?><DPS Id="DPS000000000000000000000000000000000000000000"/>';
        $compressor = new XmlCompressor();
        self::assertSame($xml, $compressor->decodeGzipBase64($compressor->gzipBase64($xml)));
    }
}


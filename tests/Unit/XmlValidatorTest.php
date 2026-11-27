<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Tests\Unit;

use Lopescte\NfseNacional\Xml\XmlValidator;
use PHPUnit\Framework\TestCase;

final class XmlValidatorTest extends TestCase
{
    public function testValidatesSyntheticXml(): void
    {
        $xsd = tempnam(sys_get_temp_dir(), 'nfse-xsd-');
        self::assertNotFalse($xsd);
        file_put_contents($xsd, '<?xml version="1.0"?><xs:schema xmlns:xs="http://www.w3.org/2001/XMLSchema"><xs:element name="DPS" type="xs:string"/></xs:schema>');
        try {
            $validator = new XmlValidator();
            self::assertTrue($validator->validate('<DPS>synthetic</DPS>', $xsd)->valid);
            self::assertFalse($validator->validate('<NFSe/>', $xsd)->valid);
        } finally {
            unlink($xsd);
        }
    }
}


<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Tests\Unit;

use DateTimeImmutable;
use Lopescte\NfseNacional\Certificate\CertificateInterface;
use Lopescte\NfseNacional\Xml\XmlSigner;
use PHPUnit\Framework\TestCase;
use RobRichards\XMLSecLibs\XMLSecurityDSig;
use RobRichards\XMLSecLibs\XMLSecEnc;

final class XmlSignerTest extends TestCase
{
    public function testSignatureIsVerifiedIndependently(): void
    {
        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        self::assertNotFalse($key);
        $csr = openssl_csr_new(['commonName' => 'synthetic.invalid'], $key, ['digest_alg' => 'sha256']);
        self::assertNotFalse($csr);
        $x509 = openssl_csr_sign($csr, null, $key, 1, ['digest_alg' => 'sha256']);
        self::assertNotFalse($x509);
        openssl_pkey_export($key, $privateKey);
        openssl_x509_export($x509, $certificate);

        $fixture = new class($certificate, $privateKey) implements CertificateInterface {
            public function __construct(private string $certificate, private string $key) {}
            public function certificatePem(): string { return $this->certificate; }
            public function privateKeyPem(): string { return $this->key; }
            public function expiresAt(): DateTimeImmutable { return new DateTimeImmutable('+1 day'); }
        };
        $signed = (new XmlSigner())->signById('<DPS Id="DPS-SYNTHETIC"><value>1.00</value></DPS>', $fixture);

        $document = new \DOMDocument();
        self::assertTrue($document->loadXML($signed));
        $verification = new XMLSecurityDSig();
        $verification->idKeys = ['Id'];
        self::assertNotNull($verification->locateSignature($document));
        $verification->canonicalizeSignedInfo();
        self::assertTrue($verification->validateReference());
        $publicKey = $verification->locateKey();
        self::assertNotNull($publicKey);
        XMLSecEnc::staticLocateKeyInfo($publicKey, $verification->sigNode);
        self::assertSame(1, $verification->verify($publicKey));
    }
}


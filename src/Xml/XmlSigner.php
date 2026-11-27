<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Xml;

use DOMDocument;
use DOMElement;
use Lopescte\NfseNacional\Certificate\CertificateInterface;
use RobRichards\XMLSecLibs\XMLSecurityDSig;
use RobRichards\XMLSecLibs\XMLSecurityKey;
use RuntimeException;

final class XmlSigner
{
    public function signById(string $xml, CertificateInterface $certificate, string $idAttribute = 'Id'): string
    {
        $document = new DOMDocument();
        $document->preserveWhiteSpace = false;
        if (!$document->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS)) {
            throw new RuntimeException('XML inválido para assinatura.');
        }
        $target = $this->findTarget($document, $idAttribute);
        $id = $target->getAttribute($idAttribute);
        if ($id === '') {
            throw new RuntimeException('Elemento de assinatura sem identificador.');
        }

        // A SEFIN Nacional rejeita XMLDSig declarado com prefixo (E1228).
        // O namespace padrão mantém a assinatura XMLDSig válida sem `ds:`.
        $signature = new XMLSecurityDSig('');
        $signature->setCanonicalMethod(XMLSecurityDSig::EXC_C14N);
        $signature->addReference(
            $target,
            XMLSecurityDSig::SHA256,
            ['http://www.w3.org/2000/09/xmldsig#enveloped-signature', XMLSecurityDSig::EXC_C14N],
            ['uri' => '#' . $id, 'id_name' => $idAttribute, 'overwrite' => false]
        );
        $key = new XMLSecurityKey(XMLSecurityKey::RSA_SHA256, ['type' => 'private']);
        $key->loadKey($certificate->privateKeyPem(), false);
        $signature->sign($key);
        $signature->add509Cert($certificate->certificatePem(), true, false, ['issuerSerial' => true]);
        $signatureParent = $target->parentNode instanceof DOMElement ? $target->parentNode : $target;
        $signature->appendSignature($signatureParent);

        $signed = $document->saveXML();
        if ($signed === false) {
            throw new RuntimeException('Falha ao serializar XML assinado.');
        }
        return $signed;
    }

    private function findTarget(DOMDocument $document, string $idAttribute): DOMElement
    {
        foreach ($document->getElementsByTagName('*') as $element) {
            if ($element instanceof DOMElement && $element->hasAttribute($idAttribute)) {
                return $element;
            }
        }
        throw new RuntimeException('Nenhum elemento com atributo ' . $idAttribute . ' foi encontrado.');
    }
}


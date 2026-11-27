<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Tests\Unit;
use Lopescte\NfseNacional\Config\EndpointRegistry;use Lopescte\NfseNacional\Config\Environment;use Lopescte\NfseNacional\Exceptions\IndeterminateEmissionException;use Lopescte\NfseNacional\Exceptions\TransportException;use Lopescte\NfseNacional\Http\TransportInterface;use Lopescte\NfseNacional\Http\TransportResponse;use Lopescte\NfseNacional\Services\EmissionService;use Lopescte\NfseNacional\Xml\XmlCompressor;use PHPUnit\Framework\TestCase;
final class EmissionServiceTest extends TestCase
{
 private function endpoints():EndpointRegistry{return new EndpointRegistry(Environment::PRODUCTION,'fixture','https://example.invalid/source',['issue'=>'https://example.invalid/nfse']);}
 public function testParsesSuccess():void{$xml='<NFSe Id="NFS-SYNTHETIC"/>';$payload=json_encode(['idDps'=>'DPS'.str_repeat('1',42),'chaveAcesso'=>str_repeat('2',50),'nfseXmlGZipB64'=>(new XmlCompressor())->gzipBase64($xml)],JSON_THROW_ON_ERROR);$t=new class($payload)implements TransportInterface{public function __construct(private string $p){}public function request(string $method,string $url,array $headers=[],?string $body=null):TransportResponse{return new TransportResponse(201,[],$this->p);}};$r=(new EmissionService($t,$this->endpoints()))->issue('<DPS/>');self::assertTrue($r->success);self::assertSame($xml,$r->nfseXml);}
 public function testTimeoutIsIndeterminate():void{$t=new class implements TransportInterface{public function request(string $method,string $url,array $headers=[],?string $body=null):TransportResponse{throw new TransportException('timeout',true);}};$this->expectException(IndeterminateEmissionException::class);(new EmissionService($t,$this->endpoints()))->issue('<DPS/>');}
}

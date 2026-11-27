<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Services;
use Lopescte\NfseNacional\Config\EndpointRegistry;
use Lopescte\NfseNacional\Exceptions\IndeterminateEmissionException;
use Lopescte\NfseNacional\Exceptions\TransportException;
use Lopescte\NfseNacional\Http\ResponseParser;
use Lopescte\NfseNacional\Http\TransportInterface;
use Lopescte\NfseNacional\Response\EmissionResponse;
use Lopescte\NfseNacional\Xml\XmlCompressor;
final readonly class EmissionService
{
    public function __construct(private TransportInterface $transport, private EndpointRegistry $endpoints, private XmlCompressor $compressor = new XmlCompressor(), private ResponseParser $parser = new ResponseParser()) {}
    public function issue(string $signedDpsXml): EmissionResponse
    {
        $body=json_encode(['dpsXmlGZipB64'=>$this->compressor->gzipBase64($signedDpsXml)],JSON_THROW_ON_ERROR);
        try {$response=$this->transport->request('POST',$this->endpoints->get('issue'),['Accept'=>'application/json','Content-Type'=>'application/json'],$body);}
        catch(TransportException $e){if($e->resultMayBeIndeterminate)throw new IndeterminateEmissionException('Resultado indeterminado. Consulte a DPS antes de retransmitir.',0,$e);throw $e;}
        $data=$this->parser->json($response);$success=$response->statusCode>=200&&$response->statusCode<300&&isset($data['chaveAcesso']);$xml=null;
        if($success&&isset($data['nfseXmlGZipB64'])&&is_string($data['nfseXmlGZipB64']))$xml=$this->compressor->decodeGzipBase64($data['nfseXmlGZipB64']);
        return new EmissionResponse($success,$response->statusCode,is_string($data['idDps']??null)?$data['idDps']:(is_string($data['idDPS']??null)?$data['idDPS']:null),is_string($data['chaveAcesso']??null)?$data['chaveAcesso']:null,$xml,is_array($data['erros']??null)?array_values($data['erros']):[],is_array($data['alertas']??null)?array_values($data['alertas']):[],$data);
    }
}

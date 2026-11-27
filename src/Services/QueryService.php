<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Services;
use Lopescte\NfseNacional\Config\EndpointRegistry;
use Lopescte\NfseNacional\Http\ResponseParser;
use Lopescte\NfseNacional\Http\TransportInterface;
final readonly class QueryService
{
    public function __construct(private TransportInterface $transport,private EndpointRegistry $endpoints,private ResponseParser $parser=new ResponseParser()){}
    public function dps(string $id):array{if(!preg_match('/^DPS\d{42}$/',$id))throw new \InvalidArgumentException('Identificador DPS inválido.');return $this->get($this->endpoints->get('query_dps').'/'.rawurlencode($id));}
    public function nfse(string $key):array{if(!preg_match('/^\d{50}$/',$key))throw new \InvalidArgumentException('Chave NFS-e inválida.');return $this->get($this->endpoints->get('query_nfse').'/'.rawurlencode($key));}
    private function get(string $url):array{return $this->parser->json($this->transport->request('GET',$url,['Accept'=>'application/json']));}
}

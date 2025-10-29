<?php

namespace EscapeWork\Frete\Correios;

use EscapeWork\Frete\FreteException;
use Exception;
use GuzzleHttp\Client;

class ConsultaCEP extends BaseCorreios
{
    /**
     * Guzzle client
     * @var GuzzleHttp\Client
     */
    protected $client;

    /**
     * Result
     * @var EscapeWork\Frete\Correios\ConsultaCEPResult
     */
    protected $result;

    /**
     * CEP
     * @var int
     */
    protected $cep;

    /**
     * Data
     * @var array
     */
    protected $data = [
        'cep' => '',
    ];

    /**
     * Tipo de retorno do conteúdo
     *
     * Tipos disponíveis (xml)
     */
    private $retorno = 'xml';

    public function __construct(Client $client = null, ConsultaCEPResult $result = null)
    {
        if (!$this->client = $client) {
            $this->client = new Client;
        }

        if (!$this->result = $result) {
            $this->result = new ConsultaCEPResult;
        }
    }

    public function setCep($cep)
    {
        $this->data['cep'] = preg_replace("/[^0-9]/", "", $cep);
        return $this;
    }

    public function find()
    {
        try {
            // $client   = new SoapClient(Data::URL_CONSULTA_CEP);
            //$client   = new SoapClient(__DIR__.'/../../resources/AtendeCliente.wsdl');
            //$response = $client->consultaCEP($this->data);

            //$url = "https://api.brasilaberto.com/v1/zipcode/" . $this->data["cep"];

            $url = "https://viacep.com.br/ws/{$this->data["cep"]}/json";

            ob_start();
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPGET, true);
            curl_exec($ch);

            if (curl_error($ch)) {
                throw new \Exception("Connect msg:" . curl_error($ch));
            }

            curl_close($ch);
            $resposta = ob_get_contents();
            ob_end_clean();

            $resposta = json_decode($resposta);

            if (isset($resposta->erro) && $resposta->erro == true) {
                throw new \Exception("CEP não encontrado.");
            }

            $data_return = [];
            $data_return["end"] = $resposta->logradouro;
            $data_return["bairro"] = $resposta->bairro;
            $data_return["cep"] = $resposta->cep;
            $data_return["cidade"] = $resposta->localidade;
            $data_return["complemento"] = $resposta->complemento;
            $data_return["complemento2"] = "";
            $data_return["uf"] = $resposta->uf;

            $this->result->fill((array) $data_return);
            return $this->result;
        } catch (\Exception $e) {
            $exception = new FreteException($e->getMessage());
            throw $exception;
        }
    }

    public static function search($cep)
    {
        return (new ConsultaCEP)->setCep($cep)
            ->find();
    }
}

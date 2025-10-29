<?php

namespace Marketplaces\libs\Tiny;

use GuzzleHttp\Client;

class Request
{

    private $client;
    private $token;

    public function __construct($token)
    {
        $this->client = new Client(['base_uri' => 'https://api.tiny.com.br/api2/']);
        $this->token = $token;
    }

    public function execute($resource, $params = [], $method = "POST")
    {   
        $result = $this->client->request($method, $this->getFullResourceUrl($resource, $params));
        return json_decode($result->getBody()->getContents());
    }

    public function executeXml($resource, $params = [], $method = "POST")
    {
        $result = $this->client->request($method, $this->getFullResourceUrl($resource, $params));
        return $result->getBody()->getContents();
    }

    private function getFullResourceUrl($resource, $params)
    {
        $resource .= "?formato=json";
        $resource .= "&token=" . $this->token;
        if (is_array($params)) {
            foreach ($params as $param => $value) {
                $resource .= "&" . $param . "=" . $value;
            }
        } else {
            $resource .= "&pedido=" . $params; //wp
        }
        return $resource;
    }

    public function checkErrorsAPI(\stdClass $retorno, $additional_text = null)
    {

        $msg = "";

        // estrutura basica de erro
        foreach ($retorno->erros as $erro) {
            $msg .= $erro->erro . ", ";
        }

        // estrutura complexa de erro
        if (isset($retorno->registros->registro->erros[0])) {

            foreach ($retorno->registros->registro->erros as $erro) {
                $msg .= $erro->erro . ", ";
            }

        }

        $msg .= $additional_text;

        return $msg;
    }

}

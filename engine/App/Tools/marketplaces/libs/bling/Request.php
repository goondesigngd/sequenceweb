<?php

namespace Marketplaces\libs\Bling;

use GuzzleHttp\Client;

class Request
{

    private $client;
    private $apikey;

    public function __construct($apikey)
    {
        $this->client = new Client(['base_uri' => 'https://bling.com.br/Api/v2/']);
        $this->apikey = $apikey;
    }

    public function execute($resource, $method = "GET", $params = null)
    {
        if ($method == "GET") {
            $result = $this->client->request($method, $this->getFullResourceUrl($resource, $params));
            return json_decode($result->getBody()->getContents());
        } else {
            $result = $this->client->request($method, $resource, $this->getRequestBody($params));
            return json_decode($result->getBody()->getContents());
        }
    }

    private function getFullResourceUrl($resource, $params)
    {
        $resource .= "?apikey=" . $this->apikey;

        foreach ($params as $param => $value) {
            $resource .= "&" . $param . "=" . $value;
        }

        return $resource;
    }

    private function getRequestBody($params)
    {
        $options["form_params"] = $params;
        $options["form_params"]["apikey"] = $this->apikey;
        return $options;
    }

    public function checkErrorsAPI(\stdClass $retorno, $additional_text = null)
    {
        $msg = "";

        foreach ($retorno->erros as $key => $erro) {
            $msg .= $key . " -  " . $erro->msg;
        }

        $msg .= $additional_text;

        return $msg;
    }

}

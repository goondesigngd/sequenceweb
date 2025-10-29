<?php

namespace Pagamentos\libs\BancoInter;

use GuzzleHttp\Client;

class Request {

    private $client;
    private $token;
    private $cert;
    private $sslKey;

    public function __construct($token, $cert, $sslKey) {
        $this->client = new Client(['base_uri' => 'https://cdpj.partners.bancointer.com.br/']);
        $this->token = $token;
        $this->cert = $cert;
        $this->sslKey = $sslKey;
    }

    public function execute($resource, $method = "GET", $params = null) {
        $options = $this->getRequestBody($params);

        if($this->token) {
            $options["headers"]["Authorization"] = "Bearer " . $this->token;
            $options["headers"]["Content-Type"] = "application/json";
        }
        
        $result = $this->client->request($method, $resource, $options);
        return json_decode($result->getBody()->getContents());
    }

    private function getRequestBody($params) {
        $options["cert"] = $this->cert;
        $options["ssl_key"] = $this->sslKey;

        if($this->token) {
            $options["json"] = $params;
        } else {
            $options["form_params"] = $params;
        }

        return $options;
    }

}

<?php

namespace Pagamentos\libs\ParceladosUSA;

use GuzzleHttp\Client;

class Request {

    private $client;
    private $token;

    public function __construct($token, $sandbox = false) {
        if($sandbox) {
            $this->client = new Client(['base_uri' => 'https://apisandbox.parceladousa.com/v1/paymentapi/']);
        } else {
            $this->client = new Client(['base_uri' => 'https://api.parceladousa.com/v1/paymentapi/']);
        }
        
        $this->token = $token;
    }

    public function execute($resource, $method = "GET", $params = null) {
        $options = $this->getRequestBody($params);

        if($this->token) {
            $options["headers"]["Authorization"] = "Bearer " . $this->token;
        }

        $result = $this->client->request($method, $resource, $options);
        return json_decode($result->getBody()->getContents());
    }

    private function getRequestBody($params) {
        $options["form_params"] = $params;
        return $options;
    }

}

<?php

namespace Pagamentos\libs\Glin;

use GuzzleHttp\Client;

class Request {

    private $client;
    private $token;
    
    protected $staging;

    public function __construct($user, $pass, $sandbox = false) {
        $this->staging = $sandbox;
        $this->token = $pass;
        // $this->token = base64_encode($user . ':' . $pass);

        if($this->staging) {
            $this->client = new Client(['base_uri' => 'https://pay.staging.glin.com.br/merchant-api/']);
        } else {
            $this->client = new Client(['base_uri' => 'https://pay.glin.com.br/merchant-api/']);
        }
    }

    public function execute($resource, $method = "GET", $params = null) {
        $options = $this->getRequestBody($params);

        if($this->token) {
            $options["headers"]["Authorization"] = "Bearer " . $this->token;
            // $options["headers"]["Authorization"] = "Basic " . $this->token;
        }

        $options["headers"]["Content-Type"] = "application/json";

        $result = $this->client->request($method, $resource, $options);
        return json_decode($result->getBody()->getContents());
    }

    private function getRequestBody($params) {
        $options["body"] = $params;
        return $options;
    }

}

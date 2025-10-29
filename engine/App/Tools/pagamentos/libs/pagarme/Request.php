<?php

namespace Pagamentos\libs\Pagarme;

use GuzzleHttp\Client;

class Request {

    private $client;
    private $token;

    public function __construct($token, $password = "") {
        $this->client = new Client(['base_uri' => 'https://api.pagar.me/core/v5/']);
        $this->token = base64_encode($token . ':' . $password);
    }

    public function execute($resource, $method = "GET", $params = null) {
        $options = $this->getRequestBody($params);

        if($this->token) {
            $options["headers"]["Authorization"] = "Basic " . $this->token;
        }

        $options["headers"]["Content-Type"] = "application/json";

        $result = $this->client->request($method, $resource, $options);
        return json_decode($result->getBody()->getContents());
    }

    private function getRequestBody($params) {
        $options["headers"] = [
            "Accept" => "application/json",
            "Content-Type" => "application/json"
        ];

        $options["body"] = $params;

        return $options;
    }

}

<?php

namespace Pagamentos\libs\Cambioreal;

use GuzzleHttp\Client;

class Request {

    private $client;
    private $id;
    private $secret;

    public function __construct($id, $secret, $sandbox = false) {
        $this->id = $id;
        $this->secret = $secret;

        if($sandbox) {
            $this->client = new Client(['base_uri' => 'https://sandbox.cambioreal.com/service/v1/checkout/']);
        } else {
            $this->client = new Client(['base_uri' => 'https://www.cambioreal.com/service/v1/checkout/']);
        }
    }

    public function execute($resource, $method = "GET", $params = null) {
        $options = $this->getRequestBody($params);

        $options["headers"]["X-APP-ID"] = $this->id;
        $options["headers"]["X-APP-SECRET"] = $this->secret;
        
        $result = $this->client->request($method, $resource, $options);
        return json_decode($result->getBody()->getContents());
    }

    private function getRequestBody($params) {
        $options["headers"] = [
            "Accept" => "application/json",
            "Content-Type" => "application/json"
        ];

        $options["body"] = $params;

        // dd($options);
        return $options;
    }

}

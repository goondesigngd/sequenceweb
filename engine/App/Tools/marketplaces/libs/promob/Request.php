<?php

namespace Marketplaces\libs\Promob;

use GuzzleHttp\Client;

class Request {

    private $client;
    private $token;
    private $apiKey;

    public function __construct($token = "", $apiKey = "") {
        //$this->client = new Client(['base_uri' => 'https://sandbox-api-hub.promob.com/api/']);
        $this->client = new Client(['base_uri' => 'https://api-hub.promob.com/api/']);
        $this->token = $token;
        $this->apiKey = $apiKey;
    }

    public function execute($resource, $method = "GET", $body = null) {
        $options = ['headers' => ['Content-Type' => 'application/json']];

        if($this->token) {
            $options["headers"]["Authorization"] = 'Bearer ' . $this->token;
        }

        if($this->apiKey) {
            $options["headers"]["ApiKey"] = $this->apiKey;
        }

        if(isset($body)) {
            $options["body"] = $body;
        }

        $result = $this->client->request($method, $resource, $options);

        return json_decode($result->getBody()->getContents());
    }

    public function executeMultipart($resource, $method = "GET", \GuzzleHttp\Psr7\MultipartStream $body = null) {
        $options = ['headers' => ['Content-Type' => 'multipart/form-data; boundary=' . $body->getBoundary()]];

        if($this->token) {
            $options["headers"]["Authorization"] = 'Bearer ' . $this->token;
        }

        if($this->apiKey) {
            $options["headers"]["ApiKey"] = $this->apiKey;
        }

        if(isset($body)) {
            $options["body"] = $body;
        }

        $result = $this->client->request($method, $resource, $options);

        return (string) $result->getBody();
    }

}

<?php

namespace Pagamentos\libs\Ipag;

use GuzzleHttp\Client;

class Request
{

    private $client;
    private $token;

    // $prod = true se for ambiente de produção.
    public function __construct($username, $password = "", $sandbox = true)
    {

        if ($sandbox) {
            $this->client = new Client(['base_uri' => 'https://sandbox.ipag.com.br/']);
        } else {
            $this->client = new Client(['base_uri' => 'https://api.ipag.com.br/']);
        }

        $this->token = base64_encode($username . ':' . $password);
    }

    public function execute($resource, $method = "GET", $params = null)
    {
        $options = $this->getRequestBody($params);

        if ($this->token) {
            $options["headers"]["Authorization"] = "Basic " . $this->token;
        }

        $options["headers"]["Content-Type"] = "application/json";
        $options["headers"]["x-api-version"] = "2";

        $result = $this->client->request($method, $resource, $options);
        //dd($result->getBody()->getContents());
        return json_decode($result->getBody()->getContents());
    }

    private function getRequestBody($params)
    {
        $options["headers"] = [
            "Accept" => "application/json",
            "Content-Type" => "application/json",
        ];

        $options["body"] = $params;

        return $options;
    }

}

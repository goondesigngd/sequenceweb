<?php

namespace AssinadoresApi\libs\d4sign;

use AssinadoresApi\models\Autenticacao;
use GuzzleHttp\Client;

class Request
{

    private $baseUrl;
    private $client;
    private $options;

    public function __construct($env)
    {
        $this->baseUrl = "https://sandbox.d4sign.com.br/api/v1/";

        if ($env == "prod") {
            $this->baseUrl = "https://secure.d4sign.com.br/api/v1/";
        }

        $this->client = new Client(['base_uri' => $this->baseUrl]);

        $this->options = array("headers" => array("Content-Type" => "application/json"));

    }

    public function execute($resource, $method, Autenticacao $auth, $body = null)
    {

        $this->options["body"] = $body;

        $resource = $resource . "?tokenAPI={$auth->tokenAPI}&cryptKey={$auth->cryptKey}";

        $result = $this->client->request($method, $resource, $this->options);
        return json_decode($result->getBody()->getContents());
    }

}

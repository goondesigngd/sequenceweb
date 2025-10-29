<?php

namespace Marketplaces\libs\Blingv3;

use GuzzleHttp\Client;

class Request
{

    private $client;
    private $token;

    public function __construct($token = "")
    {
        $this->client = new Client(["base_uri" => "https://bling.com.br/Api/v3/"]);
        $this->token = $token;
    }

    public function getClient()
    {
        return $this->client;
    }

    public function execute($resource, $method = "GET", $params = null)
    {

        //dd($this->getRequestBody($params, $method));
        $result = $this->client->request($method, $resource, $this->getRequestBody($params, $method));
        return json_decode($result->getBody()->getContents());
    }

    public function getRequestBody($params, $method = "GET")
    {
        $options["headers"]["Authorization"] = "Bearer " . $this->token;
        $options["headers"]["Content-Type"] = "application/json";

        if ($method == "POST") {
            $options["body"] = $params;
        } else {
            $options["form_params"] = $params;
        }

        //dd($options);

        return $options;
    }

    public function getRequestBodyForToken($login, $password, $params)
    {
        $options["headers"]["Authorization"] = "Basic " . base64_encode($login . ":" . $password);
        $options["headers"]["Content-Type"] = "application/x-www-form-urlencoded";

        $options["form_params"] = $params;
        return $options;
    }

    public function checkErrorsAPI(\stdClass $retorno, $additional_text = null)
    {
        $msg = "\n";

        if (isset($retorno->error) && is_array($retorno->error->fields)) {

            $arr_erros = $retorno->error->fields;

            foreach ($arr_erros as $key => $erro) {
                $msg .= " -  " . $erro->msg . "\n";
            }

            $msg .= $additional_text;

            return $msg;
        }
    }

}

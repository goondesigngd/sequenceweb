<?php

namespace FretesApi\libs\flixlog;

use FretesApi\models\Autenticacao;

class Request
{

    private $baseUrl;

    public function __construct()
    {
        $this->baseUrl = "https://freight.flixlog.com/";
    }

    public function execute($endpoint, $method, Autenticacao $auth, $body = null)
    {
        
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->baseUrl . $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => array(
                "accept: application/json",
                "content-type: application/json",
                "Authorization: Token " . $auth->getToken(),
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if (!empty($err)) {
            throw new Exception($err);
        } else {
            return json_decode($response);
        }
    }

}

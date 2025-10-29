<?php

namespace Marketplaces\libs\merchant;

class Request
{

    private $baseUrl;

    public function __construct()
    {
        $this->baseUrl = "https://api.skyhub.com.br/";
    }

    public function execute($endpoint, $method, $auth, $body = null)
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
                "x-accountmanager-key: " . $auth["x-accountmanager-key"],
                "x-api-key: " . $auth["x-api-key"],
                "x-user-email: " . $auth["x-user-email"],
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return null;
        } else {
            return $response;
        }
    }

}

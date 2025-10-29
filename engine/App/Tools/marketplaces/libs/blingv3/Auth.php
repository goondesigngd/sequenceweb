<?php

namespace Marketplaces\libs\Blingv3;

class Auth
{

    private $request;

    public function __construct()
    {
        $this->request = new Request();
    }

    public function getToken($login, $password, $authorizationCode)
    {
        $result = $this->request->getClient()->request("POST", "oauth/token", $this->request->getRequestBodyForToken($login, $password, [
            "grant_type" => "authorization_code",
            "code" => $authorizationCode,
        ]));

        $json = json_decode($result->getBody()->getContents());
        $json->exp = (time() + $json->expires_in);

        return json_encode($json);

    }

    public function getAuthorizeURL($login, $identifier)
    {
        return "https://www.bling.com.br/Api/v3/oauth/authorize?response_type=code&client_id=" . $login . "&state=" . $identifier;
    }

    public function refreshToken($login, $password, $token)
    {

        $token_decoded = json_decode(base64_decode($token));

        if ($token_decoded->exp < time()) {

            $result = $this->request->getClient()->request("POST", "oauth/token", $this->request->getRequestBodyForToken($login, $password, [
                "grant_type" => "refresh_token",
                "refresh_token" => $token_decoded->refresh_token,
            ]));

            $json = json_decode($result->getBody()->getContents());
            $json->exp = (time() + $json->expires_in);

            return json_encode($json);

        }

        return $token_decoded;
    }

}

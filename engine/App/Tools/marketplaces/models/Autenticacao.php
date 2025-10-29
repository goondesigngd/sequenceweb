<?php

namespace Marketplaces\models;

class Autenticacao
{

    private $token;
    private $id;
    private $secret;
    private $refreshToken;

    public function __construct($token, $id = null, $secret = null, $refreshToken = null)
    {
        $this->token = $token;
        $this->id = $id;
        $this->secret = $secret;
        $this->refreshToken = $refreshToken;
    }

    public function getToken()
    {
        return $this->token;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getSecret()
    {
        return $this->secret;
    }

    public function getRefreshToken()
    {
        return $this->refreshToken;
    }

    public function setToken($token)
    {
        $this->token = $token;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setSecret($secret)
    {
        $this->secret = $secret;
    }

    public function setRefreshToken($refreshToken)
    {
        $this->refreshToken = $refreshToken;
    }

}

<?php

namespace FretesApi\models;

class Autenticacao
{

    private $token;
    private $id;
    private $secret;

    public function __construct($token, $id = null, $secret = null)
    {
        $this->token = $token;
        $this->id = $id;
        $this->secret = $secret;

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

}

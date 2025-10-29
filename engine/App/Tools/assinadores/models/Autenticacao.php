<?php

namespace AssinadoresApi\models;

class Autenticacao
{

    public $tokenAPI;
    public $cryptKey;
    public $env;

    public function __construct($tokenAPI, $cryptKey, $env = "test")
    {
        $this->tokenAPI = $tokenAPI;
        $this->cryptKey = $cryptKey;
        $this->env = $env;

    }

}

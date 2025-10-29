<?php

namespace FretesApi\libs\frenet;

use FretesApi\models\Autenticacao;

class Shipping
{

    private $request;
    private $auth;

    public function __construct(\FretesApi\models\Autenticacao $auth)
    {
        $this->request = new Request();
        $this->auth = $auth;
    }

    public function info($shipping)
    {
        return $this->request->execute("shipping/info", "GET", $this->auth, $shipping);
    }

    public function quote($shipping)
    {
        return $this->request->execute("shipping/quote", "POST", $this->auth, $shipping);
    }

}

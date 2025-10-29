<?php

namespace FretesApi\libs\flixlog;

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

    public function quote($shipping)
    {
        return $this->request->execute("quotation", "POST", $this->auth, $shipping);
    }

}

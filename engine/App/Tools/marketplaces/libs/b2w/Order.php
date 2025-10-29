<?php

namespace Marketplaces\libs\b2w;

class Order
{

    private $request;
    private $auth;

    public function __construct($auth)
    {
        $this->request = new Request();
        $this->auth = $auth;
    }

    public function listAll()
    {
        return $this->request->execute("orders", "GET", $this->auth);
    }

}

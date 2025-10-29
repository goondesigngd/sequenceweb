<?php

namespace Marketplaces\libs\b2w;

class Category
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
        return $this->request->execute("categories", "GET", $this->auth);
    }

    public function create($data)
    {
        return $this->request->execute("categories", "POST", $this->auth, $data);
    }

}

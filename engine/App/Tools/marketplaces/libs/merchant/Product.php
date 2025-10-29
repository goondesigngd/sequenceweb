<?php

namespace Marketplaces\libs\merchant;

class Product
{

    private $request;
    private $auth;

    public function __construct($auth)
    {
        $this->request = new Request();
        $this->auth = $auth;
    }

    public function create($product)
    {
        return $this->request->execute("products", "POST", $this->auth, $product);
    }

    public function update($product, $id)
    {
        return $this->request->execute("products/" . $id, "PUT", $this->auth, $product);
    }

    public function delete($id)
    {
        return $this->request->execute("products/" . $id, "DELETE", $this->auth);
    }

}

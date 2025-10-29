<?php

namespace Marketplaces\libs\Blingv3;

class Product
{

    private $request;

    public function __construct($token)
    {
        $this->request = new Request($token);
    }

    public function getOne($id)
    {
        return $this->request->execute("produtos/" . $id, "GET");
    }

    public function getAll($query)
    {
        return $this->request->execute("produtos?pagina=1&limite=1&criterio=5&tipo=T&nome=%20&codigo=" . $query, "GET");
    }

    public function save($product)
    {
        return $this->request->execute("produtos", "POST", $product);
    }

    public function checkErrorsAPI(\stdClass $retorno, $additional_text = null)
    {
        return $this->request->checkErrorsAPI($retorno, $additional_text);
    }

}

<?php

namespace Marketplaces\libs\Blingv3;

class ProductEstoque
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

    public function stock($id)
    {
        return $this->request->execute("estoques/saldos?" . http_build_query(['idsProdutos' => [$id]]), "GET");
    }

    public function save($product)
    {
        return $this->request->execute("estoques", "POST", $product);
    }

    public function checkErrorsAPI(\stdClass $retorno, $additional_text = null)
    {
        return $this->request->checkErrorsAPI($retorno, $additional_text);
    }

}

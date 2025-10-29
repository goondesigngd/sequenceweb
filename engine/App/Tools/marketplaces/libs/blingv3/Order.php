<?php

namespace Marketplaces\libs\Blingv3;

class Order
{

    private $request;

    public function __construct($token)
    {
        $this->request = new Request($token);
    }

    public function getOne($id)
    {
        return $this->request->execute("pedidos/vendas/" . $id, "GET");
    }

    public function getAll()
    {
        return $this->request->execute("pedidos/vendas", "GET");
    }

    public function save($order)
    {
        return $this->request->execute("pedidos/vendas", "POST", $order);
    }

    public function checkErrorsAPI(\stdClass $retorno, $additional_text = null)
    {
        return $this->request->checkErrorsAPI($retorno, $additional_text);
    }

}

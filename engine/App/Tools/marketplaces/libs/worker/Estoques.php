<?php

namespace Marketplaces\libs\Worker;

class Estoques
{

    private $request;

    public function __construct($url, $token, $lg, $codloja, $identificador = null)
    {
        $this->request = new Request($url, $token, $lg, $codloja, $identificador);
    }

    public function synchronize($id, $data)
    {
        return $this->request->execute("produtos/estoque/" . $id, "PUT", $data);
    }

    public function synchronizeBySku($id, $data)
    {
        return $this->request->execute("produtos/estoque/sku/" . $id, "PUT", $data);
    }

}

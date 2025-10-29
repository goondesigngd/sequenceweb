<?php

namespace Marketplaces\libs\Worker;

class PedidosCompra
{

    private $request;

    public function __construct($url, $token, $lg, $codloja, $identificador = null)
    {
        $this->request = new Request($url, $token, $lg, $codloja, $identificador);
    }

    public function create($data)
    {
        return $this->request->execute("pedidos-compra", "POST", $data);
    }

}

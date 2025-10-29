<?php

namespace Marketplaces\libs\Worker;

class ProdutosMarketplaces
{

    private $request;

    public function __construct($url, $token, $lg, $codloja, $identificador = null)
    {
        $this->request = new Request($url, $token, $lg, $codloja, $identificador);
    }

    public function send($data)
    {
        return $this->request->execute("produtos-marketplace/receber-de-workers", "PUT", $data);
    }

}

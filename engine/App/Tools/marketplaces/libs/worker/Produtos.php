<?php

namespace Marketplaces\libs\Worker;

class Produtos
{

    private $request;

    public function __construct($url, $token, $lg, $codloja, $identificador = null)
    {
        $this->request = new Request($url, $token, $lg, $codloja, $identificador);
    }

    public function create($data)
    {
        return $this->request->execute("produtos", "POST", $data);
    }

    public function update($id, $data)
    {
        return $this->request->execute("produtos/" . $id, "PUT", $data);
    }

    public function createBySKU($id, $data)
    {
        return $this->request->execute("produtos/sku/" . $id, "POST", $data);
    }

    public function updateBySKU($id, $data)
    {
        return $this->request->execute("produtos/sku/" . $id, "PUT", $data);
    }

    public function disponibilidade($seek = null, $pagina = null)
    {
        $arrParams = [];

        return $this->request->execute("produtos/disponibilidade/seek?seek=" . $seek."&page=".$pagina."&limit=30", 'GET');
    }

    public function checkErrorsAPI(\stdClass $retorno)
    {
        return $this->request->checkErrorsAPI($retorno);
    }
    public function sendOrderToTiny($data)
    { //wp - Tiny Implementação
        return $this->request->execute("pedido.incluir.php", $data, "POST");
    }

}

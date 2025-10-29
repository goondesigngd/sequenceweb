<?php

namespace Marketplaces\libs\Tiny;

class Product {

    private $request;

    public function __construct($token) {
        $this->request = new Request($token);
    }

    public function getOneByCod($cod) {
        return $this->request->execute("produtos.pesquisa.php", [
            "pesquisa" => $cod
        ]);
    }

    public function getOne($id) {
        return $this->request->execute("produto.obter.php", [
            "id" => $id
        ]);
    }

    public function checkErrorsAPI(\stdClass $retorno, $additional_text = null){
        return $this->request->checkErrorsAPI($retorno, $additional_text);
    }

}

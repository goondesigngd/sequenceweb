<?php

namespace Marketplaces\libs\Tiny;

class Stock {

    private $request;

    public function __construct($token) {
        $this->request = new Request($token);
    }

    public function getOne($id) {
        return $this->request->execute("produto.obter.estoque.php", [
            "id" => $id
        ]);
    }

    public function getAll() {
        return $this->request->execute("lista.atualizacoes.estoque", [
            "dataAlteracao" => date('d/m/Y', strtotime('-1 days'))
        ]);
    }

    public function update($data) {
        return $this->request->execute("produto.atualizar.estoque.php", [
            "estoque" => json_encode([
                "estoque" => $data
            ])
        ]);
    }

    public function checkErrorsAPI(\stdClass $retorno){
        return $this->request->checkErrorsAPI($retorno);
    }

}

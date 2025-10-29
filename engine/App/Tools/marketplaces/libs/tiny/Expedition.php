<?php

namespace Marketplaces\libs\Tiny;

class Expedition {

    private $request;

    public function __construct($token) {
        $this->request = new Request($token);
    }

    public function getOne($id) {
        return $this->request->execute("expedicao.obter.php", [
            "idObjeto" => $id,
            "tipoObjeto" => "venda"
        ]);
    }

    public function checkErrorsAPI(\stdClass $retorno){
        return $this->request->checkErrorsAPI($retorno);
    }

}

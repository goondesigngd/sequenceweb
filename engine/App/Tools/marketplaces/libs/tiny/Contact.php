<?php

namespace Marketplaces\libs\Tiny;

class Contact {

    private $request;

    public function __construct($token) {
        $this->request = new Request($token);
    }

    public function getOne($id) {
        return $this->request->execute("contato.obter.php", [
            "id" => $id
        ]);
    }

    public function checkErrorsAPI(\stdClass $retorno){
        return $this->request->checkErrorsAPI($retorno);
    }

}

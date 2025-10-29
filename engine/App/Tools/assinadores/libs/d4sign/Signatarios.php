<?php

namespace AssinadoresApi\libs\d4sign;

use AssinadoresApi\models\Autenticacao;

class Signatarios
{

    private $request;
    private $auth;

    public function __construct(Autenticacao $auth)
    {
        $this->request = new Request($auth->env);
        $this->auth = $auth;
    }

    public function createlist(\AssinadoresApi\collections\SignatariosCollection $signatariosCollection, $uuid_document)
    {

        $signatariosAdapter = new \AssinadoresApi\adapters\SignatariosAdapter();
        $json = $signatariosAdapter->toD4Sign($signatariosCollection->getLista());

        return $this->request->execute("documents/" . $uuid_document . "/createlist", "POST", $this->auth, $json);
    }

}

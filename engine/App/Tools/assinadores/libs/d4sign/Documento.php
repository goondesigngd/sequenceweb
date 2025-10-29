<?php

namespace AssinadoresApi\libs\d4sign;

use AssinadoresApi\models\Autenticacao;

class Documento
{

    private $request;
    private $auth;

    public function __construct(Autenticacao $auth)
    {
        $this->request = new Request($auth->env);
        $this->auth = $auth;
    }

    public function uploadbinary(\AssinadoresApi\models\Documento $documento, $uuid_safe)
    {
        return $this->request->execute("documents/" . $uuid_safe . "/uploadbinary", "POST", $this->auth, json_encode((array) $documento));
    }

    public function sendtosigner(\AssinadoresApi\models\Documento $documento, $uuid_document)
    {
        return $this->request->execute("documents/" . $uuid_document . "/sendtosigner", "POST", $this->auth, json_encode((array) $documento));
    }

    public function webhook(\AssinadoresApi\models\Documento $documento, $uuid_document, $url)
    {
        return $this->request->execute("documents/" . $uuid_document . "/webhooks", "POST", $this->auth, json_encode(array("url" => $url)));
    }

    public function download(\AssinadoresApi\models\Documento $documento, $uuid_document)
    {
        return $this->request->execute("documents/" . $uuid_document . "/download", "POST", $this->auth, json_encode(array("type" => "pdf", "language" => "pt")));
    }

}

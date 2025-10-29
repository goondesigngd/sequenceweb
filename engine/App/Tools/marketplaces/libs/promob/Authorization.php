<?php

namespace Marketplaces\libs\Promob;

class Authorization {

    private $request;

    public function __construct() {
        $this->request = new Request();
    }

    public function auth($id, $secret) {
        return $this->request->execute("authorization", "POST", json_encode([
            "ClientID" => $id,
            "Secret" => $secret
        ]));
    }

}

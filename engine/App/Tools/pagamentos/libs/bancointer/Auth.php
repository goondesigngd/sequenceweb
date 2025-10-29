<?php

namespace Pagamentos\libs\BancoInter;

class Auth extends Request {

    public function login($id, $secret, $cert, $key) {
        return $this->execute("oauth/v2/token", "POST", [
            "client_id" => $id, 
            "client_secret" => $secret,
            "grant_type" => "client_credentials",
            "scope" => "extrato.read boleto-cobranca.read boleto-cobranca.write"
        ]);
    }

}

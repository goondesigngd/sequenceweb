<?php

namespace Pagamentos\libs\ParceladosUSA;

class Auth extends Request{

    public function login($pubKey, $merchantCode) {
        return $this->execute("auth", "POST", ["pubKey" => $pubKey, "merchantCode" => $merchantCode]);
    }

}

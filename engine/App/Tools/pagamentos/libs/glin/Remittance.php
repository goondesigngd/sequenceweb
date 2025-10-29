<?php

namespace Pagamentos\libs\Glin;

class Remittance extends Request {

    public function create($data) {
        return $this->execute("remittances", "POST", $data);
    }

    public function paymentTerms($id) {
        return $this->execute("payment-terms/USDBRL/" . $id);
    }

}

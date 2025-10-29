<?php

namespace Pagamentos\libs\BancoInter;

class Bill extends Request {

    public function create($data) {
        return $this->execute("cobranca/v2/boletos", "POST", $data);
    }

    public function get($number) {
        return $this->execute("cobranca/v2/boletos/" . $number . "/pdf");
    }

}

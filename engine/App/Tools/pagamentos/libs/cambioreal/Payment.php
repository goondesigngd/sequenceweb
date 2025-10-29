<?php

namespace Pagamentos\libs\Cambioreal;

class Payment extends Request {

    public function create($data) {
        return $this->execute("request", "POST", $data);
    }

    public function get($id) {
        return $this->execute("get/" . $id);
    }

    public function simulator($data) {
        return $this->execute("simulator", "POST", $data);
    }

}

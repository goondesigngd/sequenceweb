<?php

namespace Pagamentos\libs\Pagarme;

class Order extends Request {

    public function create($data) {
        return $this->execute("orders", "POST", $data);
    }

    public function getAll() {
        return $this->execute("orders");
    }

    public function get($id) {
        return $this->execute("orders/" . $id);
    }

}

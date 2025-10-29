<?php

namespace Pagamentos\libs\Ipag;

class Order extends Request {

    public function create($data) {
        return $this->execute("service/payment", "POST", $data);
    }

    public function getAll() {
        return $this->execute("orders");
    }

    public function get($id) {
        return $this->execute("service/consult?id=" . $id);
    }

}

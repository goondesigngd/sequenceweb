<?php

namespace Pagamentos\libs\ParceladosUSA;

class Order extends Request{

    public function create($data) {
        return $this->execute("order", "POST", $data);
    }

    public function get($id) {
        return $this->execute("order/" . $id);
    }

}

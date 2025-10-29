<?php

namespace Marketplaces\libs\Promob;

class Product {

    private $request;

    public function __construct($token, $apiKey) {
        $this->request = new Request($token, $apiKey);
    }

    public function get($id) {
        return $this->request->execute("Products/" . $id, "GET");
    }

}

<?php

namespace AssinadoresApi\collections;

abstract class Collection {
    
    protected $lista;
    
    public function __construct() {
        $this->lista = array();
    }

    public function getLista() {
        return $this->lista;
    }

    abstract public function adicionar($item);
    
}

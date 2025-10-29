<?php

namespace AssinadoresApi\collections;

class SignatariosCollection extends Collection
{

    public function __construct()
    {
        parent::__construct();
    }

    public function adicionar($item)
    {
        array_push($this->lista, $item);
    }

}

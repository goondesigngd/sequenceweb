<?php

namespace FretesApi\collections;

class ShippingCollection extends Collection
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

<?php

namespace Marketplaces\collections;

abstract class Collection
{

    protected $lista;

    public function __construct()
    {
        $this->lista = array();
    }

    public function getLista()
    {
        return $this->lista;
    }

    public function getItemByIndex($index)
    {
        return $this->lista[$index];
    }

    abstract public function adicionar($item);

}

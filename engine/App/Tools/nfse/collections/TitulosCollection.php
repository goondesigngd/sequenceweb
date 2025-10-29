<?php

namespace Nfse\collections;

use Nfse\collections\Collection;

class TitulosCollection extends Collection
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

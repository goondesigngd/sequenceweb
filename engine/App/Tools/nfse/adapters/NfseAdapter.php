<?php

namespace Nfse\adapters;

abstract class NfseAdapter
{

    const ACTION_TRANSMITIR = 1;
    const ACTION_CONSULTAR = 2;
    const ACTION_CANCELAR = 3;

    public function from($xml, $action): \SimpleXMLElement
    {

    }

    public function to(\Nfse\models\Nfse $nfse, $action): String
    {

    }

}

<?php

namespace Pagamentos\adapters;

use Pagamentos\models\RetornoBoleto;
use Pagamentos\interfaces\AdapterBoletoReceiverInterface;

class RetornoBoletoAdapter implements AdapterBoletoReceiverInterface {

    public function fromBancoInter($data) {
        $retorno = new RetornoBoleto(true, "", $data->seuNumero);
        $retorno->setNossoNumero($data->nossoNumero);
        $retorno->setCodigoBarras($data->codigoBarras);
        $retorno->setLinhaDigitavel($data->linhaDigitavel);

        return $retorno;
    }

}

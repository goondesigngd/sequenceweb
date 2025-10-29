<?php

namespace Pagamentos\adapters;

use Pagamentos\models\PdfBoleto;
use Pagamentos\interfaces\AdapterBoletoReceiverInterface;

class PdfBoletoAdapter implements AdapterBoletoReceiverInterface {

    public function fromBancoInter($data) {
        return new PdfBoleto($data->pdf);
    }

}

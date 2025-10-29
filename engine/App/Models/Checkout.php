<?php

class Checkout extends ADAO
{

    public function listarDadosAMF(CheckoutVO $dados)
    {
        $this->goOut($dados);
    }

    public function goOut(CheckoutVO $dados)
    {

        // DISTROY COOKIESS;
        $obGeraSession = new GeraTxtSession();
        $obGeraSession->distroyCookiesUser("_seqid");

    }

}

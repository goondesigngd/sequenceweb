<?php

namespace Pagamentos\models;

class PagamentoSimplificado extends Pagamento
{

    public function __construct($id, $referencia, $valor, $callbackSucesso, $callbackErro, $cliente, $endereco, $formaPagamento, $observacoes = "")
    {
        parent::__construct($id, $referencia, $valor, $callbackSucesso, $callbackErro, $cliente, $endereco, $formaPagamento, $observacoes);
    }

}

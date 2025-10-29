<?php

class ItensOpenCartVO extends AVO
{

    public $coditenopencart;

    /**
     * Open cart Number
     * Número do carrinho de compra que nunca se repente (número gerado por sessão de usuário)
     */
    public $opencartnumber;
    public $codproduto;
    public $codcliente;
    public $quantidade;
    public $descricao;
    public $referencia;

    /**
     * 1 = Novo
     * 2 = Convertido para pedido ou já utilizado (o numero do cookie não existirá mais)
     */
    public $estagio;
    public $datainclusao;
    public $horainclusao;
    public $ip;
    public $cep;

    public $datainclusaoinicial;
    public $datainclusaofinal;

}

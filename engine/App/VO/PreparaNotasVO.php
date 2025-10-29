<?php

class PreparaNotasVO extends AVO
{

    public $codserienota;
    public $codcliente;
    public $proximanota;
    public $dataemissao;
    public $itenspedido;

    public $ambiente;

    /**
     * @var $finalidade //1 faturamento , 2 compras
     */
    public $finalidade;

    public $transmitir;

    public $gerarcontasreceber;
    public $msg;
}

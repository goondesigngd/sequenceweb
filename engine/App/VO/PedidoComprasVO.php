<?php

class PedidoComprasVO extends StatusEnviosApiVO {

    public $codpedidocompra;
    public $codfornecedor;
    public $codcadastro;
    public $codendereco;
    public $codpedidovenda;
    public $codetapapedidocompra;
    public $dataemissao;
    public $horaemissao;
    public $observacoes;
    public $valortotal;
    public $valordesconto;
    public $valorfinal;

    public $dataemissaoinicial;
    public $dataemissaofinal;

    public $referencia;
    public $codtransportadora;
    public $transactioncode;
    public $linkboleto;

    public $codgatewaypagamento;

    // TODO: remover para classe
    public $cadastro;

    public $tagspedidocompras;
}

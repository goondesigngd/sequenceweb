<?php

class EstoquesVO extends EstoqueFilterVO
{

    public $codestoque;
    public $codproduto;
    public $codfornecedor;
    public $coddeposito;

    /**
     * 1 - Lancamento através da tela de acerto de estoque
     * 2 - Lancamento através de troca de status de pedido
     */
    public $origem;

    /**
     * // 1 Entrada, 2 Saída
     */
    public $tipomovimento;

    /**
     * // 1 Fisico, 2 Virtual
     */
    public $tipoestoque;

    public $datamovimento;
    public $horamovimento;
    public $quantidade;
    public $observacao;

    // para importação por planilha
    public $sku;

}

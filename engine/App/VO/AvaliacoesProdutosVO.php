<?php

class AvaliacoesProdutosVO extends AVO
{
    public $codavaliacaoproduto;
    public $codcliente;
    public $codproduto;
    public $comentario;
    public $pontuacao;
    public $recomendacao;
    public $dataavaliacao;
    public $horaavaliacao;

    /**
     * 1 - Em Análise
     * 2 - Aprovado (permite exibição)
     */
    public $situacao;

}

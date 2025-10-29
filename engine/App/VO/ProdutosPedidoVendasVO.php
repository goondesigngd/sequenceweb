<?php

class ProdutosPedidoVendasVO extends AVO
{

    public $codprodutopedidovenda;
    public $codposicaoprodpedvend;
    public $codproduto;
    public $codpedidovenda;
    public $quantidade;
    public $valorunitario;
    public $valortotal;
    public $percdesconto;
    public $valordesconto;
    public $descricaoauxiliar;
    public $descricaocomplementar;

    /**
     * O Item é sequencial para cada pedido.
     * Deve ser analisado a pré existência do mesmo
     * antes mesmo da inclusao de um proximo registro.
     * Autor: Rodrigo werlin
     * Data: 07/08/2017
     */
    public $item;

    public $unidade;
    public $referencia;
    public $codfornecedor;
    public $codcfop;
    public $codncm;
    public $codpes;
    public $coddeposito;
    public $valorfrete;
    public $valordespesa;
    public $valorseguro;
    public $percipi;
    public $baseipi;
    public $valoripi;
    public $percicms;
    public $baseicms;
    public $valoricms;

    /**
     * VALOR COM BRUTO DOS PRODUTOS
     */
    public $valortotalfinal;

    /**
     * VALOR COM IMPOSTOS, DESCONTOS E DESPEZAS
     */
    public $valortotalcomdesconto;

    public $especificacoes;

    public $codcheckinmercadoria;

    // TODO: remover para classe
    public $sku;

    public $datainfprodproj;

}

<?php

class ProdutosMarketPlacesVO extends ProdutosMarketPlacesFilterVO
{
    public $codprodutomarketplace;

    public $codgatewaymarketplace;

    public $codproduto;
    public $codfornecedor;

    /**
     * Código de retorna da API
     */
    public $idanuncio;

    public $codcategoriamarketplace;

    /**
     * ID da categoria do marketplace
     */
    public $idcategoriamarketplace;

    /**
     * Quantidade disponível para este marketplace
     */
    public $quantidade;

    public $preco;

    public $precopromocional;

    /**
     * Mensagens de problemas nas transmissões
     */
    public $mensagem;

    /**
     * Data último envio do produto
     */
    public $dataenvio;

    /**
     * Hora último envio do produto
     */
    public $horaenvio;

    /**
     * Status
     * 1 Enabled, 2 Disabled
     */
    public $status;

    /**
     * Link do produto no marketplace
     */
    public $linkproduto;

    /**
     * Pode ser o ID do youtube
     */
    public $idvideo;

    public $descricao;

    public $observacoes;

    public $dataenvioworker;
    public $horaenvioworker;
    public $codinstanciaworker;

}

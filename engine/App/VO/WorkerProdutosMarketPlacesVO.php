<?php

class WorkerProdutosMarketPlacesVO extends AVO
{
    public $codprodutomarketplace;

    public $api;

    public $token;

    public $lg;

    /**
     * Código de retorna da API
     */
    public $idanuncio;

    public $codcategoriamarketplace;

    public $codgatewaymarketplace;

    public $codproduto;

    public $codfornecedor;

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
     * Data da última alteração do produto para sincronização
     */
    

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

    public $workerprotocol;
    
    public $sku;
    public $codretornoapi;

}

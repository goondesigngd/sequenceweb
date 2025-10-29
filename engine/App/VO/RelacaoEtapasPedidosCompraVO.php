<?php

class RelacaoEtapasPedidosCompraVO extends AVO {

    public $codrelacaoetapapedidocompra;
    public $codetapapedidocompra;
    public $codpedidocompra;
    public $datainclusao;
    public $horainclusao;



    /**
     * @var enviaemailcliped = envia email para o cliente do pedido
     */
    public $enviaemailcliped;

    /**
     * @var enviaemaillojped = envia email para o loja do pedido
     */
    public $enviaemaillojped;

    /**
     * @var enviaemailfornped = envia email para o loja do pedido
     */
    public $enviaemailfornped;


    /**
     * @var mensagemcomprador ao comprador
     */
    public $mensagem;



    /**
     * enviaanexopedido
     */
    public $enviaanexopedido;


}

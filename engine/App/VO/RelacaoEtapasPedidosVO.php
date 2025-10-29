<?php

/**
 * RELACAO ENTRE ETAPAS DO PEDIDO
 */

class RelacaoEtapasPedidosVO extends AVO
{

    /**
     * @var CHAVE PRIMÁRIA
     */

    public $codrelacaoetapapedido;

    /**
     * @var CHAVE RELACIONAL
     */

    public $codetapapedido;

    /**
     * @var CHAVE RELACIONAL
     */
    public $codpedidovenda;

    /**
     * @var enviaemailcliped = envia email para o cliente do pedido
     */
    public $enviaemailcliped;

    /**
     * @var enviaemaillojped = envia email para o loja do pedido
     */
    public $enviaemaillojped;

    /**
     * @var enviaemaillojped = envia email para o loja do pedido
     */
    public $enviaemailvendped;

    /**
     * @var Data da inclusão da relacao da etada no pedido
     */

    public $datainclusao;

    /**
     * @var Hora da inclusão da relacao da etada no pedido
     */
    public $horainclusao;

    /**
     * @var Código de postagem (objeto de rastreio)
     */
    public $codigopostagem;

    /**
     * @var Mensagem ao comprador
     */
    public $mensagemcomprador;

    /**
     * @var Mostra produtos nas notificacoes de troca de etapas
     */
    public $listarprodutos;

    /**
     * enviaanexopedido
     */
    public $enviaanexopedido;

    public $diasprazo;

    public $datalimite;

    public $horalimite;

}

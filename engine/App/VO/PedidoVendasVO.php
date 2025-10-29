<?php

class PedidoVendasVO extends AVO
{

    public $codpedidovenda;

    /**
     * Número estruturado para referência do e-commerce
     */
    public $referencia;

    public $codcliente;
    public $codendereco;
    public $codtabelapreco;
    public $origem;
    // 1 - pedido, 2 - PDV, 3 - loja virtual, 4 - Marketplace, 5 - Orçamento
    public $emissao;
    public $horaemissao;
    public $dataconfirmacao;
    public $dataaceite;
    public $dataenvio;
    public $troco;

    public $codfinanceira;
    public $codcondicaofinanceira;
    public $codportador;
    public $parcela;
    public $valorentrada;
    public $codcolaborador;
    public $fixaparcela;
    public $primeirovencimento;
    public $avista;

    /**
     * @var $valortotal = soma dos itens do pedido
     */
    public $valortotal;
    public $valorseguro;
    public $valorfrete;
    public $valordespesa;

    /**
     * @var $valordesconto
     */
    public $valordesconto;

    /**
     * @var Valor final
     * $valor final = ($valortotal + $valordespesa + $valorseguro + $valorfrete) - $valordesconto;
     */
    public $valorfinal;

    public $codtransportadora;
    public $codestadotransportadora;
    public $enderecotransportadora;
    public $codcidadetransportadora;
    public $cnpjtransportadora;
    public $ietransportadora;
    public $placatransporte;
    public $codestadotransporte;
    public $tipofrete;
    public $volumemercadoria;
    public $pesobrutomercadoria;
    public $pesoliquidomercadoria;
    public $numeromercadoria;
    public $especiemercadoria;
    public $marcamercadoria;
    public $dadosadicionais;
    public $observacoes;

    public $tipopedido;

    /**
     * Código gerado por transações de
     * API's de pagamentos para e-commerces
     */
    public $transactioncode;

    /**
     * Link do boleto gerado por API ou por outr meio de pagamento
     */
    public $linkboleto;

    /**
     * boleto
     * creditcard
     * tef
     */
    public $metodopagamento;

    /**
     *  To be used into API, to list just rows
     *  that has payment code transaction
     */
    public $withtransactioncode;

    /**
     *  codigo da etapa do pedido atualizado automaticamente
     */
    public $codetapapedido;

    /**
     *  codigo da etapa do pedido atualizado automaticamente
     */
    public $codetapaexternapedido;

    /**
     *  Forma de entrega para cada transportador
     * SEDEX, PAC, CONTAINER, MOTO BOY, ETC..
     */
    public $formaentrega;

    /**
     *  Codigo do gateway marketplace
     */
    public $codgatewaymarketplace;

    /**
     * Cupom de desconto
     */
    public $cupom;

    public $codorcamentovenda;
    public $codfornecedor;

    public $idexterno;
    public $ordemcompra;
    public $situacao;

    public $codgatewaypagamento;

    // TODO: remover para classe
    public $cadastro;

    // algum nome que deverá acompanhar o pedido
    public $titular;

    public $dataprevisaoentrega;
    
    public $tagspedidovendas;

    public $codpedidovendasuperior;
    
}

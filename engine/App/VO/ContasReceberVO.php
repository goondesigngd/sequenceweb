<?php

class ContasReceberVO extends AVO
{

    public $codcontareceber;
    public $codcontrato;
    public $codplanoconta;
    public $codcliente;
    //public $codloja;
    public $documento;
    public $parcela;
    public $emissao;
    public $vencimento;
    public $pagamento;
    public $valorconta;
    public $valorpago;
    public $valorsaldo;
    public $posicao;
    public $origem;
    public $observacoes;
    public $codbordero;
    public $borderosVO;
    public $boletosVO;
    public $coddadobancario;
    //public $dadosBancariosVO;
    public $nossonumero;
    public $codigobanco;
    // numero padrao dos banco
    public $codigodigitavel;
    public $codigobarras;
    // propriedades para filtros

    public $codfaturamento;

    /**
     * Código gerado por transações de
     * API's de pagamentos (pagseguro)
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

    // bancos
    public $codportador;

}

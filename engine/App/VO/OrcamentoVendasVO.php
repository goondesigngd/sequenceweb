<?php

class OrcamentoVendasVO extends AVO
{

    public $codorcamentovenda;
    public $codfornecedor;
    public $codcliente;
    public $codtransportadora;
    public $codendereco;
    public $datacriacao;
    public $horacriacao;
    public $observacoes;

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
    //public $valordespesa;

    /**
     * @var $valordesconto
     */
    public $valordesconto;

    /**
     * @var Valor final
     * $valor final = ($valortotal + $valordespesa + $valorseguro + $valorfrete) - $valordesconto;
     */
    public $valorfinal;

    // Campos para filtros
    public $datacriacaoinicial;
    public $datacriacaofinal;

    public $referencia;
    public $ordemcompra;

    // 1 = liberado, 2 = bloqueado
    public $situacao;
    public $codestagioorcamentovenda;

    public $tagsorcamentovendas;
}

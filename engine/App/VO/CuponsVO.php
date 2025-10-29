<?php

class CuponsVO extends AVO
{

    public $codcupom;
    public $cupom;
    public $descricao;

    /**
     * 1 = Desconto por % nos produtos do pedido.
     * 2 = Desconto de valor fixo total do pedido.
     * 3 = Desconto de valor fixo para cada item do pedido.
     */
    public $opcaodesconto;

    /**
     * Pode ser valor ou percentual (R$ / %)
     */
    public $valor;
    public $datavalidadeinicio;
    public $horavalidadeinicio;
    public $datavalidadefim;
    public $horavalidadefim;

    /**
     * Limite por cupons já utilizado nos pedidos
     */
    public $limiteporcupom;

    /**
     * Limite por pedidos que já utilizam este cupom
     */
    //public $limiteporpedido;

    /**
     * Limite por cliente que já utilizam este cupom
     */
    public $limiteporcliente;

    /**
     * Valor minimo para a ativação do desconto de cupom
     */
    public $valorminimo;

}

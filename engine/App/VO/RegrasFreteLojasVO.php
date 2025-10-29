<?php

class RegrasFreteLojasVO extends AVO
{

    public $codregrafreteloja;
    public $descricao;
    public $cepinicial;
    public $cepfinal;
    public $valor;
    public $prazo;

    // se transportadora, calcula pelo peso.
    public $peso;
    public $opcaounica;
    public $codtransportadora;

    /**
     * Ignora o prazo adicional da loja
     * para regra de frete especifico
     */
    public $ignorarprazoadicional;

    /**
     * Código do estado da tabela de estados
     */
    public $codestado;

    /**
     * Valor Minimo
     */
    public $valorminimo;

    /**
     * Oferta
     */
    public $ofertacondicionada;

    /**
     * Mensagem
     */
    public $mensagem;

    /**
     * Mensagem
     */
    public $entregasabado;

}

<?php

class EtapasPedidosCompraVO extends AVO {

    public $codetapapedidocompra;
    public $descricao;
    public $titulo;
    public $sequencia;
    public $instrucao;
    public $color;
    public $enviaemailcliped;
    public $enviaemaillojped;
    public $enviaemailfornped;
    public $permitemensagem;
    public $statusexterno;

    /**
     * enviaanexopedido
     */
    public $enviaanexopedido;

    // 1 = entrada | 2 = saída | 3 = entrada e saída | 4 = nenhum
    public $fluxoestoque;

}

<?php

/**
 * TABELA DE OPCOES DE SELECAO
 */

class OpcoesGeraisVO extends AVO {

    /**
     * CHAVE PRIMÁRIA
     */
    public $codopcaogeral;
    /**
     * GRUPO ONDE AS OPCOES ESTARAO RELACIONADAS
     */
    public $tabela;

    /**
     * CODIGO ESPECIFICO PARA A OPCAO CADASTRADA
     * QUE SERÁ USADO NOP RELACIONAMENTO COM OUTRAS TABELAS
     */
    public $chave;

    /**
     * DESCRICAO DA OPCAO
     */
    public $descricao;

    /**
     * OBSERVACAO DA OPCAO
     */
    public $observacao;

}

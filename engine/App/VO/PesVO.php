<?php
class PesVO extends AVO
{

    public $codpes;

    /**
     * @var $tipo: Se trata de 1 = entrada ou 2 = saída
     */
    public $tipo;

    /**
     * @var $finalidade: frase que descreve o prósito desta PES
     */
    public $finalidade;
    /**
     * @var $observacao: QUALQUER INFORMAÇÃO QUE QUISER INSERIR PARA APARECER NOS DADOS ADICIONAIS DA DANFE
     */
    public $observacao;

    /**
     * @var $textopadrao: TEXTO QUE VAI NO CABECALHO DA NOTA FISCAL EX: VENDA A VISTA
     */
    public $textopadrao;

    public $codcfop;
    public $calcicms;
    public $percreducicms;
    public $calcipi;
    public $percreducipi;
    public $calcissqn;
    public $atualizaestq;
    public $geratitulos;
    public $aliqissqn;

    /**
     * Define a regra da base de calculo do IPI
     */
    public $origembaseipi;

}

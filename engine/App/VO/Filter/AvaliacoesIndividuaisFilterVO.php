<?php

class AvaliacoesIndividuaisFilterVO extends AVO
{

    use FilterVO;

    public $dataaberturainicial;
    public $dataaberturafinal;

    public $dataefetivacaoinicial;
    public $dataefetivacaofinal;

    // 1 para sim
    // 2 para não
    // null para todas
    public $status;

}

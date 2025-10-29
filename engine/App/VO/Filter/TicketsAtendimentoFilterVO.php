<?php

class TicketsAtendimentoFilterVO extends TicketsAtendimentoVO 
{

    use FilterVO;

    public $emissaoInicial;
    public $emissaoFinal;

    public $dataEtapaInicial;
    public $dataEtapaFinal;


    public $previsaoInicial;
    public $previsaoFinal;
    //public $etapasignoradas;

}

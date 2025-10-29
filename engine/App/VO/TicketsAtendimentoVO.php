<?php

class TicketsAtendimentoVO extends AVO
{

    public $codticketatendimento;
    public $coddepartamentoticketatendimento;
    public $codcliente;
    public $codatendente;
    public $dataabertura;
    public $horaabertura;
    public $dataconclusao;
    public $horaconclusao;
    public $assunto;
    public $mensagem;
    public $codstatusticketatendimento;
    public $prioridade; // 1 = alta, 2 = média, 3 = baixa

    public $dataaberturainicial;
    public $horaaberturafinal;
    public $dataconclusaoinicial;
    public $horaconclusaofinal;

    public $codatendenteinicial;

    public $numero;

    public $codmotivoticketatendimento;

    public $codetapamotivoticketatendimento;

    public $datalimite;

    public $tagsticketsatendimento;
}

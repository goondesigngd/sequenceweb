<?php

class InteracoesTicketAtendimentoVO extends AVO
{

    public $codinteracaoticketsatendimento;
    public $codticketatendimento;
    public $codatendente;
    public $datainteracao;
    public $horainteracao;
    public $mensagem;
    public $codstatusticketatendimento;

    public $comunicacaointerna;

    // Apenas para definir no ticket o atendente após a interação
    public $codatendenteatribuicao;

    public $codetapamotivoticketatendimento;

    public $datalimite;

}

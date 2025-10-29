<?php
class NewslettersVO extends AVO
{

    public $codnewsletter;
    public $assunto;
    public $emailremetente;
    public $nomeremetente;
    public $linkimagem;
    public $texto;
    public $imagepath;

    // replay-to
    public $emailresposta;

    /**
     * 1 = Texto
     * 2 = HTML
     */
    public $tipo;
    public $dataenvio;
    public $datatermino;
    public $dataagenda;
    public $horaagenda;
    public $agenda;
    public $codgrupoemail;

    public $codpagina;

    public $prioridade;

    /**
     * SE A NEWS FOR ORIGINADA POR UMA PUBLICAÇÃO
     */
    public $codpublicacao;

    /**
     * SE A NEWS FOR ORIGINADA POR UMA DIRETIVA
     */
    public $coddiretivaconversao;

    /**
     * controle de manutenções das newsletters
     */
    public $tipomanuntencao;

    public $datacriacaoinicio;
    public $datacriacaofinal;

    public $dataenvioinicio;
    public $dataenviofinal;

    public $dataagendainicial;
    public $dataagendafinal;

    public $modeloenviado;

    //** array contendo o codigo do emails para inserçao na tabela de emailsnewsletters
    public $emails;

}

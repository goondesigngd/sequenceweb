<?php
class MensagensSpedNfeVO extends AVO
{

    public $codmensagenspednfe;
    public $codspednfe;
    public $numeronf;
    public $serie;

    public $datarecebido;
    public $horarecebido;
    public $xmlrecebido;
    public $chavenfe;
    public $ambiente;

    /**
     * 0 = ASSINCRONO = necessita consutla do status a partir de uma nova operacao, travz apenas o recibo
     * 1 = SINCRONO = traz o protocolo na mesma operacao de envio, sem necessidade de nova consulta
     *                     porem somente alguns servidores disponibilizam este recurso.
     */
    public $metodo;

    /**
     * Status da NFE tag cTat
     * para nfse pode esta aberto dependendo do municipio
     */
    public $status;
    public $motivo;
    public $digval;
    public $recibo;
    public $veraplic;
    public $protocolo;

    /**
     * nfe
     * nfse
     * nfce
     * etc..
     */
    public $operacaofiscal;

}

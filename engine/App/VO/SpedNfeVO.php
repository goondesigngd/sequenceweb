<?php
class SpedNfeVO extends AVO
{

    public $codspednfe;
    //public $operacao;
    public $codfaturamento;
    public $numeronf;
    public $serie;
    public $horacriacao;
    public $xmlremessa;
    public $xmlassinado;

    public $xmlautorizado;
    public $dataautorizado;
    public $horaautorizado;

    /**
     * Código de autorização
     */
    public $autorizacao;

    public $dataretorno;
    public $horaretorno;
    public $xmlretorno;
    public $chavenfe;
    public $protocolo;
    public $emaildest;
    public $cnpjcpfdest;
    public $modelo;
    public $ambiente;
    public $justificativa;

    // consultar Objeto MensagensSpedNfeVO
    public $metodo;

    public $autorizatransmissao;

    /**
     * NFE, NFSE, NFCE
     */
    public $operacaofiscal;

    // public $municipio;

    public $acessonf;

    public $datacriacaoinicial;
    public $datacriacaofinal;

    public $dataautorizadoinicial;
    public $dataautorizadofinal;

    public $dataretornoinicial;
    public $dataretornofinal;

}

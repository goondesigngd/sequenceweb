<?php 

class FormasContatosVO extends AVO
{
    public $codformacontato;
    public $codcadastro;

    /**
     * 1 = Comercial
     * 2 = Particular
     * 3 = Recado
     */
    public $tipocontato;
    public $telefone;
    public $celular;
    public $fax;
    public $email;
    public $emailnfe;
    public $site;
    public $cxpostal;
    public $nome;
}

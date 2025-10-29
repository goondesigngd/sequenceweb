<?php

class EmailsVO extends EmailsFilterVO
{

    public $codemail;
    public $codgrupoemail;
    public $descricao;
    public $email;
    public $status;
    public $descadastro;
    public $bouncecode;
    public $bouncedate;
    public $bouncemsg;
    public $bouncefrom;
    public $bounceheader;
    public $bouncesubject;
    public $prazosuspensao;

    // Enviado para VO
    //public $reciclar;

    public $codmotivounsubscribemail;
    public $motivounsubscribe;

    /**
     * Data de cadastro do e-mail
     */
    public $datacadastro;

    /**
     * Data de cadastro do e-mail
     */
    public $datainteracao;

    /**
     * Hora de cadastro do e-mail
     */
    public $horainteracao;

    /**
     * Observaçoes gerais do email
     */
    public $observacoes;

    public $ordenacao;
    public $typeorder;
    public $codnewsletter;

}

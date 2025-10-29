<?php

class NotificacoesVO extends AVO
{

    public $codnotificacao;
    public $titulo;
    public $mensagem;

    /* codigo da IMG da tabela de imagens encoded com base64*/
    public $icon;

    /* codigo da IMG da tabela de imagens encoded com base64*/
    public $image;

    /* link ao qual o usuario sera direcionado quando clicar na notificacao*/
    public $url;

    /* para onde o usuario sera direcionado clicar na notificacao*/
    public $pushclik;

    public $codpagina;

    /* 1=Externo para os navegadores dos sites, 2=Interno somente sequence, 3=Ambos*/
    public $destino;

    /* para envio de notificaçoes para um endpoint especifico*/
    public $codpushsubscription;

    public $dataagenda;
    public $horaagenda;

    public $dataenvio;
    public $horaenvio;
    /*status 1=pendente, 2=enviado*/
    public $status;

    public $prioridade;

    /**
     * propriedade que armazena no banco um hash para
     * verificar se a mesma mensagem já não fora enviada
     * anteriormente.
     */
    public $hashcontrol;

    /**
     * Channel 1 = webpush notification, 2 = Email, 3 = SMS
     * @var $channel
     */
    public $channel;

    /**
     * Mailnotificationto 1 o more mail separated by ;
     * @var $mailnotificationto
     */
    public $emailnotificationto;

    /**
     * array contendo o codigo dos telefones
     * para inserçao na tabela de emailsnewsletters
     * */

    public $telefones;

    /**
     * Envio de SMS pode demorar para que todos os status sejam trocados
     * Serão consultados apenas os telefones das newsletters que não houver
     * data de témino.
     */
    public $datatermino;

}

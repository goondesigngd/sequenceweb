<?php

class NotificacoesFilterVO extends NotificacoesVO
{

    public $dataagendainicial;
    public $dataagendafinal;

    public $dataenvioinicial;
    public $dataenviofinal;

    public $dataterminoinicial;
    public $dataterminofinal;

    /*status 1=pendente, 2=enviado*/
    public $status;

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

    // array of channels 1,2,3,4...
    public $channels;

}

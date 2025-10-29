<?php

/* Ir migrando para trait e PSR-4 com uso de name spaces
 * os proximos metodos deve ser implementados aqui dentro*/

trait NotificationsTools
{

    /**
     * Create easely webspush notification to the sequence user
     */

    private $title_default = "Nova Notificação";

    /**
     * Criar notificação somente para Web Push Notification
     */
    public function createPushNotification($msg, $title = "", $codloja = null)
    {
        $notificacoes = new Notificacoes();
        $notificacoesVO = $notificacoes->newNotification(strip_tags($msg), $this->getDefaultTitle($title), Notificacoes::DESTINO_INTERNO, $codloja);

        if ($this->getValParameter("immediatenotificationsend", "S")) {
            // Immediate Send Notification
            $notificacoes = new Notificacoes();
            $notificacoes->sendNotifications($notificacoesVO);
        }
    }

    /**
     * Criar notificação somente para E-mails
     */
    public function createMailNotification($msg, $title = "", $email = "", $codloja = null, $attachments = array())
    {

        $notificacoes = new Notificacoes();
        $notificacoesVO = $notificacoes->newNotification($msg, $this->getDefaultTitle($title), Notificacoes::DESTINO_INTERNO, $codloja, null, $email, Notificacoes::CHANNEL_EMAIL, null, $attachments);

        if ($this->getValParameter("immediatenotificationsend", "S")) {
            // Immediate Send Notification
            $notificacoes = new Notificacoes();
            $notificacoes->sendNotifications($notificacoesVO);
        }

    }

    /**
     * Criar notificação somente para SMS
     */
    public function createSMSNotification($msg, $telefone, $codloja = null)
    {
        $notificacoes = new Notificacoes();
        $notificacoesVO = $notificacoes->newNotification(strip_tags($msg), $this->getDefaultTitle($title), Notificacoes::DESTINO_INTERNO, $codloja, null, "", Notificacoes::CHANNEL_SMS, $telefone);

        if ($this->getValParameter("immediatenotificationsend", "S")) {
            // Immediate Send Notification
            $notificacoes = new Notificacoes();
            $notificacoes->sendNotifications($notificacoesVO);
        }
    }

    /**
     * Criar notificação somente para Audio do navegador
     */
    public function createSoundNotification($msg, $title, $codloja = null)
    {
        $notificacoes = new Notificacoes();
        $notificacoesVO = $notificacoes->newNotification($msg, $this->getDefaultTitle($title), Notificacoes::DESTINO_INTERNO, $codloja, null, "", Notificacoes::CHANNEL_SOUND);

        if ($this->getValParameter("immediatenotificationsend", "S")) {
            // Immediate Send Notification
            $notificacoes = new Notificacoes();
            $notificacoes->sendNotifications($notificacoesVO);
        }
    }

    /**
     * Criar notificação para Web Push Notifications e E-mails
     */
    public function createAllNotification($msg, $title = "", $email = "", $codloja = null)
    {

        $this->createPushNotification($msg, $title, $codloja);

        if (!empty($email)) {
            $this->createMailNotification($msg, $title, $email, $codloja);
        }

    }

    /**
     * Teste title is empty
     */
    private function getDefaultTitle($title)
    {

        if (is_null($title)) {
            return $this->title_default;
        }

        return $title;
    }

    public function createSequenceNotification($msg, $title = "", $url = "", $codloja = null)
    {

        $notificacoes = new Notificacoes();
        $notificacoesVO = $notificacoes->newNotification($msg, $this->getDefaultTitle($title), Notificacoes::DESTINO_INTERNO, $codloja, null, null, Notificacoes::CHANNEL_SEQUENCE, null, [], $url);

        if ($this->getValParameter("immediatenotificationsend", "S")) {
            // Immediate Send Notification
            $notificacoes = new Notificacoes();
            $notificacoes->sendNotifications($notificacoesVO);
        }

    }

}

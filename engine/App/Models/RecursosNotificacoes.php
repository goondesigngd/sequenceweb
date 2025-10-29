<?php

class RecursosNotificacoes extends ADAO
{

    // Tipo de recursos utilizados
    const TIPO_ATIVAR_SOM = 1;

    public function listarDadosAMF(RecursosNotificacoesVO $dados = null)
    {

        //********************************************
        //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
        //********************************************
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // check notificação disponível
        $notificacoesVO = new NotificacoesFilterVO();
        $notificacoesVO->dataagenda = $this->setQuotationMarkToDb($this->getCurrentDate());
        $notificacoesVO->channel = Notificacoes::CHANNEL_SOUND;

        $notificacoes = new Notificacoes();
        $result = $notificacoes->listarNotificacoesProgramadas($notificacoesVO);

        // se houver notificação, executa a confirmação de disparo
        if (getCounter($notificacoes->result) > 0) {

            // Marca com já disparada
            $notificacoesVO = new NotificacoesVO();
            $notificacoesVO->codnotificacao = $notificacoes->get("codnotificacao");
            $notificacoesVO->datatermino = $this->getCurrentDate();

            $notificacoes = new Notificacoes();
            $notificacoes->checkNotificationsSent($notificacoesVO);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $result;
    }

    public function inserirDadosAMF(RecursosNotificacoesVO $dados)
    {

        if ($dados->tipo == self::TIPO_ATIVAR_SOM) {

            //$this->createSoundNotification("nv-ped-vend.ogg", "Ativação de Notificação Sonora");
            $this->createSoundNotification("not-son-atv.ogg", "Notificação Sonora Ativada");

        }

    }

}

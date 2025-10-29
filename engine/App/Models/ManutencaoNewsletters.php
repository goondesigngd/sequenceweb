<?php

class ManutencaoNewsletters
{

    public function listarDadosAMF(NewslettersVO $dados = null)
    {

        // se for para exetuar a troca de status
        // de 4 para 1
        if ($dados->tipomanuntencao == 'true') {

            // verifica antes se existe emails com erros
            $emailsNewslettersVO = new EmailsNewslettersVO();
            $emailsNewslettersVO->codnewsletter = $dados->codnewsletter;

            $emailsNewsletters = new EmailsNewsletters();
            $emailsNewsletters->checkTotalErrors($emailsNewslettersVO);

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            if ($emailsNewsletters->result[0]->qtderro >= 1) {

                $obQuery = new QueryManager();
                $dados->datatermino = 'null';

                /***************************************
                 * REABRE A NEWSLETTERS PARA CONTINUAR O ENVIO
                 * DOS EMAILS QUE NAO SAIRAM
                 ***************************************/
                $newsletters = new Newsletters();
                $newsletters->emptyRec = false;
                $newsletters->alterarDadosAMF($dados);

                // seta todos os emails de news com 4 para 1
                $emailsNewsletters->setMailStatus($emailsNewslettersVO);

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);
        }
    }

}

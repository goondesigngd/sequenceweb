<?php

/* Ir migrando para trait e PSR-4 com uso de name spaces
 * os proximos metodos deve ser implementados aqui dentro*/

trait NewslettersTools
{

    /**
     * Criar newsletter instantênea programada para envio imediato
     */
    public function immediateNewsWithDestination(array $arr_emailVO, $codloja, $codpagina)
    {

        

        $newslettersVO = new NewslettersVO();
        $newslettersVO->codloja = $codloja;
        $newslettersVO->codpagina = $codpagina;
        $newslettersVO->dataagenda = (new Utils())->getCurrentDate();
        $newslettersVO->agenda = 't';

        $newsletters = new Newsletters();
        $newslettersVO = $newsletters->newsletterGenerate($newslettersVO, $arr_emailVO);

        // Dispachar sem necessidade de aguardar um agendamento.
        $this->dispatchImmediate($newslettersVO);

    }

    /**
     * To dispatch news immediate without to wait for scheduler
     */
    public function dispatchImmediate(NewslettersVO $newslettersVO)
    {

        $newslettersVO->mandatoryProp(array("codnewsletter"));

        // trás as news que ainda não tiver data de termino
        // e que estiver programada
        $newsletters = new Newsletters();
        $newsletters->listToServices($newslettersVO);

        if ($newsletters->getCount() == 0) {
            throw new SequenceException("Não houve newsletter para esta loja.");
        }

        // PARAMETROS DE COTA DE DIA
        $parCotaDia = $this->getValParameter("newsletterscotadia");

        if ((int) $parCotaDia > 0) {

            for ($in = 0; $in < $newsletters->getCount(); $in++) {

                //********************************************
                // CARREGA OS DADOS DA LOJA DA NEWSLETTER
                //********************************************
                $lojasVO = new LojasVO();
                $lojasVO->codloja = $newsletters->result[$in]->codloja;

                $lojas = new Lojas();
                $lojas->listarDadosSendMail($lojasVO);

                if ($lojas->getCount() > 0) {

                    $newslettersVO = new NewslettersVO();
                    $newslettersVO->codnewsletter = $newsletters->result[$in]->codnewsletter;

                    // preparando dados para SendNewsLetters
                    $emailsNewslettersVO = new EmailsNewslettersVO();
                    $emailsNewslettersVO->codnewsletter = $newslettersVO->codnewsletter;
                    $emailsNewslettersVO->dataenvio = $this->setQuotationMarkToDb($this->getCurrentDate());

                    // capitura email para envio
                    $emailsNewsletters = new EmailsNewsletters();
                    $emailsNewsletters->getTotalSentMail($emailsNewslettersVO);

                    // verificar o limite diário de envios
                    if ($emailsNewsletters->get("qtdmail") < $parCotaDia) {

                        $emailsNewsletters = new EmailsNewsletters();
                        $emailsNewsletters->getPreparedMails($emailsNewslettersVO);

                        // dispara somente se ainda houver emails pendentes com status = 1;
                        if ($emailsNewsletters->getCount() > 0) {

                            $emailsNewslettersVO->codemailnewsletter = $emailsNewsletters->get("codemailnewsletter");
                            $emailsNewslettersVO->codemail = $emailsNewsletters->get("codemail");

                            $sendNewsletters = new SendNewsletters();
                            $sendNewsletters->dispatchNews($emailsNewslettersVO);
                        }

                    } else {
                        //throw new SequenceException("---> *LIMITE* esta news atingiu a cota diária de envios <br>");
                    }

                }

            }
        }
    }

}

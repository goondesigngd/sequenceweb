<?php

class SendNewsletters extends ADAO
{

    public function inserirDadosAMF(EmailsNewslettersVO $dados)
    {
        $this->dispatchNews($dados);
    }

    /**
     * PADROES ADOTADOS PARA ENVIO DE NEWSLETTER ESTAO AQUI: https://www.ietf.org/rfc/rfc2369.txt
     *
     * Despacho de newsletter
     */
    public function dispatchNews(EmailsNewslettersVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $utils = new Utils();
        $obQuery = new QueryManager();

        // PARAMETROS DE LINK REMOTO
        $setlinkremote = $utils->getValParameter("linkemailvisto", "S");
        // CARREGA DOS DADOS DA NEWSLETTER
        //********************************************
        $emailsNewsletters = new EmailsNewsletters();
        $emailsNewsletters->listarDadosSendMail($dados);

        // CARREGA OS DADOS DA LOJA
        //********************************************
        $lojasVO = new LojasVO();
        $lojasVO->codloja = $emailsNewsletters->getItemNew("codloja");

        $lojas = new Lojas();
        $lojas->listarDadosSendMail($lojasVO);

        $mailManagerVO = new MailManagerVO();
        $mailManagerVO->setSubject($emailsNewsletters->getItemNew("assunto"));
        $mailManagerVO->setMailTo($emailsNewsletters->getItemNew("email"));
        $mailManagerVO->setNameMailTo($emailsNewsletters->getItemNew("descricao"));
        $mailManagerVO->setHost($lojas->getItemNew("host"));
        $mailManagerVO->setMechanism($lojas->getItemNew("mecanismoemail"));
        $mailManagerVO->setAuthentication($lojas->getItemNew("authentication"));
        $mailManagerVO->setUsername($lojas->getItemNew("username"));
        $mailManagerVO->setPassword($lojas->getItemNew("password"));
        $mailManagerVO->setSecure($lojas->getItemNew("secure", 0, false));
        $mailManagerVO->setPort($lojas->getItemNew("port"));
        $mailManagerVO->setMailFrom($emailsNewsletters->getItemNew("emailremetente"));
        $mailManagerVO->setFrom($emailsNewsletters->getItemNew("nomeremetente"));
        $mailManagerVO->setReplayTo($emailsNewsletters->getItemNew("emailresposta"));
        $mailManagerVO->setReplayToName($lojas->getItemNew("fantasia"));
        $mailManagerVO->setPriority($emailsNewsletters->getItemNew("prioridade"));

        $dir_home = DIRHOME;
        $dir_base = DIRBASE;

        // check secundary route
        if (!empty($lojas->getItemNew("rotanewsletters"))) {
            $dir_home = $lojas->getItemNew("rotanewsletters");
            $dir_base = "";
        }

        $visualizar = $utils->getResourceEmail($dir_home, $dir_base, "visualizamail.php", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("codemailnewsletter"));

        //Novo processo de envio
        if (!empty($emailsNewsletters->getItemNew("hash", 0, false))) {
            $visualizar = $utils->getRouteNews($dir_home, $dir_base, "newsletters/view", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("hash"));
        }

        $reativar = $utils->getResourceMailSubscribeForRoute($dir_home, $dir_base, "emails/subscribe", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("email"));
        $descadastre = $utils->getResourceMailSubscribeForRoute($dir_home, $dir_base, "emails/unsubscribe", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("email"));

        $analize_visto = $this->getResourceMailMonitorForRoute($dir_home, $dir_base, "newsletters/monitor", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("hash"));

        $check_link = $this->getResourceMailMonitorForRoute($dir_home, $dir_base, "newsletters/check-link", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("hash"));
        ///dd($visualizar, $emailsNewsletters->getItemNew("email"), $emailsNewsletters->getItemNew("hash"), $emailsNewsletters->getItemNew("codemailnewsletter"));

        /**
         * List-Unsubscribe like example: https://stackoverflow.com/questions/18789859/list-unsubscribe-in-header-prevents-email-from-being-delivered-to-gmail
         * https://www.ietf.org/rfc/rfc2369.txt
         */

        //$mailManagerVO -> addHeader("List-Unsubscribe", "List-Unsubscribe=One-Click"); gmail.com
        //$mailManagerVO -> addHeader("List-Unsubscribe", "<{$descadastre}>");
        $mailManagerVO->addHeader("List-Unsubscribe", "<mailto:{$mailManagerVO->getMailFrom()}?subject=Unsubscribe>, <{$descadastre}>");
        //$mailManagerVO -> addHeader("List-Subscribe", "<https://requestb.in/1by53p61>, <mailto:{$mailManagerVO ->getMailFrom()}?body=subscribe%20list>");

        $conteudo = view("newsletters/header-newsletter", array('emailsNewsletters' => $emailsNewsletters, "visualizar" => $visualizar, "mailManagerVO" => $mailManagerVO));

        /**
         * Anexos
         */
        $filesVO = new FilesVO();
        $filesVO->codnewsletter = $dados->codnewsletter;
        $filesVO->limite = 5;

        $files = new Files();
        $files->listToServices($filesVO);

        for ($i = 0; $i < getCounter($files->result); $i++) {

            $path = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $files->getItemNew("link", $i);

            $mailManagerVO->AddAttachment($path, $files->getItemNew("nome", $i));

        }

        /**
         * TIPO TEXTO
         */
        if ($emailsNewsletters->get("tipo") == Newsletters::TIPO_TEXTO) {

            $mailManagerVO->setDefinehtml(false);

            $fotosCadastrosVO = new FotosCadastrosVO();
            $fotosCadastrosVO->codnewsletter = $dados->codnewsletter;

            $fotosCadastros = new FotosCadastros();
            $fotosCadastros->listarDadosAMF($fotosCadastrosVO);

            // se nao encontrar http://
            if (!strpos($emailsNewsletters->getItemNew("linkimagem", 0, false), "http://")) {
                $emailsNewsletters->result[0]->linkimagem = "http://" . $emailsNewsletters->getItemNew("linkimagem", 0, false);
            }

            $conteudo .= '<div style="color: #696969; text-align:left;">';

            for ($i = 0; $i < getCounter($fotosCadastros->getCount()); $i++) {

                $source = $this->getImgResourceMailForRoute($dir_home, $dir_base, "newsletters/get-image", ConexaoPadrao::getCodigoLojaUso(), $fotosCadastros->getItemNew("codfotocadastro", $i), "gd");

                $conteudo .= <<<EOT
                <a href="{$emailsNewsletters->get('linkimagem')}" title="{$emailsNewsletters->get('assunto')}" >
                <img src="{$source}" alt="{$emailsNewsletters->get('assunto')}" title="{$emailsNewsletters->get('assunto')}"/>
                </a><br/>
EOT;
            }

            $conteudo .= "</center>";
            $conteudo .= "<center>";
            $conteudo .= '<div style="color: #696969; text-align:left;">';
            $conteudo .= "<p>" . nl2br(strip_tags($emailsNewsletters->get('texto'))) . "</p>";
            $conteudo .= "</div>";
            $conteudo .= "</center>";

        }

        /**
         * SE FOR HTML TRATA DIFERENTE
         */
        if ($emailsNewsletters->get('tipo') == Newsletters::TIPO_HTML) {

            $mailManagerVO->setDefinehtml(true);

            $fotosCadastrosVO = new FotosCadastrosVO();
            $fotosCadastrosVO->codnewsletter = $dados->codnewsletter;

            $fotosCadastros = new FotosCadastros();
            $fotosCadastros->listarDadosAMF($fotosCadastrosVO);

            $conteudo .= $this->newsCheckLink($emailsNewsletters->getItemNew("texto"), $check_link);
            //$conteudo .= nl2br($emailsNewsletters -> result[0] -> texto);
            //$conteudo .= $emailsNewsletters->getItemNew("texto");
            // $img_tag = "";
            for ($i = 0; $i < getCounter($fotosCadastros->result); $i++) {

                $source = $this->getImgResourceMailForRoute($dir_home, $dir_base, "newsletters/get-image", ConexaoPadrao::getCodigoLojaUso(), $fotosCadastros->getItemNew("codfotocadastro", $i), "gd");

                $source_pq = $this->getImgResourceMailForRoute($dir_home, $dir_base, "newsletters/get-image", ConexaoPadrao::getCodigoLojaUso(), $fotosCadastros->getItemNew("codfotocadastro", $i), "pq");

                $alt_img = " alt='{$emailsNewsletters->get('assunto')}' ";

                $img_tag = "<img src='{$source}' {$alt_img} title='{$emailsNewsletters->get('assunto')}' >";

                /*************************************
                 * trata a substituiçao das tags :img
                 *************************************/
                // contem a tag img com o link
                $var_rep = "[publicacao:img" . ($i + 1) . "]";
                $conteudo = str_replace(array($var_rep), $img_tag, $conteudo);

                /*************************************
                 * trata a substituiçao das tags linkimg
                 *************************************/
                // contem apenas o link da img
                $var_rep = "[publicacao:linkimg" . ($i + 1) . "]";

                // acrescentando alt nas img que usar somente :linkimg
                $conteudo = $this->pastStrAfterOf($conteudo, 'src="' . $var_rep . '"', $alt_img);

                $conteudo = str_replace(array($var_rep), $source, $conteudo);

                /*************************************
                 * Trata substituicao de valriaveis
                 *************************************/
                // contem apenas o link da img
                $var_rep = "[news:linkimg" . ($i + 1) . "]";
                $conteudo = str_replace(array($var_rep), $source, $conteudo);

                /*************************************
                 * Trata substituicao de varíaveis
                 *************************************/
                // contem apenas o link da img
                $var_rep = "[news:linkimgpq" . ($i + 1) . "]";
                $conteudo = str_replace(array($var_rep), $source_pq, $conteudo);

            }

        }

        // Replace palavras do conteudo do email
        $conteudo = $emailsNewsletters->replaceVariablesEmail($conteudo, $emailsNewsletters, $lojas);

        /**
         * Dados da loja que dispara a newsletter
         * Estes dados são apresentados no rodapé
         * da newsletter
         */

        //include_once "resources/data-store-footer-newsletter.php";
        $store_data = view("newsletters/data-store-footer-newsletter", array('lojas' => $lojas, "emailsNewsletters" => $emailsNewsletters));

        /**
         * Remove os dados da empresa do rodapé da newsletter
         */

        if ($utils->getValParameter("removerdadoslojanewsletter", "S")) {
            $store_data = "";
        }

        //include_once "resources/footer-newsletter.php";
        $conteudo .= view("newsletters/footer-newsletter", array('lojas' => $lojas, 'emailsNewsletters' => $emailsNewsletters, 'analize_visto' => $analize_visto, "store_data" => $store_data, "descadastre" => $descadastre, "reativar" => $reativar, "setlinkremote" => $setlinkremote, "icons_social" => $this->checkMidias($lojas)));

        //$conteudo = $utils -> getCompressedText($conteudo);
        // a compactacao esta impedindo a contabilizacao de abertura da locaweb

        $newslettersVO = new NewslettersVO();
        $newslettersVO->codnewsletter = $dados->codnewsletter;
        // Guarda o conteudo do email enviado
        $newslettersVO->modeloenviado = TrataCaracteres::scapes($conteudo);

        // verifica se é o ultimo email da newsletter para setar a data de termino
        $emailsNewsletters->listarUltimoEmail($dados);
        if (getCounter($emailsNewsletters->result) <= 1) {
            $newslettersVO->datatermino = $utils->setQuotationMarkToDb($utils->getCurrentDate());
        }

        $newsletters = new Newsletters();
        $newsletters->emptyRec = false;
        $newsletters->alterarDadosAMF($newslettersVO);

        // verifica se a funcao meio retornou erro
        $statusEmailsNewslettersVO = new EmailsNewslettersVO();
        $statusEmailsNewslettersVO->codemailnewsletter = $dados->codemailnewsletter;

        $mailManager = new MailManager();
        if ($mailManager->sendMail($mailManagerVO, $conteudo)) {

            $statusEmailsNewslettersVO->mensagem = $mailManager->msg;
            $statusEmailsNewslettersVO->status = 3;
            $statusEmailsNewslettersVO->dataenvio = $utils->setQuotationMarkToDb($utils->getCurrentDate());
            $statusEmailsNewslettersVO->horaenvio = $utils->setQuotationMarkToDb($utils->getCurrentTime());

            $newslettersVO = new NewslettersVO();
            $newslettersVO->codnewsletter = $dados->codnewsletter;
            $newslettersVO->dataenvio = $utils->setQuotationMarkToDb($utils->getCurrentDate());

            $newsletters = new Newsletters();
            // assegura que os demais campos nao sofrerao alteracoes
            $newsletters->emptyRec = false;
            $newsletters->alterarDadosAMF($newslettersVO);

        } else {

            $statusEmailsNewslettersVO->mensagem = $mailManager->msg;
            $statusEmailsNewslettersVO->status = 4;
        }

        $emailsNewsletters->emptyRec = false;
        $emailsNewsletters->alterarDadosAMF($statusEmailsNewslettersVO);

        // Atualização dos status da news
        $newslettersVO = new NewslettersVO();
        $newslettersVO->codnewsletter = $dados->codnewsletter;

        $newsletters = new Newsletters();
        $newsletters->atualizarDados($newslettersVO);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

}

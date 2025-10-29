<?php

/**
 * Classe responsalvel por centralzar as schedulers
 */
class Schedulers
{

    /**
     * integrando o uso de trait
     */
    use Tools;

    //use QueryTools;

    use NotificationsTools;

    public $conexaoFoca;

    public function __construct()
    {
        //parent::__construct();

        $this->conexaoFoca = ConexaoFoca::getConnection();
    }

    // Atrasa a execusão para processos que são chamados ao mesmo tempo
    public function getWhaitExecution()
    {

        $sec = 0;
        return $sec;

    }

    /**
     * Adaptado para cPanel
     */
    public function buildCommandCron($cron_file)
    {
        return "COMANDO CRONJOB: /usr/local/bin/ea-{$this->phpVersionDir()} " . FOLDER_CRON . $cron_file . " >/dev/null<br><br>";

    }

    //
    public function getFocaStores()
    {

        $conexaoFocaVO = new ConexaoFocaVO();
        $conexaoFocaVO->clientes_id = (CODEMPRESA ?? null);
        $conexaoFocaVO->dominio = DOMAIN;

        $this->conexaoFoca->listActiveCustomers($conexaoFocaVO);

        if (getCounter($this->conexaoFoca->result) == 0) {
            throw new SequenceException("Não houve retorno de empresas do foca para o domínio: " . $conexaoFocaVO->dominio);
        }

        return $this->conexaoFoca;

    }

    //
    public function prepareServidorVO($obj)
    {

        $vo = new stdClass();
        $vo->porta = $obj->portaservidor;
        $vo->codlojamain = $obj->clientes_id;
        $vo->razao_social = $obj->razao_social;
        $vo->banco = $obj->nomebancodados;
        $vo->servidor = $obj->servidor;
        $vo->senha = $obj->senhabancodados;
        $vo->usuario = $obj->usuariobancodados;
        $vo->schema = $obj->schema;

        return $vo;

    }

    //
    public function prepareMsgHeader($obj)
    {

        $msg = "<strong>Empresa:</strong> " . $obj->codlojamain . " - " . $obj->razao_social . "<br>";
        $msg .= "<strong>Servidor:</strong> " . $obj->servidor . "<br>";
        $msg .= "<strong>Banco:</strong> " . $obj->banco . "<br>";
        $msg .= "<strong>Schema:</strong> " . $obj->schema . "<br>";
        return $msg;

    }

    /**
     * Metodo responsavel pelo scheduler de newsletters
     */
    public function processaNewsletters()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-newsletters.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja.</strong> ");
                }

                // PARAMETROS DE COTA DE DIA
                if (!$this->getValParameter("newsletterscotadia")) {
                    throw new SequenceException("não foi estipulado número de cota ao dia para envio.");
                }

                $parCotaDia = (int) $this->getValParameter("newsletterscotadia");

                if (!$this->getValParameter("linkemailvisto")) {
                    throw new SequenceException("Não foi estipulado parametro de link remoto de visualização de e-mail. <br>");
                }

                $msg .= "<strong>Timer:</strong> {$this->getWhaitExecution()} segundos <br>";

                $newslettersVO = new NewslettersVO();
                $newslettersVO->datacriacao = $this->getCurrentDate(-30);
                $newslettersVO->dataagenda = $this->getCurrentDate();
                $newslettersVO->horaagenda = $this->getCurrentTime();

                //dd($newslettersVO->dataagenda);

                // trás as news que ainda não tiver data de termino
                // e que estiver programada
                $newsletters = new Newsletters();
                $newsletters->listarNewslettersProgramadas($newslettersVO);

                if (getCounter($newsletters->result) == 0) {
                    throw new SequenceException("Não houve newsletter para esta loja.<br>");
                }

                for ($in = 0; $in < getCounter($newsletters->result); $in++) {

                    //********************************************
                    // CARREGA OS DADOS DA LOJA DA NEWSLETTER
                    //********************************************
                    $lojasVO = new LojasVO();
                    $lojasVO->codloja = $newsletters->result[$in]->codloja;

                    $lojas = new Lojas();
                    $lojas->listarDadosSendMail($lojasVO);

                    if ($lojas->result == null) {
                        throw new SequenceException("---> *ERRO* Não houve dados da loja para o sendmail.<br>");
                    } else {

                        if (!key_exists("host", $lojas->result[0])) {
                            throw new SequenceException("---> *ERRO* Loja não possui campo host no banco. <br>");
                        } else {

                            $emailsNewslettersVO = new EmailsNewslettersVO();
                            $emailsNewslettersVO->dataenvio = $this->setQuotationMarkToDb($this->getCurrentDate());
                            // capitura email para envio
                            $emailsNewsletters = new EmailsNewsletters();
                            $emailsNewsletters->getTotalSentMail($emailsNewslettersVO);

                            // verificar o limite diário de envios
                            $msg .= "---> Enviados hoje: " . $emailsNewsletters->get("qtdmail") . "<br>";

                            if ($emailsNewsletters->get("qtdmail") >= $parCotaDia) {
                                throw new SequenceException("---> *LIMITE* esta news atingiu a cota diária de envios <br>");
                            }

                            // lista a newsletters programadas
                            $msg .= "---> Newsletter: " . $newsletters->result[$in]->codnewsletter . " - " . $newsletters->result[$in]->assunto . "<br>";

                            // checa se a newsletter da loja possui campo de programacao de nes no banco
                            if (!key_exists("dataagenda", $newsletters->result[$in])) {
                                throw new SequenceException("---> *ERRO* Newsletter não possui campo dataagenda no banco.<br>");
                            } else {

                                //********************************************
                                // ENVIA WORKFLOW DE INICIO DE DISPAROS
                                //********************************************
                                if (empty($newsletters->result[$in]->dataenvio)) {
                                    $msg .= "---> *WORK FLOW* Envio de worflow de início<br>";
                                    $contentWorkFlow = view('workflows.workFlowNewsletters-Inicio', array("lojas" => $lojas, "newsletters" => $newsletters, "utils" => $this));

                                    $workflowVO = new WorkflowVO();
                                    $workflowVO->assunto = " Início dos disparos de newsletter.";
                                    $workflowVO->conteudo = $contentWorkFlow;
                                    $workflowVO->to = $newsletters->result[$in]->emailremetente;
                                    $workflowVO->codloja = $newsletters->result[$in]->codloja;

                                    $workflow = new Workflow();
                                    $workflow->sendWorkFlow($workflowVO);
                                }

                                $newslettersVO = new NewslettersVO();
                                $newslettersVO->codnewsletter = $newsletters->result[$in]->codnewsletter;

                                // preparando dados para SendNewsLetters
                                $emailsNewslettersVO = new EmailsNewslettersVO();
                                $emailsNewslettersVO->codnewsletter = $newslettersVO->codnewsletter;
                                $emailsNewslettersVO->dataenvio = $this->setQuotationMarkToDb($this->getCurrentDate());

                                // Retorna emails disponiveis para disparo
                                $emailsNewsletters = new EmailsNewsletters();
                                $emailsNewsletters->getPreparedMails($emailsNewslettersVO);

                                // dispara somente se ainda houver emails pendentes com status = 1;
                                for ($iMail = 0; $iMail < getCounter($emailsNewsletters->result); $iMail++) {

                                    $msg .= "------> Email: " . $emailsNewsletters->getItemNew("email", $iMail) . "<br>";

                                    $emailsNewslettersVO->codemailnewsletter = $emailsNewsletters->getItemNew("codemailnewsletter", $iMail);
                                    $emailsNewslettersVO->codemail = $emailsNewsletters->getItemNew("codemail", $iMail);
                                    $emailsNewslettersVO->codnewsletter = $newslettersVO->codnewsletter;

                                    $sendNewsletters = new SendNewsletters();
                                    $sendNewsletters->dispatchNews($emailsNewslettersVO);

                                }

                                //********************************************
                                // ENVIA WORKFLOW DE TERMINO DE DISPAROS
                                //********************************************
                                $newslettersFinalVO = new NewslettersVO();
                                $newslettersFinalVO->codnewsletter = $newslettersVO->codnewsletter;

                                $newsletters->listarDadosAMF($newslettersFinalVO);

                                if (!empty($newsletters->result[0]->datatermino)) {
                                    $msg .= "---> *WORK FLOW* Envio de workflow de término<br>";

                                    $contentWorkFlow = view('workflows.workFlowNewsletters-Termino', array("lojas" => $lojas, "newsletters" => $newsletters, "utils" => $this));

                                    $workflowVO = new WorkflowVO();
                                    $workflowVO->assunto = " Término dos disparos de newsletter ";
                                    $workflowVO->conteudo = $contentWorkFlow;
                                    $workflowVO->to = $newsletters->result[0]->emailremetente;
                                    $workflowVO->codloja = $newsletters->result[0]->codloja;

                                    $workflow = new Workflow();
                                    $workflow->sendWorkFlow($workflowVO);
                                }

                            }
                        }
                    }

                }

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel pelo scheduler de transmitir nota
     */
    public function processaSpedNfe()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();
        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-sped-nfe.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja.</strong> ");
                }

                /**
                 * Executa processo automático de transmissao de notas eletronicas
                 */
                $recursosSpedNfe = new RecursosSpedNfe();
                $recursosSpedNfe->automatizarTransmissao();

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel pelo scheduler de envio de notificacoes
     */
    public function processaNotifications()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-notificacoes.php");

        $obQuery = null;

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                //$obGeraSession = new GeraTxtSession();
                //$obGeraSession->setSessionServidor($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                // Monitora SMS pendentes de retornos e notificacoes não terminadas
                $notificacoes = new Notificacoes();
                $notificacoes->checkSMSProtocol();

                $notificacoesVO = new NotificacoesFilterVO();
                $notificacoesVO->dataagenda = $this->setQuotationMarkToDb($this->getCurrentDate());

                // definido no parametro quais os canais utilizados para envio de notificacoes;
                $notificacoesVO->channels = $this->getValParameter("canaisnotificacoes");

                // Lista notificacoes Programadas
                $notificacoes = new Notificacoes();
                $notificacoes->listarNotificacoesProgramadas($notificacoesVO);

                if (getCounter($notificacoes->result) == 0) {
                    throw new SequenceException("Não houve notificações para esta loja.<br>");
                }

                for ($in = 0; $in < getCounter($notificacoes->result); $in++) {

                    //********************************************
                    // CARREGA OS DADOS DA LOJA DA NEWSLETTER
                    //********************************************
                    $lojasVO = new LojasVO();
                    $lojasVO->codloja = $notificacoes->result[$in]->codloja;

                    $lojas = new Lojas();
                    $lojas->listarDadosSendMail($lojasVO);

                    if (getCounter($lojas->result) == 0) {
                        throw new SequenceException("---> *ERRO* Loja não houve dados da loja para o envio de notificações. <br>");
                    } else {

                        if (!key_exists("host", $lojas->result[0])) {
                            throw new SequenceException("---> *ERRO* Loja não possui campo host no banco <br>");
                        } else {
                            // lista a newsletters programadas
                            $msg .= "---> Notificacao: " . $notificacoes->getItem($in, 'codnotificacao') . " / Loja: " . $notificacoes->getItem($in, 'codloja') . " - " . $notificacoes->getItem($in, 'titulo') . " (destino: " . $notificacoes->getItem($in, 'destino') . ")<br>";

                            // checa se a notificacao da loja possui campo de programacao
                            if (!key_exists("dataagenda", $notificacoes->result[$in])) {
                                throw new SequenceException("---> *ERRO* Notificacoes não possui campo dataagenda no banco <br>");
                            } else {

                                $envNotificacoesVO = new NotificacoesVO();
                                $envNotificacoesVO->codnotificacao = $notificacoes->getItem($in, "codnotificacao");

                                $notifSend = new Notificacoes();
                                $notifSend->sendNotifications($envNotificacoesVO);

                                // Envio para push
                                if ($notificacoes->getItemNew('channel', $in) == 1) {
                                    $msg .= "---> Enviado para {$notificacoes->count_subscribes} inscrições.<br>";
                                }

                                // Envio para email
                                if ($notificacoes->getItemNew('channel', $in) == 2) {
                                    $msg .= "---> Enviado para email: <strong>{$notificacoes->getItemNew('emailnotificationto', $in)} </strong>. <br>";
                                }

                                // Envio para SMS
                                if ($notificacoes->getItemNew('channel', $in) == 3) {
                                    $msg .= "---> Enviado para {$notificacoes->count_telefones} telefones.<br>";
                                }

                            }

                            $msg .= "<br>";
                        }
                    }

                }

            } catch (SequenceException $e) {
                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel pelo scheduler de envio de notificacoes
     */
    public function protocolarDocumentosAssinatura()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-protocolar-documentos-assinatura.php");

        $obQuery = null;

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                // Monitora SMS pendentes de retornos e notificacoes não terminadas
                $assinadorDocumentos = new AssinadorDocumentos();
                $assinadorDocumentos->listDocumentsToSign();

                if (getCounter($assinadorDocumentos->result) == 0) {
                    throw new SequenceException("Não houve documentos para esta loja assinar.<br>");
                }

                for ($in = 0; $in < getCounter($assinadorDocumentos->result); $in++) {

                    $assinadorDocumentosVO = new AssinadorDocumentosVO();
                    $assinadorDocumentosVO->id = $assinadorDocumentos->getItemNew("id", $in);

                    $assinadorDocumentosVO = (new AssinadorDocumentos())->enviarDocumentoAssinatura($assinadorDocumentosVO);

                    $msg .= "---> Protocolo: {$assinadorDocumentosVO->protocolo}<br>";
                    $msg .= "---> Webhook: {$assinadorDocumentosVO->url}<br>";
                    $msg .= "<br>";

                    sleep(2);

                }

            } catch (SequenceException $e) {
                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel pelo scheduler de coleta de dados
     */
    public function processaDados()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        //$msg = $this->buildCommandCron("cron-diretivas-conversao.php");
        $msg = "";

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                /**
                 * Executa processo automático de transmissao de notas eletronicas
                 */

                $contasReceber = new ContasReceber();
                $contasReceber->newsPaperNotify();

            } catch (SequenceException $e) {
                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por construír newsletters comerciais
     */
    public function diretivasConversoes()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-diretivas-conversao.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                /**
                 * Sincronização dos produtos co marketplace
                 */

                // (new ProdutosMarketPlaces())->synchronize();

                /**
                 * Disparos das diretivas de conversões
                 */
                $diretivasConversoes = new DiretivasConversoes();
                $arr_result = $diretivasConversoes->convertAll();

                if (getCounter($arr_result) == 0) {
                    throw new SequenceException("Não houveram diretivas para executar ");
                }

                $msg .= "<strong>Lista de diretivas encontradas</strong><br>";

                foreach ($arr_result as $key => $value) {
                    $msg .= "> " . $value->descricao . " 	- CRON ({$value->cronminute} , {$value->cronhour} , {$value->cronday} , {$value->cronmonth} )" . "<br>";
                }

                //$this->createMailNotification();

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Verifica o estoque mínimo dos produtos (nível secundário - empresa) e notifica os produtos com estoque abaixo ou igual ao estoque mínimo
     */
    public function verificaEstoqueMinimoProdutosCliente()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-verifica-estoque-minimo-produtos-cliente.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                // Obtém os produtos com estoque mínimo atingido
                $produtosCliente = new ProdutosCliente();
                $produtosCliente->verificaEstoqueMinimo();

                if (getCounter($produtosCliente->result) == 0) {
                    throw new SequenceException("Não houveram produtos com estoque mínimo para notificar ");
                }

                $produtosComEstoqueMinimo = [];

                foreach ($produtosCliente->result as $produtoCliente) {
                    $produtosComEstoqueMinimo[$produtoCliente->codcliente][] = $produtoCliente;
                }

                foreach ($produtosComEstoqueMinimo as $cliente => $produtosDoCliente) {

                    $cadastrosVO = new CadastrosVO();
                    $cadastrosVO->codcadastro = $cliente;

                    $cadastros = new Cadastros();
                    $cadastros->listarDadosAMF($cadastrosVO);

                    $lojas = $obQuery->getRowByKey("lojas", "codloja", $cadastros->get('codlojacadastro'));

                    $msgemail = "";

                    $msgemail .= "<strong>Abaixo lista de produtos encontrados:</strong><br>";

                    foreach ($produtosDoCliente as $produto) {
                        $msgemail .= "> CA: {$produto->ca} - {$produto->produto} {$produto->codproduto} / "
                            . "Saldo atual: {$produto->saldoatual} / Estoque Mínimo: {$produto->estoqueminimo}  <br>";
                    }

                    $title = "Alerta de estoque mínimo para " . $cadastros->get('nome');

                    $email = $cadastros->get("email") . ";" . $lojas->get("email");

                    // Cria notificação para o cliente
                    $this->createMailNotification($msgemail, $title, $email, $cadastros->get("codlojacadastro"));

                    $msg .= $msgemail;
                }

                //********************************************
                //**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
                //********************************************
                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Verifica o estoque mínimo dos produtos (nível secundário - empresa) e notifica os produtos com estoque abaixo ou igual ao estoque mínimo
     */
    public function episExpiracao()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-epis-expiracao.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                // Obtém os produtos com estoque mínimo atingido
                $model = new ProdutosMovimentoEpi();
                $model->listProdutosExpiracao();

                if (getCounter($model->result) == 0) {
                    throw new SequenceException("Não houveram EPIs em expiração pra notificar ");
                }

                $episExpiracao = [];

                foreach ($model->result as $item) {
                    $episExpiracao[$item->codcliente][] = $item;
                }

                foreach ($episExpiracao as $cliente => $epis) {

                    $cadastrosVO = new CadastrosVO();
                    $cadastrosVO->codcadastro = $cliente;

                    $cadastros = new Cadastros();
                    $cadastros->listarDadosAMF($cadastrosVO);

                    $lojas = $obQuery->getRowByKey("lojas", "codloja", $cadastros->get('codlojacadastro'));

                    $msgemail = "";

                    $msgemail .= "<strong>Abaixo lista de EPIs em expiração encontrados:</strong><br>";

                    foreach ($epis as $epi) {
                        $msgemail .= "> Empresa: {$epi->empresa} - Funcionário: {$epi->funcionario} / "
                            . "CA: {$epi->ca} - {$epi->produto} {$epi->codproduto} <br>";
                    }

                    $title = "Alerta de EPIs em expiração para " . $cadastros->get('nome');

                    $email = $cadastros->get("email") . ";" . $lojas->get("email");

                    // Cria notificação para o cliente
                    $this->createMailNotification($msgemail, $title, $email, $cadastros->get("codlojacadastro"));

                    $msg .= $msgemail;
                }

                //********************************************
                //**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
                //********************************************
                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

            } catch (SequenceException $e) {
                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por gerar backups
     */
    public function processaBackups()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();
        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-backups.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja.</strong> ");
                }

                /**
                 * Executa processo automático de transmissao de notas eletronicas
                 */
                $backupManager = new BackupManager();
                $backupManager->generate();

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por gerar backups
     */
    public function synchronizeProdMarketPlaces()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-sincroniza-produtos-marketplaces.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br><br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                $produtosMarketPlaces = new ProdutosMarketPlaces();
                $produtosMarketPlaces->listEditedProductsToMP();

                //dd($produtosMarketPlaces->result);

                $msg .= $produtosMarketPlaces->getCount() . " produto(s) para sincronizar:<br><br>";

                // Loop do produto
                for ($i2 = 0; $i2 < $produtosMarketPlaces->getCount(); $i2++) {

                    try {

                        $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
                        $produtosMarketPlacesVO->codprodutomarketplace = $produtosMarketPlaces->getItemNew("codprodutomarketplace", $i2);

                        $model = new ProdutosMarketPlaces();
                        $vo = $model->synchronize($produtosMarketPlacesVO);

                        $gatewaymarketplace = (new ProdutosMarketPlaces())->row("gatewaymarketplace", "codgatewaymarketplace", $produtosMarketPlaces->getItemNew("codgatewaymarketplace", $i2));

                        // bling possui limite de 1 request a cada 3 segundos
                        if ($gatewaymarketplace->get("api") == GatewayMarketplace::api_bling
                            || $gatewaymarketplace->get("api") == GatewayMarketplace::api_blingv3) {
                            sleep(1);
                            $msg .= "Aplicado sleep de 2 segundos para bling<br>";
                        }

                        $msg .= "Gateway: {$gatewaymarketplace->get("descricao")}<br>";
                        $msg .= "Código: {$produtosMarketPlaces->getItemNew("codprodutomarketplace", $i2)}<br>";
                        $msg .= "Anúncio: {$produtosMarketPlaces->getItemNew("idanuncio", $i2)}<br>";
                        $msg .= "Produto: {$produtosMarketPlaces->getItemNew("descricao", $i2)}<br>";
                        $msg .= "Quantidade: {$produtosMarketPlaces->getItemNew("quantidade", $i2)}<br>";
                        $msg .= "Mensagem Retorno: {$vo->mensagem}<br>";
                        $msg .= "-----------------------------------------------------------------------------------<br><br>";

                    } catch (SequenceException $e) {
                        $msg .= $e->getMessage() . " <br>";
                    }

                }

                $msg .= "<br>Sincronização concluída.<br>";

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por gerar backups
     */
    public function synchronizeProdMarketPlacesToWorkers()
    {
        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-sincroniza-produtos-marketplaces-to-workers.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br><br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                // Obtem as instâncias dos workers
                $instanciasWorkers = new InstanciasWorkers();
                $instanciasWorkers->listarDadosToSend();

                $totalProdutosParaWorkers = 0;
                // Percorre as instâncias para calcular o total de itens a serem enviados
                foreach ($instanciasWorkers->result as $i => $instancia) {
                    $totalProdutosParaWorkers += $instanciasWorkers->result[$i]->quantidademaximalote;
                }

                // Define o limite da query para obter os produtos marketplaces
                $dados = new ProdutosMarketPlacesVO();
                $dados->limite = $totalProdutosParaWorkers;

                // Obtem os produtos do marketplace
                $produtosMarketPlaces = new ProdutosMarketPlaces();
                $produtosMarketPlaces->getAllToWorker($dados);

                $totalProdutosParaWorkers = 0;
                $arrProdutosMarketplaces = [];

                // Define o índice do primeiro produto makretplace a ser enviado para a primeira instância (primeiro lote)
                $primeiroIndice = 0;

                // Percorre as instâncias para construir o vetor de produtos do marketplace a serem enviados para cada instância (chunk)
                foreach ($instanciasWorkers->result as $i => $instancia) {
                    // Calcula o último índice do lote
                    $ultimoIndice = $primeiroIndice + ($instanciasWorkers->result[$i]->quantidademaximalote - 1);

                    // Percorre os produtos do marketplace para montar o array da instância
                    foreach ($produtosMarketPlaces->result as $i2 => $item) {

                        // Só adiciona no vetor do lote da instância se o índice estiver entre os selecionados para ele
                        if ($i2 >= $primeiroIndice && $i2 <= $ultimoIndice) {
                            // Obtém as informações do produto e do gateway para envio
                            $queryManager = new QueryManager();

                            $modelProduto = $queryManager->getRowByKey("produtos", "codproduto", $item->codproduto);
                            $gatewaymarketplace = $queryManager->getRowByKey("gatewaymarketplace", "codgatewaymarketplace", $item->codgatewaymarketplace);

                            // Cria o VO de worker produtos marketplaces via Adapter
                            $adapter = new Marketplaces\adapters\WorkerProdutoMarketplaceAdapter();
                            $workerVO = $adapter->toWorker(new WorkerProdutosMarketPlacesVO(), $gatewaymarketplace->get("api"), $gatewaymarketplace->get("token"), ConexaoPadrao::getCodigoLojaUso(), $modelProduto->get('sku'), $item);

                            // Adiciona no vetor do lote
                            $arrProdutosMarketplaces[$i][$i2] = $workerVO;
                        }

                    }

                    // Recalcula o primeiro índice do próximo lote baseado no último do lote anterior
                    $primeiroIndice = $ultimoIndice + 1;
                }

                if (empty($produtosMarketPlaces->result)) {

                    $msg .= "Não há produtos a serem enviados<br><br>";

                } else {

                    // Percorre as instâncias
                    foreach ($instanciasWorkers->result as $i => $instancia) {

                        // Zera o vetor de produtos para enviar
                        $arrProdutos = [];

                        try {

                            $msg .= "<br><strong>Processando envio de lote para o worker " . $instancia->nome . "</strong><br>";

                            // require_once(__DIR__ . "/../../vendor/goondesigngd/sequence-php-sdk/src/utils/Request.php");
                            // require_once(__DIR__ . "/../../vendor/goondesigngd/sequence-php-sdk/src/actions/WorkerProdutosMarketplaces.php");

                            // Cria a instância do worker no SDK para envio
                            // $worker = new \Sequencephpsdk\Actions\WorkerProdutosMarketplaces($instancia->urlbase, $instancia->token, $instancia->lg, $instancia->codloja);
                            $worker = new Marketplaces\libs\Worker\WorkerProdutosMarketplaces($instancia->urlbase, $instancia->token, $instancia->lg, $instancia->codloja);

                            // Envia o lote
                            $response = $worker->send(["items" => $arrProdutosMarketplaces[$i]]);

                            // Atualiza os produtos marketplace enviados
                            foreach ($arrProdutosMarketplaces[$i] as $item) {

                                //dd($item);

                                //$msg .= "&nbsp;&nbsp;Produto: SKU " . $item->sku . " - " . $item->descricao . " <br>";
                                //$msg .= "&nbsp;&nbsp;Gateway: " . $item->api . "<br>";

                                $msg .= "&nbsp;&nbsp;Gateway: $item->api<br>";
                                $msg .= "&nbsp;&nbsp;SKU: {$item->idanuncio}<br>";
                                $msg .= "&nbsp;&nbsp;Anúncio: {$item->idanuncio}<br>";
                                $msg .= "&nbsp;&nbsp;Código: {$item->codprodutomarketplace}<br>";
                                $msg .= "&nbsp;&nbsp;Produto: {$item->descricao}<br>";
                                $msg .= "&nbsp;&nbsp;Quantidade: {$item->quantidade}<br>";

                                $vo = new ProdutosMarketPlacesVO();
                                $vo->codprodutomarketplace = $item->codprodutomarketplace;
                                $vo->codgatewaymarketplace = $item->codgatewaymarketplace;
                                $vo->codloja = $item->codloja;
                                $vo->dataenvioworker = $response->data;
                                $vo->horaenvioworker = $response->hora;
                                $vo->codinstanciaworker = $instancia->codinstanciaworker;

                                $prodMktplaces = new ProdutosMarketPlaces();
                                $prodMktplaces->forceFieldsEmpty();
                                $prodMktplaces->alterarDadosAMF($vo);
                            }

                            $msg .= "&nbsp;&nbsp;Foram enviados " . getCounter($arrProdutosMarketplaces[$i]) . " produtos <br>";

                        } catch (GuzzleHttp\Exception\ConnectException $e) {
                            // Atualiza os produtos marketplace enviados com a mensagem do erro
                            foreach ($arrProdutosMarketplaces[$i] as $item) {
                                $vo = new ProdutosMarketPlacesVO();
                                $vo->codprodutomarketplace = $item->codprodutomarketplace;
                                $vo->codgatewaymarketplace = $item->codgatewaymarketplace;
                                $vo->codloja = $item->codloja;
                                $vo->codinstanciaworker = $instancia->codinstanciaworker;
                                $vo->mensagem = "&nbsp;&nbsp;Não foi possível conectar na instância do worker";

                                $prodMktplaces = new ProdutosMarketPlaces();
                                $prodMktplaces->forceFieldsEmpty();
                                $prodMktplaces->alterarDadosAMF($vo);

                                $msg .= "&nbsp;&nbsp;Não foi possível conectar na instância do worker (ConnectException) <br>";
                            }
                        } catch (GuzzleHttp\Exception\ServerException $e) {

                            $response = json_decode($e->getResponse()->getBody()->getContents());

                            // Atualiza os produtos marketplace enviados com a mensagem do erro
                            foreach ($arrProdutosMarketplaces[$i] as $item) {
                                $vo = new ProdutosMarketPlacesVO();
                                $vo->codprodutomarketplace = $item->codprodutomarketplace;
                                $vo->codgatewaymarketplace = $item->codgatewaymarketplace;
                                $vo->codloja = $item->codloja;
                                $vo->codinstanciaworker = $instancia->codinstanciaworker;

                                // Se a mensagem de erro é retornada insere ela, senão insere uma mensagem genérica
                                if (isset($response->msg)) {
                                    $vo->mensagem = $response->msg;
                                } else {
                                    $vo->mensagem = "Erro desconhecido no servidor";
                                }

                                $prodMktplaces = new ProdutosMarketPlaces();
                                $prodMktplaces->forceFieldsEmpty();
                                $prodMktplaces->alterarDadosAMF($vo);

                                $msg .= "&nbsp;&nbsp;" . $vo->mensagem . "<br>";
                            }
                        } catch (GuzzleHttp\Exception\ClientException $e) {
                            $response = json_decode($e->getResponse()->getBody()->getContents());

                            // Atualiza os produtos marketplace enviados com a mensagem do erro
                            foreach ($arrProdutosMarketplaces[$i] as $item) {
                                $vo = new ProdutosMarketPlacesVO();
                                $vo->codprodutomarketplace = $item->codprodutomarketplace;
                                $vo->codgatewaymarketplace = $item->codgatewaymarketplace;
                                $vo->codloja = $item->codloja;
                                $vo->codinstanciaworker = $instancia->codinstanciaworker;

                                // Se a mensagem de erro é retornada insere ela, senão insere uma mensagem genérica
                                if (isset($response->msg)) {
                                    $vo->mensagem = $response->msg;
                                } else {
                                    $vo->mensagem = "Erro desconhecido";
                                }

                                $prodMktplaces = new ProdutosMarketPlaces();
                                $prodMktplaces->forceFieldsEmpty();
                                $prodMktplaces->alterarDadosAMF($vo);

                                $msg .= "&nbsp;&nbsp;" . $vo->mensagem . "<br>";
                            }
                        }

                    }

                    $msg .= "<br><br>";

                }

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por gerar backups
     */
    public function synchronizeProdMarketPlacesInWorkers()
    {
        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-sincroniza-produtos-marketplaces-in-workers.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br><br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                $workerProdutosMarketPlaces = new WorkerProdutosMarketPlaces();
                $workerProdutosMarketPlaces->getProductsToSynchronize();

                // Caso não tenham mais produtos para sincronizar, devolve para a instância principal
                if (getCounter($workerProdutosMarketPlaces->result) == 0) {
                    $msg .= "Retornando lote para a instância principal, pois ele foi totalmente processado<br><br>";
                    $msg .= $workerProdutosMarketPlaces->sendToPrincipalInstance(new WorkerProdutosMarketPlacesVO());
                    $msg .= "<br><br>";
                }

                $msg .= $workerProdutosMarketPlaces->getCount() . " produto(s) para sincronizar:<br><br>";

                // Loop do produto
                for ($i2 = 0; $i2 < $workerProdutosMarketPlaces->getCount(); $i2++) {

                    try {

                        $workerProdutosMarketPlacesVO = new WorkerProdutosMarketPlacesVO();
                        $workerProdutosMarketPlacesVO->codprodutomarketplace = $workerProdutosMarketPlaces->getItemNew("codprodutomarketplace", $i2);

                        $model = new WorkerProdutosMarketPlaces();
                        $vo = $model->synchronize($workerProdutosMarketPlacesVO);

                        // bling possui limite de 1 request a cada 3 segundos
                        if ($workerProdutosMarketPlaces->getItemNew("api", $i2) == GatewayMarketplace::api_bling
                            || $workerProdutosMarketPlaces->getItemNew("api", $i2) == GatewayMarketplace::api_blingv3) {
                            sleep(1);
                            $msg .= "Aplicado sleep de 2 segundos para bling<br>";
                        }

                        $msg .= "Gateway: {$workerProdutosMarketPlaces->getItemNew("api", $i2)}<br>";
                        $msg .= "Código: {$workerProdutosMarketPlaces->getItemNew("codprodutomarketplace", $i2)}<br>";
                        $msg .= "Anúncio: {$workerProdutosMarketPlaces->getItemNew("idanuncio", $i2)}<br>";
                        $msg .= "Produto: {$workerProdutosMarketPlaces->getItemNew("descricao", $i2)}<br>";
                        $msg .= "Quantidade: {$workerProdutosMarketPlaces->getItemNew("quantidade", $i2)}<br>";
                        $msg .= "Mensagem Retorno: {$vo->mensagem}<br>";
                        $msg .= "-----------------------------------------------------------------------------------<br><br>";

                    } catch (SequenceException $e) {
                        $msg .= $e->getMessage() . " <br>";
                    }

                }

                $msg .= "<br>Sincronização concluída.<br>";

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por gerar backups
     */
    public function importarEstoqueFromGateways()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-importa-gateway-estoque.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja.</strong> ");
                }

                /**
                 * Executa importação de pedidos padrões do sistema
                 */

                $param = $this->getValParameter("gatewaypadraoimportaestoque");

                if (!$param) {
                    throw new SequenceException("Parâmetro com o gateway padrão do estoque não localizado");
                }

                $gatewayMarketplaceVO = new GatewayMarketplaceVO();
                $gatewayMarketplaceVO->codgatewaymarketplace = $param;

                // Verifica permissões
                $concessoesPermissoesMarketplaceVO = new ConcessoesPermissoesMarketplaceVO();
                $concessoesPermissoesMarketplaceVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                $concessoesPermissoesMarketplaceVO->codpermissaomarketplace = 7;

                $concessoesPermissoesMarketplace = new ConcessoesPermissoesMarketplace();
                if ($concessoesPermissoesMarketplace->checkConcessaoExists($concessoesPermissoesMarketplaceVO)) {
                    (new GatewayMarketplace())->importStockFromMarketplace($gatewayMarketplaceVO);
                    $msg .= "importacão realizada com sucesso!!!";
                }

            } catch (SequenceException $e) {
                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por gerar backups
     */
    public function importarGatewaysPedidoVendas()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-importa-gateway-pedido-vendas.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja.</strong> ");
                }

                /**
                 * Executa importação de pedidos padrões do sistema
                 */

                $param = $this->getValParameter("gatewaypadraoimportapedidovenda");

                if (!$param) {
                    throw new SequenceException("Parâmetro com o gateway padrão do pedido de venda não localizado");
                }

                $gatewayMarketplaceVO = new GatewayMarketplaceVO();
                $gatewayMarketplaceVO->codgatewaymarketplace = $param;

                // Verifica permissões
                $concessoesPermissoesMarketplaceVO = new ConcessoesPermissoesMarketplaceVO();
                $concessoesPermissoesMarketplaceVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                $concessoesPermissoesMarketplaceVO->codpermissaomarketplace = 1;

                $concessoesPermissoesMarketplace = new ConcessoesPermissoesMarketplace();
                if ($concessoesPermissoesMarketplace->checkConcessaoExists($concessoesPermissoesMarketplaceVO)) {
                    (new GatewayMarketplace())->importFromMarketplace($gatewayMarketplaceVO);
                    $msg .= "importacão realizada com sucesso!!!";
                }

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por gerar backups
     */
    public function importarGatewaysFaturamento()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-importa-gateway-faturamento.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja.</strong> ");
                }

                /**
                 * Executa importação de pedidos padrões do sistema
                 */

                $param = $this->getValParameter("gatewaypadraoimportafaturamento");

                if (!$param) {
                    throw new SequenceException("Parâmetro com o gateway padrão do faturamento não localizado");
                }

                $gatewayMarketplaceVO = new GatewayMarketplaceVO();
                $gatewayMarketplaceVO->codgatewaymarketplace = $param;

                // Verifica permissões
                $concessoesPermissoesMarketplaceVO = new ConcessoesPermissoesMarketplaceVO();
                $concessoesPermissoesMarketplaceVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                $concessoesPermissoesMarketplaceVO->codpermissaomarketplace = 3;

                $concessoesPermissoesMarketplace = new ConcessoesPermissoesMarketplace();
                if ($concessoesPermissoesMarketplace->checkConcessaoExists($concessoesPermissoesMarketplaceVO)) {
                    (new GatewayMarketplace())->importInvoicesFromMarketplace($gatewayMarketplaceVO);
                    $msg .= "importacão realizada com sucesso!!!";
                }

            } catch (SequenceException $e) {
                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por gerar backups
     */
    public function demembrarPedidoVendas()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-desmembra-pedido-vendas.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja.</strong> ");
                }

                /**
                 * Executa importação de pedidos padrões do sistema
                 */

                // Obtém as informações do Pedido
                $pedidoVendasVO = new PedidoVendasVO();

                $etapa_desmembramento = !$this->getValParameter("etapapedvenddesmembramento");

                // PARAMETROS DE COTA DE DIA
                if (!$etapa_desmembramento) {
                    throw new SequenceException("Não foi informado parametro com código de etapa para desmembramento dos pedidos de vendas.");
                }

                $pedidoVendasVO->codetapapedidovenda = $etapa_desmembramento;

                $pedidoVendas = new PedidoVendas();
                $pedidoVendas->pedidoSemDesmembramento($pedidoVendasVO);

                // Obtém as informações do Pedido
                $pedidoVendasVO = new PedidoVendasVO();
                $pedidoVendasVO->codpedidovenda = $pedidoVendas->get('codpedidovenda');

                (new PedidoVendas())->desmembrarParaPedidoCompra($pedidoVendasVO);

                $msg .= "Desmembramento realizado com sucesso!<br>";

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel pelo scheduler de coleta de dados
     */
    public function gerarBoletosAntecipados()
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-gerar-boletos.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja</strong> ");
                }

                /**
                 * Executa processo automático de transmissao de notas eletronicas
                 */

                $contasReceber = new ContasReceber();
                $contasReceber->clientesGerarBoletosAntecipados();

                $msg .= "{$contasReceber->getCount()} cliente para geração.<br>";

                // Loop do produto
                for ($i2 = 0; $i2 < $contasReceber->getCount(); $i2++) {

                    $obQuery = new QueryManager();
                    $obQuery->strartTransaction(__METHOD__);

                    $contasReceberVO = new ContasReceberFilterVO();
                    $contasReceberVO->codloja = $contasReceber->result[$i2]->codloja;
                    $contasReceberVO->codcliente = $contasReceber->result[$i2]->codcliente;
                    $contasReceberVO->codportador = $contasReceber->result[$i2]->codportador;

                    $banco = (new Bancos())->row("bancos", "codbanco", $contasReceberVO->codportador);

                    $boletoVO = new BoletosVO();
                    $boletoVO->codloja = $contasReceberVO->codloja;
                    $boletoVO->codbanco = $contasReceberVO->codportador;
                    $boletoVO->codcadastro = $contasReceberVO->codcliente;
                    $boletoVO->codgatewaypagamento = $banco->get("codgatewaypagamento");
                    $boletoVO->seunumero = $contasReceberVO->codcliente + $contasReceberVO->codportador + microtime(true);
                    $boletoVO->quantidadediascancelamento = $banco->get("diascancelamentoboleto");
                    $boletoVO->mensagem = $banco->get("mensagemboleto");
                    $boletoVO->tipomulta = $banco->get("tipomultaboleto");
                    $boletoVO->percmulta = $banco->get("percmultaboleto");
                    $boletoVO->valormulta = $banco->get("valormultaboleto");
                    $boletoVO->tipomora = $banco->get("tipomoraboleto");
                    $boletoVO->percmora = $banco->get("percmoraboleto");
                    $boletoVO->valormora = $banco->get("valormoraboleto");

                    $contaReceberCliente = new ContasReceber();
                    $contaReceberCliente->contasGerarBoletosAntecipados($contasReceberVO);

                    for ($i3 = 0; $i3 < getCounter($contaReceberCliente->result); $i3++) {
                        $boletoVO->valorboleto += $contaReceberCliente->result[$i3]->valorsaldo;
                        $boletoVO->datavencimento = $contaReceberCliente->result[$i3]->vencimento;
                        $boletoVO->contas[] = $contaReceberCliente->result[$i3]->codcontareceber;
                    }

                    $boletos = new Boletos();
                    $boletos->insertNew($boletoVO);

                    $obQuery = new QueryManager();
                    $obQuery->commitTransaction(__METHOD__);

                    $msg .= "Cliente {$boletoVO->codcadastro} gerado!<br>";

                }

            } catch (SequenceException $e) {
                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    /**
     * Metodo responsavel por gerar backups
     */
    public function executarFuncaoUsuario($function_name)
    {

        if (!LookProcess::check(__METHOD__)) {
            return LookProcess::MESSAGE;
        }

        $foca = $this->getFocaStores();

        /* Mensagem ao longo do processo */
        $msg = $this->buildCommandCron("cron-executar-funcao-usuario.php");

        // lista os cliente do foca
        for ($i = 0; $i < getCounter($foca->result); $i++) {

            try {

                $servidorVO = $this->prepareServidorVO($foca->result[$i]);
                $msg .= $this->prepareMsgHeader($servidorVO);

                $obQuery = new QueryManager($servidorVO);

                $msg .= "<strong>Status:</strong> " . $obQuery->isConnected() . "<br>";

                if (!$obQuery->isConnected()) {
                    throw new SequenceException("<strong>não foi possível conectar ao banco da loja.</strong> ");
                }

                /**
                 * Executa importação de pedidos padrões do sistema
                 */

                $func = $this->getUserFunction($function_name);

                if (!empty($func)) {
                    eval("{$func};");
                    $msg .= "Função executada com sucesso!<br>";
                } else {
                    $msg .= "Função não encontrada!<br>";
                }

            } catch (SequenceException $e) {

                $msg .= $e->getMessage();
            }

            if ($obQuery instanceof QueryManager) {
                $obQuery->dropInstanceConnection();
            }

            $msg .= "<br><hr>";
        }

        return $msg;

    }

    public function __destruct()
    {
        LookProcess::free();
    }

}

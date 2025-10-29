<?php

use \App\Tools\sms\models\Autenticacao;
use \App\Tools\sms\models\Destinatario;
use \App\Tools\sms\models\ListaSMS;
use \App\Tools\sms\models\SMS;
use \App\Tools\sms\services\EnviadorFactory;

class Notificacoes extends ADAO
{

    public $count_subscribes = 0;

    public $count_telefones = 0;

    /**
     * 1 = Externo para os navegadores dos sites
     * 2 = Interno somente sequence
     * 3 = Ambos
     */

    const DESTINO_EXTERNO = 1;
    const DESTINO_INTERNO = 2;
    const DESTINO_AMBOS = 3;

    /**
     * Channel
     * 1 = webpush notification
     * 2 = Email
     * 3 = SMS
     * 4 = Sonoro
     * 5 = App
     * 6 = Sequence
     */

    const CHANNEL_WEBPUSH = 1;
    const CHANNEL_EMAIL = 2;
    const CHANNEL_SMS = 3;
    const CHANNEL_SOUND = 4;
    const CHANNEL_APP = 5;
    const CHANNEL_SEQUENCE = 6;

    /**
     * Prioridades
     * 1 = Alto
     * 3 = Norml
     * 4 = Baixo
     */

    const PRIORIDADE_ALTA = 1;
    const PRIORIDADE_NORMAL = 2;
    const PRIORIDADE_BAIXA = 3;

    public function listarDadosAMF(NotificacoesFilterVO $dados = null)
    {

        $sql = " SELECT
                    n.codnotificacao as id,
				 	n.*,
                    (SELECT count(codnotificacao) FROM {$this->getSchema("files")} WHERE codnotificacao = n.codnotificacao ) AS anexos,
				 	(SELECT count(codtelefonenotificacao) FROM {$this->getSchema("telefonesnotificacoes")} WHERE codnotificacao = n.codnotificacao ) AS totaltelefones
				--	(SELECT count(codnotificacao) FROM {$this->getSchema("telefonesnotificacoes")} WHERE codnotificacao = n.codnotificacao and confirmacao=true) AS totalvisto,
				--	(SELECT count(codnotificacao) FROM {$this->getSchema("telefonesnotificacoes")} WHERE codnotificacao = n.codnotificacao and confirmacao=false) AS totalpendente
                   ";

        $sql .= $this->getFilter($dados);

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY titulo ASC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countData(NotificacoesFilterVO $dados = null)
    {

        $sql = " SELECT count(codnotificacao) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getFilter(NotificacoesFilterVO $dados = null)
    {
        $sql = " FROM  {$this->getSchema('notificacoes')} n WHERE reciclar = false ";

        if (!empty($dados->codnotificacao)) {
            $sql .= " AND n.codnotificacao = {$dados->codnotificacao} ";
        }

        if (!empty($dados->destino)) {
            $sql .= " AND n.destino = {$dados->destino} ";
        }

        if (!empty($dados->channel)) {
            $sql .= " AND n.channel = {$dados->channel} ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||titulo||mensagem||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->emailnotificationto)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||emailnotificationto||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->emailnotificationto}'))||'%' ";
        }

        if (!empty($dados->dataagendainicial)) {
            $sql .= " AND n.dataagenda >= '$dados->dataagendainicial}' ";
        }

        if (!empty($dados->dataagendafinal)) {
            $sql .= " AND n.dataagenda <= '{$dados->dataagendafinal}' ";
        }

        if (!empty($dados->dataenvioinicial)) {
            $sql .= " AND n.dataenvio >= '{$dados->dataenvioinicial}' ";
        }

        if (!empty($dados->dataenviofinal)) {
            $sql .= " AND n.dataenvio =< '{$dados->dataenviofinal}' ";
        }

        if (!empty($dados->dataterminoinicial)) {
            $sql .= " AND n.datatermino >= '{$dados->dataterminoinicial}' ";
        }

        if (!empty($dados->dataterminofinal)) {
            $sql .= " AND n.datatermino =< '{$dados->dataterminofinal}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND n.inativar = true ";
            } else {
                $sql .= " AND n.inativar = false ";
            }
        }

        return $sql;
    }

    // lista de notificacoes agendadas para disparos pelo sheduler */
    public function listarNotificacoesProgramadas(NotificacoesFilterVO $dados)
    {

        $sql = " SELECT
		*
		FROM {$this->getSchema("notificacoes")}  n
		WHERE n.reciclar = false
		AND n.dataenvio is null
        AND n.dataagenda <= cast({$dados->dataagenda} AS DATE)
        AND n.inativar = false ";

        if (!empty($dados->channel)) {
            $sql .= " AND n.channel = {$dados->channel} ";
        }

        if (!empty($dados->channels)) {
            $sql .= " AND n.channel in ({$dados->channels}) ";
        }

        $sql .= " ORDER BY n.codnotificacao ASC ";

        $sql .= " LIMIT 3 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(NotificacoesVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codnotificacao) AS proximocodigo
												FROM " . $obQuery->getSchema('notificacoes') . " a
												WHERE a.titulo is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  " . $obQuery->getSchema('notificacoes') . "(
            									codnotificacao, titulo)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codnotificacao),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('notificacoes'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(NotificacoesVO $dados)
    {

        //********************************************
        //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
        //********************************************
        // $obQuery = new QueryManager();
        //$obQuery->strartTransaction();

        $this->setTable($this->getSchema("notificacoes"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpushsubscription", $dados->codpushsubscription, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("destino", $dados->destino, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("prioridade", $dados->prioridade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("titulo", $dados->titulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("hashcontrol", $dados->hashcontrol, QueryManager::$tipo_char, $this->emptyRec);
        //$this -> setFieldAndValue("icon", $dados -> icon, QueryManager::$tipo_char, $this -> emptyRec);
        $this->setFieldAndValue("codpagina", $dados->codpagina, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("url", $dados->url, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataenvio", $dados->dataenvio, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaenvio", $dados->horaenvio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("dataagenda", $dados->dataagenda, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaagenda", $dados->horaagenda, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("datatermino", $dados->datatermino, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("emailnotificationto", $dados->emailnotificationto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("channel", $dados->channel, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codnotificacao", $dados->codnotificacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        //** Insert dos telefones nas notificacoes
        if (!empty($dados->telefones) && strlen($dados->dataenvio) > 3) {

            $TelefonesNotificacoesVO = new TelefonesNotificacoesVO();
            $TelefonesNotificacoesVO->codnotificacao = $dados->codnotificacao;
            $TelefonesNotificacoesVO->telefones = $dados->telefones;

            $TelefonesNotificacoes = new TelefonesNotificacoes();
            $TelefonesNotificacoes->inserirDadosAMF($TelefonesNotificacoesVO);

        }

        //$obQuery = new QueryManager();
        //$obQuery->commitTransaction(__METHOD__);

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(NotificacoesVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $NotificacoesVO = new NotificacoesVO();
                $NotificacoesVO->codnotificacao = $dados->selects[$i];
                $this->excluir($NotificacoesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Gerencia o envio das notificacoes, onde nao havendo dos dados de titulo etc,
     * precisara haver o codigo da notificacao para buscar no banco
     *
     * WARNING: este é um único metodo de envio de notificações do sistema,
     * somente por aqui deve ser enviadas as notificações
     */
    public function sendNotifications(NotificacoesVO $dados)
    {

        $dados->mandatoryProp(array("codnotificacao"));

        //********************************************
        //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
        //********************************************
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $notificacao = $this->row("notificacoes", "codnotificacao", $dados->codnotificacao);

        $notificacoesVO = new NotificacoesVO();
        $notificacoesVO->codnotificacao = $notificacao->getItem("codnotificacao");
        $notificacoesVO->codloja = $notificacao->getItem("codloja");
        $notificacoesVO->titulo = $notificacao->getItem("titulo");
        $notificacoesVO->mensagem = $notificacao->getItem("mensagem");
        $notificacoesVO->url = $notificacao->getItem("url");
        $notificacoesVO->codpushsubscription = $notificacao->getItem("codpushsubscription");
        $notificacoesVO->destino = $notificacao->getItem("destino");
        $notificacoesVO->emailnotificationto = $notificacao->getItem("emailnotificationto");
        $notificacoesVO->channel = $notificacao->getItem("channel");
        $notificacoesVO->prioridade = $notificacao->getItem("prioridade");

        // valida dados notificacao
        $notificacoesVO->mandatoryProp(array("codloja", "codnotificacao", "titulo", "mensagem"));

        // obtem dados da loja
        $loja = $this->row("lojas", "codloja", $notificacoesVO->codloja);

        // Se o detino foi 2 = sistema, entao use a regra dos paramentros para enviar as notificaçoes
        if ($notificacoesVO->channel == Notificacoes::CHANNEL_WEBPUSH) {

            if (empty($loja->getItem('publickey'))) {
                throw new SequenceException(" Não encontrado publickey na loja para disparo de push.");
            }

            if (empty($loja->getItem('privatekey'))) {
                throw new SequenceException(" Não encontrado privatekey na loja para disparo de push.");
            }

            $notificacoesVO->datatermino = $this->getCurrentDate();

            // Localizacao do icone da notificacao;
            $fotosCadastrosVO = new FotosCadastrosVO();
            $fotosCadastrosVO->codloja = $notificacoesVO->codloja;

            $fotosCadastros = new FotosCadastros();
            $fotosCadastros->listToServices($fotosCadastrosVO);

            $notificacoesVO->icon = $fotosCadastros->getItemNew("codfotocadastro");

            // Localizacao do icone da notificacao;
            $fotosCadastrosVO = new FotosCadastrosVO();
            $fotosCadastrosVO->codnotificacao = $notificacoesVO->codnotificacao;

            $fotosCadastros = new FotosCadastros();
            $fotosCadastros->listToServices($fotosCadastrosVO);
            $notificacoesVO->image = $fotosCadastros->getSimpleProp("codfotocadastro");

            if ($notificacoesVO->image != "") {
                $notificacoesVO->image = $this->setBase64Encode($notificacoesVO->image);
            }

            $notificacoesVO->mandatoryProp(array("icon"));

            // converte icon para encode 64
            $notificacoesVO->icon = $this->setBase64Encode($notificacoesVO->icon);

            // TTL time to live
            /* urgency
             * 0 | "high" | "urgent" - send urgent message immediately and wake up the user agent
             * 1 | "normal" - send opportunistically - send prior to expiration if no urgent messages are queued
             * 2 | "low" | "non-urgent" - send opportunistically - allow to expire if no urgent messages are queued
             */
            $defaultOptions = array('TTL' => 300, // defaults to 4 weeks
                'urgency' => 'normal', // protocol defaults to "normal"
                'topic' => 'new_event', // not defined by default,
                'batchSize' => 200, // defaults to 1000
            );

            $pushSubscriptionVO = new PushSubscriptionVO();
            $pushSubscriptionVO->codloja = $notificacoesVO->codloja;

            /* opcional, se houver endpoint, enviara para um unico destinatario*/
            $pushSubscriptionVO->codpushsubscription = $notificacoesVO->codpushsubscription;
            $pushSubscriptionVO->inativar = false;
            $pushSubscriptionVO->relacao = $notificacoesVO->destino;

            /*lista a inscricao desta loja*/
            $pushSubscription = new PushSubscription();
            $pushSubscription->listToServices($pushSubscriptionVO);

            $this->count_subscribes = $pushSubscription->countResults;

            // array of notifications
            $notifications = array();
            for ($i = 0; $i < $pushSubscription->countResults; $i++) {

                $public_key = $pushSubscription->result[$i]->publickey;
                $auth = $pushSubscription->result[$i]->auth;
                $endpoint = $pushSubscription->result[$i]->endpoint;

                if (empty($public_key)) {
                    throw new SequenceException("Public Key não informada na notificacao {$notificacoesVO->codnotificacao}.");
                }

                if (empty($auth)) {
                    throw new SequenceException("Auth não informado na notificacao {$notificacoesVO->codnotificacao}.");
                }

                if (empty($endpoint)) {
                    throw new SequenceException("Endpoint não informada na notificacao {$notificacoesVO->codnotificacao}.");
                }

                $payload = json_encode(array("title" => $notificacoesVO->titulo, "body" => $notificacoesVO->mensagem, "url" => $notificacoesVO->url, "icon" => $notificacoesVO->icon, "image" => $notificacoesVO->image));
                array_push($notifications, array('endpoint' => $endpoint, 'payload' => $payload, 'userPublicKey' => $public_key, 'userAuthToken' => $auth));

            }

            $auth = array('VAPID' => array('subject' => $loja->getItem('subject'), // can be a mailto: or your website address
                'publicKey' => $loja->getItem('publickey'), // (recommended) uncompressed public key P-256 encoded in Base64-URL
                'privateKey' => $loja->getItem('privatekey'), // (recommended) in fact the secret multiplier of the private key encoded in Base64-URL
            ));

            $webPush = new Minishlink\WebPush\WebPush($auth);

            // send multiple notifications with payload
            foreach ($notifications as $notification) {
                $webPush->sendNotification($notification['endpoint'], $notification['payload'], // optional (defaults null)
                    $notification['userPublicKey'], // optional (defaults null)
                    $notification['userAuthToken']// optional (defaults null)
                );
            }

            $result = $webPush->flush();
            //$result = array();

            if (is_array($result)) {

                $message = "";

                foreach ($result as $key => $value) {
                    // apresentou erros
                    //$message .= $value['message'];
                }

                if (!empty($message)) {
                    // preciso excluir os endoints errados.
                    //throw new SequenceException($message);
                }
            }
        }

        // Email
        if ($notificacoesVO->channel == Notificacoes::CHANNEL_EMAIL) {

            $notificacoesVO->datatermino = $this->getCurrentDate();
            $notificacoesVO->mandatoryProp(array("emailnotificationto", "prioridade"));

            // Check Attachments
            $filesVO = new FilesVO();
            $filesVO->codnotificacao = $notificacoesVO->codnotificacao;
            $filesVO->limite = 5;

            $files = new Files();
            $files->listToServices($filesVO);

            $attachment = array();

            for ($i = 0; $i < getCounter($files->result); $i++) {
                # code...

                $path = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $files->getItemNew("link", $i);

                $attachment[] = array("name" => $files->getItemNew("nome", $i), "path" => $path);

            }

            $content = view("workflows.workFlowNotifications", array('result_lojas' => $loja->getArray(), "title" => $notificacoesVO->titulo, "body" => $notificacoesVO->mensagem));

            // send mail to event admin
            $mailManager = new MailManager();
            if (!$mailManager->newSendMail($content, $notificacoesVO->titulo, $notificacoesVO->emailnotificationto, $notificacoesVO->codloja, $attachment, $notificacoesVO->prioridade)) {
                throw new SequenceException("Não foi possível enviar o email de notificação");
            }

        }

        // SMS
        if ($notificacoesVO->channel == Notificacoes::CHANNEL_SMS) {

            //$notificacoesVO -> datatermino = $this -> getCurrentDate();

            $telefonesNotificacoesVO = new TelefonesNotificacoesVO();
            $telefonesNotificacoesVO->codnotificacao = $notificacoesVO->codnotificacao;

            $telefonesNotificacoes = new TelefonesNotificacoes();
            $telefonesNotificacoes->listToSendSMS($telefonesNotificacoesVO);

            // check if numbers existis
            if (getCounter($telefonesNotificacoes->result) == 0) {
                throw new SequenceException("Não foi possível enviar SMS por falta de números de telefone");
            }

            $this->count_telefones = $telefonesNotificacoes->countResults;

            // list autenticação Gateway SMS
            $gatewaySMSVO = new GatewaySMSVO();
            $gatewaySMSVO->codloja = $notificacoesVO->codloja;

            $modelGatewaySMS = new GatewaySMS();
            $modelGatewaySMS->listToServices($gatewaySMSVO);

            if (getCounter($modelGatewaySMS->result) == 0) {
                throw new SequenceException("Não há gateways de SMS cadastrados para autenticação");
            }

            // Autenticação
            $autenticacao = new Autenticacao($modelGatewaySMS->get("usuario"), $modelGatewaySMS->get("senha"), $modelGatewaySMS->get("token"));

            //$autenticacao = new Autenticacao("desenvolvimento@goondesign.com.br", "q1w2e3r4", "eac6241a7555636f0143be742b547b27");

            // Criação da Lista de SMS
            $lista = new ListaSMS();

            // Itera na lista de SMS a lista da consulta no banco do Sequence
            foreach ($telefonesNotificacoes->result as $sms) {

                // Variaveis
                $lista->add(new SMS(new Destinatario($sms->numero, $sms->descricao), $telefonesNotificacoes->replaceVariablesTelefones($notificacoesVO->mensagem, $sms)));

            }

            // Factory Enviador
            $enviador = EnviadorFactory::create($autenticacao);

            // Envia a Lista de SMS
            $retorno = $enviador->enviarMultiplos($lista);

            if (!$retorno) {
                throw new SequenceException($enviador->getMensagensErro());
            }

            // Varre o retorno de reponse que podem ser vários numero de telefone.
            foreach ($retorno->get() as $itemResponse) {

                // Varre a lista de telefones nas notificaoces
                foreach ($telefonesNotificacoes->result as $phone) {

                    //dd($phone, $itemResponse->getSms()->getDestinatario()->getNumero());

                    // Compara o telefone com o telefone
                    if ($phone->numero == $itemResponse->getSms()->getDestinatario()->getNumero()) {

                        // $item->getSms()->getDestinatario()->getNome() - Nome do destinatário - String
                        // $item->getSms()->getDestinatario()->getMensagem() - Texto da Mensagem enviada - String
                        // $item->getPreco() - preço que custou para mandar o SMS - Float
                        // $item->getStatus() - Status do envio (criado, aguardando, enviado e entregue) - String
                        // $item->getDataStatus() - Data do último status no servidor - Timestamp

                        $protVOtelefonesNotificacoesVO = new TelefonesNotificacoesVO();
                        $protVOtelefonesNotificacoesVO->codnotificacao = $notificacoesVO->codnotificacao;
                        $protVOtelefonesNotificacoesVO->codtelefone = $phone->codtelefone;
                        $protVOtelefonesNotificacoesVO->providerid = $itemResponse->getId();
                        $protVOtelefonesNotificacoesVO->numero = $itemResponse->getSms()->getDestinatario()->getNumero();
                        $protVOtelefonesNotificacoesVO->status = $itemResponse->getStatus();
                        $protVOtelefonesNotificacoesVO->mensagem = $itemResponse->getSms()->getMensagem();

                        $telefonesNotificacoes->recordProtocolos($protVOtelefonesNotificacoesVO);

                    }

                }

            }

        }

        $this->checkNotificationsSent($notificacoesVO);
        //********************************************
        //**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
        //********************************************
        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    // Marca Notificaçao com já enviada
    public function checkNotificationsSent(NotificacoesVO $dados)
    {

        $alterNotificacoesVO = new NotificacoesVO();
        $alterNotificacoesVO->codnotificacao = $dados->codnotificacao;
        $alterNotificacoesVO->dataenvio = $this->getCurrentDate();
        $alterNotificacoesVO->horaenvio = $this->getCurrentTime();
        // não preenche se for SMS
        $alterNotificacoesVO->datatermino = $dados->datatermino;

        $modelNotificacoes = new Notificacoes();
        $modelNotificacoes->forceFieldsEmpty(false);
        $modelNotificacoes->alterarDadosAMF($alterNotificacoesVO);

    }

    // Verifica se o protocolo já sofreu troca de status.
    public function checkSMSProtocol()
    {

        // Busca telefone, pelo status diferente do ultimo da API
        $telefonesNotificacoesVO = new TelefonesNotificacoesVO();
        $telefonesNotificacoesVO->status = "entregue";

        // Busca todos os telefones das notificacoes não terminadas
        $telefonesNotificacoes = new TelefonesNotificacoes();
        $telefonesNotificacoes->getOnePhone($telefonesNotificacoesVO);

        if (getCounter($telefonesNotificacoes->result) > 0) {

            //********************************************
            //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
            //********************************************
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            // list autenticação Gateway SMS
            $gatewaySMSVO = new GatewaySMSVO();
            $gatewaySMSVO->codloja = $telefonesNotificacoes->get("codloja");

            $modelGatewaySMS = new GatewaySMS();
            $modelGatewaySMS->listToServices($gatewaySMSVO);

            if (getCounter($modelGatewaySMS->result) == 0) {
                throw new SequenceException("Não há gateways de SMS cadastrados para autenticação");
            }

            // Autenticação
            $autenticacao = new Autenticacao($modelGatewaySMS->get("usuario"), $modelGatewaySMS->get("senha"), $modelGatewaySMS->get("token"));

            // Consulta API
            $retorno = EnviadorFactory::create($autenticacao)->consultar($telefonesNotificacoes->get("providerid"));

            // troca status do SMS
            $telefonesNotificacoesVO = new TelefonesNotificacoesVO();
            $telefonesNotificacoesVO->codnotificacao = $telefonesNotificacoes->get("codnotificacao");
            $telefonesNotificacoesVO->providerid = $retorno->getId();
            $telefonesNotificacoesVO->status = $retorno->getStatus();
            //$telefonesNotificacoesVO -> mensagem = $retorno->getMensagem();

            $telefonesNotificacoes->changeStatus($telefonesNotificacoesVO);

            // check again to finally notificatioin
            $telefonesNotificacoes = new TelefonesNotificacoes();
            $telefonesNotificacoes->getOnePhone($telefonesNotificacoesVO);

            // não havendo mais telefones, finaliza notificacao
            if (getCounter($telefonesNotificacoes->result) == 0) {

                $notificacoesVO = new NotificacoesVO();
                $notificacoesVO->codnotificacao = $telefonesNotificacoesVO->codnotificacao;
                $notificacoesVO->datatermino = $this->getCurrentDate();

                $this->forceFieldsEmpty();
                $this->alterarDadosAMF($notificacoesVO);

            }

            //********************************************
            //**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
            //********************************************
            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        }

    }

    public function getNewVapidKey()
    {

        return Minishlink\WebPush\VAPID::createVapidKeys();
        // store the keys afterwards

    }

    /* Este metodo servirá apenas para as notificaçoes de cadastramento tanto de sites
     * quanto de internos do sistema
     * para isto é importante informar o codigo da loja para quem vem de site ou numedo de usuário para quem esta
     * denstro do sistema
     * Se codigo da loja for nulo, entao pega o codigo do parametro e informa o codigo do usuário*/
    public function createWellcomeNotify($endpoint, $codloja, $codusuario = null)
    {

        $title = "Obrigado visitante";
        $body = "Agradecemos por sua inscrição em nosso site, esteremos enviando notificaçoes de forma moderada para que você esteja sempre atualizado sobre nosso conteúdo.";

        $notificacoesVO = new NotificacoesVO();
        $notificacoesVO->codloja = $codloja;
        $notificacoesVO->destino = Notificacoes::DESTINO_EXTERNO;
        $notificacoesVO->codusuario = $codusuario;

        /* se houver codigo de usuário, enviar wellcome somente para este usuário*/
        if ($notificacoesVO->codusuario) {

            $notificacoesVO->url = DIRHOME;

            // enviado somente para os usuário do sistema, através do codigo do usuário
            $notificacoesVO->destino = Notificacoes::DESTINO_INTERNO;

            /* quando for para usuario interno, vamos tratar a mensagem */

            $title = 'Oi, ' . $this->queryManager->getRowByKey("usuarios", "codusuario", $codusuario)->get("nome");
            $body = "Agora você receberá as notificaçoes do sequence web, obrigado!";

        }

        /* campos obrigatorios de para uma notificaao de destino especifico*/
        $this->mandatoryPars(array($title, $body, $endpoint), "", __METHOD__);

        $notificacoesVO->titulo = $title;
        $notificacoesVO->mensagem = $body;

        /* faz a pesquisa atravez do endpoint para retornar o codigo da incricao*/
        $pushSubscriptionVO = new PushSubscriptionVO();
        $pushSubscriptionVO->codloja = $codloja;
        $pushSubscriptionVO->codusuario = $codusuario;
        $pushSubscriptionVO->endpoint = $endpoint;

        $pushSubscription = new PushSubscription();
        $pushSubscription->listToServices($pushSubscriptionVO);

        /*  para envio de wellcome e fundamental que o codigo da inscricao seja retornado */
        $notificacoesVO->codpushsubscription = $pushSubscription->getItemNew("codpushsubscription");

        $notificacoesVO->hashcontrol = $this->getIdHash($notificacoesVO->titulo . $notificacoesVO->mensagem . $pushSubscriptionVO->endpoint);

        $this->insertNewIten($notificacoesVO);

    }

    /* Este metodo servirá para enviar de mensagens ao usuarios do sistema
     * relaçao = 2*/
    public function newNotification($mensagem = "", $titulo = "", $destino = 2, $codloja = null, $codusuario = null, $email = "", $channel = 1, $telefones = array(), $attachments = array(), $url = "")
    {

        $title = "Obrigado Visitante";
        $body = "Agradecemos por sua inscrição em nosso site. Esteremos enviando notificações com conteúdos interessantes para que você esteja sempre atualizado sobre nosso site.";

        if (empty($url)) {
            $url = DIRHOME;
        }

        $notificacoesVO = new NotificacoesVO();
        $notificacoesVO->codloja = $codloja;
        $notificacoesVO->destino = $destino;
        $notificacoesVO->codusuario = $codusuario;
        $notificacoesVO->titulo = ($titulo == "" ? "Sequence Web" : $titulo);
        $notificacoesVO->mensagem = $mensagem;
        $notificacoesVO->url = $url;
        $notificacoesVO->channel = $channel;
        $notificacoesVO->telefones = $telefones;
        $notificacoesVO->emailnotificationto = $email;

        // Não havendo loja, pega pradrao foca
        if (empty($notificacoesVO->codloja)) {
            $notificacoesVO->codloja = $this->queryManager->getRowByKey("lojas", "codlojafoca", $this->getCodEmpresa())->get("codloja");
        }

        // Se houver codigo de usuário, então se trata
        // de um payment de um usuário do sequence
        if (!empty($notificacoesVO->codusuario)) {

            // enviado somente para os usuário do sistema, através do codigo do usuário
            $notificacoesVO->destino = Notificacoes::DESTINO_EXTERNO;

            // quando for para usuario interno, vamos tratar a mensagem
            $notificacoesVO->titulo = 'Oi, ' . $this->queryManager->getRowByKey("usuarios", "codusuario", $codusuario)->get("nome");

        }

        /* campos obrigatorios de para uma notificaao de destino especifico*/
        $notificacoesVO->mandatoryProp(array("mensagem", "titulo", "destino"));

        // by webush notification channel
        if ($notificacoesVO->channel == Notificacoes::CHANNEL_WEBPUSH) {

            // Faz a pesquisa atravez do endpoint para retornar o codigo da incricao
            $pushSubscriptionVO = new PushSubscriptionVO();
            $pushSubscriptionVO->codloja = $notificacoesVO->codloja;
            $pushSubscriptionVO->codusuario = $codusuario;
            $pushSubscriptionVO->relacao = $notificacoesVO->destino;

            $pushSubscriptionVO->mandatoryProp(array("relacao"));

            $pushSubscription = new PushSubscription();
            $pushSubscription->listToServices($pushSubscriptionVO);

            // se vai ser enviado para todos, nao tem encessidade de cadastrar codigo da subscricao
            //$notificacoesVO -> codpushsubscription = $pushSubscription -> getItemNew("codpushsubscription");
            $notificacoesVO->hashcontrol = $this->getIdHash($notificacoesVO->titulo . $notificacoesVO->mensagem . $notificacoesVO->channel . $notificacoesVO->codusuario . $pushSubscription->getSimpleProp("endpoint"));

        }

        // by email channel
        if ($notificacoesVO->channel == Notificacoes::CHANNEL_EMAIL) {

            if (empty($notificacoesVO->emailnotificationto)) {
                $notificacoesVO->emailnotificationto = $this->queryManager->getRowByKey("lojas", "codloja", $notificacoesVO->codloja)->get("email", false);
            }

            $notificacoesVO->hashcontrol = $this->getIdHash($notificacoesVO->titulo . $notificacoesVO->mensagem . $notificacoesVO->channel . $notificacoesVO->emailnotificationto);
        }

        // by SMS channel
        if ($notificacoesVO->channel == Notificacoes::CHANNEL_SMS) {

            if (getCounter($notificacoesVO->telefones) == 0) {
                throw new SequenceException("Não houve número telefones para inserir notificação de SMS.");
            }

            //$notificacoesVO->hashcontrol = $this->getIdHash($notificacoesVO->titulo . $notificacoesVO->mensagem . $notificacoesVO->channel . $notificacoesVO->emailnotificationto);

        }

        // by email channel
        if ($notificacoesVO->channel == Notificacoes::CHANNEL_SOUND) {
            $notificacoesVO->hashcontrol = $this->getIdHash($notificacoesVO->titulo . $notificacoesVO->mensagem . $notificacoesVO->channel . $notificacoesVO->destino);
        }

        $notificacoesVO = $this->insertNewIten($notificacoesVO);

        /**
         * Inlcusão de anexos quando houver
         */

        foreach ($attachments as $key => $value) {

            $obImag = new Imagens($value, $value);
            $obImag->justCopyFiles('_fl_' . $notificacoesVO->codnotificacao, DIRFILES, ConexaoPadrao::getSchema());

            $vo = new FilesVO();
            $vo->codnotificacao = $notificacoesVO->codnotificacao;

            $vo->link = $obImag->getNovoNome();
            $vo->nome = $obImag->getName();
            $vo->tamanho = $obImag->getTamanho();
            $vo->tipo = $obImag->getMime();

            $model = new Files();
            $model->inserirDadosAMF($vo);

        }

        return $notificacoesVO;

    }

    /**
     * Insert new produtc just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewIten(NotificacoesVO $dados)
    {

        $dados->mandatoryProp(array("titulo", "mensagem", "codloja"));

        //*********************************************
        //INSERE NOVA NOTIFICAÇAO E GERA PRÓXIMO CODIGO
        //*********************************************

        $notificacoes = new Notificacoes();

        $dados->dataagenda = ($dados->dataagenda == null ? $this->getCurrentDate() : $dados->dataagenda);
        $dados->horaagenda = ($dados->horaagenda == null ? $this->getCurrentTime() : $dados->horaagenda);

        /* verifica se a mensagem já existe com base no hash criado com os itens
         * isto é par evitar a redundancia de notificaçoes iguais */
        //$dados -> hashcontrol = $this -> getIdHash($dados -> titulo . $dados -> mensagem . $dados -> dataagenda);

        $dados->codnotificacao = $notificacoes->queryManager->getRowByKey("notificacoes", "hashcontrol", $dados->hashcontrol, false)->get("codnotificacao");

        if (empty($dados->codnotificacao)) {

            // //*********************************************
            // //INICIA A TRANSAÇÃO
            // //*********************************************
            // $obQuery = new QueryManager();
            // $obQuery->strartTransaction(__METHOD__);

            $dados->codnotificacao = (int) $notificacoes->inserirDadosAMF()->proximocodigo;

            if ($dados->codnotificacao == 0) {
                throw new SequenceException("Próximo codigo nao foi gerado - " . __LINE__);
            }

            $notificacoes->forceFieldsEmpty(false);
            $notificacoes->alterarDadosAMF($dados);

            // //*********************************************
            // //FINALIZA A TRANSAÇÃO
            // //*********************************************
            // $obQuery = new QueryManager();
            // $obQuery->commitTransaction(__METHOD__);
        }

        return $dados;

    }

    /**
     *
     */
    public function notifyMultiOrigins(NotificacoesVO $notificacoesVO, array $arr_publicacoes = null, array $arr_produtos = null)
    {

        $notificacoesVO->mandatoryProp(array("codloja"));

        //*********************************************
        //INICIA A TRANSAÇÃO
        //*********************************************
        //  $obQuery = new QueryManager();
        //  $obQuery->strartTransaction(__METHOD__);

        //*********************************************
        //LISTA LOJAS
        //*********************************************
        $lojaVO = new LojasVO();
        $lojaVO->codloja = $notificacoesVO->codloja;

        $lojas = new Lojas();
        $lojas->listarDadosAMF($lojaVO);

        // Cópia das imagens de publicações
        $obFotoCadastrosVO = new FotosCadastrosVO();

        //*********************************************
        // PUBLICACOES
        //*********************************************
        if (!empty($arr_publicacoes)) {

            $notificacoesVO->titulo = \ForceUTF8\Encoding::toUTF8($arr_publicacoes[0]->titulo);
            $notificacoesVO->mensagem = \ForceUTF8\Encoding::toUTF8($arr_publicacoes[0]->texto);
            $notificacoesVO->url = $arr_publicacoes[0]->link;

            // $obFotoCadastrosVO->codpublicacao = $arr_publicacoes[0]->codpublicacao;

        }

        //*********************************************
        // PRODUTOS
        //*********************************************
        if (!empty($arr_produtos)) {

            $notificacoesVO->titulo = \ForceUTF8\Encoding::toUTF8($arr_produtos[0]->descricao);
            $notificacoesVO->mensagem = \ForceUTF8\Encoding::toUTF8($arr_produtos[0]->observacao);

            if (!empty($arr_produtos[0]->link)) {
                $notificacoesVO->url = $arr_produtos[0]->link;
            }

            $obFotoCadastrosVO->codproduto = $arr_produtos[0]->codproduto;

        }

        $notificacoesVO->hashcontrol = $this->getIdHash($notificacoesVO->titulo . $notificacoesVO->mensagem . $notificacoesVO->channel . $notificacoesVO->destino);

        //*********************************************
        // COPIAR OS DADOS E ALTERA O REGISTRO DO NOVO INSERT
        //*********************************************
        $notificacoesVO->codloja = $lojas->get("codloja");
        $notificacoesVO->destino = Notificacoes::DESTINO_AMBOS;
        $notificacoesVO->channel = Notificacoes::CHANNEL_WEBPUSH;

        $notificacoes = new Notificacoes();
        $notificacoesVO = $notificacoes->insertNewIten($notificacoesVO);

        //dd($notificacoesVO);

        $obFotosCadastros = new FotosCadastros();
        $obFotosCadastros->listToServices($obFotoCadastrosVO);

        for ($iFot = 0; $iFot < $obFotosCadastros->getCount(); $iFot++) {

            $fotoNewsVO = new FotosCadastrosVO();
            $fotoNewsVO->codnotificacao = $notificacoesVO->codnotificacao;

            $imagemGd = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($iFot, 'fotogd')));
            $imagemGd->justCopyFiles("_gd_" . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
            $fotoNewsVO->fotogd = $imagemGd->getNovoNome();

            $imagemPq = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($iFot, 'fotopq')));
            $imagemPq->justCopyFiles("_pq_" . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
            $fotoNewsVO->fotopq = $imagemPq->getNovoNome();

            $fotoNewsVO->nome = $obFotosCadastros->getItem($iFot, 'nome');
            $fotoNewsVO->title = $obFotosCadastros->getItem($iFot, 'title');

            $fotosNews = new FotosCadastros();
            $fotosNews->cadastraImgNotificacoes($fotoNewsVO);

            break;

        }

        //*********************************************
        //FINALIZA A TRANSAÇÃO
        //*********************************************
        //$obQuery = new QueryManager();
        //$obQuery->commitTransaction(__METHOD__);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewBlock(NotificacoesVO $dados)
    {
        if (empty($dados->codnotificacao)) {
            $dados->codnotificacao = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codloja", "titulo", "codnotificacao"));

        $this->alterarDadosAMF($dados);

        return $dados->codnotificacao;

    }
    public function excluir(NotificacoesVO $dados)
    {
        $dados->mandatoryProp(array("codnotificacao"));

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codnotificacao = $dados->codnotificacao;

        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->excluirFotosPorGrupo($fotosCadastrosVO);

        $filesVO = new FilesVO();
        $filesVO->codnotificacao = $dados->codnotificacao;

        $files = new Files();
        $files->excluirFilesPorGrupo($filesVO);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("notificacoes")}
                                WHERE codnotificacao = {$dados->codnotificacao} ");

    }

    public function toggleInativar(NotificacoesVO $dados)
    {
        $dados->mandatoryProp(["codnotificacao", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("notificacoes"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codnotificacao", $dados->codnotificacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function listarDadosUnread(NotificacoesFilterVO $dados = null)
    {
        $sql = " SELECT
                    n.codnotificacao as id,
				 	n.*,
                    (SELECT count(codnotificacao) FROM {$this->getSchema("files")} WHERE codnotificacao = n.codnotificacao ) AS anexos,
				 	(SELECT count(codtelefonenotificacao) FROM {$this->getSchema("telefonesnotificacoes")} WHERE codnotificacao = n.codnotificacao ) AS totaltelefones
				--	(SELECT count(codnotificacao) FROM {$this->getSchema("telefonesnotificacoes")} WHERE codnotificacao = n.codnotificacao and confirmacao=true) AS totalvisto,
				--	(SELECT count(codnotificacao) FROM {$this->getSchema("telefonesnotificacoes")} WHERE codnotificacao = n.codnotificacao and confirmacao=false) AS totalpendente

                    FROM  {$this->getSchema('notificacoes')} n
				 	WHERE reciclar = false
                    AND n.datatermino IS NULL ";

        if (!empty($dados->codnotificacao)) {
            $sql .= " AND n.codnotificacao = {$dados->codnotificacao} ";
        }

        if (!empty($dados->destino)) {
            $sql .= " AND n.destino = {$dados->destino} ";
        }

        if (!empty($dados->channel)) {
            $sql .= " AND n.channel = {$dados->channel} ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||titulo||mensagem||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->emailnotificationto)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||emailnotificationto||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->emailnotificationto}'))||'%' ";
        }

        if (!empty($dados->dataagendainicial)) {
            $sql .= " AND n.dataagenda >= '$dados->dataagendainicial}' ";
        }

        if (!empty($dados->dataagendafinal)) {
            $sql .= " AND n.dataagenda >= '{$dados->dataagendafinal}' ";
        }

        if (!empty($dados->dataenvioinicial)) {
            $sql .= " AND n.dataenvio >= '{$dados->dataenvioinicial}' ";
        }

        if (!empty($dados->dataenviofinal)) {
            $sql .= " AND n.dataenvio =< '{$dados->dataenviofinal}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND n.inativar = true ";
            } else {
                $sql .= " AND n.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY titulo ASC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function setDataTermino(NotificacoesVO $dados)
    {
        $dados->mandatoryProp(["codnotificacao", "datatermino"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("notificacoes"));

        $this->setFieldAndValue("datatermino", $dados->datatermino, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codnotificacao", $dados->codnotificacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

}

<?php

class InteracoesTicketAtendimento extends ADAO
{

    public function listarDadosAMF(InteracoesTicketAtendimentoVO $dados = null)
    {
        $this->sql = " SELECT
			(SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = ita.codatendente) AS atendente,
            (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = ita.codatendenteatribuicao) AS atendenteatribuido,
            (SELECT descricao FROM {$this->getSchema('etapasmotivosticketsatendimentos')} WHERE codetapamotivoticketatendimento = ita.codetapamotivoticketatendimento) AS etapamotivo,
			sta.descricao AS status,
            sta.color AS statuscolor,
			ita.codinteracaoticketsatendimento AS id,
            ita.*
			FROM {$this->getSchema('interacoesticketsatendimento')} ita
            LEFT JOIN {$this->getSchema("statusticketsatendimento")} sta ON sta.codstatusticketatendimento = ita.codstatusticketatendimento
			WHERE 1 = 1 ";

        if (!empty($dados->codticketatendimento)) {
            $this->sql .= " AND ita.codticketatendimento = {$dados->codticketatendimento} ";
        }

        if (!empty($dados->codinteracaoticketsatendimento)) {
            $this->sql .= " AND ita.codinteracaoticketsatendimento = {$dados->codinteracaoticketsatendimento} ";
        }

        $this->sql .= " ORDER BY ita.codinteracaoticketsatendimento DESC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(InteracoesTicketAtendimentoVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codinteracaoticketsatendimento) AS proximocodigo
												FROM {$obQuery->getSchema('interacoesticketsatendimento')} a
												WHERE a.mensagem is null
												AND a.codinteracaoticketsatendimento is null ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('interacoesticketsatendimento')} (
            									codinteracaoticketsatendimento, mensagem)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codinteracaoticketsatendimento),0)) AS proximocodigo
												FROM {$obQuery->getSchema('interacoesticketsatendimento')}  ");

        return $obQuery->getCodigoRegistro();

    }

    public function alterarDadosAMF(InteracoesTicketAtendimentoVO $dados)
    {
        $this->setTable($this->getSchema("interacoesticketsatendimento"));

        $this->setFieldAndValue("codticketatendimento", $dados->codticketatendimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codatendente", $dados->codatendente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codatendenteatribuicao", $dados->codatendenteatribuicao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codstatusticketatendimento", $dados->codstatusticketatendimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datainteracao", $dados->datainteracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horainteracao", $dados->horainteracao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("comunicacaointerna", $dados->comunicacaointerna, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("codetapamotivoticketatendimento", $dados->codetapamotivoticketatendimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datalimite", $dados->datalimite, QueryManager::$tipo_data, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codinteracaoticketsatendimento", $dados->codinteracaoticketsatendimento);

        $this->update($this->getPreparedUpdateStatement());

        $this->atualizarTicket($dados);

        return $this->getObjetoDados();

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(InteracoesTicketAtendimentoVO $dados)
    {

        $this->lastOperation = QueryManager::$update_op;

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codinteracaoticketsatendimento)) {
            $dados->codinteracaoticketsatendimento = $this->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(array("codinteracaoticketsatendimento", "codticketatendimento", "mensagem"));

        $this->alterarDadosAMF($dados);

        if ($this->lastOperation == QueryManager::$insert_op) {
            $this->prepareNotification($dados);
        }

        $func = $this->getUserFunction("tkat002");

        if (!empty($func)) {
            eval("{$func};");
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        //return $dados;

        return $dados->codinteracaoticketsatendimento;

    }

    public function excluir(InteracoesTicketAtendimentoVO $dados)
    {
        $dados->mandatoryProp(array("codinteracaoticketsatendimento"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("interacoesticketsatendimento")} WHERE codinteracaoticketsatendimento = {$dados->codinteracaoticketsatendimento} ");
    }

    public function atualizarTicket(InteracoesTicketAtendimentoVO $dados)
    {

        $ticketVO = new TicketsAtendimentoVO();
        $ticketVO->codstatusticketatendimento = $dados->codstatusticketatendimento;
        $ticketVO->codticketatendimento = $dados->codticketatendimento;

        // Verifica se é conclusão e define a data de conclusão do ticket
        if ($ticketVO->codstatusticketatendimento == $this->getValParamForceFalse("codstatusticketatendimentopadraofinalizacao")) {
            $ticketVO->dataconclusao = $this->getCurrentDate();
            $ticketVO->horaconclusao = $this->getCurrentTime();
        }

        if (!empty($dados->datalimite)) {
            $ticketVO->datalimite = $dados->datalimite;
        }

        // Atribui ticket para outro atendente
        if (!empty($dados->codatendenteatribuicao)) {
            $ticketVO->codatendente = $dados->codatendenteatribuicao;
        }

        if (!empty($dados->codetapamotivoticketatendimento)) {
            $ticketVO->codetapamotivoticketatendimento = $dados->codetapamotivoticketatendimento;
        }

        if (!empty($dados->datalimite)) {
            $ticketVO->datalimite = $dados->datalimite;
        }

        $ticketModel = new TicketsAtendimento();
        $ticketModel->forceFieldsEmpty(false);
        $ticketModel->alterarDadosAMF($ticketVO);
    }

    public function listarDadosApi(InteracoesTicketAtendimentoVO $dados = null)
    {
        $this->sql = " SELECT
			(SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = ita.codatendente) AS atendente,
			(SELECT descricao FROM {$this->getSchema('statusticketsatendimento')} WHERE codstatusticketatendimento = ita.codstatusticketatendimento) AS status,
			ita.codinteracaoticketsatendimento AS id,
            ita.mensagem,
            ita.datainteracao,
            ita.horainteracao
			FROM {$this->getSchema('interacoesticketsatendimento')} ita
			WHERE ita.comunicacaointerna = false ";

        if (!empty($dados->codticketatendimento)) {
            $this->sql .= " AND ita.codticketatendimento = {$dados->codticketatendimento} ";
        }

        if (!empty($dados->codinteracaoticketsatendimento)) {
            $this->sql .= " AND ita.codinteracaoticketsatendimento = {$dados->codinteracaoticketsatendimento} ";
        }

        $this->sql .= " ORDER BY ita.codinteracaoticketsatendimento ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function insertNewApi(InteracoesTicketAtendimentoVO $dados)
    {

        $this->lastOperation = QueryManager::$update_op;

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codinteracaoticketsatendimento)) {
            $dados->codinteracaoticketsatendimento = $this->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(array("codinteracaoticketsatendimento", "codticketatendimento"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        if ($this->lastOperation == QueryManager::$insert_op) {
            $this->prepareNotification($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        //return $dados;

        return $dados->codinteracaoticketsatendimento;

    }

    // Notificação Novo Cadastro
    public function prepareNotification(InteracoesTicketAtendimentoVO $dados)
    {
        $dados->mandatoryProp(array("codinteracaoticketsatendimento", "codticketatendimento"));

        $ticketsatendimento = $this->row("ticketsatendimento", "codticketatendimento", $dados->codticketatendimento);
        $statusticketsatendimento = $this->row("statusticketsatendimento", "codstatusticketatendimento", $ticketsatendimento->get('codstatusticketatendimento'));

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $ticketsatendimento->get("codcliente");

        $cadastros = new Cadastros();
        $cadastros->listToServices($cadastrosVO);

        //$title = "↩ Nova interação no ticket Nº {$dados->codticketatendimento} de {$cadastros->get('nome')}";
        $title = "↩ Nova interação no ticket Nº {$ticketsatendimento->get("numero")} de {$cadastros->get('nome')}";

        if ($ticketsatendimento->get('codloja')) {

            $msg = "<strong>Assunto: {$ticketsatendimento->get('assunto')}</strong><br><br>";
            $msg .= "{$dados->mensagem}<br><br>";
            $msg = nl2br($msg);

            $msg .= "<br>";
            $msg .= "Status: <strong>{$statusticketsatendimento->get('descricao')}</strong>";
            $msg .= "<br>";

            $link = DIRHOME . "/admin/tickets/{$dados->codticketatendimento}";
            $link = '<a href="' . $link . '">Cliquei aqui para interagir no ticket</a>';

            $msg .= $link;

            $lojas = $this->row("lojas", "codloja", $ticketsatendimento->get('codloja'));

            $email = "";

            if (!empty($lojas->get("email"))) {
                $email .= $lojas->get("email") . ";";
            }

            if (!empty($ticketsatendimento->get('codatendente'))) {
                $fornecedor = $this->row("fornecedores", "codfornecedor", $ticketsatendimento->get('codatendente'));
                if (!empty($fornecedor->get("email"))) {
                    // Cria notificação para o cliente
                    $email .= $fornecedor->get("email") . ";";
                }
            }

            // Cria notificação para loja e atendente
            $this->createMailNotification($msg, $title, $email, $ticketsatendimento->get('codloja'));

            //dd($dados);

            if (!empty($cadastros->get("email")) && $this->getBoolean($dados->comunicacaointerna) == false) {
                $email = $cadastros->get("email") . ";";

                $msg = "<strong>Assunto: {$ticketsatendimento->get('assunto')}</strong><br><br>";
                $msg .= "{$dados->mensagem}<br><br>";

                $msg .= "<br>";
                $msg .= "Status: <strong>{$statusticketsatendimento->get('descricao')}</strong>";
                $msg .= "<br>";

                $link_painel = DOMAIN_PAINEL_CLIENTE . "tickets/{$dados->codticketatendimento}";
                $link_painel = '<a href="' . $link_painel . '">Cliquei aqui para interagir no ticket</a>';

                $msg .= $link_painel;

                // Cria notificação para o cliente
                $this->createMailNotification($msg, $title, $email, $ticketsatendimento->get('codloja'));
            }

        }

    }

}

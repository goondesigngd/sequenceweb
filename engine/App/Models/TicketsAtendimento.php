<?php

class TicketsAtendimento extends ADAO
{

    public function listarDadosAMF(TicketsAtendimentoFilterVO $dados = null)   
    {
        $sql = " SELECT ta.codticketatendimento as id,
                            (SELECT count(codfile) FROM {$this->getSchema("files")} WHERE ta.codticketatendimento = codticketatendimento ) AS qtdfiles,
                            f.razao AS atendente,
                            c.nome AS cliente,
                            (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = ta.codatendenteinicial ) AS atendenteinicial,
                            (SELECT dta.descricao FROM {$this->getSchema("departamentosticketatendimento")} dta WHERE dta.coddepartamentoticketatendimento = ta.coddepartamentoticketatendimento ) AS departamento,
                            (SELECT descricao FROM {$this->getSchema("motivosticketsatendimento")} m WHERE m.codmotivoticketatendimento = ta.codmotivoticketatendimento ) AS motivoticketatendimento,
                            (SELECT descricao FROM {$this->getSchema('etapasmotivosticketsatendimentos')} WHERE codetapamotivoticketatendimento = ta.codetapamotivoticketatendimento) AS etapamotivo,
                            sta.descricao AS status,
                            sta.color AS statuscolor,
                            ta.*". $this->filter($dados);


        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY ta.dataabertura DESC, ta.horaabertura DESC, ta.prioridade ";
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



    public function countData(TicketsAtendimentoFilterVO $dados = null)  
    {
        $sql = " SELECT count(codticketatendimento)  " . $this->filter($dados);

        parent::select($sql);
        return parent::getObjetoDados();
    }



    private function filter(TicketsAtendimentoFilterVO $dados = null)  
    {

        $sql = "  FROM {$this->getSchema('ticketsatendimento')} ta 
                  LEFT JOIN {$this->getSchema("statusticketsatendimento")} sta ON sta.codstatusticketatendimento = ta.codstatusticketatendimento
                  LEFT JOIN {$this->getSchema("fornecedores")} f ON f.codfornecedor = ta.codatendente 
                  LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = ta.codcliente 
                  WHERE 1=1 ";


        if (!empty($dados->codticketatendimento)) {
            $sql .= " AND ta.codticketatendimento = {$dados->codticketatendimento} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND ta.codticketatendimento = {$dados->id} ";
        }

        if (!empty($dados->tagsticketsatendimento)) {
            $sql .= " AND " . $dados->inForMultiSelect("ta.tagsticketsatendimento", $dados->tagsticketsatendimento);
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND ta.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->coddepartamentoticketatendimento)) {
            $sql .= " AND ta.coddepartamentoticketatendimento = {$dados->coddepartamentoticketatendimento} ";
        }

        if (!empty($dados->codstatusticketatendimento)) {
            $sql .= " AND ta.codstatusticketatendimento = {$dados->codstatusticketatendimento} ";
        }

        if (!empty($dados->codatendente)) {
            $sql .= " AND ta.codatendente = {$dados->codatendente} ";
        }

        if (!empty($dados->codatendenteinicial)) {
            $sql .= " AND ta.codatendenteinicial = {$dados->codatendenteinicial} ";
        }

        if (!empty($dados->prioridade)) {
            $sql .= " AND ta.prioridade = {$dados->prioridade} ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(ta.numero,'')||coalesce(ta.mensagem,'')||' '||coalesce(ta.assunto,'')||coalesce(c.nome,'')||coalesce(f.razao,'')||' '))
			            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->assunto)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ta.assunto||' '))
        ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->assunto}'))||'%' ";
        }

        if (!empty($dados->numero)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ta.numero||' '))
        ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->numero}'))||'%' ";
        }

        if (!empty($dados->mensagem)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ta.mensagem||' '))
        ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->mensagem}'))||'%' ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $sql .= " AND ta.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $sql .= " AND ta.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        if (!empty($dados->dataconclusaoinicial)) {
            $sql .= " AND ta.dataconclusao >= '{$dados->dataconclusaoinicial}' ";
        }

        if (!empty($dados->dataconclusaofinal)) {
            $sql .= " AND ta.dataconclusao <= '{$dados->dataconclusaofinal}' ";
        }

        return $sql;

    }




    public function inserirDadosAMF(TicketsAtendimentoVO $dados = null)
    {

        $this->setTable($this->getSchema("ticketsatendimento"));
        $this->setFieldAndValue("dataabertura", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setFieldAndValue("horaabertura", $this->getCurrentTime(), QueryManager::$tipo_time);
        $this->setFieldAndValue("numero", $this->compositeToken(4, 3, "TK"), QueryManager::$tipo_char);
        $this->setReturningFields(array("codticketatendimento"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());

    }




    public function alterarDadosAMF(TicketsAtendimentoVO $dados)
    {

        $this->setTable($this->getSchema("ticketsatendimento"));
        $this->setFieldAndValue("dataabertura", $dados->dataabertura, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("horaabertura", $dados->horaabertura, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataconclusao", $dados->dataconclusao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaconclusao", $dados->horaconclusao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("assunto", $dados->assunto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("coddepartamentoticketatendimento", $dados->coddepartamentoticketatendimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codstatusticketatendimento", $dados->codstatusticketatendimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codatendente", $dados->codatendente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codmotivoticketatendimento", $dados->codmotivoticketatendimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codatendenteinicial", $dados->codatendenteinicial, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("prioridade", $dados->prioridade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codetapamotivoticketatendimento", $dados->codetapamotivoticketatendimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datalimite", $dados->datalimite, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("tagsticketsatendimento", $dados->tagsticketsatendimento, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codticketatendimento", $dados->codticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }




    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(TicketsAtendimentoVO $dados)
    {

        $this->lastOperation = QueryManager::$update_op;

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codticketatendimento)) {
            $dados->codticketatendimento = $this->inserirDadosAMF()->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
            $dados->mandatoryProp(array("codloja", "assunto", "mensagem", "codcliente", "dataabertura", "horaabertura"));

            if (!empty($dados->codmotivoticketatendimento)) {

                $etapasMotivosTicketsAtendimentosVO = new EtapasMotivosTicketsAtendimentosVO();
                $etapasMotivosTicketsAtendimentosVO->codmotivoticketatendimento = $dados->codmotivoticketatendimento;

                $etapasMotivosTicketsAtendimentos = new EtapasMotivosTicketsAtendimentos();
                $etapasMotivosTicketsAtendimentos->getFirstFromMotive($etapasMotivosTicketsAtendimentosVO);

                $dados->codetapamotivoticketatendimento = $etapasMotivosTicketsAtendimentos->getItemNew("codetapamotivoticketatendimento");
            }

        }

        $dados->mandatoryProp(array("codticketatendimento"));

        $this->alterarDadosAMF($dados);

        if ($this->lastOperation == QueryManager::$insert_op) {
            $this->prepareNotification($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados;

    }



    public function excluir(TicketsAtendimentoVO $dados)
    {
        $dados->mandatoryProp(array("codticketatendimento"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("ticketsatendimento")} WHERE codticketatendimento = {$dados->codticketatendimento} ");
    }



    public function toggleInativar(TicketsAtendimentoVO $dados)
    {
        $dados->mandatoryProp(["codticketatendimento", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("ticketsatendimento"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codticketatendimento", $dados->codticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }


    // Notificação Novo Cadastro
    public function prepareNotification(TicketsAtendimentoVO $dados)
    {
        $dados->mandatoryProp(array("codticketatendimento", "codloja"));

        $ticketsatendimento = $this->row("ticketsatendimento", "codticketatendimento", $dados->codticketatendimento);
        $atendente = $this->row("fornecedores", "codfornecedor", $ticketsatendimento->get('codatendente'));
        $statusticketsatendimento = $this->row("statusticketsatendimento", "codstatusticketatendimento", $ticketsatendimento->get('codstatusticketatendimento'));

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $ticketsatendimento->get("codcliente");

        $cadastros = new Cadastros();
        $cadastros->listToServices($cadastrosVO);

        //$title = "🔔 Novo Ticket de Atendimento Nº {$dados->codticketatendimento} de {$cadastros->get('nome')}";
        $title = "🔔 Novo Ticket de Atendimento Nº {$ticketsatendimento->get("numero")} de {$cadastros->get('nome')}";

        if ($ticketsatendimento->get('codloja')) {

            $msg = "Assunto: {$ticketsatendimento->get('assunto')} <br><br>";
            $msg .= "{$ticketsatendimento->get('mensagem')}<br><br>";
            $msg = nl2br($msg);

            $msg .= "<br>";
            $msg .= "Atendente: <strong>{$atendente->get('razao')}</strong>";
            $msg .= "<br>";
            $msg .= "Status: <strong>{$statusticketsatendimento->get('descricao')}</strong>";
            $msg .= "<br>";

            $link = DIRHOME . "/admin/tickets/{$dados->codticketatendimento}";
            $link = '<a href="' . $link . '">Cliquei aqui para ver o ticket</a>';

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

            if (!empty($cadastros->get("email"))) {

                $email = $cadastros->get("email") . ";";

                $msg = "Assunto: {$ticketsatendimento->get('assunto')} <br><br>";
                $msg .= "{$ticketsatendimento->get('mensagem')}<br><br>";
                $msg = nl2br($msg);

                $msg .= "<br>";
                $msg .= "Atendente: <strong>{$atendente->get('razao')}</strong>";
                $msg .= "<br>";
                $msg .= "Status: <strong>{$statusticketsatendimento->get('descricao')}</strong>";
                $msg .= "<br>";

                $link_painel = DOMAIN_PAINEL_CLIENTE . "tickets/{$dados->codticketatendimento}";
                $link_painel = '<a href="' . $link_painel . '">Clique aqui para ver o ticket</a>';

                $msg .= $link_painel;

                // Cria notificação para o cliente
                $this->createMailNotification($msg, $title, $email, $ticketsatendimento->get('codloja'));
            }

        }

    }




    public function insertNewApi(TicketsAtendimentoApiVO $dados)
    {

        $this->lastOperation = QueryManager::$update_op;

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codticketatendimento)) {
            $dados->codticketatendimento = $this->inserirDadosAMF()->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;

            if (!empty($dados->codmotivoticketatendimento)) {

                $etapasMotivosTicketsAtendimentosVO = new EtapasMotivosTicketsAtendimentosVO();
                $etapasMotivosTicketsAtendimentosVO->codmotivoticketatendimento = $dados->codmotivoticketatendimento;

                $etapasMotivosTicketsAtendimentos = new EtapasMotivosTicketsAtendimentos();
                $etapasMotivosTicketsAtendimentos->getFirstFromMotive($etapasMotivosTicketsAtendimentosVO);

                $dados->codetapamotivoticketatendimento = $etapasMotivosTicketsAtendimentos->getItemNew("codetapamotivoticketatendimento", 0, false);
            }

            $func = $this->getUserFunction("tkat001");

            if (!empty($func)) {
                eval("{$func};");
            }

        }

        $dados->mandatoryProp(array("codloja", "assunto", "mensagem", "codcliente", "dataabertura", "horaabertura", "codticketatendimento"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        if ($this->lastOperation == QueryManager::$insert_op) {
            $this->prepareNotification($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados;

    }




    public function listarDadosDashboardPorStatus(TicketsAtendimentoVO $dados = null)
    {
        $sql = " SELECT s.descricao AS status, count(*) AS qtdtickets
                    FROM {$this->getSchema('ticketsatendimento')} t
                    LEFT JOIN {$this->getSchema('statusticketsatendimento')} s ON s.codstatusticketatendimento = t.codstatusticketatendimento
                    WHERE t.codstatusticketatendimento IS NOT NULL ";

        if (!empty($dados->dataaberturainicial)) {
            $sql .= " AND t.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $sql .= " AND t.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        if (!empty($dados->codatendente)) {
            $sql .= " AND t.codatendente = {$dados->codatendente} ";
        }

        $sql .= " GROUP BY status ";

        parent::select($sql);

        return parent::getObjetoDados();
    }




    public function listarDadosDashboardPorAtendente(TicketsAtendimentoVO $dados = null)
    {
        $sql = " SELECT f.razao AS atendente, count(*) AS qtdtickets
                    FROM {$this->getSchema('ticketsatendimento')} t
                    LEFT JOIN {$this->getSchema('fornecedores')} f ON f.codfornecedor = t.codatendente
                    WHERE t.codatendente IS NOT NULL
                    GROUP BY atendente";

        parent::select($sql);

        return parent::getObjetoDados();
    }



    public function listarDadosDashboardPorDepartamento(TicketsAtendimentoVO $dados = null)
    {
        $sql = " SELECT d.descricao AS departamento, count(*) AS qtdtickets
                    FROM {$this->getSchema('ticketsatendimento')} t
                    LEFT JOIN {$this->getSchema('departamentosticketatendimento')} d ON d.coddepartamentoticketatendimento = t.coddepartamentoticketatendimento
                    WHERE t.coddepartamentoticketatendimento IS NOT NULL
                    GROUP BY departamento";

        parent::select($sql);

        return parent::getObjetoDados();
    }



    public function listarDadosToApi(TicketsAtendimentoVO $dados = null)
    {

        $sql = " SELECT ta.codticketatendimento as id,
                            (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = ta.codatendente ) AS atendente,
                            (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = ta.codatendenteinicial ) AS atendenteinicial,
                            (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = ta.codcliente ) AS cliente,
                            (SELECT dta.descricao FROM {$this->getSchema("departamentosticketatendimento")} dta WHERE dta.coddepartamentoticketatendimento = ta.coddepartamentoticketatendimento ) AS departamento,
                            (SELECT sta.descricao FROM {$this->getSchema("statusticketsatendimento")} sta WHERE sta.codstatusticketatendimento = ta.codstatusticketatendimento ) AS status,
                            (SELECT descricao FROM {$this->getSchema("motivosticketsatendimento")} m WHERE m.codmotivoticketatendimento = ta.codmotivoticketatendimento ) AS motivoticketatendimento,
                            (SELECT descricao FROM {$this->getSchema('etapasmotivosticketsatendimentos')} WHERE codetapamotivoticketatendimento = ta.codetapamotivoticketatendimento) AS etapamotivo,
                            ta.*
                            FROM {$this->getSchema('ticketsatendimento')} ta
                            WHERE 1=1 ";

        if (!empty($dados->codticketatendimento)) {
            $sql .= " AND ta.codticketatendimento = {$dados->codticketatendimento} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND ta.codticketatendimento = {$dados->id} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND ta.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->coddepartamentoticketatendimento)) {
            $sql .= " AND ta.coddepartamentoticketatendimento = {$dados->coddepartamentoticketatendimento} ";
        }

        if (!empty($dados->codstatusticketatendimento)) {
            $sql .= " AND ta.codstatusticketatendimento = {$dados->codstatusticketatendimento} ";
        }

        if (!empty($dados->codatendente)) {
            $sql .= " AND ta.codatendente = {$dados->codatendente} ";
        }

        if (!empty($dados->codatendenteinicial)) {
            $sql .= " AND ta.codatendenteinicial = {$dados->codatendenteinicial} ";
        }

        if (!empty($dados->prioridade)) {
            $sql .= " AND ta.prioridade = {$dados->prioridade} ";
        }

        if (!empty($dados->assunto)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ta.assunto||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->assunto}'))||'%' ";
        }

        if (!empty($dados->mensagem)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ta.mensagem||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->mensagem}'))||'%' ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $sql .= " AND ta.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $sql .= " AND ta.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        if (!empty($dados->dataconclusaoinicial)) {
            $sql .= " AND ta.dataconclusao >= '{$dados->dataconclusaoinicial}' ";
        }

        if (!empty($dados->dataconclusaofinal)) {
            $sql .= " AND ta.dataconclusao <= '{$dados->dataconclusaofinal}' ";
        }

        $sql .= " ORDER BY ta.codstatusticketatendimento ASC, ta.codticketatendimento DESC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(TicketsAtendimentoVO $dados = null)
    {

        $sql = " SELECT count(ta.codticketatendimento) FROM {$this->getSchema('ticketsatendimento')} ta WHERE 1=1 ";

        if (!empty($dados->codticketatendimento)) {
            $sql .= " AND ta.codticketatendimento = {$dados->codticketatendimento} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND ta.codticketatendimento = {$dados->id} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND ta.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->coddepartamentoticketatendimento)) {
            $sql .= " AND ta.coddepartamentoticketatendimento = {$dados->coddepartamentoticketatendimento} ";
        }

        if (!empty($dados->codstatusticketatendimento)) {
            $sql .= " AND ta.codstatusticketatendimento = {$dados->codstatusticketatendimento} ";
        }

        if (!empty($dados->codatendente)) {
            $sql .= " AND ta.codatendente = {$dados->codatendente} ";
        }

        if (!empty($dados->codatendenteinicial)) {
            $sql .= " AND ta.codatendenteinicial = {$dados->codatendenteinicial} ";
        }

        if (!empty($dados->prioridade)) {
            $sql .= " AND ta.prioridade = {$dados->prioridade} ";
        }

        if (!empty($dados->assunto)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ta.assunto||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->assunto}'))||'%' ";
        }

        if (!empty($dados->mensagem)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ta.mensagem||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->mensagem}'))||'%' ";
        }

        if (!empty($dados->numero)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ta.numero||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->numero}'))||'%' ";
        }

        if (!empty($dados->dataaberturainicial)) {
            $sql .= " AND ta.dataabertura >= '{$dados->dataaberturainicial}' ";
        }

        if (!empty($dados->dataaberturafinal)) {
            $sql .= " AND ta.dataabertura <= '{$dados->dataaberturafinal}' ";
        }

        if (!empty($dados->dataconclusaoinicial)) {
            $sql .= " AND ta.dataconclusao >= '{$dados->dataconclusaoinicial}' ";
        }

        if (!empty($dados->dataconclusaofinal)) {
            $sql .= " AND ta.dataconclusao <= '{$dados->dataconclusaofinal}' ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }


    public function listToReport(TicketsAtendimentoFilterVO $dados)
    {

        $sql = " SELECT ta.*,
        (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = ta.codatendente ) AS atendente,
        (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = ta.codatendenteinicial ) AS atendenteinicial,
        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = ta.codloja ) AS loja,
        (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = ta.codcliente ) AS cliente,
        (SELECT descricao FROM {$this->getSchema('departamentosticketatendimento')} WHERE coddepartamentoticketatendimento = ta.coddepartamentoticketatendimento ) AS departamentosticketatendimento,
        (SELECT descricao FROM {$this->getSchema("motivosticketsatendimento")} m WHERE ta.codmotivoticketatendimento = codmotivoticketatendimento ) AS motivoticketatendimento,
        (SELECT descricao FROM {$this->getSchema('etapasmotivosticketsatendimentos')} WHERE ta.codetapamotivoticketatendimento = codetapamotivoticketatendimento) AS etapamotivo, 
        (SELECT descricao FROM {$this->getSchema('statusticketsatendimento')} WHERE ta.codstatusticketatendimento = codstatusticketatendimento) AS statusticketsatendimento "
        . $this->filter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

}

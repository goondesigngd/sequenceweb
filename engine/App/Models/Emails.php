<?php

class Emails extends ADAO
{

    public function listarDadosAMF(EmailsVO $dados = null)
    {

        // Acrescentado o distinct no intuito de não permitir a repetição dos emails
        // nas listas em geral do sistema, inclusive no filtro de newsletter.

        $sql = " SELECT * FROM

        (SELECT
		distinct on (e.email) email as emailcad,
		e.*,
		e.codemail as id,
        (SELECT razao FROM {$this->getSchema("lojas")} WHERE codloja = e.codloja ) AS loja,
        ge.descricao AS grupoemail
		FROM {$this->getSchema("emails")} e
		INNER JOIN {$this->getSchema("grupoemails")} ge ON ge.codgrupoemail = e.codgrupoemail
		WHERE e.reciclar = false
		AND ge.reciclar = false ";

        if (!empty($dados->email)) {
            $sql .= " AND (e.email ILIKE '%{$dados->email}%' or e.descricao ILIKE '%{$dados->email}%') ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND (e.email ILIKE '%{$dados->descricao}%' or e.descricao ILIKE '%{$dados->descricao}%') ";
        }

        if (!empty($dados->codgrupoemail)) {
            $sql .= " AND e.codgrupoemail =  {$dados->codgrupoemail} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->codemail)) {
            $sql .= " AND e.codemail = {$dados->codemail} ";
        }

        if (!empty($dados->datacadastroinicial)) {
            $sql .= " AND e.datacadastro >= '{$dados->datacadastroinicial}' ";
        }

        if (!empty($dados->datacadastrofinal)) {
            $sql .= " AND e.datacadastro <= '{$dados->datacadastrofinal}' ";
        }

        if (!empty($dados->dataalteracaoinicial)) {
            $sql .= " AND e.dataalteracao >= '{$dados->dataalteracaoinicial}' ";
        }

        if (!empty($dados->dataalteracaofinal)) {
            $sql .= " AND e.dataalteracao <= '{$dados->dataalteracaofinal}' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(e.descricao,'')||coalesce(e.email,'')||coalesce(ge.descricao,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND e.inativar = true ";
            } else {
                $sql .= " AND e.inativar = false ";
            }
        }

        $sql .= ") AS emails ";

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY email ASC ";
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

    /**
     * Trás somente os emails apropriados que:
     *  > Não estiveram descadastrados
     *  > Não estiverem em quarentena
     *  >
     */
    public function appropriateMails(EmailsVO $dados)
    {

        $dados->email = trim($dados->email);
        $dados->descricao = trim($dados->descricao);

        // Acrescentado o distinct no intuito de não permitir a repetição dos emails
        // nas listas em geral do sistema, inclusive no filtro de newsletter.

        $sql = " SELECT
		distinct on (e.email) email,
		e.*,
		ge.descricao AS grupoemail
		FROM {$this->getSchema("emails")} e
		INNER JOIN {$this->getSchema("grupoemails")} ge ON ge.codgrupoemail = e.codgrupoemail
		WHERE e.reciclar = false
        AND e.inativar = false
        AND ge.reciclar = false
        AND ge.inativar = false
        AND e.descadastro = false ";

        if (!empty($dados->email)) {
            $sql .= " AND (e.email ILIKE '%{$dados->email}%' or e.descricao ILIKE '%{$dados->email}%') ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND (e.email ILIKE '%{$dados->descricao}%' or e.descricao ILIKE '%{$dados->descricao}%') ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->codgrupoemail)) {
            $sql .= " AND e.codgrupoemail =  {$dados->codgrupoemail} ";
        }

        if (!empty($dados->codemail)) {
            $sql .= " AND e.codemail = {$dados->codemail} ";
        }

        if (!empty($dados->codnewsletter)) {
            //$sql .= " AND e.codemail NOT IN ( SELECT en.codemail FROM {$this->getSchema("emailsnewsletters")} en WHERE en.codnewsletter = {$dados->codnewsletter} ) ";
        }

        $sql .= " ORDER BY e.email ASC ";

        //if (!empty($dados->limite)) {
        //$sql .= " LIMIT {$dados->limite}";
        //}

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataAppropriateMails(EmailsVO $dados)
    {

        // Acrescentado o distinct no intuito de não permitir a repetição dos emails
        // nas listas em geral do sistema, inclusive no filtro de newsletter.
        $sql = " SELECT count(*) FROM (SELECT
		distinct on (e.email) email as emailcad,
		e.*,
		ge.descricao AS grupoemail
		FROM {$this->getSchema("emails")} e
		INNER JOIN {$this->getSchema("grupoemails")} ge ON ge.codgrupoemail = e.codgrupoemail
		WHERE e.reciclar = false
        AND e.inativar = false
        AND ge.reciclar = false
        AND ge.inativar = false
        AND e.descadastro = false ";

        if (!empty($dados->email)) {
            $sql .= " AND (e.email ILIKE '%{$dados->email}%' or e.descricao ILIKE '%{$dados->email}%') ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND (e.email ILIKE '%{$dados->descricao}%' or e.descricao ILIKE '%{$dados->descricao}%') ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->codgrupoemail)) {
            $sql .= " AND e.codgrupoemail =  {$dados->codgrupoemail} ";
        }

        if (!empty($dados->codemail)) {
            $sql .= " AND e.codemail = {$dados->codemail} ";
        }

        $sql .= " ) AS x ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(EmailsVO $dados = null)
    {

        $this->sql = " SELECT
		e.*,
        e.codemail as id,
		ge.descricao AS grupoemail
		FROM {$this->getSchema("emails")} e
		INNER JOIN {$this->getSchema("grupoemails")} ge ON ge.codgrupoemail = e.codgrupoemail
		WHERE e.reciclar = false
		AND ge.reciclar = false ";

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->email)) {
            $this->sql .= " AND (e.email ILIKE '%{$dados->email}%' or e.descricao ILIKE '%{$dados->email}%') ";
            $this->lock = false;
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND (e.email ILIKE '%{$dados->descricao}%' or e.descricao ILIKE '%{$dados->descricao}%') ";
            $this->lock = false;
        }

        if (!empty($dados->codgrupoemail)) {
            $this->sql .= " AND e.codgrupoemail =  {$dados->codgrupoemail} ";
            $this->lock = false;
        }

        if (!empty($dados->codemail)) {
            $this->sql .= " AND e.codemail = {$dados->codemail} ";
            $this->lock = false;
        }

        // se nao tiver filtro, trava!
        if ($this->lock) {
            $this->sql .= " AND e.codemail = 0 ";
        }

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if ($dados->limite > 0) {
            $this->sql .= " limit {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function getListToDashboard(EmailsVO $dados = null)
    {

        $sql = " SELECT count(codemail) as total
        FROM {$this->getSchema('emails')}
        WHERE reciclar = false ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listarEmailsToBounce(EmailsVO $dados)
    {

        $this->sql = " Select
				e.*
				FROM {$this->getSchema("emails")} e
				WHERE e.reciclar = false  ";

        if (!empty($dados->email)) {
            $this->sql .= " AND trim(e.email) ILIKE trim('{$dados->email}') ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND e.codemail = 0";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosImport(EmailsVO $dados = null)
    {

        $sql = " SELECT
		e.*
		FROM {$this->getSchema("emails")} e
		WHERE e.reciclar = false
		";

        if (!empty($dados->email)) {
            $sql .= " AND e.email ILIKE '{$dados->email}' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->codgrupoemail)) {
            $sql .= " AND e.codgrupoemail = {$dados->codgrupoemail} ";
        }

        if (!empty($dados->codemail)) {
            $sql .= " AND e.codemail = {$dados->codemail} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EmailsVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codemail) AS proximocodigo
												FROM {$obQuery->getSchema("emails")} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("emails")}(
            									codemail, descricao,datacadastro, hash)
    											VALUES (null,null, CURRENT_DATE,'{$this->compositeToken()}') ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codemail),0)) AS proximocodigo
												FROM {$obQuery->getSchema("emails")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(EmailsVO $dados)
    {

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);
        $dados->email = TrataCaracteres::caracteresParaBanco($dados->email);

        if (empty($dados->dataalteracao)) {
            $dados->dataalteracao = $this->getCurrentDate();
        }

        $this->setTable($this->getSchema("emails"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("email", $dados->email, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupoemail", $dados->codgrupoemail, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("bouncecode", $dados->bouncecode, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("bouncedate", $dados->bouncedate, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("bouncemsg", $dados->bouncemsg, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codmotivounsubscribemail", $dados->codmotivounsubscribemail, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("motivounsubscribe", $dados->motivounsubscribe, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data, $this->emptyRec);

        $this->setFieldAndValue("datainteracao", $dados->datainteracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horainteracao", $dados->horainteracao, QueryManager::$tipo_time, $this->emptyRec);

        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        if ($this->emptyRec == false) {
            $this->setFieldAndValue("descadastro", $dados->descadastro, QueryManager::$tipo_bool, $this->emptyRec);
        }

        $this->setPropWhereCondition($dados, "codemail", QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        //return $this->getObjetoDados();
    }

    public function alterarDadosByBouce(EmailsVO $dados = null)
    {

        $dados->email = TrataCaracteres::caracteresParaBanco($dados->email);

        if (empty($dados->dataalteracao)) {
            $dados->dataalteracao = $this->getCurrentDate();
        }

        $this->setTable($this->getSchema("emails"));
        $this->setFieldAndValue("descadastro", $dados->descadastro, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("bouncecode", $dados->bouncecode, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("bouncedate", $dados->bouncedate, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("bouncemsg", $dados->bouncemsg, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("bounceheader", $dados->bounceheader, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("bouncesubject", $dados->bouncesubject, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("prazosuspensao", $dados->prazosuspensao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("bouncefrom", $dados->bouncefrom, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("trim(email)", $dados->email, QueryManager::$tipo_char);

        $this->update($this->getPreparedUpdateStatement());

        //return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(EmailsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $emailsVO = new EmailsVO();
                $emailsVO->codemail = $dados->selects[$i];
                $this->excluir($emailsVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(EmailsVO $dados)
    {

        $dados->mandatoryProp(array("codemail"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados("DELETE FROM {$obQuery->getSchema("emails")}
								 WHERE codemail = {$dados->codemail} ");

        return $obQuery->getObjetoDados();
    }

    /**
     * Insert or update emails by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewEmail(EmailsVO $dados)
    {

        /**
         * Obtem grupo definido nos parametros
         * do sequence
         */
        if (empty($dados->codgrupoemail)) {
            $dados->codgrupoemail = $this->utils->getValParamForceFalse("grupoemailsite");
        }

        /**
         * Força a obtenssao do primeiro grupo que existir no cadastro de grupos de emails
         * do sequence
         */
        if (empty($dados->codgrupoemail)) {
            $grupoEmails = new GrupoEmails();

            $grupoEmails->listarDadosAMF(new GrupoEmailsVO());

            $dados->codgrupoemail = $grupoEmails->get("codgrupoemail");

        }

        $this->utils->getValueFromArray((array) $dados, "email", true);
        $this->utils->getValueFromArray((array) $dados, "codgrupoemail", true);

        /**
         * Retrive description of email, before at (@)
         */
        if (!$this->utils->validaMailPadrao($dados->email)) {
            throw new SequenceException("{$dados->email} não é um email válido");
        }

        if (empty($dados->codemail)) {

            // verifica se o email ja existe, entao, nao deixa cadatrar novamente
            $this->listarDadosImport($dados);

            if (getCounter($this->result) == 0) {

                $this->lastOperation = QueryManager::$insert_op;

                $dados->codemail = $this->inserirDadosAMF($dados)->proximocodigo;

                if (empty($dados->descricao)) {
                    $dados->descricao = $this->utils->explodeEmail($dados->email);
                }

                /**
                 * Mandatory field
                 */
                $this->utils->getValueFromArray((array) $dados, "codemail", true);
                $this->utils->getValueFromArray((array) $dados, "descricao", true);

                $this->emptyRec = false;
                $this->alterarDadosAMF($dados);

            } else {
                $dados->codemail = $this->getItemNew("codemail");
            }

            // else {
            // throw new SequenceException("E-mail {$dados->email} já existente para este grupo");
            // }
        } else {

            $this->lastOperation = QueryManager::$update_op;

            if (empty($dados->descricao)) {
                $dados->descricao = $this->utils->explodeEmail($dados->email);
            }

            /**
             * Mandatory field
             */
            $this->utils->getValueFromArray((array) $dados, "codemail", true);
            $this->utils->getValueFromArray((array) $dados, "descricao", true);

            $dados->arr_where_field = array("field" => "codemail", "type" => QueryManager::$tipo_char);

            $this->forceFieldsEmpty(false);
            $this->alterarDadosAMF($dados);

        }

        // RESGATA O REGISTRO DO CADASTRO

        $emailsVO = new EmailsVO();
        $emailsVO->codemail = $dados->codemail;

        $this->listToServices($emailsVO);

        return $this->result;

    }

    /**
     * Insert or updata come from API, set all for email account
     * and notify administrator
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewItens(EmailsVO $dados)
    {

        /**
         * Retrive description of email, before at (@)
         */
        if (!$this->utils->validaMailPadrao($dados->email)) {
            throw new SequenceException("Favor, informe um email válido");
        }

        if (empty($dados->codemail)) {

            // Verifica se o email já existe para um determinado grupo, então não deixa duplicar.
            $this->listarDadosImport($dados);

            if (getCounter($this->result) == 0) {

                /**
                 * Obtem grupo definido nos parametros
                 * do sequence
                 */
                if (empty($dados->codgrupoemail)) {
                    $dados->codgrupoemail = $this->utils->getValParamForceFalse("grupoemailsite");
                }

                if (empty($dados->codloja)) {
                    $dados->codloja = $this->queryManager->getRowByKey("lojas", "codlojafoca", $this->getCodEmpresa())->get("codloja");
                }

                /**
                 * Força a obtenssao do primeiro grupo que existir no cadastro de grupos de emails
                 * do sequence
                 */
                if (empty($dados->codgrupoemail)) {
                    $grupoEmails = new GrupoEmails();

                    $grupoEmails->listarDadosAMF(new GrupoEmailsVO());

                    $dados->codgrupoemail = $grupoEmails->get("codgrupoemail");

                }

                $this->utils->getValueFromArray((array) $dados, "email", true);
                $this->utils->getValueFromArray((array) $dados, "codgrupoemail", true);

                $this->lastOperation = QueryManager::$insert_op;

                $dados->codemail = $this->inserirDadosAMF($dados)->proximocodigo;

                if (empty($dados->descricao)) {
                    $dados->descricao = $this->utils->explodeEmail($dados->email);
                }

                /**
                 * Mandatory field
                 */
                $this->utils->getValueFromArray((array) $dados, "codemail", true);
                $this->utils->getValueFromArray((array) $dados, "descricao", true);

                $this->emptyRec = false;
                $this->alterarDadosAMF($dados);

                //$notificacoes = new Notificacoes();
                //$notificacoes -> newNotification("Nova inscrição do email: {$dados->email} ocorreu no site. ", "Inscriçao de e-mail");

                $crianotificacapushnovosemails = $this->getValParamForceFalse("crianotificacapushnovosemails");

                if ($crianotificacapushnovosemails === 'S') {
                    $this->createPushNotification("Nova inscrição do email: {$dados->email} ocorreu no site. ", "Inscrição de e-mail", $dados->codloja);
                }

                // tranferido para o controller
                // $codpagina = $this->getValParamForceFalse("modelonovosemails");

                // if ($codpagina !== false) {
                //     // Em caso de novo email, criará newsletters de boas vindas que será enviado ao cadastro
                //     // se o parâmetro estiver habilitado
                //     $this->immediateNewsWithDestination(array($dados), $dados->codloja, $this->getValParamForceFalse("modelonovosemails"));
                // }

            } else {
                //throw new SequenceException("E-mail {$dados->email} já existente para este grupo.");

                $emailsVO = new EmailsVO();
                $emailsVO->email = $dados->email;

                $this->listToServices($emailsVO);
                $dados->codemail = $this->get("codemail");

            }

        } else {

            $this->lastOperation = QueryManager::$update_op;

            if (empty($dados->descricao)) {
                $dados->descricao = $this->utils->explodeEmail($dados->email);
            }

            /**
             * Mandatory field
             */
            $this->utils->getValueFromArray((array) $dados, "codemail", true);
            $this->utils->getValueFromArray((array) $dados, "descricao", true);

            $dados->arr_where_field = array("field" => "email", "type" => QueryManager::$tipo_char);

            $this->emptyRec = false;
            $this->alterarDadosAMF($dados);

            /* notificaçao */
            $notificacoes = new Notificacoes();
            $notificacoes->newNotification("O email {$dados->email} reconsiderou e reativou recebimento de email marketing ", "Reativação de e-mail");

        }

        // RESGATA O REGISTRO DO CADASTRO

        //  $emailsVO = new EmailsVO();
        // $emailsVO->codemail = $dados->codemail;

        // return $this->listToServices($emailsVO);

        return $dados;

    }

    /**
     * Remove os emails que já passaram do prazo de quarentena.
     */
    public function setReativeBouncedEmails()
    {

        $obQuery = new QueryManager();
        $obQuery->executeSql(" update {$obQuery->getSchema("emails")}
						SET descadastro=false,
						bouncecode=null,
						bouncedate=null,
						bouncemsg=null,
						bouncesubject=null,
						prazosuspensao=null
						WHERE prazosuspensao <= CURRENT_DATE
						AND inativar = false
						AND prazosuspensao IS NOT NULL ");

    }

    public function toggleInativar(EmailsVO $dados)
    {
        $dados->mandatoryProp(["codemail", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("emails"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codemail", $dados->codemail, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(EmailsVO $dados = null)
    {

        $sql = " SELECT count(*) FROM (SELECT
		distinct on (e.email) email as emailcad,
		e.*,
		ge.descricao AS grupoemail
		FROM {$this->getSchema("emails")} e
		INNER JOIN {$this->getSchema("grupoemails")} ge ON ge.codgrupoemail = e.codgrupoemail
		WHERE e.reciclar = false
		AND ge.reciclar = false ";

        if (!empty($dados->email)) {
            $sql .= " AND (e.email ILIKE '%{$dados->email}%' or e.descricao ILIKE '%{$dados->email}%') ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND (e.email ILIKE '%{$dados->descricao}%' or e.descricao ILIKE '%{$dados->descricao}%') ";
        }

        if (!empty($dados->codgrupoemail)) {
            $sql .= " AND e.codgrupoemail =  {$dados->codgrupoemail} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->codemail)) {
            $sql .= " AND e.codemail = {$dados->codemail} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND e.inativar = true ";
            } else {
                $sql .= " AND e.inativar = false ";
            }
        }

        $sql .= " ) AS x ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function insertNewBlock(EmailsVO $dados)
    {

        if (empty($dados->codgrupoemail)) {
            $dados->codgrupoemail = $this->utils->getValParamForceFalse("grupoemailsite");
        }

        if (empty($dados->codgrupoemail)) {
            $grupoEmails = new GrupoEmails();
            $grupoEmails->listarDadosAMF(new GrupoEmailsVO());
            $dados->codgrupoemail = $grupoEmails->get("codgrupoemail");
        }

        $this->utils->getValueFromArray((array) $dados, "email", true);
        $this->utils->getValueFromArray((array) $dados, "codgrupoemail", true);

        if (empty($dados->codemail)) {
            // verifica se o email ja existe, entao, nao deixa cadatrar novamente
            $this->listarDadosImport($dados);

            if (getCounter($this->result) == 0) {
                $this->lastOperation = QueryManager::$insert_op;
                $dados->codemail = $this->inserirDadosAMF($dados)->proximocodigo;

                if (empty($dados->descricao)) {
                    $dados->descricao = $this->utils->explodeEmail($dados->email);
                }

                $this->utils->getValueFromArray((array) $dados, "codemail", true);
                $this->utils->getValueFromArray((array) $dados, "descricao", true);

                $this->emptyRec = false;
                $this->alterarDadosAMF($dados);

            } else {
                $dados->codemail = $this->getItemNew("codemail");
            }
        } else {
            $this->lastOperation = QueryManager::$update_op;

            if (empty($dados->descricao)) {
                $dados->descricao = $this->utils->explodeEmail($dados->email);
            }

            $dados->arr_where_field = array("field" => "codemail", "type" => QueryManager::$tipo_char);

            $this->forceFieldsEmpty(false);
            $this->alterarDadosAMF($dados);
        }

        $emailsVO = new EmailsVO();
        $emailsVO->codemail = $dados->codemail;

        $this->listToServices($emailsVO);

        return $this->result;
    }

}

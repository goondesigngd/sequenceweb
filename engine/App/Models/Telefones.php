<?php

class Telefones extends ADAO
{

    public function listarDadosAMF(TelefonesVO $dados = null)
    {

        // Acrescentado o distinct no intuito de não permitir a repetição dos numeros
        // nas listas em geral do sistema, inclusive no filtro de newsletter.

        $sql = " SELECT
		distinct on (e.numero) numero,
		e.*,
		ge.descricao AS grupotelefone
		FROM {$this->getSchema("telefones")} e
		INNER JOIN {$this->getSchema("grupotelefones")} ge ON ge.codgrupotelefone = e.codgrupotelefone
		WHERE e.reciclar = false
		AND ge.reciclar = false ";

        if (!empty($dados->numero)) {
            $sql .= " AND (e.numero ILIKE '%{$dados->numero}%' or e.descricao ILIKE '%{$dados->numero}%') ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND (e.numero ILIKE '%{$dados->descricao}%' or e.descricao ILIKE '%{$dados->descricao}%') ";
        }

        if (!empty($dados->codgrupotelefone)) {
            $sql .= " AND e.codgrupotelefone = {$dados->codgrupotelefone} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->codtelefone)) {
            $sql .= " AND e.codtelefone = {$dados->codtelefone} ";
        }

        $sql .= " ORDER BY e.numero ASC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Trás somente os telefones que:
     *  > Não estiveram descadastrados
     *  > Não estiverem em quarentena
     *  >
     */
    public function appropriatePhone(TelefonesVO $dados)
    {

        // Acrescentado o distinct no intuito de não permitir a repetição dos telefones
        // nas listas em geral do sistema, inclusive no filtro de newsletter.

        $sql = " SELECT
		distinct on (e.numero) numero,
		e.*,
		ge.descricao AS grupotelefone
		FROM {$this->getSchema("telefones")} e
		INNER JOIN {$this->getSchema("grupotelefones")} ge ON ge.codgrupotelefone = e.codgrupotelefone
		WHERE e.reciclar = false
		AND ge.reciclar = false ";

        if (!empty($dados->numero)) {
            $sql .= " AND (e.numero ILIKE '%{$dados->numero}%' or e.descricao ILIKE '%{$dados->numero}%') ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND (e.numero ILIKE '%{$dados->descricao}%' or e.descricao ILIKE '%{$dados->descricao}%') ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->codgrupotelefone)) {
            $sql .= " AND e.codgrupotelefone =  {$dados->codgrupotelefone} ";
        }

        if (!empty($dados->codtelefone)) {
            $sql .= " AND e.codtelefone = {$dados->codtelefone} ";
        }

        //    $sql .= " AND e.descadastro = false ";

        $sql .= " ORDER BY e.numero ASC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TelefonesVO $dados = null)
    {

        $this->sql = " SELECT
		e.*,
		ge.descricao AS grupotelefone
		FROM {$this->getSchema("telefones")} e
		INNER JOIN {$this->getSchema("grupotelefones")} ge ON ge.codgrupotelefone = e.codgrupotelefone
		WHERE e.reciclar = false
		AND ge.reciclar = false ";

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->numero)) {
            $this->sql .= " AND (e.numero ILIKE '%{$dados->numero}%' or e.descricao ILIKE '%{$dados->numero}%') ";
            $this->lock = false;
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND (e.numero ILIKE '%{$dados->descricao}%' or e.descricao ILIKE '%{$dados->descricao}%') ";
            $this->lock = false;
        }

        if (!empty($dados->codgrupotelefone)) {
            $this->sql .= " AND e.codgrupotelefone =  {$dados->codgrupotelefone} ";
            $this->lock = false;
        }

        if (!empty($dados->codtelefone)) {
            $this->sql .= " AND e.codtelefone = {$dados->codtelefone} ";
            $this->lock = false;
        }

        // se nao tiver filtro, trava!
        if ($this->lock) {
            $this->sql .= " AND e.codtelefone = 0 ";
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

    public function listarTelefonesToBouce(TelefonesVO $dados)
    {

        $this->sql = " Select
				e.*
				FROM {$this->getSchema("telefones")} e
				WHERE e.reciclar = false  ";

        if (!empty($dados->numero)) {
            $this->sql .= " AND trim(e.numero) ILIKE trim('{$dados->numero}') ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND e.codtelefone = 0";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosImport(TelefonesVO $dados = null)
    {

        $sql = " SELECT
		e.*
		FROM {$this->getSchema("telefones")} e
		WHERE e.reciclar = false
		";

        if (!empty($dados->numero)) {
            $sql .= " AND e.numero ILIKE '{$dados->numero}' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ( e.codloja =  {$dados->codloja} OR e.codloja IS NULL )";
        }

        if (!empty($dados->codgrupotelefone)) {
            $sql .= " AND e.codgrupotelefone = {$dados->codgrupotelefone} ";
        }

        if (!empty($dados->codtelefone)) {
            $sql .= " AND e.codtelefone = {$dados->codtelefone} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TelefonesVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtelefone) AS proximocodigo
												FROM {$obQuery->getSchema("telefones")} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("telefones")}(
            									codtelefone, descricao,datacadastro, hash)
    											VALUES (null,null, CURRENT_DATE,'{$this->compositeToken()}') ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtelefone),0)) AS proximocodigo
												FROM {$obQuery->getSchema("telefones")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TelefonesVO $dados)
    {

        //throw new SequenceException($dados->codtelefone);

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);
        $dados->numero = $this->justTextNumber($dados->numero);

        $this->setTable($this->getSchema("telefones"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("numero", $dados->numero, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupotelefone", $dados->codgrupotelefone, QueryManager::$tipo_number, $this->emptyRec);
        //$this -> setFieldAndValue("descadastro", $dados -> descadastro, QueryManager::$tipo_number, $this -> emptyRec);
        //$this -> setFieldAndValue("bouncecode", $dados -> bouncecode, QueryManager::$tipo_char, $this -> emptyRec);
        //$this -> setFieldAndValue("bouncedate", $dados -> bouncedate, QueryManager::$tipo_data, $this -> emptyRec);
        //$this -> setFieldAndValue("bouncemsg", $dados -> bouncemsg, QueryManager::$tipo_char, $this -> emptyRec);
        //$this -> setFieldAndValue("codmotivounsubscribemail", $dados -> codmotivounsubscribemail, QueryManager::$tipo_number, $this -> emptyRec);
        //$this -> setFieldAndValue("motivounsubscribe", $dados -> motivounsubscribe, QueryManager::$tipo_char, $this -> emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setPropWhereCondition($dados, "codtelefone", QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TelefonesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $TelefonesVO = new TelefonesVO();
                $TelefonesVO->codtelefone = $dados->selects[$i];
                $this->excluir($TelefonesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TelefonesVO $dados)
    {

        $dados->mandatoryProp(array("codtelefone"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados("DELETE FROM {$obQuery->getSchema("telefones")}
								 WHERE codtelefone = {$dados->codtelefone} ");

        return $obQuery->getObjetoDados();
    }

    /**
     * Insert or update telefones by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewPhone(TelefonesVO $dados)
    {

        /**
         * Obtem grupo definido nos parametros
         * do sequence
         */
        if (empty($dados->codgrupotelefone)) {
            $dados->codgrupotelefone = $this->utils->getValParamForceFalse("grupotelefonesite");
        }

        /**
         * Força a obtenssao do primeiro grupo que existir no cadastro de grupos de telefones
         * do sequence
         */
        if (empty($dados->codgrupotelefone)) {
            $GrupoTelefones = new GrupoTelefones();

            $GrupoTelefones->listarDadosAMF(new GrupoTelefonesVO());

            $dados->codgrupotelefone = $GrupoTelefones->get("codgrupotelefone");

        }

        $this->utils->getValueFromArray((array) $dados, "numero", true);
        $this->utils->getValueFromArray((array) $dados, "codgrupotelefone", true);

        /**
         * Retrive description of email, before at (@)
         */
        // if (!$this -> utils -> validaMailPadrao($dados -> numero)) {
        //     throw new SequenceException("{$dados -> numero} não é um numero válido");
        // }

        if (empty($dados->codtelefone)) {

            // verifica se o numero ja existe, entao, nao deixa cadatrar novamente
            $this->listarDadosImport($dados);

            if (getCounter($this->result) == 0) {

                $this->lastOperation = QueryManager::$insert_op;

                $dados->codtelefone = $this->inserirDadosAMF($dados)->proximocodigo;

                // if (empty($dados -> descricao)) {
                //     $dados -> descricao = $this -> utils -> explodeEmail($dados -> numero);
                // }

                /**
                 * Mandatory field
                 */
                $this->utils->getValueFromArray((array) $dados, "codtelefone", true);
                $this->utils->getValueFromArray((array) $dados, "descricao", true);

                $this->emptyRec = false;
                $this->alterarDadosAMF($dados);

            } else {
                $dados->codtelefone = $this->getItemNew("codtelefone");
            }

            // else {
            // throw new SequenceException("E-mail {$dados->numero} já existente para este grupo");
            // }
        } else {

            $this->lastOperation = QueryManager::$update_op;

            // if (empty($dados -> descricao)) {
            //     $dados -> descricao = $this -> utils -> explodeEmail($dados -> numero);
            // }

            /**
             * Mandatory field
             */
            $this->utils->getValueFromArray((array) $dados, "codtelefone", true);
            $this->utils->getValueFromArray((array) $dados, "descricao", true);

            $dados->arr_where_field = array("field" => "codtelefone", "type" => QueryManager::$tipo_char);

            $this->forceFieldsEmpty(false);
            $this->alterarDadosAMF($dados);

        }

        // RESGATA O REGISTRO DO CADASTRO

        $TelefonesVO = new TelefonesVO();
        $TelefonesVO->codtelefone = $dados->codtelefone;

        $this->listToServices($TelefonesVO);

        return $this->result;

    }

    /**
     * Insert or updata come from API, set all for email account
     * and notify administrator
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewItens(TelefonesVO $dados)
    {

        /**
         * Obtem grupo definido nos parametros
         * do sequence
         */
        if (empty($dados->codgrupotelefone)) {
            $dados->codgrupotelefone = $this->utils->getValParamForceFalse("grupotelefonesite");
        }

        /**
         * Força a obtenssao do primeiro grupo que existir no cadastro de grupos de telefones
         * do sequence
         */
        if (empty($dados->codgrupotelefone)) {
            $GrupoTelefones = new GrupoTelefones();

            $GrupoTelefones->listarDadosAMF(new GrupoTelefonesVO());

            $dados->codgrupotelefone = $GrupoTelefones->get("codgrupotelefone");

        }

        $this->utils->getValueFromArray((array) $dados, "numero", true);
        $this->utils->getValueFromArray((array) $dados, "codgrupotelefone", true);

        if (empty($dados->codtelefone)) {

            // verifica se o email ja existe, entao, nao deixa cadatrar novamente
            $this->listarDadosImport($dados);
            if (getCounter($this->result) == 0) {

                $this->lastOperation = QueryManager::$insert_op;

                $dados->codtelefone = $this->inserirDadosAMF($dados)->proximocodigo;

                /**
                 * Mandatory field
                 */
                $this->utils->getValueFromArray((array) $dados, "codtelefone", true);
                $this->utils->getValueFromArray((array) $dados, "descricao", true);

                $this->emptyRec = false;
                $this->alterarDadosAMF($dados);

                $notificacoes = new Notificacoes();
                $notificacoes->newNotification("Nova inscrição do numero: {$dados->numero} ocorreu no site. ", "Inscriçao de Telefone");

            } else {
                throw new SequenceException("Telefone {$dados->numero} já existente para este grupo");
            }
        } else {

            $this->lastOperation = QueryManager::$update_op;

            // if (empty($dados -> descricao)) {
            //     $dados -> descricao = $this -> utils -> explodeEmail($dados -> numero);
            // }

            /**
             * Mandatory field
             */
            $this->utils->getValueFromArray((array) $dados, "codtelefone", true);
            $this->utils->getValueFromArray((array) $dados, "descricao", true);

            $dados->arr_where_field = array("field" => "numero", "type" => QueryManager::$tipo_char);

            $this->emptyRec = false;
            $this->alterarDadosAMF($dados);

            /* notificaçao */
            $notificacoes = new Notificacoes();
            $notificacoes->newNotification("O numero {$dados->numero} reconsiderou e reativou recebimento de numero marketing ", "Reativaçao de Telefone");

        }

        // RESGATA O REGISTRO DO CADASTRO
        $TelefonesVO = new TelefonesVO();
        $TelefonesVO->codtelefone = $dados->codtelefone;

        $this->listToServices($TelefonesVO);

        return $this->result;

    }

    /**
     * Load all records
     */
    public function getAll(TelefonesVO $dados = null)
    {

        $sql = " SELECT
                t.codtelefone AS id,
                (SELECT descricao FROM {$this->getSchema("grupotelefones")} g WHERE g.codgrupotelefone = t.codgrupotelefone ) AS grupotelefone,
                t.* " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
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

    public function toggleInativar(TelefonesVO $dados) {
        $dados->mandatoryProp(["codtelefone", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("telefones"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtelefone", $dados->codtelefone, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TelefonesVO $dados = null)
    {

        $sql = " SELECT count(t.codtelefone) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TelefonesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('telefones')} t 
	            WHERE t.reciclar = false ";

        if (!empty($dados->codtelefone)) {
            $sql .= " AND t.codtelefone = {$dados->codtelefone} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND t.descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->numero)) {
            $sql .= " AND t.numero ilike '%{$dados->numero}%' ";
        }

        if (!empty($dados->codgrupotelefone)) {
            $sql .= " AND t.codgrupotelefone = {$dados->codgrupotelefone} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND t.inativar = true ";
            } else {
                $sql .= " AND t.inativar = false ";
            }
        }

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(TelefonesVO $dados)
    {

        $model = new Telefones();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtelefone)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtelefone = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

}

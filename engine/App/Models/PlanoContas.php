<?php

class PlanoContas extends ADAO
{

    public function listarDadosAMF(PlanoContasVO $dados = null)
    {

        $obQuery = new QueryManager();

        $filtro = "
			SELECT
			*
			FROM {$obQuery->getSchema('V_PLANOCONTAS')}
			WHERE reciclar = false ";

        if (!empty($dados->movimento)) {
            $filtro .= " AND movimento = {$dados->movimento} ";
        }

        if (!empty($dados->tipoconta)) {
            $filtro .= " AND tipoconta = {$dados->tipoconta} ";
        }

        $filtro .= "
			ORDER BY codigocontabil ASC ";

        $obQuery->selectDados($filtro);

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(PlanoContasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codplanoconta) AS proximocodigo
												FROM {$obQuery->getSchema('planocontas')} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('planocontas')}(
            									codplanoconta, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codplanoconta),0)) AS proximocodigo
												FROM {$obQuery->getSchema('planocontas')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(PlanoContasVO $dados)
    {

        $this->setTable($this->getSchema("planocontas"));

        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codigocontabil", $dados->codigocontabil, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("contasuperior", $dados->contasuperior, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipoconta", $dados->tipoconta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("movimento", $dados->movimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codplanoconta", $dados->codplanoconta, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(PlanoContasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $planoContasVO = new PlanoContasVO();
                $planoContasVO->codplanoconta = $dados->selects[$i];
                $this->excluir($planoContasVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(PlanoContasVO $dados)
    {

        $dados->mandatoryProp(array("codplanoconta"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('planoContas')}
									WHERE codplanoconta = {$dados->codplanoconta} ");

    }

    /**
     * Load all records
     */
    public function getAll(PlanoContasVO $dados = null)
    {

        $sql = " SELECT
                codplanoconta as id,
                * " . $this->getFilter($dados);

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

    /**
     * Load record just to count
     */
    public function countData(PlanoContasVO $dados = null)
    {

        $sql = " SELECT count(codplanoconta) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function toggleInativar(PlanoContasVO $dados)
    {
        $dados->mandatoryProp(["codplanoconta", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("planocontas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codplanoconta", $dados->codplanoconta, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Filter SQL
     */
    public function getFilter(PlanoContasVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('V_PLANOCONTAS')}
	            WHERE reciclar = false ";

        if (!empty($dados->codplanoconta)) {
            $sql .= " AND codplanoconta = {$dados->codplanoconta} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->identacao)) {
            $sql .= " AND identacao ILIKE '%{$dados->identacao}%' ";
        }

        if (!empty($dados->movimento)) {
            $sql .= " AND movimento = {$dados->movimento} ";
        }

        if (!empty($dados->tipoconta)) {
            $sql .= " AND tipoconta = {$dados->tipoconta} ";
        }

        if (!empty($dados->contasuperior)) {
            $sql .= " AND contasuperior = {$dados->contasuperior} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        return $sql;

    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentCodigoContabil(PlanoContasVO $dados)
    {

        $dados->mandatoryProp(array('codplanoconta', 'codigocontabil'));

        $arr = $this->select("SELECT p.codigocontabil FROM {$this->getSchema('planocontas')} p
                                WHERE p.codigocontabil = '{$dados->codigocontabil}'
                                AND p.codplanoconta != {$dados->codplanoconta} ");

        return (getCounter($arr) > 0);

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNew(PlanoContasVO $dados)
    {

        $model = new PlanoContas();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codplanoconta)) {
            $model->lastOperation = QueryManager::$insert_op;
            $dados->codplanoconta = $model->inserirDadosAMF()->proximocodigo;
        }

        if ($this->checkExistentCodigoContabil($dados)) {
            throw new SequenceException("Código Contábil já está em uso em outra conta.");
        }

        //$model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    // Just list account plans
    public function listToReport(PlanoContasVO $dados = null)
    {

        $this->sql = " SELECT
						*
						FROM {$this->getSchema('V_PLANOCONTAS')}
						WHERE reciclar = false ";

        if (!empty($dados->codplanoconta)) {
            $this->sql .= " AND codplanoconta = {$dados->codplanoconta} ";
        }

        if (!empty($dados->codigocontabil)) {
            $this->sql .= " AND codigocontabil = '{$dados->codigocontabil}' ";
        }

        if (!empty($dados->tipoconta)) {
            $this->sql .= " AND tipoconta = {$dados->tipoconta} ";
        }

        $this->sql .= " ORDER BY codigocontabil ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }



}

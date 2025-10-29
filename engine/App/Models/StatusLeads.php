<?php

class StatusLeads extends ADAO
{

    public function listarDadosAMF(StatusLeadsVO $dados = null)
    {

        $sql = " SELECT
                 codstatuslead as id,
                 * FROM {$this->getSchema("statusleads")}
                 WHERE reciclar = false ";

        if (!empty($dados->codstatuslead)) {
            $sql .= " AND codstatuslead = {$dados->codstatuslead} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(StatusLeadsVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codstatuslead) AS proximocodigo
												FROM {$obQuery->getSchema("statusleads")}
												WHERE descricao is null
												AND reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("statusleads")}(
            									codstatuslead, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codstatuslead),0)) AS proximocodigo
												FROM {$obQuery->getSchema("statusleads")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(StatusLeadsVO $dados)
    {

        //$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("statusleads"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codstatuslead", $dados->codstatuslead);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(StatusLeadsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new StatusLeadsVO();
                $vo->codstatuslead = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(StatusLeadsVO $dados)
    {

        $dados->mandatoryProp(array("codstatuslead"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('statusleads')}
								  WHERE codstatuslead = {$dados->codstatuslead} ");

    }

    /**
     * Load all records
     */
    public function getAll(StatusLeadsVO $dados = null)
    {

        $sql = " SELECT
                codstatuslead as id,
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

    public function toggleInativar(StatusLeadsVO $dados)
    {
        $dados->mandatoryProp(["codstatuslead", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("statusleads"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codstatuslead", $dados->codstatuslead, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(StatusLeadsVO $dados = null)
    {

        $sql = " SELECT count(codstatuslead) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(StatusLeadsVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('statusleads')}
	            WHERE reciclar = false ";

        if (!empty($dados->codstatuslead)) {
            $sql .= " AND codstatuslead = {$dados->codstatuslead} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
            // $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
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

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNew(StatusLeadsVO $dados)
    {

        $model = new StatusLeads();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codstatuslead)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codstatuslead = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

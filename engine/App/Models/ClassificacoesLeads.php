<?php

class ClassificacoesLeads extends ADAO
{

    public function listarDadosAMF(ClassificacoesLeadsVO $dados = null)
    {

        $sql = " SELECT
                 codclassificacaolead as id,
                 * FROM {$this->getSchema("classificacoesleads")}
                 WHERE reciclar = false ";

        if (!empty($dados->codclassificacaolead)) {
            $sql .= " AND codclassificacaolead = {$dados->codclassificacaolead} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ClassificacoesLeadsVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codclassificacaolead) AS proximocodigo
												FROM {$obQuery->getSchema("classificacoesleads")}
												WHERE descricao is null
												AND reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("classificacoesleads")}(
            									codclassificacaolead, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codclassificacaolead),0)) AS proximocodigo
												FROM {$obQuery->getSchema("classificacoesleads")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ClassificacoesLeadsVO $dados)
    {

        //$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("classificacoesleads"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codclassificacaolead", $dados->codclassificacaolead);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(ClassificacoesLeadsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new ClassificacoesLeadsVO();
                $vo->codclassificacaolead = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(ClassificacoesLeadsVO $dados)
    {

        $dados->mandatoryProp(array("codclassificacaolead"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('classificacoesleads')}
								  WHERE codclassificacaolead = {$dados->codclassificacaolead} ");

    }

    /**
     * Load all records
     */
    public function getAll(ClassificacoesLeadsVO $dados = null)
    {

        $sql = " SELECT
                codclassificacaolead as id,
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

    public function toggleInativar(ClassificacoesLeadsVO $dados)
    {
        $dados->mandatoryProp(["codclassificacaolead", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("classificacoesleads"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codclassificacaolead", $dados->codclassificacaolead, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(ClassificacoesLeadsVO $dados = null)
    {

        $sql = " SELECT count(codclassificacaolead) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(ClassificacoesLeadsVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('classificacoesleads')}
	            WHERE reciclar = false ";

        if (!empty($dados->codclassificacaolead)) {
            $sql .= " AND codclassificacaolead = {$dados->codclassificacaolead} ";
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
    public function insertNew(ClassificacoesLeadsVO $dados)
    {

        $model = new ClassificacoesLeads();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codclassificacaolead)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codclassificacaolead = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

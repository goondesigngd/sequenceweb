<?php

class OrigensLeads extends ADAO
{

    public function listarDadosAMF(OrigensLeadsVO $dados = null)
    {

        $sql = " SELECT
                 codorigemlead as id,
                 * FROM {$this->getSchema("origensleads")}
                 WHERE reciclar = false ";

        if (!empty($dados->codorigemlead)) {
            $sql .= " AND codorigemlead = {$dados->codorigemlead} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(OrigensLeadsVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codorigemlead) AS proximocodigo
												FROM {$obQuery->getSchema("origensleads")}
												WHERE descricao is null
												AND reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("origensleads")}(
            									codorigemlead, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codorigemlead),0)) AS proximocodigo
												FROM {$obQuery->getSchema("origensleads")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(OrigensLeadsVO $dados)
    {

        //$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("origensleads"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codorigemlead", $dados->codorigemlead);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(OrigensLeadsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new OrigensLeadsVO();
                $vo->codorigemlead = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(OrigensLeadsVO $dados)
    {

        $dados->mandatoryProp(array("codorigemlead"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('origensleads')}
								  WHERE codorigemlead = {$dados->codorigemlead} ");

    }

    /**
     * Load all records
     */
    public function getAll(OrigensLeadsVO $dados = null)
    {

        $sql = " SELECT
                codorigemlead as id,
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

    public function toggleInativar(OrigensLeadsVO $dados)
    {
        $dados->mandatoryProp(["codorigemlead", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("origensleads"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codorigemlead", $dados->codorigemlead, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(OrigensLeadsVO $dados = null)
    {

        $sql = " SELECT count(codorigemlead) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(OrigensLeadsVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('origensleads')}
	            WHERE reciclar = false ";

        if (!empty($dados->codorigemlead)) {
            $sql .= " AND codorigemlead = {$dados->codorigemlead} ";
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
    public function insertNew(OrigensLeadsVO $dados)
    {

        $model = new OrigensLeads();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codorigemlead)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codorigemlead = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

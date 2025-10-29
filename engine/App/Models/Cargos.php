<?php

class Cargos extends ADAO
{

    public function listarDadosAMF(CargosVO $dados = null)
    {
        $sql = " SELECT codcargo as id, * FROM {$this->getSchema('cargos')}
		WHERE reciclar = false
		ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CargosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcargo) AS proximocodigo
												FROM {$obQuery->getSchema('cargos')} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('cargos')} (
            									codcargo, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codcargo),0)) AS proximocodigo
												FROM {$obQuery->getSchema('cargos')}  ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(CargosVO $dados)
    {

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("cargos"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codcargo", $dados->codcargo);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(CargosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new CargosVO();
                $vo->codcargo = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(CargosVO $dados)
    {

        $dados->mandatoryProp(array("codcargo"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('cargos')}
								  WHERE codcargo = {$dados->codcargo} ");

    }

    /**
     * Load all records
     */
    public function getAll(CargosVO $dados = null)
    {

        $sql = " SELECT
                codcargo as id,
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

    public function toggleInativar(CargosVO $dados)
    {
        $dados->mandatoryProp(["codcargo", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("cargos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcargo", $dados->codcargo, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(CargosVO $dados = null)
    {

        $sql = " SELECT count(codcargo) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(CargosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('cargos')}
	            WHERE reciclar = false ";

        if (!empty($dados->codcargo)) {
            $sql .= " AND codcargo = {$dados->codcargo} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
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
    public function insertNewBlock(CargosVO $dados)
    {

        $model = new Cargos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codcargo)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codcargo = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

}

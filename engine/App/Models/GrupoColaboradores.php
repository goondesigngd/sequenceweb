<?php

class GrupoColaboradores extends ADAO
{

    public function listarDadosAMF(GrupoColaboradoresVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->selectDados(" SELECT * FROM {$obQuery->getSchema('grupocolaboradores')}  g
								WHERE g.reciclar = false
								ORDER BY g.descricao ");

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(GrupoColaboradoresVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codgrupocolaborador) AS proximocodigo
												FROM {$obQuery->getSchema('grupocolaboradores')}  p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('grupocolaboradores')} (
            									codgrupocolaborador, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codgrupocolaborador),0)) AS proximocodigo
												FROM {$obQuery->getSchema('grupocolaboradores')}  ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(GrupoColaboradoresVO $dados)
    {

        //$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("grupocolaboradores"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tipocolaborador", $dados->tipocolaborador, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("margemdesconto", $dados->margemdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupocolaborador", $dados->codgrupocolaborador, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(GrupoColaboradoresVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new GrupoColaboradoresVO();
                $vo->codgrupocolaborador = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(GrupoColaboradoresVO $dados)
    {

        $dados->mandatoryProp(array("codgrupocolaborador"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("grupocolaboradores")}
									WHERE codgrupocolaborador = {$dados->codgrupocolaborador} ");

    }

    /**
     * Load all records
     */
    public function getAll(GrupoColaboradoresVO $dados = null)
    {

        $sql = " SELECT
                codgrupocolaborador as id,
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

    public function toggleInativar(GrupoColaboradoresVO $dados)
    {
        $dados->mandatoryProp(["codgrupocolaborador", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("grupocolaboradores"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupocolaborador", $dados->codgrupocolaborador, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(GrupoColaboradoresVO $dados = null)
    {

        $sql = " SELECT count(codgrupocolaborador) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(GrupoColaboradoresVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('grupocolaboradores')}
	            WHERE reciclar = false ";

        if (!empty($dados->codgrupocolaborador)) {
            $sql .= " AND codgrupocolaborador = {$dados->codgrupocolaborador} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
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
    public function insertNewBlock(GrupoColaboradoresVO $dados)
    {

        $model = new GrupoColaboradores();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codgrupocolaborador)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codgrupocolaborador = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

}

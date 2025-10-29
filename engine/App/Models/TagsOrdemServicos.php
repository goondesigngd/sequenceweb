<?php

class TagsOrdemServicos extends ADAO
{

    public function listarDadosAMF(TagsOrdemServicosVO $dados = null)
    {

        $sql = " SELECT
				 p.codtagordemservico as id,
                 p.*
				 FROM  {$this->getSchema('tagsordemservicos')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtagordemservico)) {
            $sql .= " AND codtagordemservico = {$dados->codtagordemservico} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TagsOrdemServicosVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("tagsordemservicos")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TagsOrdemServicosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtagordemservico) AS proximocodigo
												FROM " . $obQuery->getSchema('tagsordemservicos') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('tagsordemservicos') . "(
            									codtagordemservico, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtagordemservico),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('tagsordemservicos'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TagsOrdemServicosVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("tagsordemservicos"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagordemservico", $dados->codtagordemservico, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNewBlock(TagsOrdemServicosVO $dados)
    {

        $model = new TagsOrdemServicos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtagordemservico)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtagordemservico = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        // $dados->inativar = 'false';

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TagsOrdemServicosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new TagsOrdemServicosVO();
                $vo->codtagordemservico = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TagsOrdemServicosVO $dados)
    {

        $dados->mandatoryProp(array("codtagordemservico"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('tagsordemservicos')}
								  WHERE codtagordemservico = {$dados->codtagordemservico} ");

    }

    /**
     * Load all records
     */
    public function getAll(TagsOrdemServicosVO $dados = null)
    {

        $sql = " SELECT
                codtagordemservico as id,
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

    public function toggleInativar(TagsOrdemServicosVO $dados)
    {
        $dados->mandatoryProp(["codtagordemservico", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("tagsordemservicos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagordemservico", $dados->codtagordemservico, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TagsOrdemServicosVO $dados = null)
    {

        $sql = " SELECT count(codtagordemservico) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TagsOrdemServicosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tagsordemservicos')}
	            WHERE reciclar = false ";

        if (!empty($dados->codtagordemservico)) {
            $sql .= " AND codtagordemservico = {$dados->codtagordemservico} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->ids)) {
            $sql .= " AND codtagordemservico in ({$dados->ids}) ";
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

}

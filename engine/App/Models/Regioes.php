<?php

class Regioes extends ADAO
{

    public function listarDadosAMF(RegioesVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->selectDados(" SELECT *FROM {$obQuery->getSchema("regioes")}
								WHERE reciclar = false
								ORDER BY descricao ASC ");

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(RegioesVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codregiao) AS proximocodigo
												FROM {$obQuery->getSchema("regioes")} r
												WHERE r.descricao is null
												AND r.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("regioes")}(
            									codregiao, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codregiao),0)) AS proximocodigo
												FROM {$obQuery->getSchema("regioes")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(RegioesVO $dados)
    {

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("regioes"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tipovalor", $dados->tipovalor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipodescacresc", $dados->tipodescacresc, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codregiao", $dados->codregiao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(RegioesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new RegioesVO();
                $vo->codregiao = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(RegioesVO $dados)
    {

        $dados->mandatoryProp(array("codregiao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("regioes")}
									WHERE codregiao = {$dados->codregiao} ");

    }

    /**
     * Load all records
     */
    public function getAll(RegioesVO $dados = null)
    {

        $sql = " SELECT
                codregiao as id,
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

    public function toggleInativar(RegioesVO $dados)
    {
        $dados->mandatoryProp(["codregiao", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("regioes"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codregiao", $dados->codregiao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(RegioesVO $dados = null)
    {

        $sql = " SELECT count(codregiao) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(RegioesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('regioes')}
	            WHERE reciclar = false ";

        if (!empty($dados->codregiao)) {
            $sql .= " AND codregiao = {$dados->codregiao} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (isset($dados->inativar) && $this->getBoolean($dados->inativar) === false) {
            $sql .= " AND inativar = false ";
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
    public function insertNewBlock(RegioesVO $dados)
    {

        $model = new Regioes();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codregiao)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codregiao = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

}

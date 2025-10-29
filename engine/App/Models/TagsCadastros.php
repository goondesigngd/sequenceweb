<?php

class TagsCadastros extends ADAO
{

    public function listarDadosAMF(TagsCadastrosVO $dados = null)
    {

        $sql = " SELECT
				 p.codtagcadastro as id,
                 p.*
				 FROM  {$this->getSchema('tagscadastros')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtagcadastro)) {
            $sql .= " AND codtagcadastro = {$dados->codtagcadastro} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TagsCadastrosVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("tagscadastros")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TagsCadastrosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtagcadastro) AS proximocodigo
												FROM " . $obQuery->getSchema('tagscadastros') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('tagscadastros') . "(
            									codtagcadastro, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtagcadastro),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('tagscadastros'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TagsCadastrosVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("tagscadastros"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagcadastro", $dados->codtagcadastro, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNewBlock(TagsCadastrosVO $dados)
    {

        $model = new TagsCadastros();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtagcadastro)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtagcadastro = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        // $dados->inativar = 'false';

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TagsCadastrosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new TagsCadastrosVO();
                $vo->codtagcadastro = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TagsCadastrosVO $dados)
    {

        $dados->mandatoryProp(array("codtagcadastro"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('tagscadastros')}
								  WHERE codtagcadastro = {$dados->codtagcadastro} ");

    }

    /**
     * Load all records
     */
    public function getAll(TagsCadastrosVO $dados = null)
    {

        $sql = " SELECT
                codtagcadastro as id,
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

    public function toggleInativar(TagsCadastrosVO $dados)
    {
        $dados->mandatoryProp(["codtagcadastro", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("tagscadastros"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagcadastro", $dados->codtagcadastro, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TagsCadastrosVO $dados = null)
    {

        $sql = " SELECT count(codtagcadastro) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TagsCadastrosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tagscadastros')}
	            WHERE reciclar = false ";

        if (!empty($dados->codtagcadastro)) {
            $sql .= " AND codtagcadastro = {$dados->codtagcadastro} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->ids)) {
            $sql .= " AND codtagcadastro in ({$dados->ids}) ";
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

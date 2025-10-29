<?php

class TagsOrcamentoVendas extends ADAO
{

    public function listarDadosAMF(TagsOrcamentoVendasVO $dados = null)
    {

        $sql = " SELECT
				 p.codtagorcamentovenda as id,
                 p.*
				 FROM  {$this->getSchema('tagsorcamentovendas')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtagorcamentovenda)) {
            $sql .= " AND codtagorcamentovenda = {$dados->codtagorcamentovenda} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TagsOrcamentoVendasVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("tagsorcamentovendas")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TagsOrcamentoVendasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtagorcamentovenda) AS proximocodigo
												FROM " . $obQuery->getSchema('tagsorcamentovendas') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('tagsorcamentovendas') . "(
            									codtagorcamentovenda, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtagorcamentovenda),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('tagsorcamentovendas'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TagsOrcamentoVendasVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("tagsorcamentovendas"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagorcamentovenda", $dados->codtagorcamentovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNewBlock(TagsOrcamentoVendasVO $dados)
    {

        $model = new TagsOrcamentoVendas();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtagorcamentovenda)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtagorcamentovenda = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        // $dados->inativar = 'false';

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TagsOrcamentoVendasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new TagsOrcamentoVendasVO();
                $vo->codtagorcamentovenda = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TagsOrcamentoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codtagorcamentovenda"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('tagsorcamentovendas')}
								  WHERE codtagorcamentovenda = {$dados->codtagorcamentovenda} ");

    }

    /**
     * Load all records
     */
    public function getAll(TagsOrcamentoVendasVO $dados = null)
    {

        $sql = " SELECT
                codtagorcamentovenda as id,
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

    public function toggleInativar(TagsOrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(["codtagorcamentovenda", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("tagsorcamentovendas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagorcamentovenda", $dados->codtagorcamentovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TagsOrcamentoVendasVO $dados = null)
    {

        $sql = " SELECT count(codtagorcamentovenda) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TagsOrcamentoVendasVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tagsorcamentovendas')}
	            WHERE reciclar = false ";

        if (!empty($dados->codtagorcamentovenda)) {
            $sql .= " AND codtagorcamentovenda = {$dados->codtagorcamentovenda} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->ids)) {
            $sql .= " AND codtagorcamentovenda in ({$dados->ids}) ";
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

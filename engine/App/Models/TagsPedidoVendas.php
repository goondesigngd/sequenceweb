<?php

class TagsPedidoVendas extends ADAO
{

    public function listarDadosAMF(TagsPedidoVendasVO $dados = null)
    {

        $sql = " SELECT
				 p.codtagpedidovenda as id,
                 p.*
				 FROM  {$this->getSchema('tagspedidovendas')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtagpedidovenda)) {
            $sql .= " AND codtagpedidovenda = {$dados->codtagpedidovenda} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TagsPedidoVendasVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("tagspedidovendas")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TagsPedidoVendasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtagpedidovenda) AS proximocodigo
												FROM " . $obQuery->getSchema('tagspedidovendas') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('tagspedidovendas') . "(
            									codtagpedidovenda, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtagpedidovenda),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('tagspedidovendas'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TagsPedidoVendasVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("tagspedidovendas"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagpedidovenda", $dados->codtagpedidovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNewBlock(TagsPedidoVendasVO $dados)
    {

        $model = new TagsPedidoVendas();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtagpedidovenda)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtagpedidovenda = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        // $dados->inativar = 'false';

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TagsPedidoVendasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new TagsPedidoVendasVO();
                $vo->codtagpedidovenda = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TagsPedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codtagpedidovenda"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('tagspedidovendas')}
								  WHERE codtagpedidovenda = {$dados->codtagpedidovenda} ");

    }

    /**
     * Load all records
     */
    public function getAll(TagsPedidoVendasVO $dados = null)
    {

        $sql = " SELECT
                codtagpedidovenda as id,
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

    public function toggleInativar(TagsPedidoVendasVO $dados)
    {
        $dados->mandatoryProp(["codtagpedidovenda", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("tagspedidovendas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagpedidovenda", $dados->codtagpedidovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TagsPedidoVendasVO $dados = null)
    {

        $sql = " SELECT count(codtagpedidovenda) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TagsPedidoVendasVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tagspedidovendas')}
	            WHERE reciclar = false ";

        if (!empty($dados->codtagpedidovenda)) {
            $sql .= " AND codtagpedidovenda = {$dados->codtagpedidovenda} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->ids)) {
            $sql .= " AND codtagpedidovenda in ({$dados->ids}) ";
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

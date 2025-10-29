<?php

class TagsProdutos extends ADAO
{

    public function listarDadosAMF(TagsProdutosVO $dados = null)
    {

        $sql = " SELECT
				 p.codtagproduto as id,
                 p.*
				 FROM  {$this->getSchema('tagsprodutos')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtagproduto)) {
            $sql .= " AND codtagproduto = {$dados->codtagproduto} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TagsProdutosVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("tagsprodutos")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TagsProdutosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtagproduto) AS proximocodigo
												FROM " . $obQuery->getSchema('tagsprodutos') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('tagsprodutos') . "(
            									codtagproduto, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtagproduto),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('tagsprodutos'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TagsProdutosVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("tagsprodutos"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagproduto", $dados->codtagproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNewBlock(TagsProdutosVO $dados)
    {

        $model = new TagsProdutos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtagproduto)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtagproduto = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        // $dados->inativar = 'false';

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TagsProdutosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new TagsProdutosVO();
                $vo->codtagproduto = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TagsProdutosVO $dados)
    {

        $dados->mandatoryProp(array("codtagproduto"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('tagsprodutos')}
								  WHERE codtagproduto = {$dados->codtagproduto} ");

    }

    /**
     * Load all records
     */
    public function getAll(TagsProdutosVO $dados = null)
    {

        $sql = " SELECT
                codtagproduto as id,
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

    public function toggleInativar(TagsProdutosVO $dados)
    {
        $dados->mandatoryProp(["codtagproduto", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("tagsprodutos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagproduto", $dados->codtagproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TagsProdutosVO $dados = null)
    {

        $sql = " SELECT count(codtagproduto) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TagsProdutosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tagsprodutos')}
	            WHERE reciclar = false ";

        if (!empty($dados->codtagproduto)) {
            $sql .= " AND codtagproduto = {$dados->codtagproduto} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->ids)) {
            $sql .= " AND codtagproduto in ({$dados->ids}) ";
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

<?php

class Tags extends ADAO
{

    public function listarDadosAMF(TagsVO $dados = null)
    {

        $sql = " SELECT
				 p.codtag as id, 
                 p.* 
				 FROM  {$this->getSchema('tags')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtag)) {
            $sql .= " AND codtag = {$dados->codtag} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TagsVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("tags")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TagsVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtag) AS proximocodigo
												FROM " . $obQuery->getSchema('tags') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('tags') . "(
            									codtag, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtag),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('tags'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TagsVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("tags"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtag", $dados->codtag, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNewBlock(TagsVO $dados)
    {

        $model = new Tags();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtag)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtag = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        // $dados->inativar = 'false';

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TagsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new TagsVO();
                $vo->codtag = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TagsVO $dados)
    {

        $dados->mandatoryProp(array("codtag"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('tags')}
								  WHERE codtag = {$dados->codtag} ");

    }

    /**
     * Load all records
     */
    public function getAll(TagsVO $dados = null)
    {

        $sql = " SELECT
                codtag as id,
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

    public function toggleInativar(TagsVO $dados) {
        $dados->mandatoryProp(["codtag", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("tags"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtag", $dados->codtag, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TagsVO $dados = null)
    {

        $sql = " SELECT count(codtag) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TagsVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tags')}
	            WHERE reciclar = false ";

        if (!empty($dados->codtag)) {
            $sql .= " AND codtag = {$dados->codtag} ";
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

}

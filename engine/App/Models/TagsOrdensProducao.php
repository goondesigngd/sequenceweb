<?php

class TagsOrdensProducao extends ADAO
{

    public function listarDadosAMF(TagsOrdensProducaoVO $dados = null)
    {

        $sql = " SELECT
				 p.codtagordemproducao as id,
                 p.*
				 FROM  {$this->getSchema('tagsordensproducao')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtagordemproducao)) {
            $sql .= " AND codtagordemproducao = {$dados->codtagordemproducao} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TagsOrdensProducaoVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("tagsordensproducao")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TagsOrdensProducaoVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtagordemproducao) AS proximocodigo
												FROM " . $obQuery->getSchema('tagsordensproducao') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('tagsordensproducao') . "(
            									codtagordemproducao, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtagordemproducao),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('tagsordensproducao'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TagsOrdensProducaoVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("tagsordensproducao"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagordemproducao", $dados->codtagordemproducao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNewBlock(TagsOrdensProducaoVO $dados)
    {

        $model = new TagsOrdensProducao();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtagordemproducao)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtagordemproducao = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        // $dados->inativar = 'false';

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TagsOrdensProducaoVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new TagsOrdensProducaoVO();
                $vo->codtagordemproducao = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TagsOrdensProducaoVO $dados)
    {

        $dados->mandatoryProp(array("codtagordemproducao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('tagsordensproducao')}
								  WHERE codtagordemproducao = {$dados->codtagordemproducao} ");

    }

    /**
     * Load all records
     */
    public function getAll(TagsOrdensProducaoVO $dados = null)
    {

        $sql = " SELECT
                codtagordemproducao as id,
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

    public function toggleInativar(TagsOrdensProducaoVO $dados)
    {
        $dados->mandatoryProp(["codtagordemproducao", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("tagsordensproducao"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagordemproducao", $dados->codtagordemproducao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TagsOrdensProducaoVO $dados = null)
    {

        $sql = " SELECT count(codtagordemproducao) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TagsOrdensProducaoVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tagsordensproducao')}
	            WHERE reciclar = false ";

        if (!empty($dados->codtagordemproducao)) {
            $sql .= " AND codtagordemproducao = {$dados->codtagordemproducao} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->ids)) {
            $sql .= " AND codtagordemproducao in ({$dados->ids}) ";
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

<?php

class TiposAtividades extends ADAO
{

    public function listarDadosAMF(TiposAtividadesVO $dados = null)
    {

        $sql = " SELECT
                 codtipoatividade as id,
                 *
                 FROM {$this->getSchema("tiposatividades")}
                 WHERE inativar = false ";

        if (!empty($dados->codtipoatividade)) {
            $sql .= " AND codtipoatividade = {$dados->codtipoatividade} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao = '{$dados->descricao}' ";
        }

        if (!empty($dados->modulo)) {
            $sql .= " AND modulo = '{$dados->modulo}' ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getListData(TiposAtividadesVO $dados = null)
    {

        $dados->mandatoryProp(array("codtipoatividade"));

        $sql = " SELECT
                 *
                 FROM {$this->getSchema("tiposatividades")}
                 WHERE codtipoatividade = {$dados->codtipoatividade}
                  ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TiposAtividadesVO $dados = null)
    {

        $this->setTable($this->getSchema("tiposatividades"));
        $this->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setReturningFields(array("codtipoatividade"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(TiposAtividadesVO $dados)
    {

        $this->setTable($this->getSchema("tiposatividades"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("modulo", $dados->modulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        //$this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtipoatividade", $dados->codtipoatividade, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TiposAtividadesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new TiposAtividadesVO();
                $vo->codtipoatividade = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TiposAtividadesVO $dados)
    {

        $dados->mandatoryProp(array("codtipoatividade"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('tiposatividades')}
								  WHERE codtipoatividade = {$dados->codtipoatividade} ");

    }

    /**
     * Load all records
     */
    public function getAll(TiposAtividadesVO $dados = null)
    {

        $sql = " SELECT
                codtipoatividade as id,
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

    /**
     * Load record just to count
     */
    public function countData(TiposAtividadesVO $dados = null)
    {

        $sql = " SELECT count(codtipoatividade) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TiposAtividadesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tiposatividades')}
	            WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND codtipoatividade = {$dados->id} ";
        }

        if (!empty($dados->codtipoatividade)) {
            $sql .= " AND codtipoatividade = {$dados->codtipoatividade} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(descricao,'')||' '))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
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
    public function insertNew(TiposAtividadesVO $dados)
    {

        $model = new TiposAtividades();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtipoatividade)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtipoatividade = $dados->id = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao", "modulo"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

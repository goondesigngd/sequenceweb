<?php

class FluxosEmpresariais extends ADAO
{

    public function listarDadosAMF(FluxosEmpresariaisVO $dados = null)
    {

        $sql = " SELECT
                 codfluxoempresarial as id,
                 *
                 FROM {$this->getSchema("fluxosempresariais")} 
                 WHERE inativar = false ";

        if (!empty($dados->codfluxoempresarial)) {
            $sql .= " AND codfluxoempresarial = {$dados->codfluxoempresarial} ";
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

    public function getListData(FluxosEmpresariaisVO $dados = null)
    {

        $dados->mandatoryProp(array("codfluxoempresarial"));

        $sql = " SELECT
                 *
                 FROM {$this->getSchema("fluxosempresariais")}
                 WHERE codfluxoempresarial = {$dados->codfluxoempresarial} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(FluxosEmpresariaisVO $dados = null)
    {

        $this->setTable($this->getSchema("fluxosempresariais"));
        $this->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setReturningFields(array("codfluxoempresarial"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(FluxosEmpresariaisVO $dados)
    {

        $this->setTable($this->getSchema("fluxosempresariais"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("modulo", $dados->modulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        //$this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codfluxoempresarial", $dados->codfluxoempresarial, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(FluxosEmpresariaisVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new FluxosEmpresariaisVO();
                $vo->codfluxoempresarial = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(FluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(array("codfluxoempresarial"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('fluxosempresariais')}
								  WHERE codfluxoempresarial = {$dados->codfluxoempresarial} ");

    }

    /**
     * Load all records
     */
    public function getAll(FluxosEmpresariaisVO $dados = null)
    {

        $sql = " SELECT
                codfluxoempresarial as id,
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
    public function countData(FluxosEmpresariaisVO $dados = null)
    {

        $sql = " SELECT count(codfluxoempresarial) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(FluxosEmpresariaisVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('fluxosempresariais')}
	            WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND codfluxoempresarial = {$dados->id} ";
        }

        if (!empty($dados->codfluxoempresarial)) {
            $sql .= " AND codfluxoempresarial = {$dados->codfluxoempresarial} ";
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
    public function insertNew(FluxosEmpresariaisVO $dados)
    {

        $model = new FluxosEmpresariais();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codfluxoempresarial)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codfluxoempresarial = $dados->id = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao", "modulo"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

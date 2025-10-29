<?php

class EstagiosFluxosEmpresariais extends ADAO
{

    public function listarDadosAMF(EstagiosFluxosEmpresariaisVO $dados)
    {

        //$dados->mandatoryProp(["codmodulo", "inativar"]);

        $sql = " SELECT
                 codestagiofluxoempresarial as id,
                 *
                 FROM {$this->getSchema("estagiosfluxosempresariais")}
                WHERE inativar = false ";

        if (!empty($dados->codestagiofluxoempresarial)) {
            $sql .= " AND codestagiofluxoempresarial = {$dados->codestagiofluxoempresarial} ";
        }

        if (!empty($dados->codfluxoempresarial)) {
            $sql .= " AND codfluxoempresarial = {$dados->codfluxoempresarial} ";
        }

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EstagiosFluxosEmpresariaisVO $dados = null)
    {

        $this->setTable($this->getSchema("estagiosfluxosempresariais"));
        $this->setFieldAndValue("codfluxoempresarial", $dados->codfluxoempresarial, QueryManager::$tipo_number);
        $this->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setReturningFields(array("codestagiofluxoempresarial"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(EstagiosFluxosEmpresariaisVO $dados)
    {

        $this->setTable($this->getSchema("estagiosfluxosempresariais"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codestagiofluxoempresarial", $dados->codestagiofluxoempresarial, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(EstagiosFluxosEmpresariaisVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new EstagiosFluxosEmpresariaisVO();
                $vo->codestagiofluxoempresarial = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(EstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(array("codestagiofluxoempresarial"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('estagiosfluxosempresariais')}
								  WHERE codestagiofluxoempresarial = {$dados->codestagiofluxoempresarial} ");

    }

    /**
     * Load all records
     */
    public function getAll(EstagiosFluxosEmpresariaisVO $dados = null)
    {

        $sql = " SELECT
                codestagiofluxoempresarial as id,
                 (SELECT descricao FROM {$this->getSchema("fluxosempresariais")} where codfluxoempresarial = l.codfluxoempresarial ) as fluxoempresarial,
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
    public function countData(EstagiosFluxosEmpresariaisVO $dados = null)
    {

        $sql = " SELECT count(codestagiofluxoempresarial) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(EstagiosFluxosEmpresariaisVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('estagiosfluxosempresariais')} l
	            WHERE reciclar = false ";

        if (!empty($dados->codestagiofluxoempresarial)) {
            $sql .= " AND codestagiofluxoempresarial = {$dados->codestagiofluxoempresarial} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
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
    public function insertNew(EstagiosFluxosEmpresariaisVO $dados)
    {

        $model = new EstagiosFluxosEmpresariais();
        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codestagiofluxoempresarial)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codestagiofluxoempresarial = $dados->id = $model->inserirDadosAMF($dados)->proximocodigo;
        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

    public function getFlowFirstStage(EstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(["modulo"]);

        $sql = " SELECT
                 codestagiofluxoempresarial as id,
                 e.*
                 FROM {$this->getSchema("estagiosfluxosempresariais")} e
                 LEFT JOIN {$this->getSchema("fluxosempresariais")} f ON f.codfluxoempresarial = e.codfluxoempresarial
                 WHERE e.inativar = false
                 AND f.inativar = false
                 AND f.modulo = '{$dados->modulo}'
                 ORDER BY e.codestagiofluxoempresarial ASC
                 LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

}

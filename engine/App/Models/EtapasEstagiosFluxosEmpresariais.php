<?php

class EtapasEstagiosFluxosEmpresariais extends ADAO
{

    public function listarDadosAMF(EtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $sql = " SELECT
                 codetapaestagiofluxoempresarial as id,
                 *
                 FROM {$this->getSchema("etapasestagiosfluxosempresariais")} l
                 WHERE inativar = false ";

        if (!empty($dados->codestagiofluxoempresarial)) {
            $sql .= " AND codestagiofluxoempresarial = {$dados->codestagiofluxoempresarial} ";
        }

        if (!empty($dados->codetapaestagiofluxoempresarial)) {
            $sql .= " AND codetapaestagiofluxoempresarial = {$dados->codetapaestagiofluxoempresarial} ";
        }

        $sql .= " ORDER BY codetapaestagiofluxoempresarial ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EtapasEstagiosFluxosEmpresariaisVO $dados = null)
    {

        $dados->mandatoryProp(array("codestagiofluxoempresarial"));

        $this->setTable($this->getSchema("etapasestagiosfluxosempresariais"));
        //$this->setFieldAndValue("datacadastro", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setFieldAndValue("codestagiofluxoempresarial", $dados->codestagiofluxoempresarial, QueryManager::$tipo_data);
        $this->setReturningFields(array("codetapaestagiofluxoempresarial"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(EtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $this->setTable($this->getSchema("etapasestagiosfluxosempresariais"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codetapaestagiofluxoempresarial", $dados->codetapaestagiofluxoempresarial, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(EtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new EtapasEstagiosFluxosEmpresariaisVO();
                $vo->codetapaestagiofluxoempresarial = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(EtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(array("codetapaestagiofluxoempresarial"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('etapasestagiosfluxosempresariais')}
								  WHERE codetapaestagiofluxoempresarial = {$dados->codetapaestagiofluxoempresarial} ");

    }

    /**
     * Load all records
     */
    public function getAll(EtapasEstagiosFluxosEmpresariaisVO $dados = null)
    {

        $sql = " SELECT
                codetapaestagiofluxoempresarial as id,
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
    public function countData(EtapasEstagiosFluxosEmpresariaisVO $dados = null)
    {

        $sql = " SELECT count(codetapaestagiofluxoempresarial) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(EtapasEstagiosFluxosEmpresariaisVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('etapasestagiosfluxosempresariais')} l WHERE 1=1 ";

        if (!empty($dados->codetapaestagiofluxoempresarial)) {
            $sql .= " AND codetapaestagiofluxoempresarial = {$dados->codetapaestagiofluxoempresarial} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
            // $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->codestagiofluxoempresarial)) {
            $sql .= " AND codestagiofluxoempresarial = {$dados->codestagiofluxoempresarial} ";
        }

        // // Inativos
        // if (isset($dados->inativar)) {
        //     if ($this->getBoolean($dados->inativar)) {
        //         $sql .= " AND inativar = true ";
        //     } else {
        //         $sql .= " AND inativar = false ";
        //     }
        // }

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNew(EtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $model = new EtapasEstagiosFluxosEmpresariais();
        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codetapaestagiofluxoempresarial)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codetapaestagiofluxoempresarial = $dados->id = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

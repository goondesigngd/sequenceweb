<?php

class DadosEstagiosFluxosEmpresariais extends ADAO
{

    public function getListData(DadosEstagiosFluxosEmpresariaisVO $dados)
    {

        //$dados->mandatoryProp(array("modulo"));

        $sql = " SELECT
                 *,
                 coalesce(de.progresso,0) as progresso
                 FROM {$this->getSchema("estagiosfluxosempresariais")} e
                 LEFT JOIN {$this->getSchema("dadosestagiosfluxosempresariais")} de ON e.codestagiofluxoempresarial = de.codestagiofluxoempresarial
                 WHERE e.inativar = false  ";

        if (!empty($dados->codfluxoempresarial)) {
            $sql .= " AND de.codfluxoempresarial = {$dados->codfluxoempresarial} ";
            //$this->lock = false;
        }

        if (!empty($dados->codestagiofluxoempresarial)) {
            $sql .= " AND de.codestagiofluxoempresarial = '{$dados->codestagiofluxoempresarial}' ";
            //$this->lock = false;
        }

        if (!empty($dados->modulo)) {
            $sql .= " AND de.modulo = '{$dados->modulo}' ";
            //$this->lock = false;
        }

        if (!empty($dados->codmodulo)) {
            $sql .= " AND de.codmodulo = {$dados->codmodulo} ";
            $this->lock = false;
        }

        if (!empty($dados->moduloprev)) {
            $sql .= " AND de.moduloprev = '{$dados->moduloprev}' ";
            //$this->lock = false;
        }

        if (!empty($dados->codmoduloprev)) {
            $sql .= " AND de.codmoduloprev = {$dados->codmoduloprev} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " LIMIT 0 ";
        }

        //dd($sql);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(DadosEstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(array("codmodulo", "modulo", "codestagiofluxoempresarial", "codfluxoempresarial"));

        $this->setTable($this->getSchema("dadosestagiosfluxosempresariais"));
        $this->setFieldAndValue("codfluxoempresarial", $dados->codfluxoempresarial, QueryManager::$tipo_number);
        $this->setFieldAndValue("codestagiofluxoempresarial", $dados->codestagiofluxoempresarial, QueryManager::$tipo_number);
        $this->setFieldAndValue("codmodulo", $dados->codmodulo, QueryManager::$tipo_number);
        $this->setFieldAndValue("modulo", $dados->modulo, QueryManager::$tipo_char);
        $this->setFieldAndValue("codmoduloprev", $dados->codmoduloprev, QueryManager::$tipo_number);
        $this->setFieldAndValue("moduloprev", $dados->moduloprev, QueryManager::$tipo_char);

        $this->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setReturningFields(array("codfluxoempresarial"), array("proximocodigo"));

        $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(DadosEstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(array("codmodulo", "modulo", "codestagiofluxoempresarial", "codfluxoempresarial"));

        $this->setTable($this->getSchema("dadosestagiosfluxosempresariais"));
        $this->setFieldAndValue("progresso", $dados->progresso, QueryManager::$tipo_number, $this->emptyRec, true);

        $this->setFieldAndValueWhereCondition("codmodulo", $dados->codmodulo, QueryManager::$tipo_number);
        $this->setFieldAndValueWhereCondition("modulo", $dados->modulo);
        $this->setFieldAndValueWhereCondition("codestagiofluxoempresarial", $dados->codestagiofluxoempresarial, QueryManager::$tipo_number);
        $this->setFieldAndValueWhereCondition("codfluxoempresarial", $dados->codfluxoempresarial, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNew(DadosEstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(["modulo"]);

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // Busca o estagio do lead;
        // $estagiosFluxosEmpresariaisVO = new EstagiosFluxosEmpresariaisVO();
        // $estagiosFluxosEmpresariaisVO->modulo = $dados->modulo;

        //$estagiosFluxosEmpresariais = new EstagiosFluxosEmpresariais();
        //$estagiosFluxosEmpresariais->getFlowFirstStage($estagiosFluxosEmpresariaisVO);

        // $dados->codfluxoempresarial = $estagiosFluxosEmpresariais->get('codfluxoempresarial');
        // $dados->codestagiofluxoempresarial = $estagiosFluxosEmpresariais->get('codestagiofluxoempresarial');

        // inserir o estágio
        $this->inserirDadosAMF($dados);

        // // inserir a etapa do estágio
        // $etapasEstagiosFluxosEmpresariaisVO = new EtapasEstagiosFluxosEmpresariaisVO();
        // $etapasEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $estagiosFluxosEmpresariais->get('codestagiofluxoempresarial');

        // $etapasEstagiosFluxosEmpresariais = new EtapasEstagiosFluxosEmpresariais();
        // $etapasEstagiosFluxosEmpresariais->listarDadosAMF($etapasEstagiosFluxosEmpresariaisVO);

        // for ($i = 0; $i < getCounter($etapasEstagiosFluxosEmpresariais->result); $i++) {

        //     $dadosEtapasEstagiosFluxosEmpresariaisVO = new DadosEtapasEstagiosFluxosEmpresariaisVO();
        //     $dadosEtapasEstagiosFluxosEmpresariaisVO->modulo = $dados->modulo;
        //     $dadosEtapasEstagiosFluxosEmpresariaisVO->codmodulo = $dados->codmodulo;
        //     $dadosEtapasEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $dados->codestagiofluxoempresarial;
        //     $dadosEtapasEstagiosFluxosEmpresariaisVO->codetapaestagiofluxoempresarial = $etapasEstagiosFluxosEmpresariais->getItemNew('codetapaestagiofluxoempresarial', $i);

        //     $dadosEtapasEstagiosFluxosEmpresariais = new DadosEtapasEstagiosFluxosEmpresariais();
        //     $dadosEtapasEstagiosFluxosEmpresariais->inserirDadosAMF($dadosEtapasEstagiosFluxosEmpresariaisVO);

        // }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados;
    }

}

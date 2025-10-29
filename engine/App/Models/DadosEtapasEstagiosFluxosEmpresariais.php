<?php

class DadosEtapasEstagiosFluxosEmpresariais extends ADAO
{

    public function inserirDadosAMF(DadosEtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(["codmodulo", "modulo", "codestagiofluxoempresarial", "codetapaestagiofluxoempresarial", "codfluxoempresarial"]);

        $this->setTable($this->getSchema("dadosetapasestagiosfluxosempresariais"));
        $this->setFieldAndValue("codmodulo", $dados->codmodulo, QueryManager::$tipo_number);
        $this->setFieldAndValue("modulo", $dados->modulo, QueryManager::$tipo_char);
        $this->setFieldAndValue("codfluxoempresarial", $dados->codfluxoempresarial, QueryManager::$tipo_number);
        $this->setFieldAndValue("codestagiofluxoempresarial", $dados->codestagiofluxoempresarial, QueryManager::$tipo_number);
        $this->setFieldAndValue("codetapaestagiofluxoempresarial", $dados->codetapaestagiofluxoempresarial, QueryManager::$tipo_number);
        $this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_bool);
        $this->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setReturningFields(array("codmodulo"), array("codmodulo"));

        $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNew(DadosEtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $this->inserirDadosAMF($dados);

        return $dados;
    }

    public function getListData(DadosEtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(array("modulo", "codmodulo", "codestagiofluxoempresarial"));

        $sql = "
        SELECT e.*,
		COALESCE((SELECT valor FROM {$this->getSchema("dadosetapasestagiosfluxosempresariais")}
		WHERE e.codestagiofluxoempresarial = codestagiofluxoempresarial
		AND e.codetapaestagiofluxoempresarial = codetapaestagiofluxoempresarial
		AND modulo = '{$dados->modulo}' AND codmodulo = {$dados->codmodulo}),false) AS valor
        FROM {$this->getSchema("etapasestagiosfluxosempresariais")} e
        WHERE e.inativar = false
        AND e.codestagiofluxoempresarial = {$dados->codestagiofluxoempresarial}
        ORDER BY e.codetapaestagiofluxoempresarial ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getCheckedToProgress(DadosEtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(array("modulo", "codmodulo", "codestagiofluxoempresarial"));

        $sql = " SELECT * FROM {$this->getSchema("dadosetapasestagiosfluxosempresariais")}
        WHERE codmodulo = {$dados->codmodulo}
        AND modulo = '{$dados->modulo}'
        AND codestagiofluxoempresarial = {$dados->codestagiofluxoempresarial}
        AND valor = true";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getTotalToProgress(DadosEtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(array("modulo", "codmodulo", "codestagiofluxoempresarial"));

        $sql = " SELECT * FROM {$this->getSchema("dadosetapasestagiosfluxosempresariais")}
        WHERE codmodulo = {$dados->codmodulo}
        AND modulo = '{$dados->modulo}'
        AND codestagiofluxoempresarial = {$dados->codestagiofluxoempresarial} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function removeAllData(DadosEtapasEstagiosFluxosEmpresariaisVO $dados)
    {

        $dados->mandatoryProp(["codfluxoempresarial", "codestagiofluxoempresarial", "codmodulo"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('dadosetapasestagiosfluxosempresariais')}
								  WHERE codfluxoempresarial = {$dados->codfluxoempresarial}
                                  AND  codestagiofluxoempresarial = {$dados->codestagiofluxoempresarial}
                                  AND  codmodulo = {$dados->codmodulo} ");

    }

}

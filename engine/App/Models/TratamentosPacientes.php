<?php

class TratamentosPacientes extends ADAO
{
    // Tipo pessoa
    const STATUS_TRATAMENTO_EM_TRATAMENTO = 1;
    const STATUS_TRATAMENTO_ALTA = 2;

    public function listarDadosAMF(TratamentosPacientesVO $dados = null)
    {

        $sql = " SELECT
				 p.codtratamentopaciente AS id,
                 p.*
				 FROM  {$this->getSchema('tratamentospacientes')} p
				 WHERE 1=1 ";

        if (!empty($dados->codprofissionalinicio)) {
            $sql .= " AND p.codprofissionalinicio = {$dados->codprofissionalinicio} ";
        }

        if (!empty($dados->codfinalidadeatendimentoclinico)) {
            $sql .= " AND p.codfinalidadeatendimentoclinico = {$dados->codfinalidadeatendimentoclinico} ";
        }

        if (!empty($dados->codtratamentopaciente)) {
            $sql .= " AND p.codtratamentopaciente = {$dados->codtratamentopaciente} ";
        }

        if (!empty($dados->parecer)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||parecer||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->parecer}'))||'%' ";

        }

        $sql .= " ORDER BY p.parecer ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TratamentosPacientesVO $dados)
    {
        $dados->mandatoryProp(array("codprofissionalinicio", "codpaciente", "codatendimentoclinicoinicio", "codfinalidadeatendimentoclinico"));

        $this->setTable($this->getSchema("tratamentospacientes"));
        $this->setFieldAndValue("codpaciente", $dados->codpaciente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfinalidadeatendimentoclinico", $dados->codfinalidadeatendimentoclinico, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codprofissionalinicio", $dados->codprofissionalinicio, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codatendimentoclinicoinicio", $dados->codatendimentoclinicoinicio, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datainicio", $this->getCurrentDate(), QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horainicio", $this->getCurrentTime(), QueryManager::$tipo_time, $this->emptyRec);

        $this->setReturningFields(array("codtratamentopaciente"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(TratamentosPacientesVO $dados)
    {

        $this->setTable($this->getSchema("tratamentospacientes"));
        $this->setFieldAndValue("codprofissionalalta", $dados->codprofissionalalta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codatendimentoclinicoalta", $dados->codatendimentoclinicoalta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("dataalta", $dados->dataalta, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaalta", $dados->horaalta, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("pareceralta", $dados->pareceralta, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("quantidadeatendimentos", $dados->quantidadeatendimentos, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codtratamentopaciente", $dados->codtratamentopaciente, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TratamentosPacientesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $TratamentosPacientesVO = new TratamentosPacientesVO();
                $TratamentosPacientesVO->codtratamentopaciente = $dados->selects[$i];
                $this->excluir($TratamentosPacientesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TratamentosPacientesVO $dados)
    {

        $dados->mandatoryProp(array("codtratamentopaciente"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('tratamentospacientes')}
									WHERE codtratamentopaciente = {$dados->codtratamentopaciente} ");

    }
    /**
     * Load all records
     */
    public function getAll(TratamentosPacientesVO $dados)
    {

        $dados->mandatoryProp(["codpaciente"]);

        $sql = " SELECT
                codtratamentopaciente as id,
                (select nome from {$this->getSchema('cadastros')} where codcadastro = dpc.codpaciente ) as paciente,
                (select razao from {$this->getSchema('fornecedores')} where codfornecedor = dpc.codprofissionalinicio ) as profissional,
                (select descricao from {$this->getSchema('finalidadesatendimentoclinico')} where codfinalidadeatendimentoclinico = dpc.codfinalidadeatendimentoclinico ) as finalidadeatendimentoclinico,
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
    public function countData(TratamentosPacientesVO $dados = null)
    {

        $sql = " SELECT count(codtratamentopaciente) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TratamentosPacientesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tratamentospacientes')} dpc
	            WHERE 1=1 ";

        if (!empty($dados->codtratamentopaciente)) {
            $sql .= " AND codtratamentopaciente = {$dados->codtratamentopaciente} ";
        }

        if (!empty($dados->codfinalidadeatendimentoclinico)) {
            $sql .= " AND codfinalidadeatendimentoclinico = {$dados->codfinalidadeatendimentoclinico} ";
        }

        if (!empty($dados->codpaciente)) {
            $sql .= " AND codpaciente = {$dados->codpaciente} ";
        }

        if (!empty($dados->codprofissionalinicio)) {
            $sql .= " AND codprofissionalinicio = {$dados->codprofissionalinicio} ";
        }

        if (!empty($dados->status)) {
            $sql .= " AND status = {$dados->status} ";
        }

        if (!empty($dados->pareceralta)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||parecer||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->pareceralta}'))||'%' ";
        }

        // Inativos

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(TratamentosPacientesVO $dados)
    {

        $model = new TratamentosPacientes();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtratamentopaciente)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtratamentopaciente = $model->inserirDadosAMF($dados)->proximocodigo;
        }

        $dados->mandatoryProp(array("codtratamentopaciente"));

        $model->alterarDadosAMF($dados);

        return $dados;

    }

}

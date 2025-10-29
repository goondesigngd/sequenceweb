<?php

class Atividades extends ADAO
{

    const STATUS_CONCLUIDO = 1;
    const STATUS_ABERTO = 2;

    public function __construct()
    {
        parent::__construct();
        $this->id_name = "codatividade";
        $this->table_name = "atividades";
    }

    public function listarDadosAMF(AtividadesFilterVO $dados = null)
    {

        $sql = " SELECT
                 {$this->id_name} as id,
                 (SELECT descricao FROM {$this->getSchema("tiposatividades")} WHERE codtipoatividade=a.codtipoatividade) as tipoatividade,
                 *
                 FROM {$this->getSchema($this->table_name)} a
                 WHERE 1=1 ";

        if (!empty($dados->codatividade)) {
            $sql .= " AND codatividade = {$dados->codatividade} ";
        }

        if (!empty($dados->assunto)) {
            $sql .= " AND assunto = '{$dados->assunto}' ";
        }

        if (!empty($dados->modulo)) {
            $sql .= " AND modulo = '{$dados->modulo}' ";
        }

        $sql .= " ORDER BY assunto ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getListData(AtividadesFilterVO $dados = null)
    {

        $dados->mandatoryProp(array("codatividade"));

        $sql = " SELECT
                 *
                 FROM {$this->getSchema($this->table_name)}
                 WHERE codatividade = {$dados->codatividade}
                  ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(AtividadesVO $dados = null)
    {
        //$dados->mandatoryProp(array("modulo", "codmodulo"));

        $this->setTable($this->getSchema($this->table_name));

        $this->setFieldAndValue("datacriacao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setFieldAndValue("horacriacao", $this->getCurrentTime(), QueryManager::$tipo_data);
        $this->setFieldAndValue("modulo", $dados->modulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codmodulo", $dados->codmodulo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setReturningFields(array($this->id_name), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(AtividadesVO $dados)
    {

        $dados->mandatoryProp(array($this->id_name));

        $this->alterTable($this->table_name, $dados);

        $this->setFieldAndValue("assunto", $dados->assunto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codtipoatividade", $dados->codtipoatividade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("local", $dados->local, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("email", $dados->email, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("telefone", $dados->telefone, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataagenda", $dados->dataagenda, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaagenda", $dados->horaagenda, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("dataconclusao", $dados->dataconclusao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaconclusao", $dados->horaconclusao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("prioridade", $dados->prioridade, QueryManager::$tipo_number, $this->emptyRec);

        $id_name = $this->id_name;

        $this->setFieldAndValueWhereCondition($this->id_name, $dados->$id_name, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(AtividadesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new AtividadesVO();
                $vo->codatividade = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(AtividadesVO $dados)
    {

        $dados->mandatoryProp(array($this->id_name));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema($this->table_name)}
								  WHERE codatividade = {$dados->codatividade} ");

    }

    public function drop(AtividadesVO $dados)
    {

        $dados->mandatoryProp(array("modulo", "codmodulo"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema($this->table_name)}
								WHERE modulo = '{$dados->modulo}'
                                AND codmodulo = {$dados->codmodulo} ");

    }

    /**
     * Load all records
     */
    public function getAll(AtividadesFilterVO $dados = null)
    {

        $sql = " SELECT
                {$this->id_name} as id,
                (SELECT descricao FROM {$this->getSchema("tiposatividades")} WHERE codtipoatividade=a.codtipoatividade) as tipoatividade,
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
    public function countData(AtividadesFilterVO $dados = null)
    {

        $sql = " SELECT count({$this->id_name}) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(AtividadesFilterVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema($this->table_name)} a
	            WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND codatividade = {$dados->id} ";
        }

        if (!empty($dados->codatividade)) {
            $sql .= " AND codatividade = {$dados->codatividade} ";
        }

        if (!empty($dados->codusuario)) {
            $sql .= " AND codusuario = {$dados->codusuario} ";
        }

        if (!empty($dados->codmodulo)) {
            $sql .= " AND codmodulo = {$dados->codmodulo} ";
        }

        if (!empty($dados->modulo)) {
            $sql .= " AND modulo = '{$dados->modulo}' ";
        }

        if (!empty($dados->assunto)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(assunto,'')||' '))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->assunto}'))||'%' ";
        }

        if (!empty($dados->local)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(local,'')||' '))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->local}'))||'%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(email,'')||coalesce(telefone,'')||coalesce(assunto,'')||coalesce(observacoes,'')||' '))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->status)) {
            $sql .= " AND status = '{$dados->status}' ";
        }

        if (!empty($dados->prioridade)) {
            $sql .= " AND prioridade = {$dados->prioridade} ";
        }

        if (!empty($dados->codtipoatividade)) {
            $sql .= " AND codtipoatividade = {$dados->codtipoatividade} ";
        }

        if (!empty($dados->dataAgendaInicial)) {
            $sql .= " AND dataagenda >= '{$dados->dataAgendaInicial}' ";
        }

        if (!empty($dados->dataAgendaFinal)) {
            $sql .= " AND dataagenda <= '{$dados->dataAgendaFinal}' ";
        }

        if (!empty($dados->dataCriacaoInicial)) {
            $sql .= " AND datacriacao >= '{$dados->dataCriacaoInicial}' ";
        }

        if (!empty($dados->dataCriacaoFinal)) {
            $sql .= " AND datacriacao <= '{$dados->dataCriacaoFinal}' ";
        }

        if (!empty($dados->dataConclusaoInicial)) {
            $sql .= " AND dataconclusao >= '{$dados->dataConclusaoInicial}' ";
        }

        if (!empty($dados->dataConclusaoFinal)) {
            $sql .= " AND dataconclusao <= '{$dados->dataConclusaoFinal}' ";
        }

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNew(AtividadesVO $dados)
    {

        $model = new Atividades();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codatividade)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codatividade = $dados->id = $model->inserirDadosAMF($dados)->proximocodigo;
            $dados->mandatoryProp(array("assunto"));
        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

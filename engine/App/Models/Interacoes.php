<?php

class Interacoes extends ADAO
{

    const STATUS_NAO_LIDO = 1;
    const STATUS_LIDO = 2;

    public function listarDadosAMF(InteracoesVO $dados = null)
    {

        $sql = " SELECT
                 codinteracao as id,
                 *
                 FROM {$this->getSchema("interacoes")} a
                 WHERE 1=1 ";

        if (!empty($dados->codinteracao)) {
            $sql .= " AND codinteracao = {$dados->codinteracao} ";
        }

        if (!empty($dados->modulo)) {
            $sql .= " AND modulo = '{$dados->modulo}' ";
        }

        $sql .= " ORDER BY datainteracao DESC, horainteracao DESC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getListData(InteracoesVO $dados = null)
    {

        $dados->mandatoryProp(array("codinteracao"));

        $sql = " SELECT
                 *
                 FROM {$this->getSchema("interacoes")}
                 WHERE codinteracao = {$dados->codinteracao} ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(InteracoesVO $dados)
    {

        $dados->mandatoryProp(array("codusuario", "modulo", "codmodulo"));

        $this->setTable($this->getSchema("interacoes"));
        $this->setFieldAndValue("codinteracao", $this->compositeToken(), QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datainteracao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setFieldAndValue("horainteracao", $this->getCurrentTime(), QueryManager::$tipo_time);
        $this->setFieldAndValue("modulo", $dados->modulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codmodulo", $dados->codmodulo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codusuario", $dados->codusuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setReturningFields(array("codinteracao"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(InteracoesVO $dados)
    {

        $dados->mandatoryProp(array("codinteracao"));

        $this->setTable($this->getSchema("interacoes"));

        $this->setFieldAndValue("texto", $dados->texto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("lido", $dados->lido, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codinteracao", $dados->codinteracao, QueryManager::$tipo_char);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function lido(InteracoesVO $dados)
    {

        $dados->mandatoryProp(array("codinteracao"));

        $this->setTable($this->getSchema("interacoes"));

        $this->setFieldAndValue("lido", $dados->lido, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codinteracao", $dados->codinteracao, QueryManager::$tipo_char);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(InteracoesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new InteracoesVO();
                $vo->codinteracao = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(InteracoesVO $dados)
    {

        $dados->mandatoryProp(array("codinteracao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('interacoes')}
								  WHERE codinteracao = '{$dados->codinteracao}' ");

    }

    public function drop(InteracoesVO $dados)
    {

        $dados->mandatoryProp(array("modulo", "codmodulo"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('interacoes')}
								WHERE modulo = '{$dados->modulo}'
                                AND codmodulo = {$dados->codmodulo} ");

    }

    /**
     * Load all records
     */
    public function getAll(InteracoesVO $dados = null)
    {

        $sql = " SELECT
                codinteracao as id,
                (SELECT nome FROM  {$this->getSchema('usuarios')} WHERE codusuario =  i.codusuario ) as usuario,
                * " . $this->getFilter($dados);

        $sql .= " ORDER BY datainteracao DESC, horainteracao DESC ";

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
    public function countData(InteracoesVO $dados = null)
    {

        $sql = " SELECT count(codinteracao) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(InteracoesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('interacoes')} i
	            WHERE codmodulo = {$dados->codmodulo}
                AND modulo = '{$dados->modulo}' ";

        if (!empty($dados->id)) {
            $sql .= " AND codinteracao = '{$dados->id}' ";
        }

        if (!empty($dados->codinteracao)) {
            $sql .= " AND codinteracao = '{$dados->codinteracao}' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(texto,'')||' '))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNew(InteracoesVO $dados)
    {

        $model = new Interacoes();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codinteracao)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codinteracao = $dados->id = $model->inserirDadosAMF($dados)->proximocodigo;
            $dados->mandatoryProp(array("texto", "codusuario"));
        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

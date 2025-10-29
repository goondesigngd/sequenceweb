<?php

class Estados extends ADAO
{

    public function listarDadosAMF(EstadosVO $dados = null)
    {

        $this->sql = " SELECT codestado AS id, * FROM {$this->getSchema("estados")}
								WHERE reciclar = false ";

        if (!empty($dados->codestado)) {
            $this->sql .= " AND codestado = {$dados->codestado}";
        }

        $this->sql .= " ORDER BY descricao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // retorna os estados para api
    public function getStatesToApi(EstadosVO $dados)
    {
        $this->sql = " SELECT * FROM {$this->getSchema("estados")} WHERE reciclar = false";

        // you could entrace with any sql conditions, in not, =, or, !=, ...
        if ($dados->sqlcondition) {
            $this->sql .= $this->queryManager->getPreparedSqlCondition($dados->sqlcondition);
            $this->lock = false;
        }

        if ($this->lock) {
            //    $this -> sql .= " AND codpublicacao = 0 ";
        }

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(EstadosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codestado) AS proximocodigo
												FROM {$obQuery->getSchema("estados")}
												WHERE descricao is null
												AND reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("estados")}(
            									codestado, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codestado),0)) AS proximocodigo
												FROM {$obQuery->getSchema("estados")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(EstadosVO $dados)
    {

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("estados"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("sigla", $dados->sigla, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codigouf", $dados->codigouf, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("iest", $dados->iest, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codestado", $dados->codestado);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(EstadosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new EstadosVO();
                $vo->codestado = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(EstadosVO $dados)
    {

        $dados->mandatoryProp(array("codestado"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('estados')}
								  WHERE codestado = {$dados->codestado} ");

    }

    /**
     * Load all records
     */
    public function getAll(EstadosVO $dados = null)
    {

        $sql = " SELECT
                codestado as id,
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

    public function toggleInativar(EstadosVO $dados)
    {
        $dados->mandatoryProp(["codestado", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("estados"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codestado", $dados->codestado, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(EstadosVO $dados = null)
    {

        $sql = " SELECT count(codestado) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(EstadosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('estados')}
	            WHERE reciclar = false ";

        if (!empty($dados->codestado)) {
            $sql .= " AND codestado = {$dados->codestado} ";
        }

        if (!empty($dados->sigla)) {
            $sql .= " AND sigla ilike '{$dados->sigla}' ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        
        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(descricao,'')||coalesce(sigla,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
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
    public function insertNewBlock(EstadosVO $dados)
    {
        $dados->mandatoryProp(array("descricao","sigla")); // WP

        $model = new Estados();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codestado)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codestado = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

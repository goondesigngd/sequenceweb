<?php

class Bairros extends ADAO
{

    public function listarDadosAMF(BairrosVO $dados = null)
    {

        $sql = " SELECT
                 codbairro as id,
                 * FROM {$this->getSchema("bairros")}
                 WHERE reciclar = false ";

        if (!empty($dados->codbairro)) {
            $sql .= " AND codbairro = {$dados->codbairro} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(BairrosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codbairro) AS proximocodigo
												FROM {$obQuery->getSchema("bairros")}
												WHERE descricao is null
												AND reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("bairros")}(
            									codbairro, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codbairro),0)) AS proximocodigo
												FROM {$obQuery->getSchema("bairros")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(BairrosVO $dados)
    {

        //$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("bairros"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codbairro", $dados->codbairro, QueryManager::$tipo_number);

        $this->update();

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(BairrosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new BairrosVO();
                $vo->codbairro = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(BairrosVO $dados)
    {

        $dados->mandatoryProp(array("codbairro"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('bairros')}
								  WHERE codbairro = {$dados->codbairro} ");

    }

    /**
     * Load all records
     */
    public function getAll(BairrosVO $dados = null)
    {

        $sql = " SELECT
                codbairro as id,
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

    public function toggleInativar(BairrosVO $dados)
    {
        $dados->mandatoryProp(["codbairro", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("bairros"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codbairro", $dados->codbairro, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(BairrosVO $dados = null)
    {

        $sql = " SELECT count(codbairro) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(BairrosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('bairros')}
	            WHERE reciclar = false ";

        if (!empty($dados->codbairro)) {
            $sql .= " AND codbairro = {$dados->codbairro} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
            // $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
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
    public function insertNewBlock(BairrosVO $dados)
    {

        $model = new Bairros();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codbairro)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codbairro = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

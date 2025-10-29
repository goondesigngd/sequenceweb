<?php

class RelacoesTabelasGenericas extends ADAO
{

    public function listarDadosAMF(RelacoesTabelasGenericasVO $dados = null)
    {

        $sql = " SELECT
                 codrelacaotabelagenerica as id,
                 * FROM {$this->getSchema("relacoestabelasgenericas")}
                 WHERE reciclar = false ";

        if (!empty($dados->codrelacaotabelagenerica)) {
            $sql .= " AND codrelacaotabelagenerica = {$dados->codrelacaotabelagenerica} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listRelations(RelacoesTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codtabelarelacional"));

        $sql = " SELECT *
                 FROM {$this->getSchema("relacoestabelasgenericas")}
                 WHERE codtabelarelacional = {$dados->codtabelarelacional} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function checkRelation(RelacoesTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codtabelagenerica", "codtabelarelacional"));

        $sql = " SELECT *
                 FROM {$this->getSchema("relacoestabelasgenericas")}
                 WHERE codtabelarelacional = {$dados->codtabelarelacional}
                 AND codtabelagenerica = {$dados->codtabelagenerica} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(RelacoesTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codtabelagenerica", "codtabelarelacional", "descricao"));

        $this->setTable($this->getSchema("relacoestabelasgenericas"));
        $this->setFieldAndValue("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number);
        $this->setFieldAndValue("codtabelarelacional", $dados->codtabelarelacional, QueryManager::$tipo_number);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char);
        $this->setReturningFields(array("codrelacaotabelagenerica"), array("proximocodigo"));

        return $this->getNewCodeByInsert();

    }

    // public function alterarDadosAMF(RelacoesTabelasGenericasVO $dados)
    // {

    //     //$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

    //     $this->setTable($this->getSchema("relacoestabelasgenericas"));
    //     $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
    //     $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
    //     $this->setFieldAndValue("reciclar", 'false');
    //     $this->setFieldAndValueWhereCondition("codrelacaotabelagenerica", $dados->codrelacaotabelagenerica);

    //     $this->update($this->getPreparedUpdateStatement());

    // }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(RelacoesTabelasGenericasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new RelacoesTabelasGenericasVO();
                $vo->codrelacaotabelagenerica = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(RelacoesTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codrelacaotabelagenerica"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('relacoestabelasgenericas')}
								  WHERE codrelacaotabelagenerica = {$dados->codrelacaotabelagenerica} ");

    }

    /**
     * Load all records
     */
    public function getAll(RelacoesTabelasGenericasVO $dados = null)
    {

        $sql = " SELECT
                codrelacaotabelagenerica as id,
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

    public function toggleInativar(RelacoesTabelasGenericasVO $dados)
    {
        $dados->mandatoryProp(["codrelacaotabelagenerica", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("relacoestabelasgenericas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codrelacaotabelagenerica", $dados->codrelacaotabelagenerica, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(RelacoesTabelasGenericasVO $dados = null)
    {

        $sql = " SELECT count(codrelacaotabelagenerica) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(RelacoesTabelasGenericasVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('relacoestabelasgenericas')}
	            WHERE reciclar = false ";

        if (!empty($dados->codrelacaotabelagenerica)) {
            $sql .= " AND codrelacaotabelagenerica = {$dados->codrelacaotabelagenerica} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
            // $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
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
    public function insertNewBlock(RelacoesTabelasGenericasVO $dados)
    {

        $model = new Bairros();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codrelacaotabelagenerica)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codrelacaotabelagenerica = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

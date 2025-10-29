<?php

class GradeProdutos extends ADAO
{

    // public function listToServices(GradeProdutosVO $dados)
    // {

    //     $this->sql = " SELECT *,
    //                     (select descricao FROM {$this->getSchema("produtos")} WHERE codproduto = gp.codproduto) AS produto
    //                     FROM {$this->getSchema("gradeprodutos")} gp
    //                     WHERE gp.reciclar = false
    //                     AND gp.inativar = false ";

    //     if (!empty($dados->codproduto)) {
    //         $this->sql = " AND gp.codproduto = {$dados->codproduto}  ";
    //     }

    //     if (!empty($dados->codgradeproduto)) {
    //         $this->sql = " gp.codgradeproduto = {$dados->codgradeproduto} ";
    //     }

    //     $this->sql .= " ORDER BY gp.codgradeproduto ASC ";

    //     parent::select($this->sql);

    //     return parent::getObjetoDados();
    // }

    public function inserirDadosAMF(GradeProdutosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codgradeproduto) AS codgradeproduto
												FROM {$obQuery->getSchema("gradeprodutos")} p
												WHERE p.codproduto is null
												AND p.reciclar = true ");

        $obQuery->setTable($obQuery->getSchema("gradeprodutos"));
        $obQuery->setFieldAndValue("codespecificacaoproduto", null);
        $obQuery->setFieldAndValue("codproduto", null);
        $obQuery->setReturningFields(array("codgradeproduto"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    // checa a existência de um nome de especificacao de grade para a mesma loja
    public function listToImport(GradeProdutosVO $dados)
    {

        $dados->mandatoryProp(array('codproduto', 'codespecificacaoproduto'));

        $sql = " SELECT gp.codgradeproduto
                    FROM {$this->getSchema('gradeprodutos')} gp
                    WHERE gp.codproduto = {$dados->codproduto}
                    AND gp.codespecificacaoproduto = {$dados->codespecificacaoproduto} ";

        $this->select($sql);

        return parent::getObjetoDados();
    }

    // checa a existência de um nome de especificacao de grade para a mesma loja
    private function checkExistent(GradeProdutosVO $dados)
    {

        $dados->mandatoryProp(array('codproduto', 'codespecificacaoproduto', 'codgradeproduto'));

        $sql = " SELECT gp.codgradeproduto
                    FROM {$this->getSchema('gradeprodutos')} gp
                    WHERE gp.codproduto = {$dados->codproduto}
                    AND gp.codespecificacaoproduto = {$dados->codespecificacaoproduto}
                    AND gp.codgradeproduto != {$dados->codgradeproduto} ";

        $this->select($sql);

        return ($this->countResults > 0);
    }

    public function alterarDadosAMF(GradeProdutosVO $dados)
    {
        $obQuery = new QueryManager();

        if ($this->checkExistent($dados)) {
            throw new SequenceException("Já existe um registro com a especificação {$dados->codespecificacaoproduto} para o produto {$dados->codproduto}");
        }

        $obQuery->setTable($obQuery->getSchema("gradeprodutos"));
        $obQuery->setFieldAndValue("codespecificacaoproduto", $dados->codespecificacaoproduto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("tipoadicional", $dados->tipoadicional, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valoradicional", $dados->valoradicional, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codgradeproduto", $dados->codgradeproduto, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(GradeProdutosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {

            for ($i = 0; $i < $dados->countSelects(); $i++) {

                $especificacoesProdutoVO = new GradeProdutosVO();
                $especificacoesProdutoVO->codgradeproduto = $dados->selects[$i];
                $especificacoesProdutoVO->codproduto = $dados->codproduto;

                $this->deleteRow($especificacoesProdutoVO);
            }

        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function deleteRow(GradeProdutosVO $dados)
    {

        $dados->mandatoryProp(array("codgradeproduto"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gradeprodutos")}
            					  WHERE codgradeproduto = {$dados->codgradeproduto} ");

    }

    // para importaçoes ou APIs
    public function insertNewBlock(GradeProdutosVO $dados)
    {
        $dados->codgradeproduto = $dados->id;

        $model = new GradeProdutos();
        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codgradeproduto)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codgradeproduto = $model->inserirDadosAMF($dados)->codgradeproduto;
            $dados->id = $dados->codgradeproduto;

        }

        $model = new GradeProdutos();
        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(GradeProdutosVO $dados)
    {

        if (!empty($dados->id)) {
            $dados->codgradeproduto = $dados->id;
        }

        if (empty($dados->codgradeproduto)) {
            $dados->codgradeproduto = $this->inserirDadosAMF($dados)->codgradeproduto;
            $dados->id = $dados->codgradeproduto;
        }

        $dados->mandatoryProp(array("codgradeproduto"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(GradeProdutosVO $dados)
    {
        $dados->mandatoryProp(array("codgradeproduto"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gradeprodutos")}
									WHERE codgradeproduto = {$dados->codgradeproduto} ");
        //return $obQuery->getObjetoDados();
    }

    /**
     * Load all records
     */
    public function getAll(GradeProdutosVO $dados = null)
    {

        $sql = " SELECT
                gp.codgradeproduto AS id,
                gp.codproduto,
                gp.codespecificacaoproduto,
                gp.valoradicional,
                gp.tipoadicional,
                gp.inativar,
                p.referencia AS referenciaproduto,
                p.descricao AS produto,
                p.sku AS skuproduto,
                ep.descricao AS especificacaoproduto,
                (SELECT descricao FROM {$this->getSchema("grupoespecificacoesproduto")} WHERE codgrupoespecificacaoproduto = ep.codgrupoespecificacao) AS grupoespecificacao,
                ep.sku AS skuespecificacao " . $this->getFilter($dados);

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
    public function countData(GradeProdutosVO $dados = null)
    {

        $sql = " SELECT count(gp.codgradeproduto) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(GradeProdutosVO $dados = null)
    {

        $sql = " FROM {$this->getSchema("gradeprodutos")} gp
        INNER JOIN {$this->getSchema("especificacoesproduto")} ep ON ep.codespecificacaoproduto = gp.codespecificacaoproduto
        INNER JOIN {$this->getSchema("produtos")} p ON p.codproduto = gp.codproduto
        WHERE gp.reciclar = false
        AND p.reciclar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND gp.codgradeproduto = {$dados->id} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND gp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND gp.sku ilike '{$dados->sku}' ";
        }

        if (!empty($dados->codgradeproduto)) {
            $sql .= " AND gp.codgradeproduto = {$dados->codgradeproduto} ";
        }

        if (!empty($dados->codespecificacaoproduto)) {
            $sql .= " AND gp.codespecificacaoproduto = {$dados->codespecificacaoproduto} ";
        }


        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(p.descricao,'')||coalesce(p.sku,'')||coalesce(ep.descricao,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        // Inativos
        // if (isset($dados->inativar)) {
        //     if ($this->getBoolean($dados->inativar)) {
        //        // $sql .= " AND gp.inativar = true ";
        //     } else {
        //        // $sql .= " AND gp.inativar = false ";
        //     }
        // }

        return $sql;

    }

    // Downloag plan of products
    public function listToDownloadPlan(GradeProdutosVO $dados)
    {

        //$dados->mandatoryProp(array("codloja"));

        $sql = "  SELECT
                    gp.codgradeproduto AS id,
                    -- gp.codproduto,
                    p.referencia,
                    -- gp.codespecificacaoproduto,
                    -- gp.valoradicional,
                    -- gp.tipoadicional,
                    ep.descricao AS especificacao
                    FROM {$this->getSchema("gradeprodutos")} gp
                    INNER JOIN {$this->getSchema("produtos")} p ON p.codproduto = gp.codproduto
                    INNER JOIN {$this->getSchema("especificacoesproduto")} ep ON ep.codespecificacaoproduto = gp.codespecificacaoproduto
                    WHERE gp.reciclar=false
                    AND ep.inativar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND gp.codespecificacaoproduto = {$dados->id} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND gp.codproduto = {$dados->codproduto} ";
        }

        // if (!empty($dados->sku)) {
        //     $sql .= " AND p.sku ilike '{$dados->sku}' ";
        // }

        // if (!empty($dados->codgrupoespecificacao)) {
        //     $sql .= " AND gp.codgrupoespecificacao = {$dados->codgrupoespecificacao} ";
        // }

        if (!empty($dados->codespecificacaoproduto)) {
            $sql .= " AND gp.codespecificacaoproduto = {$dados->codespecificacaoproduto} ";
        }

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY gp.codproduto ASC ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function listarDadosToApi(GradeProdutosVO $dados = null)
    {
        $dados->mandatoryProp(["codproduto"]);

        $this->sql = " SELECT gp.codgradeproduto AS id,
                        gp.codproduto,
                        gp.codespecificacaoproduto,
                        gp.tipoadicional,
                        gp.valoradicional,
                        (SELECT p.descricao FROM {$this->getSchema("produtos")} p WHERE p.codproduto = gp.codproduto ) AS produto,
                        (SELECT e.descricao FROM {$this->getSchema("especificacoesproduto")} e WHERE e.codespecificacaoproduto = gp.codespecificacaoproduto ) AS especificacao
                        FROM {$this->getSchema('gradeprodutos')} gp
                        WHERE gp.codproduto = {$dados->codproduto}
                        AND gp.reciclar = false
                        AND gp.inativar = false ";

        if (!empty($dados->codgradeproduto)) {
            $this->sql .= " AND gp.codgradeproduto = {$dados->codgradeproduto} ";
        }

        $this->sql .= " ORDER BY especificacao ASC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(GradeProdutosVO $dados = null)
    {
        $dados->mandatoryProp(["codproduto"]);

        $this->sql = " SELECT count(codgradeproduto) FROM {$this->getSchema('gradeprodutos')}
                        WHERE codproduto = {$dados->codproduto} AND reciclar = false AND inativar = false ";

        if (!empty($dados->codgradeproduto)) {
            $sql .= " AND codgradeproduto = {$dados->codgradeproduto} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function insertNewApi(GradeProdutosVO $dados)
    {
        if (empty($dados->codgradeproduto)) {
            $dados->codgradeproduto = $this->inserirDadosAMF()->codgradeproduto;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(["codespecificacaoproduto", "codgradeproduto", "codproduto"]);

        $this->forceFieldsEmpty(false);
        $this->alterarDadosApi($dados);

        return $dados;
    }

    public function alterarDadosApi(GradeProdutosVO $dados)
    {
        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("gradeprodutos"));
        $obQuery->setFieldAndValue("codespecificacaoproduto", $dados->codespecificacaoproduto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("tipoadicional", $dados->tipoadicional, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valoradicional", $dados->valoradicional, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codgradeproduto", $dados->codgradeproduto, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

    }

    public function toggleInativarApi(GradeProdutosVO $dados)
    {
        $dados->mandatoryProp(["inativar", "codgradeproduto"]);

        $this->forceFieldsEmpty(false);

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("gradeprodutos"));
        $obQuery->setFieldAndValue("inativar", $dados->inativar);
        $obQuery->setFieldAndValueWhereCondition("codgradeproduto", $dados->codgradeproduto, QueryManager::$tipo_number);
        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $dados;
    }

    public function excluirRegistroComposto(GradeProdutosVO $dados)
    {
        $dados->mandatoryProp(["codproduto", "codespecificacaoproduto"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gradeprodutos")} WHERE codproduto = {$dados->codproduto} AND codespecificacaoproduto = {$dados->codespecificacaoproduto} ");
    }

    // Excluir toda a grade de um dado produto
    public function excluirGradeProduto(GradeProdutosVO $dados)
    {
        $dados->mandatoryProp(["codproduto"]);
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gradeprodutos")} WHERE codproduto = {$dados->codproduto} ");
    }

}

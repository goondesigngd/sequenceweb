<?php

class EspecificacoesProduto extends ADAO
{

    public function listarDadosAMF(EspecificacoesProdutoVO $dados = null)
    {

        $dados->mandatoryProp(array("codproduto"));

        $this->sql = " SELECT
                        ep.*,
                        gp.descricao AS grupo,
                        gp.relacao AS relacaoespecificacao,
                        gp.iscolor
                        FROM {$this->getSchema("especificacoesproduto")} ep
                        INNER JOIN {$this->getSchema("grupoespecificacoesproduto")} gp ON gp.codgrupoespecificacaoproduto = ep.codgrupoespecificacao
                        WHERE ep.reciclar = false ";

        $this->sql .= " AND ep.codproduto = {$dados->codproduto} ";

        if (!empty($dados->codgrupoespecificacao)) {
            $this->sql .= " AND ep.codgrupoespecificacao = {$dados->codgrupoespecificacao} ";
        }

        if (!empty($dados->codespecificacaoproduto)) {
            $this->sql .= " AND ep.codespecificacaoproduto = {$dados->codespecificacaoproduto} ";
        }

        $this->sql .= " ORDER BY ep.codgrupoespecificacao ASC, ep.descricao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToServices(EspecificacoesProdutoVO $dados)
    {

        $dados->mandatoryProp(array("codproduto"));

        $this->sql = " SELECT *,
						 (select descricao FROM {$this->getSchema("grupoespecificacoesproduto")} WHERE codgrupoespecificacaoproduto = ep.codgrupoespecificacao) AS grupo
						 FROM {$this->getSchema("especificacoesproduto")} ep
						 WHERE ep.codespecificacaoproduto IN (
                                SELECT codespecificacaoproduto FROM {$this->getSchema("gradeprodutos")}  WHERE codproduto = {$dados->codproduto}
                             )
                        AND ep.reciclar = false
                        AND ep.inativar = false
                        ";

        if (!empty($dados->codespecificacaoproduto)) {
            $this->sql = " ep.codespecificacaoproduto = {$dados->codespecificacaoproduto} ";
        }

        $this->sql .= " ORDER BY ep.codespecificacaoproduto ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista os grupos de especificacoes que estão send usadas pelo produto
     */
    public function listUsedGroups(EspecificacoesProdutoVO $dados)
    {

        $dados->mandatoryProp(array("codproduto"));

        $this->sql = " SELECT
                DISTINCT ON (gep.codgrupoespecificacaoproduto) codgrupoespecificacao,
                gep.descricao,
                -- gp.relacao AS relacaoespecificacao,
                gep.iscolor,
                gep.isselect
                FROM {$this->getSchema("especificacoesproduto")} ep
                INNER JOIN {$this->getSchema("grupoespecificacoesproduto")} gep ON gep.codgrupoespecificacaoproduto = ep.codgrupoespecificacao
                WHERE ep.codespecificacaoproduto in (
                    SELECT codespecificacaoproduto FROM {$this->getSchema("gradeprodutos")}  WHERE codproduto = {$dados->codproduto}
                    );
                ";

        // $this->sql = " SELECT
        //             DISTINCT ON (ep.codgrupoespecificacao) codgrupoespecificacao,
        //             gep.descricao,
        //             -- gp.relacao AS relacaoespecificacao,
        //             gep.iscolor,
        //             gep.isselect
        //             FROM {$this->getSchema("especificacoesproduto")} ep
        //             INNER JOIN  {$this->getSchema("grupoespecificacoesproduto")} gep ON gep.codgrupoespecificacaoproduto = ep.codgrupoespecificacao
        //             WHERE ep.reciclar = false
        //             AND ep.codproduto = {$dados->codproduto} " ;

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EspecificacoesProdutoVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codespecificacaoproduto) AS codespecificacaoproduto
												FROM {$obQuery->getSchema("especificacoesproduto")} p
												WHERE p.codgrupoespecificacao is null
												AND p.reciclar = true ");

        $obQuery->setTable($obQuery->getSchema("especificacoesproduto"));
        $obQuery->setFieldAndValue("codespecificacaoproduto", null);
        $obQuery->setFieldAndValue("codgrupoespecificacao", null);
        $obQuery->setReturningFields(array("codespecificacaoproduto"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkDescription(EspecificacoesProdutoVO $dados)
    {

        $dados->mandatoryProp(array('descricao'));

        $sql = " SELECT *
                 FROM {$this->getSchema('especificacoesproduto')} ep
                 WHERE ep.descricao ILIKE '{$dados->descricao}' ";

        if (!empty($dados->codgrupoespecificacao)) {
            $sql .= " AND codgrupoespecificacao = {$dados->codgrupoespecificacao} ";
        }

        //dd($sql);

        parent::select($sql);
        return parent::getObjetoDados();

    }

    // checa a existência de um nome de cliente para a mesma loja
    private function checkExistent(EspecificacoesProdutoVO $dados)
    {

        $dados->mandatoryProp(array('descricao', 'codgrupoespecificacao', 'codespecificacaoproduto'));

        $sql = " SELECT codespecificacaoproduto
                    FROM {$this->getSchema('especificacoesproduto')} ep
                    WHERE ep.descricao ILIKE '{$dados->descricao}'
                    -- AND  ep.codgrupoespecificacao = {$dados->codgrupoespecificacao} 
                    ";

        // nao havendo codigo de produto, pode ser tabela de especificaçõa compartilhada
        if (!empty($dados->codproduto)) {
            $sql .= " AND  ep.codproduto = {$dados->codproduto} ";
        } else {
            $sql .= " AND  ep.codproduto IS NULL ";
        }

        $sql .= " AND ep.codespecificacaoproduto != {$dados->codespecificacaoproduto} ";

        $this->select($sql);

        // if($this->countResults > 0){
        //     dd($sql);
        // }

        return ($this->countResults > 0);
    }

    public function alterarDadosAMF(EspecificacoesProdutoVO $dados)
    {

        $dados->mandatoryProp(array('descricao'));

        // se houver virgula na descricao, entao entra em loop
        // para dividir as informacoes
        $par = $this->utils->getValParameter("especlimit");

        if ($par && !is_bool(strpos($dados->descricao, $par))) {

            $arr = explode($par, $dados->descricao);

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            for ($i = 0; $i < getCounter($arr); $i++) {

                // somente se houver valor na descricao
                if (getCounter($arr) && strlen($arr[$i]) > 0) {

                    $dados->codespecificacaoproduto = $this->inserirDadosAMF()->codespecificacaoproduto;

                    $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($arr[$i]));

                    //$dados -> sku = $dados -> descricao;

                    $this->alterar($dados);

                    $dados->sku = null;

                }
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $obQuery->getObjetoDados();

        } else {

            $this->alterar($dados);
        }

    }

    public function alterar(EspecificacoesProdutoVO $dados)
    {

        $obQuery = new QueryManager();

        if ($this->checkExistent($dados) && empty($dados->codespecificacaoproduto)) {
            throw new SequenceException("Já existe uma especificação com {$dados->descricao}. ");
        }

        // SKU Do Produto
        if (empty($dados->sku)) {

            $dados->sku = substr($dados->descricao, 0, 2);

            if (empty($dados->sku)) {
                $dados->sku = $dados->codespecificacaoproduto;
            }

        }

        $dados->sku = $this->skuFormatter($dados->sku);

        $obQuery->setTable($obQuery->getSchema("especificacoesproduto"));
        $obQuery->setFieldAndValue("codgrupoespecificacao", $dados->codgrupoespecificacao, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("sku", $dados->sku, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("color", $dados->color, QueryManager::$tipo_char, $this->emptyRec, $this->emptyRec);
        $obQuery->setFieldAndValue("tipoadicional", $dados->tipoadicional, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valoradicional", $dados->valoradicional, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codespecificacaoproduto", $dados->codespecificacaoproduto, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();

    }

    public function deletarDadosAMF(EspecificacoesProdutoVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {

            for ($i = 0; $i < $dados->countSelects(); $i++) {

                $especificacoesProdutoVO = new EspecificacoesProdutoVO();
                $especificacoesProdutoVO->codespecificacaoproduto = $dados->selects[$i];
                $especificacoesProdutoVO->codproduto = $dados->codproduto;

                $this->deleteRow($especificacoesProdutoVO);
            }

        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function deleteRow(EspecificacoesProdutoVO $dados)
    {

        $dados->mandatoryProp(array("codespecificacaoproduto"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("especificacoesproduto")}
            					  WHERE codespecificacaoproduto = {$dados->codespecificacaoproduto} ");

    }

    public function insertNewBlock(EspecificacoesProdutoVO $dados)
    {

        if (!empty($dados->id)) {
            $dados->codespecificacaoproduto = $dados->id;
        }

        $model = new EspecificacoesProduto();
        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codespecificacaoproduto)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codespecificacaoproduto = $model->inserirDadosAMF($dados)->codespecificacaoproduto;
            $dados->sku = $this->createSlug($dados->descricao);

        }

        $model = new EspecificacoesProduto();
        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(EspecificacoesProdutoVO $dados)
    {
        if (empty($dados->codespecificacaoproduto)) {
            $dados->codespecificacaoproduto = $this->inserirDadosAMF($dados)->codespecificacaoproduto;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codespecificacaoproduto"));

        $this->alterarDadosAMF($dados);

        return $dados->codespecificacaoproduto;

    }
    public function excluir(EspecificacoesProdutoVO $dados)
    {
        $dados->mandatoryProp(array("codespecificacaoproduto"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("especificacoesproduto")}
									WHERE codespecificacaoproduto = {$dados->codespecificacaoproduto} ");
        //return $obQuery->getObjetoDados();
    }

    public function listarEspecificacoesPorGrupo(EspecificacoesProdutoVO $dados = null)
    {

        $dados->mandatoryProp(array("codproduto"));

        $this->sql = " SELECT
                        ep.codgrupoespecificacao,
                        ep.descricao,
                        ep.sku,
                        gp.codproduto,
                        gp.codespecificacaoproduto,
                        gp.valoradicional,
                        ge.descricao AS grupo,
                        ge.relacao AS relacaoespecificacao,
                        ge.iscolor
                        FROM {$this->getSchema("gradeprodutos")} gp
                        INNER JOIN {$this->getSchema("especificacoesproduto")} ep ON ep.codespecificacaoproduto = gp.codespecificacaoproduto
                        INNER JOIN {$this->getSchema("grupoespecificacoesproduto")} ge ON ge.codgrupoespecificacaoproduto = ep.codgrupoespecificacao
                        WHERE ep.reciclar = false
                        AND ep.inativar = false ";
        //AND gp.codproduto IS NOT NULL ";

        $this->sql .= " AND  gp.codproduto = {$dados->codproduto} ";

        $this->sql .= " ORDER BY ge.relacao ASC, ge.codgrupoespecificacaoproduto ASC, ep.descricao ASC ";

        parent::select($this->sql);

        parent::getObjetoDados();

        $arrGrupos = [];

        foreach ($this->result as $item) {
            $arrGrupos[$item->codgrupoespecificacao]["codgrupoespecificacao"] = $item->codgrupoespecificacao;
            $arrGrupos[$item->codgrupoespecificacao]["grupo"] = $item->grupo;
            $arrGrupos[$item->codgrupoespecificacao]["relacaoespecificacao"] = $item->relacaoespecificacao;
            $arrGrupos[$item->codgrupoespecificacao]["itens"][] = $item;
        }

        $arrResponse = [];

        foreach ($arrGrupos as $grupo) {
            array_push($arrResponse, $grupo);
        }

        return $arrResponse;
    }

    /**
     * Load all records
     */
    public function getAll(EspecificacoesProdutoVO $dados = null)
    {

        $sql = " SELECT
                ep.codespecificacaoproduto as id,
                gp.descricao AS grupoespecificacao,
                gp.iscolor,
                (select descricao FROM {$this->getSchema("produtos")} WHERE codproduto = ep.codproduto) AS produto,
                ep.* " . $this->getFilter($dados);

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

    public function toggleInativar(EspecificacoesProdutoVO $dados)
    {
        $dados->mandatoryProp(["codespecificacaoproduto", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("especificacoesproduto"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codespecificacaoproduto", $dados->codespecificacaoproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(EspecificacoesProdutoVO $dados = null)
    {

        $sql = " SELECT count(ep.codespecificacaoproduto) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(EspecificacoesProdutoVO $dados = null)
    {

        $sql = " FROM {$this->getSchema("especificacoesproduto")} ep
        INNER JOIN {$this->getSchema("grupoespecificacoesproduto")} gp ON gp.codgrupoespecificacaoproduto = ep.codgrupoespecificacao
        WHERE ep.reciclar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND ep.codespecificacaoproduto = {$dados->id} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND ep.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND ep.descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND ep.sku ilike '{$dados->sku}' ";
        }

        if (!empty($dados->codgrupoespecificacao)) {
            $sql .= " AND ep.codgrupoespecificacao = {$dados->codgrupoespecificacao} ";
        }

        if (!empty($dados->codespecificacaoproduto)) {
            $sql .= " AND ep.codespecificacaoproduto = {$dados->codespecificacaoproduto} ";
        }

        // não carrega os registro inativos para os browserseek
        if (isset($dados->inativar) && $this->getBoolean($dados->inativar) === false) {
            $sql .= " AND ep.inativar = false ";
        }

        return $sql;

    }

    // Downloag plan of products
    public function listToDownloadPlan(EspecificacoesProdutoVO $dados)
    {

        //$dados->mandatoryProp(array("codloja"));

        $sql = "  SELECT
                    ep.codespecificacaoproduto as id,
                    ep.codgrupoespecificacao,
                    ep.descricao,
                    ep.color,
                    ep.sku,
                    -- ep.codproduto,
                    (CASE ep.inativar WHEN true THEN 'S' ELSE 'N' END) AS inativar
                    FROM {$this->getSchema("especificacoesproduto")} ep
                    WHERE ep.reciclar=false ";

        if (!empty($dados->id)) {
            $sql .= " AND ep.codespecificacaoproduto = {$dados->id} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND ep.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND ep.descricao ilike '{$dados->descricao}' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND ep.sku ilike '{$dados->sku}' ";
        }

        if (!empty($dados->codgrupoespecificacao)) {
            $sql .= " AND ep.codgrupoespecificacao = {$dados->codgrupoespecificacao} ";
        }

        if (!empty($dados->codespecificacaoproduto)) {
            $sql .= " AND ep.codespecificacaoproduto = {$dados->codespecificacaoproduto} ";
        }

        if (isset($dados->inativar) && $this->getBoolean($dados->inativar) === false) {
            $sql .= " AND ep.inativar = false ";
        }

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY ep.codproduto ASC ";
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

    public function listarDadosToApi(EspecificacoesProdutoVO $dados = null)
    {
        $dados->mandatoryProp(["codgrupoespecificacao"]);

        $this->sql = " SELECT codespecificacaoproduto AS id, descricao, sku, tipoadicional, valoradicional
                        FROM {$this->getSchema('especificacoesproduto')}
                        WHERE codgrupoespecificacao = {$dados->codgrupoespecificacao}
                        AND reciclar = false
                        AND inativar = false ";

        if (!empty($dados->codespecificacaoproduto)) {
            $this->sql .= " AND codespecificacaoproduto = {$dados->codespecificacaoproduto} ";
        }

        $this->sql .= " ORDER BY descricao ASC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(EspecificacoesProdutoVO $dados = null)
    {
        $dados->mandatoryProp(["codgrupoespecificacao"]);

        $this->sql = " SELECT count(codespecificacaoproduto) FROM {$this->getSchema('especificacoesproduto')}
                        WHERE codgrupoespecificacao = {$dados->codgrupoespecificacao} AND reciclar = false AND inativar = false ";

        if (!empty($dados->codespecificacaoproduto)) {
            $sql .= " AND codespecificacaoproduto = {$dados->codespecificacaoproduto} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function insertNewApi(EspecificacoesProdutoVO $dados)
    {
        if (empty($dados->codespecificacaoproduto)) {
            $dados->codespecificacaoproduto = $this->inserirDadosAMF()->codespecificacaoproduto;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codespecificacaoproduto", "codgrupoespecificacao"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

}

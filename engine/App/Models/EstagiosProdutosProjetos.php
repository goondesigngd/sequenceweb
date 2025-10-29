<?php

class EstagiosProdutosProjetos extends ADAO
{

    public function listarDadosAMF(EstagiosProdutosProjetosVO $dados = null)
    {

        $sql = " SELECT
                 p.codestagioprodutoprojeto AS id,
				 p.*
				 FROM  {$this->getSchema('estagiosprodutosprojetos')} p
				 WHERE p.reciclar = false ";

        if (!empty($dados->codestagioprodutoprojeto)) {
            $sql .= " AND p.codestagioprodutoprojeto = {$dados->codestagioprodutoprojeto} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        $sql .= " ORDER BY p.descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(EstagiosProdutosProjetosVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("estagiosprodutosprojetos")} m
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista somente as estagiosprodutosprojetos vinculada a produtos
     */
    public function listFormProducts(EstagiosProdutosProjetosVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("estagiosprodutosprojetos")} m
						WHERE inativar = false
                        AND reciclar = false ";

        // somente carrega grupo1 se houve produtos relacionados a este grupo
        $this->sql .= " AND ((select count(p.codproduto) FROM {$this->getSchema("produtos")}  p
                        WHERE p.codestagioprodutoprojeto = m.codestagioprodutoprojeto
                        AND p.inativar = false
                        AND p.reciclar = false
                        AND p.codloja = {$dados->codloja}
                        LIMIT 1) > 0 ) ";

        if (!empty($dados->codloja)) {
            // grupo não podem trazer grupo nulos ao determinar uma loja
            //$this -> sql .= " AND (gp1.codloja = {$dados->codloja} OR gp1.codloja IS NULL)";
            //$this->sql .= " AND p.codloja = {$dados->codloja} ";
            //$this->lock = false;
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EstagiosProdutosProjetosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codestagioprodutoprojeto) AS proximocodigo
												FROM " . $obQuery->getSchema('estagiosprodutosprojetos') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('estagiosprodutosprojetos') . "(
            									codestagioprodutoprojeto, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codestagioprodutoprojeto),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('estagiosprodutosprojetos'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(EstagiosProdutosProjetosVO $dados)
    {

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("estagiosprodutosprojetos"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codestagioprodutoprojeto", $dados->codestagioprodutoprojeto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(EstagiosProdutosProjetosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $estagiosprodutosprojetosVO = new EstagiosProdutosProjetosVO();
                $estagiosprodutosprojetosVO->codestagioprodutoprojeto = $dados->selects[$i];
                $this->excluir($estagiosprodutosprojetosVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(EstagiosProdutosProjetosVO $dados)
    {

        $dados->mandatoryProp(array("codestagioprodutoprojeto"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('estagiosprodutosprojetos')}
									WHERE codestagioprodutoprojeto = {$dados->codestagioprodutoprojeto} ");

    }

    /**
     * Load all records
     */
    public function getAll(EstagiosProdutosProjetosVO $dados = null)
    {

        $sql = " SELECT
                codestagioprodutoprojeto as id,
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

    public function toggleInativar(EstagiosProdutosProjetosVO $dados)
    {
        $dados->mandatoryProp(["codestagioprodutoprojeto", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("estagiosprodutosprojetos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codestagioprodutoprojeto", $dados->codestagioprodutoprojeto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(EstagiosProdutosProjetosVO $dados = null)
    {

        $sql = " SELECT count(codestagioprodutoprojeto) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(EstagiosProdutosProjetosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('estagiosprodutosprojetos')}
	            WHERE reciclar = false ";

        if (!empty($dados->codestagioprodutoprojeto)) {
            $sql .= " AND codestagioprodutoprojeto = {$dados->codestagioprodutoprojeto} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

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
    public function insertNewBlock(EstagiosProdutosProjetosVO $dados)
    {

        $model = new EstagiosProdutosProjetos();
        $model->lastOperation = QueryManager::$update_op;

        if (!empty($dados->id)) {
            $dados->codestagioprodutoprojeto = $dados->id;
        }

        if (empty($dados->codestagioprodutoprojeto)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codestagioprodutoprojeto = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

    public function getAllToApi(EstagiosProdutosProjetosFilterVO $dados = null)
    {
        $this->sql = " SELECT codestagioprodutoprojeto AS id, descricao " . $this->filterToApi($dados);

        if (!empty($dados->codcategoriaproduto)) {
            $this->sql .= " AND codestagioprodutoprojeto = {$dados->codestagioprodutoprojeto} ";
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

    public function countDataToApi(EstagiosProdutosProjetosFilterVO $dados = null)
    {
        $this->sql = " SELECT count(codestagioprodutoprojeto) " . $this->filterToApi($dados);

        if (!empty($dados->codestagioprodutoprojeto)) {
            $sql .= " AND codestagioprodutoprojeto = {$dados->codestagioprodutoprojeto} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function filterToApi(EstagiosProdutosProjetosFilterVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('estagiosprodutosprojetos')} WHERE reciclar = false ";

        if (!empty($dados->codestagioprodutoprojeto)) {
            $sql .= " AND codestagioprodutoprojeto = {$dados->codestagioprodutoprojeto} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        return $sql;
    }

}

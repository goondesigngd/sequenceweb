<?php

class CategoriasProdutos extends ADAO
{

    public function listarDadosAMF(CategoriasProdutosVO $dados = null)
    {

        $sql = " SELECT
				 p.codcategoriaproduto AS id,
                 p.*
				 FROM  {$this->getSchema('categoriasprodutos')} p
				 WHERE p.reciclar = false ";

        if (!empty($dados->codcategoriaproduto)) {
            $sql .= " AND p.codcategoriaproduto = {$dados->codcategoriaproduto} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        $sql .= " ORDER BY p.descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(CategoriasProdutosVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("categoriasprodutos")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CategoriasProdutosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcategoriaproduto) AS proximocodigo
												FROM " . $obQuery->getSchema('categoriasprodutos') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('categoriasprodutos') . "(
            									codcategoriaproduto, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codcategoriaproduto),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('categoriasprodutos'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(CategoriasProdutosVO $dados)
    {

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("categoriasprodutos"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcategoriaproduto", $dados->codcategoriaproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(CategoriasProdutosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $CategoriasProdutosVO = new CategoriasProdutosVO();
                $CategoriasProdutosVO->codcategoriaproduto = $dados->selects[$i];
                $this->excluir($CategoriasProdutosVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(CategoriasProdutosVO $dados)
    {

        $dados->mandatoryProp(array("codcategoriaproduto"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('categoriasprodutos')}
									WHERE codcategoriaproduto = {$dados->codcategoriaproduto} ");

    }
    /**
     * Load all records
     */
    public function getAll(CategoriasProdutosVO $dados = null)
    {

        $sql = " SELECT
                codcategoriaproduto as id,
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

    public function toggleInativar(CategoriasProdutosVO $dados)
    {
        $dados->mandatoryProp(["codcategoriaproduto", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("categoriasprodutos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcategoriaproduto", $dados->codcategoriaproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(CategoriasProdutosVO $dados = null)
    {

        $sql = " SELECT count(codcategoriaproduto) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(CategoriasProdutosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('categoriasprodutos')}
	            WHERE reciclar = false ";

        if (!empty($dados->codcategoriaproduto)) {
            $sql .= " AND codcategoriaproduto = {$dados->codcategoriaproduto} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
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
    public function insertNewBlock(CategoriasProdutosVO $dados)
    {

        $model = new CategoriasProdutos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codcategoriaproduto)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codcategoriaproduto = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;

    }

    public function getAllToApi(CategoriasProdutosFilterVO $dados = null)
    {
        $this->sql = " SELECT codcategoriaproduto AS id, descricao " . $this->filterToApi($dados);

        if (!empty($dados->codcategoriaproduto)) {
            $this->sql .= " AND codcategoriaproduto = {$dados->codcategoriaproduto} ";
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

    public function countDataToApi(CategoriasProdutosFilterVO $dados = null)
    {
        $this->sql = " SELECT count(codcategoriaproduto) " . $this->filterToApi($dados);

        if (!empty($dados->codcategoriaproduto)) {
            $sql .= " AND codcategoriaproduto = {$dados->codcategoriaproduto} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function filterToApi(CategoriasProdutosFilterVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('categoriasprodutos')} WHERE reciclar = false ";

        if (!empty($dados->codcategoriaproduto)) {
            $sql .= " AND codcategoriaproduto = {$dados->codcategoriaproduto} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        return $sql;
    }

    public function insertNewApi(CategoriasProdutosVO $dados)
    {
        if (empty($dados->codcategoriaproduto)) {
            $dados->codcategoriaproduto = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codcategoriaproduto"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

}

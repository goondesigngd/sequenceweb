<?php

class CategoriasPublicacoes extends ADAO
{

    public function listarDadosAMF(CategoriasPublicacoesVO $dados = null)
    {

        $sql = " SELECT
				 p.codcategoriapublicacao as id,
                 p.*,
				 (SELECT descricao FROM {$this->getSchema('paginas')} where codpagina = p.codpagina) as pagina
				 FROM  {$this->getSchema('categoriaspublicacoes')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codcategoriapublicacao)) {
            $sql .= " AND codcategoriapublicacao = {$dados->codcategoriapublicacao} ";
        }

        if (!empty($dados->codpagina)) {
            $sql .= " AND codpagina = {$dados->codpagina} or codpagina is null ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CategoriasPublicacoesVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcategoriapublicacao) AS proximocodigo
												FROM " . $obQuery->getSchema('categoriaspublicacoes') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('categoriaspublicacoes') . "(
            									codcategoriapublicacao, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codcategoriapublicacao),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('categoriaspublicacoes'));

        return $obQuery->getCodigoRegistro();
    }

    public function checkExistentSlug(CategoriasPublicacoesVO $dados)
    {
        $dados->mandatoryProp(array('slug', 'codcategoriapublicacao'));

        $arr = $this->select("SELECT slug FROM {$this->getSchema('categoriaspublicacoes')}  WHERE slug = '{$dados->slug}' AND codcategoriapublicacao != {$dados->codcategoriapublicacao} ");

        return (getCounter($arr) > 0);
    }

    public function alterarDadosAMF(CategoriasPublicacoesVO $dados = null)
    {

        $obQuery = new QueryManager();

        //$dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        if (empty($dados->slug)) {
            $dados->slug = $this->createSlug($dados->descricao);
        }

        if (!empty($dados->slug)) {
            if ($this->checkExistentSlug($dados)) {
                $dados->slug .= "-" . $dados->codcategoriapublicacao;
            }
        }

        $this->setTable($obQuery->getSchema("categoriaspublicacoes"));
        $this->setFieldAndValue("descricao", $dados->descricao);
        $this->setFieldAndValue("informacao", $dados->informacao);
        $this->setFieldAndValue("slug", $dados->slug);
        $this->setFieldAndValue("codpagina", $dados->codpagina);
        $this->setFieldAndValue("inativar", $dados->inativar);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcategoriapublicacao", $dados->codcategoriapublicacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(CategoriasPublicacoesVO $dados = null)
    {
        return $this->excluir($dados);
    }

    /**
     * Funcao usada pelo HMTL
     */
    public function excluir(CategoriasPublicacoesVO $dados)
    {

        $dados->mandatoryProp(array("codcategoriapublicacao"));

        $this->delete(" DELETE FROM  {$this->getSchema('categoriaspublicacoes')}
									WHERE codcategoriapublicacao = {$dados->codcategoriapublicacao}
									");
        return $this->getObjetoDados();
    }

    public function insertNewBlock(CategoriasPublicacoesVO $dados)
    {
// dd($dados);
        $model = new CategoriasPublicacoes();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codcategoriapublicacao)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codcategoriapublicacao = $model->inserirDadosAMF()->proximocodigo;

            $dados->mandatoryProp(array("descricao", "codpagina"));
        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    /**
     * Load all records
     */
    public function getAll(CategoriasPublicacoesVO $dados = null)
    {

        $sql = " SELECT *,
            cp.codcategoriapublicacao as id,
            (SELECT descricao FROM {$this->getSchema('paginas')} WHERE codpagina = cp.codpagina) as pagina" . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        // echo $sql;
        // exit;

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function toggleInativar(CategoriasPublicacoesVO $dados) {
        $dados->mandatoryProp(["codcategoriapublicacao", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("categoriaspublicacoes"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcategoriapublicacao", $dados->codcategoriapublicacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(CategoriasPublicacoesVO $dados = null)
    {

        $sql = " SELECT count(codcategoriapublicacao) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(CategoriasPublicacoesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('categoriaspublicacoes')} cp WHERE reciclar = false ";

        if (!empty($dados->codpagina)) {
            $sql .= " AND cp.codpagina = {$dados->codpagina} ";
        }

        if (!empty($dados->codcategoriapublicacao)) {
            $sql .= " AND cp.codcategoriapublicacao = {$dados->codcategoriapublicacao} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND cp.inativar = true ";
            } else {
                $sql .= " AND cp.inativar = false ";
            }
        }

        return $sql;

    }

    public function listarDadosApi(CategoriasPublicacoesVO $dados) {
		$this->sql = " SELECT cp.codcategoriapublicacao as id, 
                        cp.descricao,   
                        cp.codpagina,   
                        cp.informacao,   
                        cp.slug   
                        FROM {$this->getSchema('categoriaspublicacoes')} cp 
                        WHERE cp.reciclar = false 
                        AND cp.inativar = false ";

        if (!empty($dados->id)) {
            $this->sql .= " AND cp.codcategoriapublicacao = {$dados->id} ";
        }

        if (!empty($dados->codcategoriapublicacao)) {
            $this->sql .= " AND cp.codcategoriapublicacao = {$dados->codcategoriapublicacao} ";
        }

        if (!empty($dados->codpagina)) {
            // $this->sql .= " AND cp.codpagina = {$dados->codpagina} OR cp.codpagina IS NULL ";
            $this->sql .= " AND cp.codpagina = {$dados->codpagina} ";
        }
        
        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY cp.referencia ASC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(CategoriasPublicacoesVO $dados = null) {
		$this->sql = " SELECT count(cp.codcategoriapublicacao) FROM {$this->getSchema('categoriaspublicacoes')} cp WHERE cp.reciclar = false AND cp.inativar = false ";

        if (!empty($dados->id)) {
            $this->sql .= " AND cp.codcategoriapublicacao = {$dados->id} ";
        }

        if (!empty($dados->codcategoriapublicacao)) {
            $this->sql .= " AND cp.codcategoriapublicacao = {$dados->codcategoriapublicacao} ";
        }

        if (!empty($dados->codpagina)) {
            // $this->sql .= " AND cp.codpagina = {$dados->codpagina} OR cp.codpagina IS NULL ";
            $this->sql .= " AND cp.codpagina = {$dados->codpagina} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}

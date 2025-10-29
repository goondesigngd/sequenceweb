<?php

class Marcas extends ADAO
{

    public function listarDadosAMF(MarcasVO $dados = null)
    {

        $sql = " SELECT
                 p.codmarca AS id,
				 p.*
				 FROM  {$this->getSchema('marcas')} p
				 WHERE p.reciclar = false ";

        if (!empty($dados->codmarca)) {
            $sql .= " AND p.codmarca = {$dados->codmarca} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        $sql .= " ORDER BY p.descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(MarcasVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("marcas")} m
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista somente as marcas vinculada a produtos
     */
    public function listFormProducts(MarcasVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("marcas")} m
						WHERE inativar = false
                        AND reciclar = false ";

        // somente carrega grupo1 se houve produtos relacionados a este grupo
        $this->sql .= " AND ((select count(p.codproduto) FROM {$this->getSchema("produtos")}  p
                        WHERE p.codmarca = m.codmarca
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

    public function inserirDadosAMF(MarcasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codmarca) AS proximocodigo
												FROM " . $obQuery->getSchema('marcas') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('marcas') . "(
            									codmarca, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codmarca),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('marcas'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(MarcasVO $dados)
    {

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("marcas"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codmarca", $dados->codmarca, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(MarcasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $marcasVO = new MarcasVO();
                $marcasVO->codmarca = $dados->selects[$i];
                $this->excluir($marcasVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(MarcasVO $dados)
    {

        $dados->mandatoryProp(array("codmarca"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('marcas')}
									WHERE codmarca = {$dados->codmarca} ");

    }

    /**
     * Load all records
     */
    public function getAll(MarcasVO $dados = null)
    {

        $sql = " SELECT
                codmarca as id,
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

    public function toggleInativar(MarcasVO $dados)
    {
        $dados->mandatoryProp(["codmarca", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("marcas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codmarca", $dados->codmarca, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(MarcasVO $dados = null)
    {

        $sql = " SELECT count(codmarca) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(MarcasVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('marcas')}
	            WHERE reciclar = false ";

        if (!empty($dados->codmarca)) {
            $sql .= " AND codmarca = {$dados->codmarca} ";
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
    public function insertNewBlock(MarcasVO $dados)
    {

        $model = new Marcas();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codmarca)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codmarca = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

    public function getAllToApi(MarcasFilterVO $dados = null)
    {
        $this->sql = " SELECT codmarca AS id, descricao " . $this->filterToApi($dados);

        if (!empty($dados->codcategoriaproduto)) {
            $this->sql .= " AND codmarca = {$dados->codmarca} ";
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

    public function countDataToApi(MarcasFilterVO $dados = null)
    {
        $this->sql = " SELECT count(codmarca) " . $this->filterToApi($dados);

        if (!empty($dados->codmarca)) {
            $sql .= " AND codmarca = {$dados->codmarca} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function filterToApi(MarcasFilterVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('marcas')} WHERE reciclar = false ";

        if (!empty($dados->codmarca)) {
            $sql .= " AND codmarca = {$dados->codmarca} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        return $sql;
    }

}

<?php

class GruposCamposTabelasGenericas extends ADAO
{

    public function listarDadosAMF(GruposCamposTabelasGenericasVO $dados = null)
    {

        $sql = " SELECT
                 p.codgrupocampotabelagenerica AS id,
				 p.*
				 FROM  {$this->getSchema('gruposcampostabelasgenericas')} p
				 WHERE p.reciclar = false ";

        if (!empty($dados->codgrupocampotabelagenerica)) {
            $sql .= " AND p.codgrupocampotabelagenerica = {$dados->codgrupocampotabelagenerica} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        $sql .= " ORDER BY p.descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(GruposCamposTabelasGenericasVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("gruposcampostabelasgenericas")} m
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(GruposCamposTabelasGenericasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codgrupocampotabelagenerica) AS proximocodigo
												FROM " . $obQuery->getSchema('gruposcampostabelasgenericas') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('gruposcampostabelasgenericas') . "(
            									codgrupocampotabelagenerica, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codgrupocampotabelagenerica),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('gruposcampostabelasgenericas'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(GruposCamposTabelasGenericasVO $dados)
    {

        //$dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("gruposcampostabelasgenericas"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupocampotabelagenerica", $dados->codgrupocampotabelagenerica, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(GruposCamposTabelasGenericasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $GruposCamposTabelasGenericasVO = new GruposCamposTabelasGenericasVO();
                $GruposCamposTabelasGenericasVO->codgrupocampotabelagenerica = $dados->selects[$i];
                $this->excluir($GruposCamposTabelasGenericasVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(GruposCamposTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codgrupocampotabelagenerica"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('gruposcampostabelasgenericas')}
									WHERE codgrupocampotabelagenerica = {$dados->codgrupocampotabelagenerica} ");

    }

    /**
     * Load all records
     */
    public function getAll(GruposCamposTabelasGenericasVO $dados = null)
    {

        $sql = " SELECT
                codgrupocampotabelagenerica as id,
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

    public function toggleInativar(GruposCamposTabelasGenericasVO $dados)
    {
        $dados->mandatoryProp(["codgrupocampotabelagenerica", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("gruposcampostabelasgenericas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupocampotabelagenerica", $dados->codgrupocampotabelagenerica, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(GruposCamposTabelasGenericasVO $dados = null)
    {

        $sql = " SELECT count(codgrupocampotabelagenerica) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(GruposCamposTabelasGenericasVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('gruposcampostabelasgenericas')}
	            WHERE reciclar = false ";

        if (!empty($dados->codgrupocampotabelagenerica)) {
            $sql .= " AND codgrupocampotabelagenerica = {$dados->codgrupocampotabelagenerica} ";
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
    public function insertNewBlock(GruposCamposTabelasGenericasVO $dados)
    {

        $model = new GruposCamposTabelasGenericas();
        $model->lastOperation = QueryManager::$update_op;

        if (!empty($dados->id)) {
            $dados->codgrupocampotabelagenerica = $dados->id;
        }

        if (empty($dados->codgrupocampotabelagenerica)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codgrupocampotabelagenerica = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

    public function getAllToApi(GruposCamposTabelasGenericasVO $dados = null)
    {
        $this->sql = " SELECT codgrupocampotabelagenerica AS id, descricao " . $this->filterToApi($dados);

        if (!empty($dados->codcategoriaproduto)) {
            $this->sql .= " AND codgrupocampotabelagenerica = {$dados->codgrupocampotabelagenerica} ";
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

    public function countDataToApi(GruposCamposTabelasGenericasVO $dados = null)
    {
        $this->sql = " SELECT count(codgrupocampotabelagenerica) " . $this->filterToApi($dados);

        if (!empty($dados->codgrupocampotabelagenerica)) {
            $sql .= " AND codgrupocampotabelagenerica = {$dados->codgrupocampotabelagenerica} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function filterToApi(GruposCamposTabelasGenericasVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('gruposcampostabelasgenericas')} WHERE reciclar = false ";

        if (!empty($dados->codgrupocampotabelagenerica)) {
            $sql .= " AND codgrupocampotabelagenerica = {$dados->codgrupocampotabelagenerica} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        return $sql;
    }

}

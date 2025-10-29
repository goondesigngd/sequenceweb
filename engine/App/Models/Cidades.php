<?php

class Cidades extends ADAO
{

    public function listarDadosAMF(CidadesVO $dados = null)
    {

        $this->sql = "  SELECT
                        codcidade as id, *
                        FROM {$this->getSchema("cidades")}
						WHERE reciclar = false ";

        if (!empty($dados->codcidade)) {
            $this->sql .= " AND codcidade = {$dados->codcidade} ";
        }

        if (!empty($dados->siglaestado)) {
            $this->sql .= " AND siglaestado = '{$dados->siglaestado}' ";
        }

        $this->sql .= "ORDER BY siglaestado, descricao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // Consulta por nome limpando os caracteres especiais
    public function consultaPorNome(CidadesVO $dados)
    {

        $dados->mandatoryProp(array("siglaestado", "descricao"));

        $this->sql = "  SELECT
                        *
                        FROM {$this->getSchema("cidades")}
						WHERE reciclar = false ";

        $this->sql .= " AND lower({$this->getSchema('remove_acentuacao')}(descricao)) = lower({$this->getSchema('remove_acentuacao')}('{$dados->descricao}')) ";

        $this->sql .= " AND lower(siglaestado) = lower('{$dados->siglaestado}') ";

//        throw new SequenceException($this->sql);

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CidadesVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcidade) AS proximocodigo
												FROM {$obQuery->getSchema("cidades")} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("cidades")}(
            									codcidade, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codcidade),0)) AS proximocodigo
												FROM {$obQuery->getSchema("cidades")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(CidadesVO $dados)
    {

        //$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("cidades"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ibge", $dados->ibge, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("siglaestado", $dados->siglaestado, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codigomunicipio", $dados->codigomunicipio, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("valoradicional", $dados->valoradicional, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorinstalacao", $dados->valorinstalacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codcidade", $dados->codcidade);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(CidadesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new CidadesVO();
                $vo->codcidade = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(CidadesVO $dados)
    {

        $dados->mandatoryProp(array("codcidade"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('cidades')}
								  WHERE codcidade = {$dados->codcidade} ");

    }

    /**
     * Load all records
     */
    public function getAll(CidadesVO $dados = null)
    {

        $sql = " SELECT
                codcidade as id,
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

    public function toggleInativar(CidadesVO $dados)
    {
        $dados->mandatoryProp(["codcidade", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("cidades"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcidade", $dados->codcidade, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(CidadesVO $dados = null)
    {

        $sql = " SELECT count(codcidade) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(CidadesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('cidades')}
	            WHERE reciclar = false ";

        if (!empty($dados->codcidade)) {
            $sql .= " AND codcidade = {$dados->codcidade} ";
        }

        if (!empty($dados->ibge)) {
            $sql .= " AND ibge = '{$dados->ibge}' ";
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

        if (!empty($dados->codcidade)) {
            $sql .= " AND codcidade = {$dados->codcidade} ";
        }

        if (!empty($dados->siglaestado)) {
            $sql .= " AND lower(siglaestado) = lower('{$dados->siglaestado}') ";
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
    public function insertNewBlock(CidadesVO $dados)
    {

        $model = new Cidades();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codcidade)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codcidade = $model->inserirDadosAMF($dados)->proximocodigo;

            $dados->mandatoryProp(array("siglaestado"));

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;

    }
}

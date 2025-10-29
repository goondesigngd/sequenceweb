<?php

class TiposPedidoVendas extends ADAO
{

    public function listarDadosAMF(TiposPedidoVendasVO $dados = null)
    {

        $sql = " SELECT
				 p.codtipopedidovenda AS id,
                 p.*
				 FROM  {$this->getSchema('tipospedidovendas')} p
				 WHERE p.reciclar = false ";

        if (!empty($dados->codtipopedidovenda)) {
            $sql .= " AND p.codtipopedidovenda = {$dados->codtipopedidovenda} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        $sql .= " ORDER BY p.descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TiposPedidoVendasVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("tipospedidovendas")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TiposPedidoVendasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtipopedidovenda) AS proximocodigo
												FROM " . $obQuery->getSchema('tipospedidovendas') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('tipospedidovendas') . "(
            									codtipopedidovenda, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtipopedidovenda),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('tipospedidovendas'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TiposPedidoVendasVO $dados)
    {

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("tipospedidovendas"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtipopedidovenda", $dados->codtipopedidovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TiposPedidoVendasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $TiposPedidoVendasVO = new TiposPedidoVendasVO();
                $TiposPedidoVendasVO->codtipopedidovenda = $dados->selects[$i];
                $this->excluir($TiposPedidoVendasVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TiposPedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codtipopedidovenda"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('tipospedidovendas')}
									WHERE codtipopedidovenda = {$dados->codtipopedidovenda} ");

    }
    /**
     * Load all records
     */
    public function getAll(TiposPedidoVendasVO $dados = null)
    {

        $sql = " SELECT
                codtipopedidovenda as id,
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

    public function toggleInativar(TiposPedidoVendasVO $dados)
    {
        $dados->mandatoryProp(["codtipopedidovenda", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("tipospedidovendas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtipopedidovenda", $dados->codtipopedidovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TiposPedidoVendasVO $dados = null)
    {

        $sql = " SELECT count(codtipopedidovenda) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TiposPedidoVendasVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tipospedidovendas')}
	            WHERE reciclar = false ";

        if (!empty($dados->codtipopedidovenda)) {
            $sql .= " AND codtipopedidovenda = {$dados->codtipopedidovenda} ";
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
    public function insertNewBlock(TiposPedidoVendasVO $dados)
    {

        $model = new TiposPedidoVendas();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtipopedidovenda)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtipopedidovenda = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;

    }

    public function getAllToApi(TiposPedidoVendasFilterVO $dados = null)
    {
        $this->sql = " SELECT codtipopedidovenda AS id, descricao " . $this->filterToApi($dados);

        if (!empty($dados->codtipopedidovenda)) {
            $this->sql .= " AND codtipopedidovenda = {$dados->codtipopedidovenda} ";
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

    public function countDataToApi(TiposPedidoVendasFilterVO $dados = null)
    {
        $this->sql = " SELECT count(codtipopedidovenda) " . $this->filterToApi($dados);

        if (!empty($dados->codtipopedidovenda)) {
            $sql .= " AND codtipopedidovenda = {$dados->codtipopedidovenda} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function filterToApi(TiposPedidoVendasFilterVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tipospedidovendas')} WHERE reciclar = false ";

        if (!empty($dados->codtipopedidovenda)) {
            $sql .= " AND codtipopedidovenda = {$dados->codtipopedidovenda} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        return $sql;
    }

    public function insertNewApi(TiposPedidoVendasVO $dados)
    {
        if (empty($dados->codtipopedidovenda)) {
            $dados->codtipopedidovenda = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codtipopedidovenda"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

}

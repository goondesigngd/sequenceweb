<?php

class DescontosProdutosClientes extends ADAO
{

    public function listarDadosAMF(DescontosProdutosClientesVO $dados = null)
    {

        $sql = " SELECT
				 p.coddescontoprodutocliente AS id,
                 p.*
				 FROM  {$this->getSchema('descontosprodutosclientes')} p
				 WHERE 1=1 ";

        if (!empty($dados->coddescontoprodutocliente)) {
            $sql .= " AND p.coddescontoprodutocliente = {$dados->coddescontoprodutocliente} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        $sql .= " ORDER BY p.descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(DescontosProdutosClientesVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("descontosprodutosclientes")} l
						WHERE inativar = false
						";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(DescontosProdutosClientesVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(coddescontoprodutocliente) AS proximocodigo
												FROM " . $obQuery->getSchema('descontosprodutosclientes') . " a
												WHERE a.descricao is null
												");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('descontosprodutosclientes') . "(
            									coddescontoprodutocliente, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(coddescontoprodutocliente),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('descontosprodutosclientes'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(DescontosProdutosClientesVO $dados)
    {

        $this->setTable($this->getSchema("descontosprodutosclientes"));
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddescontoprodutocliente", $dados->coddescontoprodutocliente, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(DescontosProdutosClientesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $DescontosProdutosClientesVO = new DescontosProdutosClientesVO();
                $DescontosProdutosClientesVO->coddescontoprodutocliente = $dados->selects[$i];
                $this->excluir($DescontosProdutosClientesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(DescontosProdutosClientesVO $dados)
    {

        $dados->mandatoryProp(array("coddescontoprodutocliente"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('descontosprodutosclientes')}
									WHERE coddescontoprodutocliente = {$dados->coddescontoprodutocliente} ");

    }
    /**
     * Load all records
     */
    public function getAll(DescontosProdutosClientesVO $dados = null)
    {

        $sql = " SELECT
                coddescontoprodutocliente as id,
                (select nome from {$this->getSchema('cadastros')} where codcadastro = dpc.codcadastro ) as cliente,
                (select descricao from {$this->getSchema('produtos')} where codproduto = dpc.codproduto ) as produto,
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

    public function toggleInativar(DescontosProdutosClientesVO $dados)
    {
        $dados->mandatoryProp(["coddescontoprodutocliente", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("descontosprodutosclientes"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddescontoprodutocliente", $dados->coddescontoprodutocliente, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(DescontosProdutosClientesVO $dados = null)
    {

        $sql = " SELECT count(coddescontoprodutocliente) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(DescontosProdutosClientesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('descontosprodutosclientes')} dpc
	            WHERE 1=1 ";

        if (!empty($dados->coddescontoprodutocliente)) {
            $sql .= " AND coddescontoprodutocliente = {$dados->coddescontoprodutocliente} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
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
    public function insertNewBlock(DescontosProdutosClientesVO $dados)
    {

        $model = new DescontosProdutosClientes();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->coddescontoprodutocliente)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->coddescontoprodutocliente = $model->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(array("codcadastro", "codproduto"));

        //$model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;

    }

    public function getAllToApi(DescontosProdutosClientesFilterVO $dados = null)
    {
        $this->sql = " SELECT
                        coddescontoprodutocliente AS id,
                        * " . $this->filterToApi($dados);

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

    public function countDataToApi(DescontosProdutosClientesFilterVO $dados = null)
    {
        $this->sql = " SELECT count(coddescontoprodutocliente) " . $this->filterToApi($dados);

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function filterToApi(DescontosProdutosClientesFilterVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('descontosprodutosclientes')} WHERE 1=1 ";

        if (!empty($dados->coddescontoprodutocliente)) {
            $sql .= " AND coddescontoprodutocliente = {$dados->coddescontoprodutocliente} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        return $sql;
    }

    public function insertNewApi(DescontosProdutosClientesVO $dados)
    {
        if (empty($dados->coddescontoprodutocliente)) {
            $dados->coddescontoprodutocliente = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "coddescontoprodutocliente"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

}

<?php

class ProdutosKits extends ADAO
{

    public function listarDadosAMF(ProdutosKitsVO $dados)
    {

        if (empty($dados->codprodutokit)) {
            $dados->mandatoryProp(array("codproduto"));
        }

        $this->sql = " SELECT
					p.*,
					pa.*
					FROM {$this->getSchema("produtoskits")} pa
					INNER JOIN {$this->getSchema("produtos")} p  ON p.codproduto = pa.codkit
					WHERE pa.reciclar = false
					AND p.reciclar = false ";

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pa.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codprodutokit)) {
            $this->sql .= " AND pa.codprodutokit = {$dados->codprodutokit} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT " . $dados->limite;
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function listToServices(ProdutosKitsVO $dados = null)
    {

        $this->sql = " SELECT
					p.*,
					pa.*
					FROM {$this->getSchema("produtoskits")} pa
					INNER JOIN {$this->getSchema("produtos")} p  ON p.codproduto = pa.codkit
					WHERE pa.reciclar = false
					AND p.reciclar = false ";

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pa.codproduto = {$dados->codproduto} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND p.codprodutokit = 0 ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT " . $dados->limite;
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosKitsVO $dados)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codprodutokit) AS proximocodigo
												FROM {$obQuery->getSchema("produtoskits")} a
												WHERE a.codproduto is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("produtoskits")} (
            									codproduto, codkit)
    											VALUES ($dados->codproduto,null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codprodutokit),0)) AS proximocodigo
												FROM {$obQuery->getSchema("produtoskits")}  ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ProdutosKitsVO $dados)
    {

        $this->setTable($this->getSchema("produtoskits"));
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codkit", $dados->codkit, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codprodutokit", $dados->codprodutokit, QueryManager::$tipo_number);
        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(ProdutosKitsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtoskits")}
								WHERE codprodutokit = {$dados->codprodutokit} ");

        return $obQuery->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ProdutosKitsVO $dados)
    {
        if (empty($dados->codprodutokit)) {
            $dados->codprodutokit = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codprodutokit", "codproduto"));

        $this->alterarDadosAMF($dados);

        return $dados->codprodutokit;

    }

    public function excluir(ProdutosKitsVO $dados)
    {
        $dados->mandatoryProp(array("codprodutokit"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtoskits")}
									WHERE codprodutokit = {$dados->codprodutokit} ");
        //return $obQuery->getObjetoDados();
    }

}

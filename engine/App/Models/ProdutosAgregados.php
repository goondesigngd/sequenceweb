<?php

class ProdutosAgregados extends ADAO
{

    public function listarDadosAMF(ProdutosAgregadosVO $dados)
    {

        if (empty($dados->codprodutoagregado)) {
            $dados->mandatoryProp(array("codproduto"));
        }

        $this->sql = " SELECT
					p.*,
					pa.*
					FROM {$this->getSchema("produtosagregados")} pa
					INNER JOIN {$this->getSchema("produtos")} p  ON p.codproduto = pa.codagregado
					WHERE pa.reciclar = false
					AND p.reciclar = false ";

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pa.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codprodutoagregado)) {
            $this->sql .= " AND pa.codprodutoagregado = {$dados->codprodutoagregado} ";
        }

        //$this -> sql .= " ORDER BY p.descricao ASC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT " . $dados->limite;
        }

        //throw new SequenceException($this -> sql);

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function listToServices(ProdutosAgregadosVO $dados = null)
    {

        $this->sql = " SELECT
					p.*,
					pa.*
					FROM {$this->getSchema("produtosagregados")} pa
					INNER JOIN {$this->getSchema("produtos")} p  ON p.codproduto = pa.codagregado
					WHERE pa.reciclar = false
					AND p.reciclar = false ";

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pa.codproduto = {$dados->codproduto} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND p.codprodutoagregado = 0";
        }
        //$this -> sql .= " ORDER BY p.descricao ASC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT " . $dados->limite;
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosAgregadosVO $dados)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codprodutoagregado) AS proximocodigo
												FROM {$obQuery->getSchema("produtosagregados")} a
												WHERE a.codproduto is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("produtosagregados")} (
            									codproduto, codagregado)
    											VALUES ($dados->codproduto,null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codprodutoagregado),0)) AS proximocodigo
												FROM {$obQuery->getSchema("produtosagregados")}  ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ProdutosAgregadosVO $dados)
    {

        $this->setTable($this->getSchema("produtosagregados"));
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codagregado", $dados->codagregado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codprodutoagregado", $dados->codprodutoagregado, QueryManager::$tipo_number);
        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(ProdutosAgregadosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosagregados")}
								WHERE codprodutoagregado = {$dados->codprodutoagregado} ");

        return $obQuery->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ProdutosAgregadosVO $dados)
    {
        if (empty($dados->codprodutoagregado)) {
            $dados->codprodutoagregado = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codprodutoagregado", "codproduto"));

        $this->alterarDadosAMF($dados);

        return $dados->codprodutoagregado;

    }
    public function excluir(ProdutosAgregadosVO $dados)
    {
        $dados->mandatoryProp(array("codprodutoagregado"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosagregados")}
									WHERE codprodutoagregado = {$dados->codprodutoagregado} ");
        //return $obQuery->getObjetoDados();
    }

}

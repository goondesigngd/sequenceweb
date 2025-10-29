<?php

class ProdutosCliente extends ADAO
{

    public function listarDadosAMF(ProdutosClienteVO $dados = null)
    {
        $this->sql = " SELECT pc.codprodutocliente as id,
                        (SELECT p.descricao FROM {$this->getSchema("produtos")} p WHERE p.codproduto = pc.codproduto ) AS produto,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = pc.codcliente ) AS cliente,
                        (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = pc.codfornecedor ) AS fornecedor,
                        pc.*
                        FROM {$this->getSchema('produtoscliente')} pc WHERE 1=1 ";

        if (!empty($dados->codprodutocliente)) {
            $this->sql .= " AND pc.codprodutocliente = {$dados->codprodutocliente} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pc.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND pc.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND pc.codfornecedor = {$dados->codfornecedor} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND pc.inativar = true ";
            } else {
                $this->sql .= " AND pc.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY cliente, produto ASC";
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

    public function inserirDadosAMF(ProdutosClienteVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codprodutocliente) AS proximocodigo FROM {$obQuery->getSchema('produtoscliente')} i WHERE i.saldoatual is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('produtoscliente')}(codprodutocliente, saldoatual) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codprodutocliente),0)) AS proximocodigo FROM {$obQuery->getSchema('produtoscliente')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ProdutosClienteVO $dados)
    {
        if (is_null($dados->saldoatual)) {
            $dados->saldoatual = 0;
        }

        if (is_null($dados->estoqueminimo)) {
            $dados->estoqueminimo = 0;
        }

        $this->setTable($this->getSchema("produtoscliente"));

        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("estoqueminimo", $dados->estoqueminimo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("saldoatual", $dados->saldoatual, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codprodutocliente", $dados->codprodutocliente, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ProdutosClienteVO $dados)
    {
        if (empty($dados->codprodutocliente)) {
            $dados->codprodutocliente = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codproduto", "codcliente", "codfornecedor", "codprodutocliente"));

        $this->alterarDadosAMF($dados);

        return $dados->codprodutocliente;

    }

    public function excluir(ProdutosClienteVO $dados)
    {
        $dados->mandatoryProp(array("codprodutocliente"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtoscliente")} WHERE codprodutocliente = {$dados->codprodutocliente} ");
    }

    public function toggleInativar(ProdutosClienteVO $dados)
    {
        $dados->mandatoryProp(["codprodutocliente", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("produtoscliente"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codprodutocliente", $dados->codprodutocliente, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(ProdutosClienteVO $dados = null)
    {
        $this->sql = "SELECT count(codprodutocliente) FROM {$this->getSchema("produtoscliente")} WHERE 1=1 ";

        if (!empty($dados->codprodutocliente)) {
            $this->sql .= " AND codprodutocliente = {$dados->codprodutocliente} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToReport(ProdutosClienteVO $dados = null)
    {
        $this->sql = " SELECT pc.codprodutocliente as id,
                        (SELECT p.descricao FROM {$this->getSchema("produtos")} p WHERE p.codproduto = pc.codproduto ) AS produto,
                        (SELECT p.ca FROM {$this->getSchema("produtos")} p WHERE p.codproduto = pc.codproduto ) AS ca,
                        (SELECT p.periodicidadetroca FROM {$this->getSchema("produtos")} p WHERE p.codproduto = pc.codproduto ) AS periodicidadetroca,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = pc.codcliente ) AS cliente,
                        (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = pc.codfornecedor ) AS fornecedor,
                        pc.*
                        FROM {$this->getSchema('produtoscliente')} pc WHERE 1=1 ";

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND pc.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND pc.codfornecedor = {$dados->codfornecedor} ";
        }

        $this->sql .= " ORDER BY cliente, produto, fornecedor ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToReportEpis(ProdutosClienteVO $dados = null)
    {
        $this->sql = " SELECT pc.codprodutocliente as id,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = pc.codcliente ) AS cliente,
                        (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = pc.codfornecedor ) AS fornecedor,
                        p.descricao AS produto,
                        p.validadeca AS validadeca,
                        p.ca AS ca,
                        p.referencia AS referencia,
                        p.validadeca AS validadeca,
                        pc.*
                        FROM {$this->getSchema('produtoscliente')} pc
                        LEFT JOIN {$this->getSchema("produtos")} p ON pc.codproduto = p.codproduto
                        WHERE 1=1 ";

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND pc.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND pc.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->reffabricante)) {
            $this->sql .= " AND p.reffabricante = '{$dados->reffabricante}' ";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND pc.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->tipo)) {
            $this->sql .= " AND p.tipo = {$dados->tipo} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pc.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codgrupo1)) {
            $this->sql .= " AND p.codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->codgrupo2)) {
            $this->sql .= " AND p.codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgrupo3)) {
            $this->sql .= " AND p.codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgrupo4)) {
            $this->sql .= " AND p.codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->un)) {
            $this->sql .= " AND p.un = {$dados->un} ";
        }

        if (!empty($dados->validadecainicial)) {
            $this->sql .= " AND p.validadeca >= '{$dados->validadecainicial}' ";
        }

        if (!empty($dados->validadecafinal)) {
            $this->sql .= " AND p.validadeca <= '{$dados->validadecafinal}' ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND p.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->sku)) {
            $this->sql .= " AND p.sku ILIKE '%{$dados->sku}%' ";
        }

        if (!empty($dados->tipo)) {
            $this->sql .= " AND p.tipo = {$dados->tipo} ";
        }

        $this->sql .= " ORDER BY cliente, produto, fornecedor ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function verificaEstoqueMinimo()
    {
        $this->sql = " SELECT
                            pc.codprodutocliente AS id,
                            p.ca,
                            p.codfornecedor,
                            p.descricao AS produto,
                            pc.*
                        FROM {$this->getSchema('produtoscliente')} pc
                        LEFT JOIN {$this->getSchema('produtos')} p ON pc.codproduto = p.codproduto
                        WHERE pc.saldoatual <= pc.estoqueminimo
                        ORDER BY pc.codcliente ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}

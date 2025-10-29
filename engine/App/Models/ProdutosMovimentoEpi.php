<?php

class ProdutosMovimentoEpi extends ADAO
{

    // MÉTODOS SEQUENCE ANGULAR
    public function listarDadosAMF(ProdutosMovimentoEpiVO $dados)
    {

        if (empty($dados->codprodutomovimentoepi)) {
            $dados->mandatoryProp(array("codmovimentoepi"));
        }

        $this->sql = " SELECT
                pme.codprodutomovimentoepi AS id, 
				p.descricao AS produto,
                p.codfornecedor AS codfornecedor, 
				mm.descricao AS motivo, 
				pme.*
				FROM {$this->getSchema("produtosmovimentoepi")} pme
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pme.codproduto 
				LEFT JOIN {$this->getSchema("motivosmovimentoepi")} mm ON mm.codmotivomovimentoepi = pme.codmotivomovimentoepi 
				WHERE 1=1 ";

        if (!empty($dados->codmovimentoepi)) {
            $this->sql .= " AND pme.codmovimentoepi = {$dados->codmovimentoepi} ";
        }

        if (!empty($dados->codprodutomovimentoepi)) {
            $this->sql .= " AND pme.codprodutomovimentoepi = {$dados->codprodutomovimentoepi} ";
        }

        $this->sql .= " ORDER BY codmovimentoepi, produto ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosMovimentoEpiVO $dados)
    {
        $dados->mandatoryProp(array('codmovimentoepi'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("produtosmovimentoepi"));
        $obQuery->setFieldAndValue("codmovimentoepi", $dados->codmovimentoepi, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codprodutomovimentoepi"), array('proximocodigo'));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(ProdutosMovimentoEpiVO $dados)
    {
        $dados->mandatoryProp(array("codmovimentoepi", "codmotivomovimentoepi", "codproduto"));

        $obQuery = new QueryManager();
        
        $obQuery->setTable($obQuery->getSchema("produtosmovimentoepi"));
        $obQuery->setFieldAndValue("codmovimentoepi", $dados->codmovimentoepi, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codmotivomovimentoepi", $dados->codmotivomovimentoepi, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("prazoutilizacao", $dados->prazoutilizacao, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("datalimiteutilizacao", $dados->datalimiteutilizacao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("ca", $dados->ca, QueryManager::$tipo_char, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codprodutomovimentoepi", $dados->codprodutomovimentoepi, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function insertNew(ProdutosMovimentoEpiVO $dados) {
        if (empty($dados->codprodutomovimentoepi)) {
            $dados->codprodutomovimentoepi = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codprodutomovimentoepi", "codmovimentoepi"));

        $this->alterarDadosAMF($dados);

        return $dados->codprodutomovimentoepi;

    }
    public function excluir(ProdutosMovimentoEpiVO $dados) {
        $dados->mandatoryProp(array("codprodutomovimentoepi"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosmovimentoepi")} WHERE codprodutomovimentoepi = {$dados->codprodutomovimentoepi} ");
    }

    // Relatório EPIs dos Funcionários
    public function listToReport(ProdutosMovimentoEpiVO $dados) {

        $this->sql = " SELECT
                pme.codprodutomovimentoepi AS id, 
				p.descricao AS produto,
                me.dataentrega AS datamovimentacao, 
				fu.nome AS funcionario, 
				pme.*
				FROM {$this->getSchema("produtosmovimentoepi")} pme
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pme.codproduto 
				LEFT JOIN {$this->getSchema("motivosmovimentoepi")} mm ON mm.codmotivomovimentoepi = pme.codmotivomovimentoepi 
				LEFT JOIN {$this->getSchema("movimentosepi")} me ON me.codmovimentoepi = pme.codmovimentoepi 
				LEFT JOIN {$this->getSchema("funcionarios")} fu ON fu.codfuncionario = me.codfuncionario 
				LEFT JOIN {$this->getSchema("fornecedores")} fo ON fo.codfornecedor = p.codfornecedor 
				WHERE me.dataentrega IS NOT NULL AND me.tipomovimento = 2 ";

        if (!empty($dados->codfuncionario)) {
            $this->sql .= " AND me.codfuncionario = {$dados->codfuncionario} ";
        }

        $this->sql .= " ORDER BY funcionario, produto, datamovimentacao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listProdutosExpiracao() {
        $data = $this->getDate("Y-m-d", strtotime("+" . $this->getValParamForceFalse("prazonotificacaoepisexpiracao") . " days"));

        $this->sql = " SELECT pme.* AS id, 
				p.descricao AS produto,
                me.dataentrega AS datamovimentacao, 
				f.nome AS funcionario, 
				c.nome AS empresa, 
				me.codcliente AS codcliente, 
				pme.*
				FROM {$this->getSchema("produtosmovimentoepi")} pme
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pme.codproduto 
				LEFT JOIN {$this->getSchema("motivosmovimentoepi")} mm ON mm.codmotivomovimentoepi = pme.codmotivomovimentoepi 
				LEFT JOIN {$this->getSchema("movimentosepi")} me ON me.codmovimentoepi = pme.codmovimentoepi 
				LEFT JOIN {$this->getSchema("funcionarios")} f ON f.codfuncionario = me.codfuncionario 
				LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = me.codcliente 
				WHERE pme.datalimiteutilizacao = '{$data}' 
                AND me.dataentrega IS NOT NULL 
                ORDER BY funcionario, produto, datamovimentacao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}

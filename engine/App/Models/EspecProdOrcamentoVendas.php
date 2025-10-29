<?php

class EspecProdOrcamentoVendas extends ADAO
{

    public function listarDadosAMF(EspecProdOrcamentoVendasVO $dados = null)
    {
        $this->sql = " SELECT
		epov.*,
		p.descricao AS produto,
		e.descricao AS especificacao, 
        g.relacao AS relacaoespecificacao, 
        g.descricao AS grupo,
        g.codgrupoespecificacaoproduto AS codgrupo 
		FROM 
		{$this->getSchema("especprodorcamentovendas")} epov
		LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = epov.codproduto
		LEFT JOIN {$this->getSchema("especificacoesproduto")} e ON e.codespecificacaoproduto = epov.codespecificacaoproduto
		LEFT JOIN {$this->getSchema("grupoespecificacoesproduto")} g ON g.codgrupoespecificacaoproduto = e.codgrupoespecificacao
		WHERE 1=1 ";

        if (!empty($dados->codprodutoorcamentovenda)) {
            $this->sql .= " AND epov.codprodutoorcamentovenda =  {$dados->codprodutoorcamentovenda} ";
        }

        $this->sql .= " ORDER BY produto, g.codgrupoespecificacaoproduto ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EspecProdOrcamentoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codespecificacaoproduto","codproduto","codprodutoorcamentovenda"));

        $obQuery = new QueryManager();
        $obQuery->insertDados(" INSERT INTO {$obQuery->getSchema("especprodorcamentovendas")}(codespecificacaoproduto, codproduto, codprodutoorcamentovenda) VALUES ({$dados->codespecificacaoproduto}, {$dados->codproduto}, {$dados->codprodutoorcamentovenda}) ");
        
    }

    public function deleteByCodprodutoorcamentovenda(EspecProdOrcamentoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codprodutoorcamentovenda"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("especprodorcamentovendas")} WHERE codprodutoorcamentovenda = {$dados->codprodutoorcamentovenda} ");

    }

}

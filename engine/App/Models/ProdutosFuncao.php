<?php

class ProdutosFuncao extends ADAO
{

    public function listarDadosAMF(ProdutosFuncaoVO $dados = null)
    {
        $this->sql = " SELECT
		pf.*,
		p.descricao,
		p.referencia, 
        p.ca, 
        p.periodicidadetroca 
		FROM 
		{$this->getSchema("produtosfuncao")} pf
		LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pf.codproduto
		WHERE 1=1 ";

        if (!empty($dados->codfuncao)) {
            $this->sql .= " AND pf.codfuncao =  {$dados->codfuncao} ";
        }

        $this->sql .= " ORDER BY p.descricao DESC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(FuncoesVO $dados)
    {
        $this->deleteByCodfuncao($dados);

        if (getCounter($dados->produtos) > 0) {

            $obQuery = new QueryManager();
            $values = "";

            foreach($dados->produtos as $produto) {
                if(!empty($values)) {
                    $values .= ", ";
                }

                $values .= "({$produto}, {$dados->codfuncao})";
            }

            $obQuery->insertDados(" INSERT INTO {$obQuery->getSchema("produtosfuncao")}(codproduto, codfuncao) VALUES {$values} ");
        }

    }

    public function deleteByCodfuncao(FuncoesVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosfuncao")} WHERE codfuncao = {$dados->codfuncao} ");

    }

}

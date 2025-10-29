<?php

class EspecProdProjetos extends ADAO
{

    public function listarDadosAMF(EspecProdProjetosVO $dados = null)
    {
        $this->sql = " SELECT
		epov.*,
		p.descricao AS produto,
		e.descricao AS especificacao,
        g.relacao AS relacaoespecificacao,
        g.descricao AS grupo,
        g.codgrupoespecificacaoproduto AS codgrupo
		FROM
		{$this->getSchema("especprodprojetos")} epov
		LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = epov.codproduto
		LEFT JOIN {$this->getSchema("especificacoesproduto")} e ON e.codespecificacaoproduto = epov.codespecificacaoproduto
		LEFT JOIN {$this->getSchema("grupoespecificacoesproduto")} g ON g.codgrupoespecificacaoproduto = e.codgrupoespecificacao
		WHERE 1=1 ";

        if (!empty($dados->codprodutoprojeto)) {
            $this->sql .= " AND epov.codprodutoprojeto =  {$dados->codprodutoprojeto} ";
        }

        $this->sql .= " ORDER BY produto, g.codgrupoespecificacaoproduto ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EspecProdProjetosVO $dados)
    {

        $dados->mandatoryProp(array("codespecificacaoproduto", "codproduto", "codprodutoprojeto", "codgrupoespecificacao"));

        $this->setTable($this->getSchema("especprodprojetos"));
        $this->setFieldAndValue("codespecificacaoproduto", $dados->codespecificacaoproduto, QueryManager::$tipo_number);
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $this->setFieldAndValue("codprodutoprojeto", $dados->codprodutoprojeto, QueryManager::$tipo_number);
        $this->setFieldAndValue("codgrupoespecificacao", $dados->codgrupoespecificacao, QueryManager::$tipo_number);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number);
        $this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number);
        $this->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char);
        $this->setReturningFields(array("codespecprodprojeto"), array("proximocodigo"));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());

    }

    public function deleteByCodprodutoprojeto(EspecProdProjetosVO $dados)
    {

        $dados->mandatoryProp(array("codprodutoprojeto"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("especprodprojetos")} WHERE codprodutoprojeto = {$dados->codprodutoprojeto} ");

    }

}

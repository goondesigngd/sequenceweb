<?php

class ProdutosOrdemProducao extends ADAO
{

    public function listarDadosAMF(ProdutosOrdemProducaoVO $dados = null)
    {

        if (empty($dados->codprodutoordemproducao)) {
            $dados->mandatoryProp(array("codordemproducao"));
        }

        $obQuery = new QueryManager();
        $filtro = "SELECT
                pop.codprodutoordemproducao as id,
				p.descricao AS produto,
                pop.*
                FROM {$this->getSchema("produtosordemproducao")} pop
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pop.codproduto WHERE 1=1 ";

        if (!empty($dados->codprodutoordemproducao)) {
            $filtro .= " AND pop.codprodutoordemproducao = {$dados->codprodutoordemproducao} ";
        }

        if (!empty($dados->codordemproducao)) {
            $filtro .= " AND pop.codordemproducao = {$dados->codordemproducao} ";
        }

        if (isset($dados->ordem) && count($dados->ordem) > 0) {
            $filtro .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $filtro .= " ORDER BY pop.codproduto ASC";
        }

        if (!empty($dados->limite)) {
            $filtro .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $filtro .= " OFFSET {$dados->offset}";
        }

        parent::select($filtro);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosOrdemProducaoVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codprodutoordemproducao) AS proximocodigo
												FROM {$obQuery->getSchema('produtosordemproducao')} p
												WHERE p.codordemproducao IS NULL ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('produtosordemproducao')}(
            									codprodutoordemproducao, codordemproducao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codprodutoordemproducao),0)) AS proximocodigo
												FROM {$obQuery->getSchema('produtosordemproducao')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ProdutosOrdemProducaoVO $dados)
    {

        $dados->mandatoryProp(array('codordemproducao', "codproduto", "quantidade"));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("produtosordemproducao"));

        $obQuery->setFieldAndValue("codordemproducao", $dados->codordemproducao, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("descricaoauxiliar", $dados->descricaoauxiliar, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codprodutoordemproducao", $dados->codprodutoordemproducao, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function insertNew(ProdutosOrdemProducaoVO $dados)
    {
        if (empty($dados->codprodutoordemproducao)) {
            $dados->codprodutoordemproducao = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(array("codordemproducao", "codproduto", "quantidade"));

        $this->alterarDadosAMF($dados);

        return $dados->codestoque;

    }

    public function excluir(ProdutosOrdemProducaoVO $dados)
    {
        $dados->mandatoryProp(array("codprodutoordemproducao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosordemproducao")} WHERE codprodutoordemproducao = {$dados->codprodutoordemproducao} ");
    }
}

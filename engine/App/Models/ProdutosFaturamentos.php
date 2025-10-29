<?php

class ProdutosFaturamentos extends ADAO {

    public function listarDadosAMF(ProdutosFaturamentosVO $dados = null)  {
        $this->sql = " SELECT
			(SELECT descricao FROM {$this->getSchema('cfops')} WHERE codcfop = pp.codcfop) AS cfop,
			(SELECT descricao FROM {$this->getSchema('ncms')} WHERE codncm = pp.codncm) AS ncm,
			p.descricao AS produto,
			pp.*
			FROM {$this->getSchema('produtosfaturamentos')} pp
			LEFT JOIN {$this->getSchema('produtos')} p ON p.codproduto = pp.codproduto
			WHERE pp.reciclar = false ";

        if (!empty($dados->codfaturamento)) {
            $this->sql .= " AND pp.codfaturamento = {$dados->codfaturamento} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codprodutofaturamento)) {
            $this->sql .= " AND pp.codprodutofaturamento = {$dados->codprodutofaturamento} ";
        }

        $this->sql .= " ORDER BY item, codprodutofaturamento ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function getItensToXMl(ProdutosFaturamentosVO $dados = null) {

        $this->sql = " SELECT
			(SELECT cfop FROM {$this->getSchema('cfops')} WHERE codcfop = pp.codcfop) AS cfop,
			(SELECT ncm FROM {$this->getSchema('ncms')} WHERE codncm = pp.codncm) AS ncm,
			p.descricao AS descproduto,
            p.descricao AS produto,
            p.aliqissqn,
			p.referencia,
			p.codigobarra,
			p.origem,
			p.un,
			p.codservicomunicipio,
			pp.*
			FROM {$this->getSchema('produtosfaturamentos')} pp
			INNER JOIN {$this->getSchema('produtos')} p ON p.codproduto = pp.codproduto
			WHERE pp.reciclar = false
			AND p.reciclar = false
			AND pp.codfaturamento = {$dados->codfaturamento}
			ORDER BY item, codprodutofaturamento ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosFaturamentosVO $dados = null) {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codprodutofaturamento) AS proximocodigo
												FROM {$obQuery->getSchema('produtosfaturamentos')} a
												WHERE a.descricaoauxiliar is null
												AND a.codprodutofaturamento is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('produtosfaturamentos')} (
            									codprodutofaturamento, descricaoauxiliar)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codprodutofaturamento),0)) AS proximocodigo
												FROM {$obQuery->getSchema('produtosfaturamentos')}  ");

        return $obQuery->getCodigoRegistro();

    }

    public function alterarDadosAMF(ProdutosFaturamentosVO $dados) {

        $dados->descricaoauxiliar = TrataCaracteres::caracteresParaBanco($dados->descricaoauxiliar);
        $dados->descricaocomplementar = TrataCaracteres::caracteresParaBanco($dados->descricaocomplementar);

        $this->setTable($this->getSchema("produtosfaturamentos"));
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("item", $dados->item, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfaturamento", $dados->codfaturamento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codcfop", $dados->codcfop, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codncm", $dados->codncm, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpes", $dados->codpes, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("coddeposito", $dados->coddeposito, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorunitario", $dados->valorunitario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valortotalcomdesconto", $dados->valortotalcomdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorfrete", $dados->valorfrete, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valordespesa", $dados->valordespesa, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorseguro", $dados->valorseguro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("vbcipi", $dados->vbcipi, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("percipi", $dados->percipi, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valoripi", $dados->valoripi, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percicms", $dados->percicms, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("baseicms", $dados->baseicms, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valoricms", $dados->valoricms, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valortotalfinal", $dados->valortotalfinal, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricaoauxiliar", $dados->descricaoauxiliar, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricaocomplementar", $dados->descricaocomplementar, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("orig", $dados->orig, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cst", $dados->cst, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("modbc", $dados->modbc, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("predbc", $dados->predbc, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("modbcst", $dados->modbcst, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("pmvast", $dados->pmvast, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("predbcst", $dados->predbcst, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("vbcst", $dados->vbcst, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("picmsst", $dados->picmsst, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("vicmsst", $dados->vicmsst, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("ufst", $dados->ufst, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("pbcop", $dados->pbcop, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cstipi", $dados->cstipi, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cenq", $dados->cenq, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cstpis", $dados->cstpis, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cstcofins", $dados->cstcofins, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codprodutofaturamento", $dados->codprodutofaturamento);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();

    }

    public function deletarDadosAMF(ProdutosFaturamentosVO $dados = null) {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('produtosfaturamentos')} WHERE codfaturamento = {$dados->codfaturamento} AND codprodutofaturamento = {$dados->codprodutofaturamento} ");
        return $obQuery->getObjetoDados();
    }

    public function carregaProdutosDanfe(ProdutosFaturamentosVO $dados = null) {
        $obQuery = new QueryManager();
        $obQuery->selectDados(" SELECT
			(SELECT cfop FROM {$obQuery->getSchema('cfops')} WHERE codcfop = pp.codcfop) AS cfop,
			(SELECT ncm FROM {$obQuery->getSchema('ncms')} WHERE codncm = pp.codncm) AS ncm,
			p.descricao AS descproduto,
			p.referencia,
			p.origem,
			p.cst,
			pp.*
			FROM {$obQuery->getSchema('produtosfaturamentos')}  pp
			LEFT JOIN {$obQuery->getSchema('produtos')} p ON p.codproduto = pp.codproduto
			WHERE pp.reciclar = false
			AND pp.codfaturamento = {$dados->codfaturamento}
			ORDER BY pp.item, pp.codprodutofaturamento ASC ");

        return $obQuery->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewBlock(ProdutosFaturamentosVO $dados) {
        
        if (empty($dados->codprodutofaturamento)) {
            $dados->codprodutofaturamento = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        $dados->mandatoryProp(array("codprodutofaturamento", "codfaturamento"));

        $this->alterarDadosAMF($dados);

        return $dados->codprodutofaturamento;

    }
    
    public function excluir(ProdutosFaturamentosVO $dados) {
        $dados->mandatoryProp(array("codprodutofaturamento"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosfaturamentos")} WHERE codprodutofaturamento = {$dados->codprodutofaturamento} ");
    }

    public function listarDadosApi(ProdutosFaturamentosVO $dados)  {


        $dados->mandatoryProp(array("codfaturamento"));

        $this->sql = " SELECT
			pp.codprodutofaturamento, 
			pp.codfaturamento, 
			pp.codproduto, 
			p.descricao AS produto,
			p.referencia AS referenciaproduto, 
            p.referencia,
			pp.codcfop, 
			(SELECT cfop FROM {$this->getSchema('cfops')} WHERE codcfop = pp.codcfop) AS cfop,
			pp.codncm, 
			(SELECT ncm FROM {$this->getSchema('ncms')} WHERE codncm = pp.codncm) AS ncm,
			pp.codpes, 
			(SELECT descricao FROM {$this->getSchema('pes')} WHERE codpes = pp.codpes) AS pes,
			pp.quantidade, 
			pp.valorunitario, 
			pp.valortotal, 
			pp.codpedidovenda 
			FROM {$this->getSchema('produtosfaturamentos')} pp
			LEFT JOIN {$this->getSchema('produtos')} p ON p.codproduto = pp.codproduto
			WHERE pp.reciclar = false ";

        if (!empty($dados->codfaturamento)) {
            $this->sql .= " AND pp.codfaturamento = {$dados->codfaturamento} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codprodutofaturamento)) {
            $this->sql .= " AND pp.codprodutofaturamento = {$dados->codprodutofaturamento} ";
        }

        $this->sql .= " ORDER BY item, codprodutofaturamento ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}

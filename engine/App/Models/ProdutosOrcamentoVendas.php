<?php

class ProdutosOrcamentoVendas extends ADAO
{

    // MÉTODOS SEQUENCE ANGULAR
    public function listarDadosAMF(ProdutosOrcamentoVendaVO $dados)
    {

        if (empty($dados->codprodutoorcamentovenda)) {
            $dados->mandatoryProp(array("codorcamentovenda"));
        }

        $this->sql = " SELECT
                pov.codprodutoorcamentovenda AS id,
				p.descricao AS produto,
                (SELECT descricao FROM {$this->getSchema("marcas")} WHERE p.codmarca = codmarca) AS marca,
                p.codfornecedor AS codfornecedor,
                p.sku,
				pov.*
				FROM {$this->getSchema("produtosorcamentovenda")} pov
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pov.codproduto
				WHERE 1=1 ";

        if (!empty($dados->codorcamentovenda)) {
            $this->sql .= " AND pov.codorcamentovenda = {$dados->codorcamentovenda} ";
        }

        if (!empty($dados->codprodutoorcamentovenda)) {
            $this->sql .= " AND pov.codprodutoorcamentovenda = {$dados->codprodutoorcamentovenda} ";
        }

        $this->sql .= " ORDER BY item ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosOrcamentoVendaVO $dados)
    {
        $dados->mandatoryProp(array('codorcamentovenda'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("produtosorcamentovenda"));
        $obQuery->setFieldAndValue("codorcamentovenda", $dados->codorcamentovenda, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codprodutoorcamentovenda"), array('proximocodigo'));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(ProdutosOrcamentoVendaVO $dados)
    {
        $dados->mandatoryProp(array("codorcamentovenda", "codproduto"));

        if (empty($dados->item)) {
            $this->generateNewItem($dados);
            $dados->item = $this->getItemNew("item");
        }

        if (getCounter($dados->especificacoes) > 0) {
            // $dados->descricaoauxiliar = $this->row("produtos", "codproduto", $dados->codproduto)->get("descricao");
            $dados->descricaoauxiliar = $this->montaEspecificacoes($dados->especificacoes);
        }

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("produtosorcamentovenda"));
        $obQuery->setFieldAndValue("codorcamentovenda", $dados->codorcamentovenda, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("item", $dados->item, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("descricaoauxiliar", $dados->descricaoauxiliar, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valorunitario", $dados->valorunitario, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotalcomdesconto", $dados->valortotalcomdesconto, QueryManager::$tipo_number, $this->emptyRec);

        $obQuery->setFieldAndValue("codpes", $dados->codpes, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valorfrete", $dados->valorfrete, QueryManager::$tipo_number, $this->emptyRec);
        //$obQuery->setFieldAndValue("valordespesa", $dados->valordespesa, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valorseguro", $dados->valorseguro, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("percipi", $dados->percipi, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("baseipi", $dados->baseipi, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valoripi", $dados->valoripi, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("percicms", $dados->percicms, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("baseicms", $dados->baseicms, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valoricms", $dados->valoricms, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotalfinal", $dados->valortotalfinal, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("especificacaoproduto", $dados->especificacaoproduto, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("inclusoorcamento", $dados->inclusoorcamento, QueryManager::$tipo_bool, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codprodutoorcamentovenda", $dados->codprodutoorcamentovenda, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        if (getCounter($dados->especificacoes) > 0) {
            $this->insertMultiEspecificacoes($dados);
        }

        $this->removerDescontosOrcamentoVendas($dados);

    }

    public function removerDescontosOrcamentoVendas(ProdutosOrcamentoVendaVO $dados)
    {

        $descontosOrcamentoVendasVO = new DescontosOrcamentoVendasVO();
        $descontosOrcamentoVendasVO->codorcamentovenda = $dados->codorcamentovenda;

        $descontosOrcamentoVendas = new DescontosOrcamentoVendas();
        $descontosOrcamentoVendas->excluirTodos($descontosOrcamentoVendasVO);

    }

    public function montaEspecificacoes(array $arr_espec)
    {

        $values = "";

        $exibirGrupoEspecItemOrcamento = $this->getValParameter("exibirgrupoespecitemorcamento");

        foreach ($arr_espec as $espec) {

            $str_temp = "";

            // Busca especificação
            $objOspecificacoesproduto = $this->row("especificacoesproduto", "codespecificacaoproduto", $espec);

            // Busca grupo da especificação
            $objGrupoespecificacoesproduto = $this->row("grupoespecificacoesproduto", "codgrupoespecificacaoproduto", $objOspecificacoesproduto->get("codgrupoespecificacao"));

            if ($exibirGrupoEspecItemOrcamento === 'S') {
                $str_temp .= $objGrupoespecificacoesproduto->get("descricao") . " ";
            }

            $str_temp .= $objOspecificacoesproduto->get("descricao");

            if (empty($values)) {
                $values .= $str_temp;
            } else {
                $values .= " / " . $str_temp;
            }
        }

        return $values;

    }

    public function insertMultiEspecificacoes(ProdutosOrcamentoVendaVO $dados)
    {

        $dados->mandatoryProp(array("codprodutoorcamentovenda", "especificacoes"));

        $especProdOrcamentoVendasVO = new EspecProdOrcamentoVendasVO();
        $especProdOrcamentoVendasVO->codprodutoorcamentovenda = $dados->codprodutoorcamentovenda;

        $especProdOrcamentoVendas = new EspecProdOrcamentoVendas();
        $especProdOrcamentoVendas->deleteByCodprodutoorcamentovenda($especProdOrcamentoVendasVO);

        foreach ($dados->especificacoes as $espec) {

            if (!empty($espec)) {

                $especProdOrcamentoVendasVO = new EspecProdOrcamentoVendasVO();
                $especProdOrcamentoVendasVO->codprodutoorcamentovenda = $dados->codprodutoorcamentovenda;
                $especProdOrcamentoVendasVO->codproduto = $dados->codproduto;
                $especProdOrcamentoVendasVO->codespecificacaoproduto = $espec;

                $especProdOrcamentoVendas = new EspecProdOrcamentoVendas();
                $especProdOrcamentoVendas->inserirDadosAMF($especProdOrcamentoVendasVO);

            }

        }

    }

    public function insertNew(ProdutosOrcamentoVendaVO $dados)
    {
        if (empty($dados->codprodutoorcamentovenda)) {
            $dados->codprodutoorcamentovenda = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codprodutoorcamentovenda", "codorcamentovenda"));

        $this->alterarDadosAMF($dados);

        return $dados->codprodutoorcamentovenda;

    }

    public function excluir(ProdutosOrcamentoVendaVO $dados)
    {
        $dados->mandatoryProp(array("codprodutoorcamentovenda"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosorcamentovenda")} WHERE codprodutoorcamentovenda = {$dados->codprodutoorcamentovenda} ");
    }

    public function generateNewItem(ProdutosOrcamentoVendaVO $dados)
    {

        $dados->mandatoryProp(array("codorcamentovenda"));

        $lock = true;

        $sql = " SELECT
				coalesce(max(po.item),0)+1 as item
				FROM {$this->getSchema("produtosorcamentovenda")} po
				WHERE po.codorcamentovenda = {$dados->codorcamentovenda} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

}

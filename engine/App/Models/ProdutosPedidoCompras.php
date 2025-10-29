<?php

class ProdutosPedidoCompras extends ADAO
{

    public function listarDadosAMF(ProdutosPedidoComprasVO $dados)
    {

        if (empty($dados->codprodutopedidocompra)) {
            $dados->mandatoryProp(array("codpedidocompra"));
        }

        $this->sql = " SELECT
				p.descricao AS produto,
				p.referencia,
                p.reffabricante,
				p.sku,
				pp.*
				FROM {$this->getSchema("produtospedidocompras")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				WHERE 1=1 ";

        if (!empty($dados->codpedidocompra)) {
            $this->sql .= " AND pp.codpedidocompra = {$dados->codpedidocompra} ";
        }

        if (!empty($dados->codprodutopedidocompra)) {
            $this->sql .= " AND pp.codprodutopedidocompra = {$dados->codprodutopedidocompra} ";
        }

        $this->sql .= " ORDER BY codpedidocompra ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Request new sequential item number
     */
    public function generateNewItem(ProdutosPedidoComprasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra"));

        $sql = " SELECT
				coalesce(max(pp.item),0)+1 as item
				FROM {$this->getSchema("produtospedidocompras")} pp
				WHERE pp.codpedidocompra = {$dados->codpedidocompra} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosPedidoComprasVO $dados)
    {

        $dados->mandatoryProp(array('codpedidocompra'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("produtospedidocompras"));
        $obQuery->setFieldAndValue("codpedidocompra", $dados->codpedidocompra, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codprodutopedidocompra"), array('proximocodigo'));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(ProdutosPedidoComprasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra", "codproduto"));

        /**
         * Check item empty, end no let it go if there isn't value
         */
        if (empty($dados->item)) {
            $this->generateNewItem($dados);
            $dados->item = $this->getItemNew("item");
        }

        $dados->mandatoryProp(array("item", "codpedidocompra", "codproduto"));

        $obQuery = new QueryManager();
        $dados->observacoes = TrataCaracteres::caracteresParaBanco($dados->observacoes);

        $obQuery->setTable($obQuery->getSchema("produtospedidocompras"));
        $obQuery->setFieldAndValue("codpedidocompra", $dados->codpedidocompra, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("item", $dados->item, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valorunitario", $dados->valorunitario, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotalcomdesconto", $dados->valortotalcomdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("codsolicitacaocompra", $dados->codsolicitacaocompra, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("descricaoauxiliar", $dados->descricaoauxiliar, QueryManager::$tipo_char, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codprodutopedidocompra", $dados->codprodutopedidocompra, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function insertNew(ProdutosPedidoComprasVO $dados)
    {
        if (empty($dados->codprodutopedidocompra)) {
            $dados->codprodutopedidocompra = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        $dados->mandatoryProp(["codprodutopedidocompra", "codpedidocompra", "codproduto"]);

        if (empty($dados->descricaoauxiliar)) {
            // Adiciona a descrição auxiliar
            $produtos = $this->row("produtos", "codproduto", $dados->codproduto);
            $dados->descricaoauxiliar = $produtos->get('descricao');
        }

        $this->alterarDadosAMF($dados);

        return $dados->codprodutopedidocompra;
    }

    public function excluir(ProdutosPedidoComprasVO $dados)
    {
        $dados->mandatoryProp(array("codprodutopedidocompra"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtospedidocompras")} WHERE codprodutopedidocompra = {$dados->codprodutopedidocompra} ");
    }

    /**
     * Listagem de dados para API
     */
    public function listToServices(ProdutosPedidoComprasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra"));

        $this->sql = " SELECT
				p.descricao AS descproduto,
				p.referencia,
                p.infoproduto,
                p.sku,
                p.reffabricante,
				pp.*
				FROM {$this->getSchema("produtospedidocompras")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				WHERE p.reciclar = false ";

        if (!empty($dados->codpedidocompra)) {
            $this->sql .= " AND pp.codpedidocompra  = {$dados->codpedidocompra} ";
            $this->lock = false;
        }

        if (!empty($dados->codprodutopedidocompra)) {
            $this->sql .= " AND pp.codprodutopedidocompra = {$dados->codprodutopedidocompra} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND pp.codprodutopedidocompra = 0";
        }

        $this->sql .= " ORDER BY pp.codpedidocompra, pp.item ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosApi(ProdutosPedidoComprasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra"));

        $this->sql = " SELECT
				p.descricao AS produto,
				p.referencia,
                p.reffabricante,
				p.sku,
				pp.codprodutopedidocompra,
                pp.codpedidocompra,
                pp.codproduto,
                pp.quantidade,
                pp.valorunitario,
                pp.valortotal,
                pp.percdesconto,
                pp.valordesconto,
                pp.valortotalcomdesconto,
                pp.observacoes,
                pp.codsolicitacaocompra,
                pp.descricaoauxiliar,
                pp.item
				FROM {$this->getSchema("produtospedidocompras")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				WHERE 1=1  ";

        if (!empty($dados->codpedidocompra)) {
            $this->sql .= " AND pp.codpedidocompra = {$dados->codpedidocompra} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codprodutopedidocompra)) {
            $this->sql .= " AND pp.codprodutopedidocompra = {$dados->codprodutopedidocompra} ";
        }

        $this->sql .= " ORDER BY item, codprodutopedidocompra ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}

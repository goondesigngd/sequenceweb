<?php

class ProdutosPedidoVendas extends ADAO
{

    public function listarDadosAMF(ProdutosPedidoVendasVO $dados)
    {
        $this->sql = " SELECT
                (SELECT referencia FROM {$this->getSchema('pedidovendas')} WHERE codpedidovenda = pp.codpedidovenda LIMIT 1) AS numeropedidovenda,
                (SELECT max(codfile) as codfile FROM {$this->getSchema("files")} WHERE pp.codprodutopedidovenda = codprodutopedidovenda) AS codfile,
		 		p.descricao AS descproduto,
                p.descricao AS produto,
				p.codfornecedor AS codfornecedorproduto,
				p.referencia,
                p.codservicomunicipio,
                p.sku,
                p.un,
                p.custo AS precocusto,
                p.custo AS precovenda,
                p.observacao AS observacoesproduto,
				pp.*
				FROM {$this->getSchema("produtospedidovendas")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				WHERE pp.reciclar = false
				AND p.reciclar = false ";

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND pp.codpedidovenda = {$dados->codpedidovenda} ";
            $this->lock = false;
        }

        if (!empty($dados->codprodutopedidovenda)) {
            $this->sql .= " AND pp.codprodutopedidovenda = {$dados->codprodutopedidovenda} ";
            $this->lock = false;
        }

        if (!empty($dados->idspedidovenda)) {
            $this->sql .= " AND pp.codpedidovenda IN ({$dados->idspedidovenda}) ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND pp.codprodutopedidovenda = 0";
        }

        $this->sql .= " ORDER BY codpedidovenda, item ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function getListToDashboard($codfornecedor = null)
    {
        $sql = " SELECT
				pp.*
				FROM {$this->getSchema("produtospedidovendas")} pp
                INNER JOIN {$this->getSchema("pedidovendas")} p  ON p.codpedidovenda = pp.codpedidovenda
                WHERE pp.reciclar = false
                AND p.reciclar = false
                AND p.emissao >= CAST( EXTRACT(YEAR FROM current_date)||'-'||EXTRACT(MONTH FROM current_date)||'-01' AS DATE ) ";

        if ($codfornecedor) {
            $sql .= " AND p.codfornecedor = {$codfornecedor} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Listagem de dados para API
     */
    public function listToServices(ProdutosPedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda"));

        $this->sql = " SELECT
				p.descricao AS descproduto,
                p.descricao AS produto,
                (SELECT descricao FROM {$this->getSchema("marcas")} WHERE p.codmarca = codmarca) AS marca,
                (SELECT max(codfile) as codfile FROM {$this->getSchema("files")} WHERE pp.codprodutopedidovenda = codprodutopedidovenda) AS codfile,
				p.referencia,
                p.infoproduto,
                p.sku,
                p.textocomplementar,
				pp.*
				FROM {$this->getSchema("produtospedidovendas")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				WHERE pp.reciclar = false
				AND p.reciclar = false ";

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND pp.codpedidovenda = {$dados->codpedidovenda} ";
            $this->lock = false;
        }

        if (!empty($dados->codprodutopedidovenda)) {
            $this->sql .= " AND pp.codprodutopedidovenda = {$dados->codprodutopedidovenda} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND pp.codprodutopedidovenda = 0";
        }

        $this->sql .= " ORDER BY codpedidovenda, item ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Request new sequential item number
     */
    public function generateNewItem(ProdutosPedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda"));

        $lock = true;

        $sql = " SELECT
				coalesce(max(pp.item),0)+1 as item
				FROM {$this->getSchema("produtospedidovendas")} pp
				WHERE pp.reciclar = false AND pp.codpedidovenda = {$dados->codpedidovenda} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosPedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array('codpedidovenda'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("produtospedidovendas"));
        //$obQuery -> setFieldAndValue("codprodutopedidovenda", null, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codprodutopedidovenda"), array('proximocodigo'));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

        // $obQuery = new QueryManager();
        //
        // $obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codprodutopedidovenda) AS proximocodigo
        // FROM {$obQuery->getSchema('produtospedidovendas')}  a
        // WHERE a.descricaoauxiliar is null
        // AND a.codprodutopedidovenda is null
        // AND a.reciclar = true ");
        //
        // $obQuery -> setSqlGeraProximoCodigo("     INSERT INTO {$obQuery->getSchema('produtospedidovendas')} (
        // codprodutopedidovenda, descricaoauxiliar)
        // VALUES (null,null) ");
        //
        // $obQuery -> setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codprodutopedidovenda),0)) AS proximocodigo
        // FROM {$obQuery->getSchema('produtospedidovendas')}  ");
        //
        // return $obQuery -> getCodigoRegistro();
    }

    public function alterarDadosAMF(ProdutosPedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda", "codproduto"));

        /**
         * Check item empty, end no let it go if there isn't value
         */
        if (empty($dados->item)) {
            $this->generateNewItem($dados);
            $dados->item = $this->getItemNew("item");
        }

        $dados->mandatoryProp(array("item", "codpedidovenda", "codproduto"));

        $obQuery = new QueryManager();
        //$dados->descricaoauxiliar = TrataCaracteres::caracteresParaBanco($dados->descricaoauxiliar);
        //$dados->descricaocomplementar = TrataCaracteres::caracteresParaBanco($dados->descricaocomplementar);

        $obQuery->setTable($obQuery->getSchema("produtospedidovendas"));
        $obQuery->setFieldAndValue("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("item", $dados->item, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codcfop", $dados->codcfop, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codncm", $dados->codncm, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codpes", $dados->codpes, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("coddeposito", $dados->coddeposito, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valorfrete", $dados->valorfrete, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valordespesa", $dados->valordespesa, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valorseguro", $dados->valorseguro, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("percipi", $dados->percipi, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("baseipi", $dados->baseipi, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valoripi", $dados->valoripi, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("percicms", $dados->percicms, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("baseicms", $dados->baseicms, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valoricms", $dados->valoricms, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotalfinal", $dados->valortotalfinal, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valorunitario", $dados->valorunitario, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotalcomdesconto", $dados->valortotalcomdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("descricaoauxiliar", $dados->descricaoauxiliar, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("descricaocomplementar", $dados->descricaocomplementar, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("codcheckinmercadoria", $dados->codcheckinmercadoria, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("datainfprodproj", $dados->datainfprodproj, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codprodutopedidovenda", $dados->codprodutopedidovenda, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        $espec = new EspecProdPedidoVendas();
        $espec->inserirDados($dados);

        return $obQuery->getObjetoDados();
    }

    public function insertProductByPdv(ProdutosPedidoVendasVO $dados = null)
    {

        $obQuery = new QueryManager();
        $dados->descricaoauxiliar = TrataCaracteres::caracteresParaBanco($dados->descricaoauxiliar);
        $dados->descricaocomplementar = TrataCaracteres::caracteresParaBanco($dados->descricaocomplementar);

        $dados->codproduto = TrataCaracteres::controleValorZerado($dados->codproduto);
        $dados->codpedidovenda = TrataCaracteres::controleValorZerado($dados->codpedidovenda);
        //    $dados -> codfornecedor = TrataCaracteres::controleValorZerado($dados -> codfornecedor);

        $obQuery->setTable($obQuery->getSchema("produtospedidovendas"));
        $obQuery->setFieldAndValue("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valorunitario", $dados->valorunitario, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valortotalcomdesconto", $dados->valortotalcomdesconto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("descricaoauxiliar", $dados->descricaoauxiliar, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("descricaocomplementar", $dados->descricaocomplementar, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->insertDados($obQuery->getPreparedInsertStatement());

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(ProdutosPedidoVendasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtospedidovendas")}
									WHERE codprodutopedidovenda = {$dados->codprodutopedidovenda}
									AND codpedidovenda = {$dados->codpedidovenda}
									");

        return $obQuery->getObjetoDados();
    }

    public function insertNewBlock(ProdutosPedidoVendasVO $dados)
    {

        //$dados -> codcadastro = 1;

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codprodutopedidovenda)) {
            $dados->codprodutopedidovenda = $this->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
        }

        // check produto
        $produtos = $this->row("produtos", "codproduto", $dados->codproduto);

        if ($dados->quantidade < 1) {
            $dados->quantidade = 1;
        }

        if (empty($dados->valorunitario)) {
            //$dados->valorunitario = $produtos->get('venda');
        }

        if (empty($dados->valortotalfinal)) {
            $dados->valortotalfinal = $dados->valortotal;
        }

        if (empty($dados->valortotalcomdesconto)) {
            $dados->valortotalcomdesconto = ($dados->valortotal + $dados->valorfrete + $dados->valorseguro) - $dados->valordesconto;
        }

        if (empty($dados->descricaoauxiliar)) {
            $dados->descricaoauxiliar = $produtos->get('descricao');
        }

        // include SKU into product additional description
        // that help store administrator to localize easily
        // any specific product by description.

        $dados->descricaoauxiliar .= $produtos->get("sku");

        if (empty($dados->referencia)) {
            $dados->referencia = $produtos->get('referencia');
        }

        /**
         * Fixação das informaçoes do produto no item do pedido, para facvilitar a identificação.
         */
        if (empty($dados->descricaocomplementar)) {
            $dados->descricaocomplementar = "";
        }

        $dados->descricaocomplementar .= "\n";
        $dados->descricaocomplementar .= "Cubagem: " . $produtos->get('largura') . "/" . $produtos->get('altura') . "/" . $produtos->get('comprimento') . "\n";
        $dados->descricaocomplementar .= "Peso(KG): " . $produtos->get('peso') . "\n";

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codprodutopedidovenda', 'codpedidovenda'));

        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        return $dados;

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ProdutosPedidoVendasVO $dados)
    {

        if (empty($dados->codprodutopedidovenda)) {
            $dados->codprodutopedidovenda = $this->inserirDadosAMF($dados)->proximocodigo;

            // $jsonB64 = $this->getValParameter("jsonaberturaprodutopedido");

            // if (!empty($jsonB64)) {
            //     $dados->datainfprodproj = $jsonB64;
            // }
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codprodutopedidovenda", "codpedidovenda"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(ProdutosPedidoVendasVO $dados)
    {
        $dados->mandatoryProp(array("codprodutopedidovenda"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtospedidovendas")}
									WHERE codprodutopedidovenda = {$dados->codprodutopedidovenda} ");
        //return $obQuery->getObjetoDados();
    }

}

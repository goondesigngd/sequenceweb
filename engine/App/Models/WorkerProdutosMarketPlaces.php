<?php

class WorkerProdutosMarketPlaces extends ADAO
{

    public function listarDadosAMF(WorkerProdutosMarketPlacesVO $dados = null)
    {

        $this->sql = " SELECT * FROM {$this->getSchema("workerprodutosmarketplaces")} WHERE 1=1 ";

        if (!empty($dados->codgatewaymarketplace)) {
            $this->sql .= " AND codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->observacoes)) {
            $this->sql .= " AND observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->mensagem)) {
            $this->sql .= " AND mensagem ILIKE '%{$dados->mensagem}%' ";
        }

        $this->sql .= " ORDER BY CAST(dataalteracao+horaalteracao AS timestamp) DESC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT " . $dados->limite;
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * List just edited products to Market Place
     * until 1 day of late
     */
    public function listEditedProductsToMP()
    {

        $this->sql = "SELECT * FROM {$this->getSchema("workerprodutosmarketplaces")} ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(WorkerProdutosMarketPlacesVO $dados)
    {
        $dados->mandatoryProp(array("api", "token", "codprodutomarketplace", "codloja", "lg"));

        $this->setTable($this->getSchema("workerprodutosmarketplaces"));
        $this->setFieldAndValue("sku", $dados->sku, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("api", $dados->api, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("token", $dados->token, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("lg", $dados->lg, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codprodutomarketplace", $dados->codprodutomarketplace, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcategoriamarketplace", $dados->codcategoriamarketplace, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("idcategoriamarketplace", $dados->idcategoriamarketplace, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("idvideo", $dados->idvideo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("linkproduto", $dados->linkproduto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("preco", $dados->preco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("precopromocional", $dados->precopromocional, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codretornoapi", $dados->codretornoapi, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("idanuncio", $dados->idanuncio, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataenvio", $dados->dataenvio, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaenvio", $dados->horaenvio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaalteracao", $dados->horaalteracao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setReturningFields(array("codprodutomarketplace"));

        return $this->getNewCodeByInsert();

    }

    public function deletarDadosAMF(WorkerProdutosMarketPlacesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $WorkerProdutosMarketPlacesVO = new WorkerProdutosMarketPlacesVO();
                $WorkerProdutosMarketPlacesVO->codprodutomarketplace = $dados->selects[$i];
                $this->excluir($WorkerProdutosMarketPlacesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(WorkerProdutosMarketPlacesVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("workerprodutosmarketplaces")} WHERE codprodutomarketplace = {$dados->codprodutomarketplace} ");
    }

    /**
     * Load record just to count
     */
    public function countData(WorkerProdutosMarketPlacesVO $dados = null)
    {

        $sql = " SELECT count(codprodutomarketplace) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Load all records
     */
    public function getAll(WorkerProdutosMarketPlacesVO $dados = null)
    {

        $sql = " SELECT codprodutomarketplace AS id, * " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    /**
     * Filter SQL
     */
    public function getFilter(WorkerProdutosMarketPlacesVO $dados = null)
    {
        $sql = " FROM  {$this->getSchema('workerprodutosmarketplaces')}  WHERE 1=1 ";

        if (!empty($dados->codprodutomarketplace)) {
            $sql .= " AND codprodutomarketplace = {$dados->codprodutomarketplace} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND codprodutomarketplace = {$dados->id} ";
        }

        if (!empty($dados->idanuncio)) {
            $sql .= " AND idanuncio = '{$dados->idanuncio}' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND sku = '{$dados->sku}' ";
        }

        if (!empty($dados->api)) {
            $sql .= " AND api ILIKE '%{$dados->api}%' ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->dataenvioInicial)) {
            $sql .= " AND dataenvio >= '{$dados->dataenvioInicial}' ";
        }

        if (!empty($dados->dataenvioFinal)) {
            $sql .= " AND dataenvio <= '{$dados->dataenvioFinal}' ";
        }

        if (!empty($dados->dataalteracaoInicial)) {
            $sql .= " AND dataalteracao >= '{$dados->dataalteracaoInicial}' ";
        }

        if (!empty($dados->dataalteracaoFinal)) {
            $sql .= " AND dataalteracao <= '{$dados->dataalteracaoFinal}' ";
        }

        return $sql;

    }

    /**
     * Insert new produtc just if it does not exists, else update it
     * @param Variable type of WorkerProdutosMarketPlacesVO
     *
     */
    public function insertNew(WorkerProdutosMarketPlacesVO $dados)
    {
        //$dados->mandatoryProp(array("codloja", "codproduto"));

        $this->forceFieldsEmpty();
        $this->inserirDadosAMF($dados);

        return $dados;

    }

    public function alterarDadosAMF(WorkerProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codloja", "codprodutomarketplace"));

        $this->setTable($this->getSchema("workerprodutosmarketplaces"));
        $this->setFieldAndValue("api", $dados->api, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("token", $dados->token, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("lg", $dados->lg, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("idanuncio", $dados->idanuncio, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codcategoriamarketplace", $dados->codcategoriamarketplace, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("idcategoriamarketplace", $dados->idcategoriamarketplace, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("preco", $dados->preco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("precopromocional", $dados->precopromocional, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataenvio", $dados->dataenvio, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaenvio", $dados->horaenvio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaalteracao", $dados->horaalteracao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("linkproduto", $dados->linkproduto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("idvideo", $dados->idvideo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codretornoapi", $dados->codretornoapi, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("workerprotocol", $dados->workerprotocol, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("sku", $dados->sku, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codprodutomarketplace", $dados->codprodutomarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    // alguns MP necessitam disponibilidade de arquivos no dominio
    public function synchronizeFiles(WorkerProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array('codloja', 'codgatewaymarketplace'));

        $gatewayMarketplaceVO = new GatewayMarketplaceVO();
        $gatewayMarketplaceVO->codloja = $dados->codloja;
        $gatewayMarketplaceVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

        // cache de XML
        if (!empty($gatewayMarketplace->get("contents"))) {
            return $gatewayMarketplace->get("contents");
        }

        $WorkerProdutosMarketPlacesVO = new WorkerProdutosMarketPlacesVO();
        $WorkerProdutosMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;
        $WorkerProdutosMarketPlacesVO->codloja = $dados->codloja;

        $produtosMarketPlaces = new ProdutosMarketPlaces();
        $produtosMarketPlaces->listarDadosAMF($WorkerProdutosMarketPlacesVO);

        $loja = $this->row("lojas", "codloja", $dados->codloja);

        $arr_prod = array();
        $msg = "";

        for ($i = 0; $i < $produtosMarketPlaces->getCount(); $i++) {

            $WorkerProdutosMarketPlacesVO = new WorkerProdutosMarketPlacesVO();

            # code...

            // Check marketplace data for autentication
            $gatewaymarketplace = $this->row("gatewaymarketplace", "codgatewaymarketplace", $produtosMarketPlaces->getItemNew("codgatewaymarketplace", $i));

            //Autenticação
            $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"));

            $autenticacaoAdapter = new Marketplaces\adapters\AutenticacaoAdapter();

            $produtoAdapter = new Marketplaces\adapters\ProdutoAdapter();

            /**
             * Configura produto
             */

            $modelProduto = $this->row("produtos", "codproduto", $produtosMarketPlaces->getItemNew("codproduto", $i));
            $modelMarca = $this->getRowByKey("marcas", "codmarca", $modelProduto->get("codmarca"), false);
            $modelCategoria = $this->getRowByKey("categoriasprodutos", "codcategoriaproduto", $modelProduto->get("codcategoriaproduto"), false);

            // Estrutura de grupo para categorias do merchant
            $modelGrupoProduto1 = $this->getRowByKey("grupoprodutos1", "codgrupo1", $modelProduto->get("codgrupo1"));
            $modelGrupoProduto2 = $this->getRowByKey("grupoprodutos2", "codgrupo2", $modelProduto->get("codgrupo2"), false);
            //$modelGrupoProduto3 = $this->getRowByKey("grupoprodutos3", "codgrupo3", $modelProduto->get("codgrupo3"), false);

            $description_categories = $modelGrupoProduto1->get("descricao") . " > " . $modelGrupoProduto2->get("descricao");

            /**
             * Fotos dos produtos
             */
            $obFotoCadastrosVO = new FotosCadastrosVO();
            $obFotoCadastrosVO->codproduto = $produtosMarketPlaces->getItemNew("codproduto", $i);

            $obFotosCadastros = new FotosCadastros();
            $obFotosCadastros->listToServices($obFotoCadastrosVO);

            if ($obFotosCadastros->countResults == 0) {
                throw new SequenceException("Produto sem imagem");
            }

            $imagens = new Marketplaces\collections\ImagemCollection();
            for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {
                $imagens->adicionar(new Marketplaces\models\Imagem(Helpers::getRoute("publicImage", array("lg" => Helpers::storeEncoded(), "id" => $obFotosCadastros->getItemNew("codfotocadastro", $ifot), "name" => $obFotosCadastros->getItemNew("fotogd", $ifot)), $loja->get('rotaimagens'))));
            }

            $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"), $gatewaymarketplace->get("refreshtoken"));

            switch ($gatewaymarketplace->get("api")) {

                case GatewayMarketplace::api_merchant:

                    $produto = new Marketplaces\models\Produto(
                        $produtosMarketPlaces->getItemNew("idanuncio", $i),
                        $modelProduto->getItem("sku"),
                        $produtosMarketPlaces->getItemNew("descricao", $i),
                        $produtosMarketPlaces->getItemNew("observacoes", $i),
                        $modelProduto->getItem("codigobarra"),
                        $modelProduto->getItem("altura"),
                        $modelProduto->getItem("largura"),
                        $modelProduto->getItem("comprimento"),
                        $produtosMarketPlaces->getItemNew("quantidade", $i),
                        $produtosMarketPlaces->getItemNew("preco", $i),
                        new Marketplaces\models\Categoria(null, $description_categories . " > " . $modelCategoria->getItem("descricao", true)),
                        $modelMarca->getItem("descricao", true),
                        new Marketplaces\collections\AtributoCollection(),
                        $imagens,
                        "",
                        $modelCategoria->getItem("descricao", true),
                        $modelProduto->getItem("peso"),
                        (!empty($produtosMarketPlaces->getItemNew("linkproduto", $i)) ? $produtosMarketPlaces->getItemNew("linkproduto", $i) : $modelProduto->getItem("link"))
                    );

                    $arr_prod[] = $produto;

                    break;

                default:
                    throw new SequenceException("Api não catalogada para atualização das categorias.");

                    break;
            }

        }

        $gatewayMarketplaceVO = new GatewayMarketplaceVO();
        $gatewayMarketplaceVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

        if (getCounter($arr_prod) > 0) {
            $gatewayMarketplaceVO->contents = $produtoAdapter->toMerchant($arr_prod, $loja->get('razao'), Helpers::buildUrl($loja->get('site')), $loja->get('description'));
        }
        //$gatewayMarketplaceVO->contents = null;

        if (empty($gatewayMarketplaceVO->contents)) {
            throw new SequenceException("Conteudo indisponívels.");
        }

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->setCache($gatewayMarketplaceVO);

        $this->synchronizeMerchant($WorkerProdutosMarketPlacesVO);

        return $gatewayMarketplaceVO->contents;

    }

    /**
     * synchronize products to markeplace
     * justone product by request
     */
    public function synchronizeMerchant(WorkerProdutosMarketPlacesVO $dados)
    {

        $WorkerProdutosMarketPlacesVO = new WorkerProdutosMarketPlacesVO();
        $WorkerProdutosMarketPlacesVO->dataenvio = $this->getCurrentDate();
        $WorkerProdutosMarketPlacesVO->horaenvio = $this->getCurrentTime();
        $WorkerProdutosMarketPlacesVO->mensagem = "Sincronizado";

        $WorkerProdutosMarketPlacesVO->codprodutomarketplace = $WorkerProdutosMarketPlacesVO->codprodutomarketplace;
        $WorkerProdutosMarketPlacesVO->codloja = $WorkerProdutosMarketPlacesVO->codloja;

        $editPMP = new ProdutosMarketPlaces();

        //$editPMP->alterarDadosAMF($WorkerProdutosMarketPlacesVO);

    }

    /**
     * synchronize products to markeplace
     * justone product by request
     */
    public function synchronize(WorkerProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array('codprodutomarketplace'));

        $workerProdutosMarketPlaces = new WorkerProdutosMarketPlaces();
        $workerProdutosMarketPlaces->getAll($dados);

        $workerProdutosMarketPlacesVO = new WorkerProdutosMarketPlacesVO();
        $workerProdutosMarketPlacesVO->codloja = $workerProdutosMarketPlaces->get("codloja");
        $workerProdutosMarketPlacesVO->codprodutomarketplace = $workerProdutosMarketPlaces->get("codprodutomarketplace");
        $workerProdutosMarketPlacesVO->codgatewaymarketplace = $workerProdutosMarketPlaces->get("codgatewaymarketplace");
        $workerProdutosMarketPlacesVO->idanuncio = $workerProdutosMarketPlaces->get("idanuncio");
        $workerProdutosMarketPlacesVO->quantidade = ($workerProdutosMarketPlaces->get("quantidade") > 0 ? $workerProdutosMarketPlaces->get("quantidade") : 0);

        try {
            $autenticacaoAdapter = new Marketplaces\adapters\AutenticacaoAdapter();
            $produtoAdapter = new Marketplaces\adapters\ProdutoAdapter();

            $autenticacao = new Marketplaces\models\Autenticacao($workerProdutosMarketPlaces->get("token"), "", "", "");

            switch ($workerProdutosMarketPlaces->get("api")) {

                case GatewayMarketplace::api_bling:

                    // Captura o id do anúncio direto no produto (campo SKU)
                    if (empty($workerProdutosMarketPlacesVO->idanuncio)) {
                        $workerProdutosMarketPlacesVO->idanuncio = $workerProdutosMarketPlaces->get("sku");
                    }

                    $adapter = new Marketplaces\adapters\ProdutoAdapter();

                    $body = $adapter->toBling(new Marketplaces\models\Produto(
                        $workerProdutosMarketPlacesVO->idanuncio,
                        $workerProdutosMarketPlaces->get("sku"),
                        $workerProdutosMarketPlaces->get("descricao"),
                        $workerProdutosMarketPlaces->get("observacoes"),
                        "",
                        "",
                        "",
                        "",
                        (isset($workerProdutosMarketPlacesVO->quantidade) ? $workerProdutosMarketPlacesVO->quantidade : 0)
                    ));

                    $product = new Marketplaces\libs\Bling\Product($workerProdutosMarketPlaces->get('token'));
                    $produto = $product->save($workerProdutosMarketPlacesVO->idanuncio, $body);

                    if (!isset($produto->retorno->produtos)) {
                        $workerProdutosMarketPlacesVO->codretornoapi = $estoque->retorno->codigo_erro;

                        throw new SequenceException("Ocorreu um erro ao atualizar o saldo em estoque do produto " . $workerProdutosMarketPlaces->get("descricao") .
                            ". Código do erro: " . $product->checkErrorsAPI($produto->retorno) . " | Gateway: " . $workerProdutosMarketPlaces->get('api'));
                    }

                    break;

                case GatewayMarketplace::api_tiny:

                    // Captura o id produto no tiny
                    if (empty($workerProdutosMarketPlacesVO->idanuncio)) {

                        $prod = new Marketplaces\libs\Tiny\Product($workerProdutosMarketPlaces->get('token'));
                        $prod_tiny = $prod->getOneByCod($workerProdutosMarketPlaces->get("sku"));

                        if ($prod_tiny->retorno->status != "OK") {
                            throw new SequenceException($prod->checkErrorsAPI($prod_tiny->retorno, "SKU: {$workerProdutosMarketPlaces->get('sku')}"));
                        }

                        $workerProdutosMarketPlacesVO->idanuncio = $prod_tiny->retorno->produtos[0]->produto->id;

                    }

                    $produto = new Marketplaces\models\Produto(
                        $workerProdutosMarketPlacesVO->idanuncio,
                        $workerProdutosMarketPlaces->get("sku"),
                        $workerProdutosMarketPlaces->get("descricao"),
                        $workerProdutosMarketPlaces->get("observacoes"),
                        "",
                        "",
                        "",
                        "",
                        $workerProdutosMarketPlacesVO->quantidade
                    );

                    $adapter = new Marketplaces\adapters\ProdutoAdapter();

                    $produto->setInformacao("Atualização de saldo por integração Sequence Web Dropshipping - SKU {$workerProdutosMarketPlaces->get("sku")} / ID {$workerProdutosMarketPlacesVO->idanuncio}");

                    $body = $adapter->toTiny($produto);

                    $stock = new Marketplaces\libs\Tiny\Stock($workerProdutosMarketPlaces->get('token'));
                    $estoque = $stock->update($body);

                    if ($estoque->retorno->status != "OK") {
                        $workerProdutosMarketPlacesVO->codretornoapi = $estoque->retorno->codigo_erro;

                        throw new SequenceException("Ocorreu um erro ao atualizar o saldo em estoque do produto " . $workerProdutosMarketPlaces->get("descricao") .
                            ". Código do erro: " . $stock->checkErrorsAPI($estoque->retorno) . " | Gateway: " . $workerProdutosMarketPlaces->get('api'));
                    }

                    break;

                // TODO: outras APIs
                default:
                    throw new SequenceException("Api não catalogada para atualização das categorias.");

                    break;
            }

            $workerProdutosMarketPlacesVO->mensagem = "Sincronizado";

        } catch (SequenceException $e) {
            $workerProdutosMarketPlacesVO->mensagem = "Falha: " . $e->getMessage();
        } catch (Exception $e) {
            $workerProdutosMarketPlacesVO->mensagem = "Falha: " . $e->getMessage();
        }

        $workerProdutosMarketPlacesVO->dataenvio = $this->getCurrentDate();
        $workerProdutosMarketPlacesVO->horaenvio = $this->getCurrentTime();

        $editPMP = new WorkerProdutosMarketPlaces();
        $editPMP->forceFieldsEmpty();
        $editPMP->alterarDadosAMF($workerProdutosMarketPlacesVO);

        return $workerProdutosMarketPlacesVO;

    }

    public function checkIfInativeProd($retorno)
    {

        //dd($retorno->status, $retorno->codigo_erro);

        if ($retorno->status == "Erro") {

            // Registro
            // 99    Sistema em manutenção
            // 35    Ocorreu um erro inesperado, tente novamente mais tarde
            // 6    API bloqueada momentaneamente - muitos acessos no último minuto
            // 8    Empresa Bloqueada
            // 5    API bloqueada ou sem acesso
            return !(in_array($retorno->codigo_erro, array(5, 8, 6, 35, 99)));
        }

    }

    public function getProductsToSynchronize(WorkerProdutosMarketPlacesVO $dados = null)
    {
        $this->sql = " SELECT * FROM {$this->getSchema("workerprodutosmarketplaces")} WHERE dataenvio IS NULL ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function limparItensEnviados(WorkerProdutosMarketPlacesVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("workerprodutosmarketplaces")} ");
    }

    public function sendToPrincipalInstance(WorkerProdutosMarketPlacesVO $dados)
    {
        // Obtem as instâncias dos workers
        $instanciasWorkersVO = new InstanciasWorkersVO();
        $instanciasWorkersVO->inativar = false;
        $instanciasWorkers = new InstanciasWorkers();
        $instanciasWorkers->listarDadosAMF($instanciasWorkersVO);

        // Obtem os registros de workerprodutosmarketplace
        $workersPMP = new WorkerProdutosMarketPlaces();
        $workersPMP->listarDadosAMF($dados);

        try {

            // Cria a instância do worker no SDK para envio
            // $worker = new \Sequencephpsdk\Actions\ProdutosMarketplaces($instanciasWorkers->get("urlbase"), $instanciasWorkers->get("token"), $instanciasWorkers->get("lg"), $instanciasWorkers->get("codloja"));
            $worker = new Marketplaces\libs\Worker\ProdutosMarketplaces($instanciasWorkers->get("urlbase"), $instanciasWorkers->get("token"), $instanciasWorkers->get("lg"), $instanciasWorkers->get("codloja"));

            // Envia o lote
            $response = $worker->send(["items" => $workersPMP->result]);

            // Exclui os itens enviados
            $workersPMP->limparItensEnviados($dados);

            return "Retorno do lote efetuado com sucesso para a instância principal";

        } catch (GuzzleHttp\Exception\ClientException $e) {
            return $e->getResponse()->getBody()->getContents();
        }

    }

}

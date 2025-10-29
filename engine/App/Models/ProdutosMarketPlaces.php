<?php

class ProdutosMarketPlaces extends ADAO
{

    const STATUS_ATIVO = 1;
    const STATUS_INATIVO = 2;

    public function listarDadosAMF(ProdutosMarketPlacesVO $dados = null)
    {

        $this->sql = " SELECT pmp.*, p.sku,
            (SELECT descricao FROM {$this->getSchema("gatewaymarketplace")} WHERE codgatewaymarketplace = pmp.codgatewaymarketplace AND inativar = false AND reciclar = false LIMIT 1 ) as api,
            (SELECT descricao FROM {$this->getSchema("categoriasmarketplaces")} WHERE id = pmp.idcategoriamarketplace AND inativar = false AND reciclar = false LIMIT 1) as categoria,
            (SELECT COUNT(codfotocadastro) FROM {$this->getSchema("fotoscadastros")} where pmp.codproduto = codproduto ) AS qtdfoto
            FROM {$this->getSchema("produtosmarketplaces")} pmp
            LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pmp.codproduto
            WHERE pmp.reciclar = false ";

        // --(select descricao from {$this->getSchema("paginas")} WHERE codpagina = pmp.codpagina AND inativar = false ) as pagina,
        // -- AND pmp.inativar = false
        // --AND pmp.codloja = pmp.codloja

        if (!empty($dados->codloja)) {
            $this->sql .= " AND pmp.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pmp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $this->sql .= " AND pmp.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND pmp.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->observacoes)) {
            $this->sql .= " AND pmp.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->mensagem)) {
            $this->sql .= " AND pmp.mensagem ILIKE '%{$dados->mensagem}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND pmp.inativar = true ";
            } else {
                $this->sql .= " AND pmp.inativar = false ";
            }
        }

        // if (!empty($dados->produtoimg)) {

        //     if ($dados->produtoimg == 1) {
        //         $this->sql .= " AND ( select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where pmp.codproduto = codproduto ) > 0";
        //     }

        //     if ($dados->produtoimg == 2) {
        //         $this->sql .= " AND ( select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where pmp.codproduto = codproduto ) = 0";
        //     }

        // }

        $this->sql .= " ORDER BY CAST(pmp.dataalteracao+pmp.horaalteracao AS timestamp) DESC ";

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
    public function listEditedProductsToMP(ProdutosMarketPlacesVO $dados = null)
    {

        $this->sql = " SELECT pmp.*
					FROM {$this->getSchema("produtosmarketplaces")} pmp
                    WHERE pmp.inativar = false
                    AND pmp.reciclar = false
                    AND ( (CAST(pmp.dataalteracao+pmp.horaalteracao AS timestamp) > CAST(pmp.dataenvio+pmp.horaenvio AS timestamp) )
                    OR (CAST(pmp.dataenvio+pmp.horaenvio AS timestamp) is null) )
                    -- AND pmp.status = 1
                    -- AND gmp.inativar = false
                    AND dataenvioworker IS NULL";

        if (!empty($dados->codgatewaymarketplace)) {
            $this->sql .= " AND pmp.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        //$this->sql .= " ORDER BY pmp.dataalteracao+pmp.horaalteracao ASC ";
        //$this->sql .= " ORDER BY pmp.quantidade ASC,  pmp.idanuncio ASC ";
        // Priorizar os produtos com quantidade menor.
        //$this->sql .= " ORDER BY pmp.quantidade ASC ";
        $this->sql .= " ORDER BY coalesce(pmp.quantidade,0) ASC ";
        //coalesce(pmp.quantidade,0)

        // Let's to send just individual product by request
        if ($dados->limite > 0) {
            $this->sql .= " LIMIT {$dados->limite} ";
        } else {
            $this->sql .= " LIMIT 10 ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    // Lista todos os produtos não sincronizados
    // por qualquer motivo
    public function listFalhaSincronizacao()
    {
        $sql = " SELECT count(pmp.codprodutomarketplace) total
				 FROM {$this->getSchema("produtosmarketplaces")} pmp
                 WHERE pmp.reciclar = false
                 AND pmp.inativar = false
                 AND (pmp.mensagem NOT ILIKE '%sincronizado%'
                 AND pmp.mensagem NOT ILIKE '%aguardando%' )";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    // Lista todos os produtos não sincronizados
    // por qualquer motivo
    public function listAguardandoSincronizacao()
    {

        $sql = " SELECT count(pmp.codprodutomarketplace) total
				 FROM {$this->getSchema("produtosmarketplaces")} pmp
                 WHERE pmp.reciclar = false
                 AND pmp.inativar = false
                 AND pmp.mensagem ILIKE '%aguardando%' ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    // Lista todos os produtos não sincronizados
    // por qualquer motivo
    public function listSincronizadosDia()
    {

        $sql = " SELECT count(pmp.codprodutomarketplace) total
				 FROM {$this->getSchema("produtosmarketplaces")} pmp
                 WHERE pmp.reciclar = false
                 AND pmp.inativar = false
                 AND pmp.mensagem ILIKE '%sincronizado%'
                 AND dataenvio = current_date ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function checkExistentProduct(ProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array('codproduto', 'codgatewaymarketplace'));

        $arr = $this->select(" SELECT codproduto FROM {$this->getSchema('produtosmarketplaces')}
                                WHERE codproduto = {$dados->codproduto}
                                AND codgatewaymarketplace = {$dados->codgatewaymarketplace}
                                AND codprodutomarketplace <> {$dados->codprodutomarketplace}");

        return (getCounter($arr) > 0);

    }

    public function checkExistentToReplicate(ProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array('codproduto', 'codgatewaymarketplace', 'codloja'));

        return $this->select(" SELECT * FROM {$this->getSchema('produtosmarketplaces')}
                                WHERE codproduto = {$dados->codproduto}
                                AND codgatewaymarketplace = {$dados->codgatewaymarketplace}
                                AND codloja = {$dados->codloja} ");

    }

    public function inserirDadosAMF(ProdutosMarketPlacesVO $dados = null)
    {
        //$dados->mandatoryProp(array("codloja"));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("produtosmarketplaces"));
        $obQuery->setFieldAndValue("codproduto", null);
        $obQuery->setFieldAndValue("codloja", null);
        //$obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);

        $obQuery->setReturningFields(array("codprodutomarketplace"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(ProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codloja", "codprodutomarketplace"));

        $this->setTable($this->getSchema("produtosmarketplaces"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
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
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("idanuncio", $dados->idanuncio, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataenvio", $dados->dataenvio, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaenvio", $dados->horaenvio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaalteracao", $dados->horaalteracao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("dataenvioworker", $dados->dataenvioworker, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaenvioworker", $dados->horaenvioworker, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("codinstanciaworker", $dados->codinstanciaworker, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codprodutomarketplace", $dados->codprodutomarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        // clean XML cache
        $gatewayMarketplaceVO = new GatewayMarketplaceVO();
        $gatewayMarketplaceVO->codgatewaymarketplace = $dados->codgatewaymarketplace;
        $gatewayMarketplaceVO->contents = null;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->setCache($gatewayMarketplaceVO);

    }

    public function deletarDadosAMF(ProdutosMarketPlacesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $ProdutosMarketPlacesVO = new ProdutosMarketPlacesVO();
                $ProdutosMarketPlacesVO->codprodutomarketplace = $dados->selects[$i];
                $this->excluir($ProdutosMarketPlacesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(ProdutosMarketPlacesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosmarketplaces")}
                                WHERE codprodutomarketplace = {$dados->codprodutomarketplace} ");

    }

    /**
     * Load record just to count
     */
    public function countData(ProdutosMarketPlacesVO $dados = null)
    {

        $sql = " SELECT getCounter(codprodutomarketplace) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Load all records
     */
    public function getAll(ProdutosMarketPlacesVO $dados = null)
    {

        $sql = " SELECT
                pmp.codprodutomarketplace AS id,
                (SELECT descricao FROM {$this->getSchema("gatewaymarketplace")} WHERE codgatewaymarketplace = pmp.codgatewaymarketplace AND reciclar = false LIMIT 1 ) AS api,
                (SELECT descricao FROM {$this->getSchema("categoriasmarketplaces")} WHERE id = pmp.idcategoriamarketplace AND reciclar = false LIMIT 1) AS categoria,
                (SELECT razao from {$this->getSchema("fornecedores")} WHERE codfornecedor = pmp.codfornecedor ) AS fornecedor,
                (SELECT COUNT(codfotocadastro) FROM {$this->getSchema("fotoscadastros")} WHERE pmp.codproduto = codproduto ) AS qtdfoto,
                (SELECT nome FROM {$this->getSchema("instanciasworkers")} WHERE codinstanciaworker = CAST(coalesce(pmp.codinstanciaworker, '0') AS integer) LIMIT 1 ) AS worker,
                pmp.*,
                p.referencia,
                p.sku,
                p.reffabricante" . $this->getFilter($dados);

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
    public function getFilter(ProdutosMarketPlacesVO $dados = null)
    {
        $sql = " FROM  {$this->getSchema('produtosmarketplaces')} pmp
                INNER JOIN {$this->getSchema("produtos")} p ON pmp.codproduto = p.codproduto
	            WHERE pmp.reciclar = false ";

        if (!empty($dados->codprodutomarketplace)) {
            $sql .= " AND pmp.codprodutomarketplace = {$dados->codprodutomarketplace} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND pmp.codprodutomarketplace = {$dados->id} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND pmp.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND pmp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->idanuncio)) {
            $sql .= " AND pmp.idanuncio = '{$dados->idanuncio}' ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND pmp.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->codcategoriamarketplace)) {
            $sql .= " AND pmp.codcategoriamarketplace = {$dados->codcategoriamarketplace} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND pmp.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND pmp.descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= " AND pmp.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->mensagem)) {
            $sql .= " AND pmp.mensagem ILIKE '%{$dados->mensagem}%' ";
        }

        if (!empty($dados->dataenvioInicial)) {
            $sql .= " AND pmp.dataenvio >= '{$dados->dataenvioInicial}' ";
        }

        if (!empty($dados->dataenvioFinal)) {
            $sql .= " AND pmp.dataenvio <= '{$dados->dataenvioFinal}' ";
        }

        if (!empty($dados->dataalteracaoInicial)) {
            $sql .= " AND pmp.dataalteracao >= '{$dados->dataalteracaoInicial}' ";
        }

        if (!empty($dados->dataalteracaoFinal)) {
            $sql .= " AND pmp.dataalteracao <= '{$dados->dataalteracaoFinal}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND pmp.inativar = true ";
            } else {
                $sql .= " AND pmp.inativar = false ";
            }
        }

        return $sql;

    }

    /**
     * Insert new produtc just if it does not exists, else update it
     * @param Variable type of ProdutosMarketPlacesVO
     *
     */
    public function insertNew(ProdutosMarketPlacesVO $dados)
    {
        $dados->mandatoryProp(array("codloja", "codproduto"));

        if (empty($dados->codprodutomarketplace)) {
            // obtem novo ID do produto.
            $dados->codprodutomarketplace = $this->inserirDadosAMF()->proximocodigo;

            if (empty($dados->quantidade)) {
                //$dados->quantidade = 1;
            }

        }

        // 19/11/2022 - Rodrigo
        //if (empty($dados->dataalteracao)) {
        $dados->dataalteracao = $this->getCurrentDate();
        //}

        // 19/11/2022 - Rodrigo
        //if (empty($dados->horaalteracao)) {
        $dados->horaalteracao = $this->getCurrentTime();
        //}

        $dados->mensagem = "Aguardando Sincronização";

        //echo $dados -> codproduto;
        //$this->forceFieldsEmpty();
        $this->alterarDadosAMF($dados);

        return $dados;

    }

    /**
     * Insert new produtc just if it does not exists, else update it
     * @param Variable type of ProdutosMarketPlacesVO
     *
     */
    public function insertNewToReplicator(ProdutosMarketPlacesVO $dados)
    {

        // Removido obrigatóriedade de categorias, pois Google Merchante não usa categorias.
        // "codcategoriamarketplace"
        $dados->mandatoryProp(array('codproduto', 'codgatewaymarketplace', 'codloja'));

        // $dados->dataalteracao = $this->getCurrentDate();
        // $dados->horaalteracao = $this->getCurrentTime();
        // $dados->mensagem = "Aguardando Sincronização";

        // checa se já exist produto para o mesmo marketplace
        $arr_check = $this->checkExistentToReplicate($dados);

        if (getCounter($arr_check) > 0) {
            $dados->codprodutomarketplace = $arr_check[0]->codprodutomarketplace;
        }

        $this->forceFieldsEmpty();
        $this->insertNew($dados);

        return $dados;

    }

    // // alguns MP necessitam disponibilidade de arquivos no dominio
    // public function synchronizeFiles(ProdutosMarketPlacesVO $dados)
    // {

    //     $dados->mandatoryProp(array('codloja', 'codgatewaymarketplace'));

    //     $gatewayMarketplaceVO = new GatewayMarketplaceVO();
    //     $gatewayMarketplaceVO->codloja = $dados->codloja;
    //     $gatewayMarketplaceVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

    //     $gatewayMarketplace = new GatewayMarketplace();
    //     $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

    //     // cache de XML
    //     if (!empty($gatewayMarketplace->get("contents"))) {
    //         return $gatewayMarketplace->get("contents");
    //     }

    //     $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
    //     $produtosMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;
    //     $produtosMarketPlacesVO->codloja = $dados->codloja;

    //     $produtosMarketPlaces = new ProdutosMarketPlaces();
    //     $produtosMarketPlaces->listarDadosAMF($produtosMarketPlacesVO);

    //     $loja = $this->row("lojas", "codloja", $dados->codloja);

    //     $arr_prod = array();
    //     $msg = "";

    //     for ($i = 0; $i < $produtosMarketPlaces->getCount(); $i++) {

    //         $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();

    //         # code...

    //         // Check marketplace data for autentication
    //         $gatewaymarketplace = $this->row("gatewaymarketplace", "codgatewaymarketplace", $produtosMarketPlaces->getItemNew("codgatewaymarketplace", $i));

    //         //Autenticação
    //         $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"));

    //         $autenticacaoAdapter = new Marketplaces\adapters\AutenticacaoAdapter();

    //         $produtoAdapter = new Marketplaces\adapters\ProdutoAdapter();

    //         /**
    //          * Configura produto
    //          */

    //         $modelProduto = $this->row("produtos", "codproduto", $produtosMarketPlaces->getItemNew("codproduto", $i));
    //         $modelMarca = $this->getRowByKey("marcas", "codmarca", $modelProduto->get("codmarca"), false);
    //         $modelCategoria = $this->getRowByKey("categoriasprodutos", "codcategoriaproduto", $modelProduto->get("codcategoriaproduto"), false);

    //         // Estrutura de grupo para categorias do merchant
    //         $modelGrupoProduto1 = $this->getRowByKey("grupoprodutos1", "codgrupo1", $modelProduto->get("codgrupo1"));
    //         $modelGrupoProduto2 = $this->getRowByKey("grupoprodutos2", "codgrupo2", $modelProduto->get("codgrupo2"), false);
    //         //$modelGrupoProduto3 = $this->getRowByKey("grupoprodutos3", "codgrupo3", $modelProduto->get("codgrupo3"), false);

    //         $description_categories = $modelGrupoProduto1->get("descricao") . " > " . $modelGrupoProduto2->get("descricao");

    //         /**
    //          * Fotos dos produtos
    //          */
    //         $obFotoCadastrosVO = new FotosCadastrosVO();
    //         $obFotoCadastrosVO->codproduto = $produtosMarketPlaces->getItemNew("codproduto", $i);

    //         $obFotosCadastros = new FotosCadastros();
    //         $obFotosCadastros->listToServices($obFotoCadastrosVO);

    //         if ($obFotosCadastros->countResults == 0) {
    //             throw new SequenceException("Produto sem imagem");
    //         }

    //         $imagens = new Marketplaces\collections\ImagemCollection();
    //         for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {
    //             $imagens->adicionar(new Marketplaces\models\Imagem(Helpers::getRoute("publicImage", array("lg" => Helpers::storeEncoded(), "id" => $obFotosCadastros->getItemNew("codfotocadastro", $ifot), "name" => $obFotosCadastros->getItemNew("fotogd", $ifot)), $loja->get('rotaimagens'))));
    //         }

    //         $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"), $gatewaymarketplace->get("refreshtoken"));

    //         switch ($gatewaymarketplace->get("api")) {

    //             case GatewayMarketplace::api_merchant:

    //                 $produto = new Marketplaces\models\Produto(
    //                     $produtosMarketPlaces->getItemNew("idanuncio", $i),
    //                     $modelProduto->getItem("sku"),
    //                     $produtosMarketPlaces->getItemNew("descricao", $i),
    //                     $produtosMarketPlaces->getItemNew("observacoes", $i),
    //                     $modelProduto->getItem("codigobarra"),
    //                     $modelProduto->getItem("altura"),
    //                     $modelProduto->getItem("largura"),
    //                     $modelProduto->getItem("comprimento"),
    //                     $produtosMarketPlaces->getItemNew("quantidade", $i),
    //                     $produtosMarketPlaces->getItemNew("preco", $i),
    //                     new Marketplaces\models\Categoria(null, $description_categories . " > " . $modelCategoria->getItem("descricao", true)),
    //                     $modelMarca->getItem("descricao", true),
    //                     new Marketplaces\collections\AtributoCollection(),
    //                     $imagens,
    //                     "",
    //                     $modelCategoria->getItem("descricao", true),
    //                     $modelProduto->getItem("peso"),
    //                     (!empty($produtosMarketPlaces->getItemNew("linkproduto", $i)) ? $produtosMarketPlaces->getItemNew("linkproduto", $i) : $modelProduto->getItem("link"))
    //                 );

    //                 $arr_prod[] = $produto;

    //                 break;

    //             default:
    //                 throw new SequenceException("Api não catalogada para atualização das categorias.");

    //                 break;
    //         }

    //     }

    //     $gatewayMarketplaceVO = new GatewayMarketplaceVO();
    //     $gatewayMarketplaceVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

    //     if (getCounter($arr_prod) > 0) {
    //         $gatewayMarketplaceVO->contents = $produtoAdapter->toMerchant($arr_prod, $loja->get('razao'), Helpers::buildUrl($loja->get('site')), $loja->get('description'));
    //     }

    //     if (empty($gatewayMarketplaceVO->contents)) {
    //         throw new SequenceException("Conteudo indisponívels.");
    //     }

    //     $gatewayMarketplace = new GatewayMarketplace();
    //     $gatewayMarketplace->setCache($gatewayMarketplaceVO);

    //     $this->synchronizeMerchant($produtosMarketPlacesVO);

    //     return $gatewayMarketplaceVO->contents;

    // }

    // alguns MP necessitam disponibilidade de arquivos no dominio
    public function synchronizeFiles(ProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array('codloja', 'codgatewaymarketplace'));

        $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
        $produtosMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;
        $produtosMarketPlacesVO->codloja = $dados->codloja;
        $produtosMarketPlacesVO->limite = 99999;

        // Lista todos os produtos pendentes de atualização.
        $produtosMarketPlaces = new ProdutosMarketPlaces();
        $produtosMarketPlaces->listarDadosAMF($produtosMarketPlacesVO);

        if (getCounter($produtosMarketPlaces->result) == 0) {

            // Não havendo produto, retonará o arquivo de cache gateway
            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codloja = $dados->codloja;
            $gatewayMarketplaceVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

            $gatewayMarketplace = new GatewayMarketplace();
            $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

            // Não havendo cache no gatways, retorna exception
            if (!empty($gatewayMarketplace->get("contents"))) {
                return $gatewayMarketplace->get("contents");
            }

            throw new SequenceException("Não há produtos a serem atualizados.");

        }

        $loja = $this->row("lojas", "codloja", $dados->codloja);

        $arr_prod = array();
        $msg = "";

        for ($i = 0; $i < $produtosMarketPlaces->getCount(); $i++) {

            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();

            # code...

            // Check marketplace data for autentication
            $gatewaymarketplace = $this->row("gatewaymarketplace", "codgatewaymarketplace", $produtosMarketPlaces->getItemNew("codgatewaymarketplace", $i));

            /**
             * Configura produto
             */

            $modelProduto = $this->row("produtos", "codproduto", $produtosMarketPlaces->getItemNew("codproduto", $i));
            $modelMarca = $this->getRowByKey("marcas", "codmarca", $modelProduto->get("codmarca"), false);

            // Estrutura de grupo para categorias do merchant
            $modelGrupoProduto1 = $this->getRowByKey("grupoprodutos1", "codgrupo1", $modelProduto->get("codgrupo1"));
            $modelGrupoProduto2 = $this->getRowByKey("grupoprodutos2", "codgrupo2", $modelProduto->get("codgrupo2"), false);
            //$modelGrupoProduto3 = $this->getRowByKey("grupoprodutos3", "codgrupo3", $modelProduto->get("codgrupo3"), false);

            $modelCategoria = $this->getRowByKey("categoriasprodutos", "codcategoriaproduto", $modelProduto->get("codcategoriaproduto"), false);

            $description_categories = "";

            if (!empty($modelGrupoProduto1->get("codgrupo1"))) {
                $description_categories = $modelGrupoProduto1->get("descricao") . " > " . $modelGrupoProduto2->get("descricao");
            }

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
                        //new Marketplaces\models\Categoria(null, $description_categories . " > " . $modelCategoria->getItem("descricao", true)),
                        new Marketplaces\models\Categoria(null, $description_categories),
                        $modelMarca->getItem("descricao", true),
                        new Marketplaces\collections\AtributoCollection(),
                        $imagens,
                        "",
                        (!empty($modelCategoria->get("descricao")) ? $modelCategoria->getItem("descricao") : ""),
                        $modelProduto->getItem("peso"),
                        (!empty($produtosMarketPlaces->getItemNew("linkproduto", $i)) ? $produtosMarketPlaces->getItemNew("linkproduto", $i) : $modelProduto->getItem("link"))
                    );

                    $produto->setCodFabricante($modelProduto->getItem("reffabricante"));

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
            $produtoAdapter = new Marketplaces\adapters\ProdutoAdapter();
            $gatewayMarketplaceVO->contents = $produtoAdapter->toMerchant($arr_prod, $loja->get('razao'), Helpers::buildUrl($loja->get('site')), $loja->get('description'));
        }

        if (empty($gatewayMarketplaceVO->contents)) {
            throw new SequenceException("Conteudo indisponívels.");
        }

        // Guardará o arquivos de cache para consulta posterior
        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->setCache($gatewayMarketplaceVO);

        // Atualiza os produtos do MP sobre os arquivos atualizados;
        $gatewayMarketplace->synchProdGatewayFromFeed($gatewayMarketplaceVO);

        return $gatewayMarketplaceVO->contents;

    }

    /**
     * synchronize products to markeplace
     * justone product by request
     */
    public function synchronize(ProdutosMarketPlacesVO $dados)
    {
        $dados->mandatoryProp(array('codprodutomarketplace'));

        $produtosMarketPlaces = new ProdutosMarketPlaces();
        $produtosMarketPlaces->getAll($dados);

        $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
        $produtosMarketPlacesVO->codloja = $produtosMarketPlaces->get("codloja");
        $produtosMarketPlacesVO->codprodutomarketplace = $produtosMarketPlaces->get("codprodutomarketplace");
        $produtosMarketPlacesVO->codgatewaymarketplace = $produtosMarketPlaces->get("codgatewaymarketplace");
        $produtosMarketPlacesVO->idanuncio = $produtosMarketPlaces->get("idanuncio");
        $produtosMarketPlacesVO->quantidade = ($produtosMarketPlaces->get("quantidade") > 0 ? $produtosMarketPlaces->get("quantidade") : 0);

        $modelProduto = $this->row("produtos", "codproduto", $produtosMarketPlaces->get("codproduto"));

        // Produtos inativos na base, serão inativados na fila, e receberão saldo zero
        if ($this->getBoolean($modelProduto->get('inativar'))) {
            $produtosMarketPlacesVO->quantidade = 0;
        }

        try {

            $modelMarca = $this->row("marcas", "codmarca", $modelProduto->get("codmarca"), false);
            $modelCategoria = $this->row("categoriasprodutos", "codcategoriaproduto", $modelProduto->get("codcategoriaproduto"), false);

            // Check marketplace data for autentication
            $gatewaymarketplace = $this->row("gatewaymarketplace", "codgatewaymarketplace", $produtosMarketPlaces->get("codgatewaymarketplace"));

            if ($this->getBoolean($gatewaymarketplace->get("inativar"))) {
                $produtosMarketPlacesVO->inativar = true;
                throw new SequenceException("Gateways Inativo no cadastro de lojas Sequence Web");
            }

            //Autenticação
            $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"));

            $autenticacaoAdapter = new Marketplaces\adapters\AutenticacaoAdapter();
            $produtoAdapter = new Marketplaces\adapters\ProdutoAdapter();

            $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"), $gatewaymarketplace->get("token"));

            switch ($gatewaymarketplace->get("api")) {

                case GatewayMarketplace::api_sequenceapi:

                    // Obtem o fornecedor
                    $fornecedoresVO = new FornecedoresVO();
                    $fornecedoresVO->codfornecedor = $modelProduto->get("codfornecedor");
                    $fornecedores = new Fornecedores();
                    $fornecedores->listarDadosAMF($fornecedoresVO);

                    $adapter = new Marketplaces\adapters\ProdutoAdapter();

                    $objProd = new Marketplaces\models\Produto(
                        $modelProduto->get("referencia"),
                        $modelProduto->get("sku"),
                        $produtosMarketPlaces->get("descricao"),
                        $produtosMarketPlaces->get("observacoes"),
                        $modelProduto->get("codigobarra"),
                        $modelProduto->get("altura"),
                        $modelProduto->get("largura"),
                        $modelProduto->get("comprimento"),
                        $produtosMarketPlacesVO->quantidade,
                        $produtosMarketPlaces->get("preco")
                    );

                    $objProd->setPeso($modelMarca->get("peso"));
                    $objProd->setFornecedor($fornecedores->get("identificador"));
                    $objProd->setMarca($modelMarca->get("descricao"));
                    $objProd->setCategoriaProduto($modelCategoria->get("descricao"));
                    $objProd->setStatus($produtosMarketPlaces->get("status") == 1);

                    /**
                     * Construção dos grupos
                     */
                    $modelGrupo1 = $this->row("grupoprodutos1", "codgrupo1", $modelProduto->get("codgrupo1"), false);
                    $grupo = "";
                    if (!empty($modelGrupo1->get("descricao"))) {
                        $grupo .= $modelGrupo1->get("descricao");
                    }

                    $modelGrupo2 = $this->row("grupoprodutos2", "codgrupo2", $modelProduto->get("codgrupo2"), false);
                    $grupo .= " > ";
                    if (!empty($modelGrupo2->get("descricao"))) {
                        $grupo .= $modelGrupo2->get("descricao");
                    }

                    $modelGrupo3 = $this->row("grupoprodutos3", "codgrupo3", $modelProduto->get("codgrupo3"), false);
                    $grupo .= " > ";
                    if (!empty($modelGrupo3->get("descricao"))) {
                        $grupo .= $modelGrupo3->get("descricao");
                    }

                    $modelGrupo4 = $this->row("grupoprodutos4", "codgrupo4", $modelProduto->get("codgrupo4"), false);
                    $grupo .= " > ";
                    if (!empty($modelGrupo4->get("descricao"))) {
                        $grupo .= $modelGrupo4->get("descricao");
                    }

                    $objProd->setGrupos($grupo);

                    $body = $adapter->toSequenceApi($objProd, $gatewaymarketplace->get('token'));

                    $product = new Marketplaces\libs\Worker\Produtos($gatewaymarketplace->get('urlbase'), $gatewaymarketplace->get('secret'), $gatewaymarketplace->get('identifier'), $gatewaymarketplace->get('token'));

                    if (empty($produtosMarketPlacesVO->idanuncio)) {
                        $produtosMarketPlacesVO->idanuncio = $modelProduto->get("sku");
                        // $produto = $product->create($body);
                        $produto = $product->createBySku($produtosMarketPlacesVO->idanuncio, $body);
                    } else {
                        // $produto = $product->update($produtosMarketPlacesVO->idanuncio, $body);
                        $produto = $product->updateBySku($produtosMarketPlacesVO->idanuncio, $body);
                    }

                    if ($produto->success) {
                        $estoqueAdapter = new Marketplaces\adapters\EstoqueAdapter();

                        $stock = new Marketplaces\libs\Worker\Estoques($gatewaymarketplace->get('urlbase'), $gatewaymarketplace->get('secret'), $gatewaymarketplace->get('identifier'), $gatewaymarketplace->get('token'));

                        // $estoque = $stock->synchronize($produtosMarketPlacesVO->idanuncio, $estoqueAdapter->toSequenceApi($objProd));
                        $estoque = $stock->synchronizeBySku($modelProduto->get("sku"), $estoqueAdapter->toSequenceApi($objProd));

                        if (!$estoque->success) {
                            throw new SequenceException("Ocorreu um erro sincronizar o estoque do produto " . $produtosMarketPlaces->get("descricao") .
                                "  com o marketplace. Erro: " . $produto->msg . " | Gateway: " . $gatewaymarketplace->get('descricao'));
                        }

                    } else {
                        throw new SequenceException("Ocorreu um erro sincronizar o produto " . $produtosMarketPlaces->get("descricao") .
                            "  com o marketplace. Erro: " . $produto->msg . " | Gateway: " . $gatewaymarketplace->get('descricao'));
                    }

                    break;

                case GatewayMarketplace::api_bling:

                    // Captura o id do anúncio direto no produto (campo SKU)
                    if (empty($produtosMarketPlacesVO->idanuncio)) {
                        $produtosMarketPlacesVO->idanuncio = $modelProduto->get("sku");
                    }

                    $adapter = new Marketplaces\adapters\ProdutoAdapter();

                    $body = $adapter->toBling(new Marketplaces\models\Produto(
                        $produtosMarketPlacesVO->idanuncio,
                        $modelProduto->get("sku"),
                        $produtosMarketPlaces->get("descricao"),
                        $produtosMarketPlaces->get("observacoes"),
                        $modelProduto->get("codigobarra"),
                        $modelProduto->get("altura"),
                        $modelProduto->get("largura"),
                        $modelProduto->get("comprimento"),
                        $produtosMarketPlacesVO->quantidade
                    ));

                    $product = new Marketplaces\libs\Bling\Product($gatewaymarketplace->get('token'));
                    $produto = $product->save($produtosMarketPlacesVO->idanuncio, $body);

                    if (!isset($produto->retorno->produtos)) {

                        $produtosMarketPlacesVO->inativar = $product->checkIfInativeProd($produto->retorno);

                        //dd($produtosMarketPlacesVO->inativar);

                        throw new SequenceException("Ocorreu um erro ao atualizar o saldo em estoque do produto " . $produtosMarketPlaces->get("descricao") .
                            ". Código do erro: " . $product->checkErrorsAPI($produto->retorno) . " | Gateway: " . $gatewaymarketplace->get('descricao'));
                    }

                    break;

                case GatewayMarketplace::api_blingv3:

                    // Captura o id do anúncio direto no produto (campo SKU)
                    if (empty($produtosMarketPlacesVO->idanuncio)) {
                        $produtosMarketPlacesVO->idanuncio = $modelProduto->get("sku");
                    }

                    $adapter = new Marketplaces\adapters\ProdutoAdapter();

                    $body = $adapter->toBlingV3(new Marketplaces\models\Produto(
                        $produtosMarketPlacesVO->idanuncio,
                        $modelProduto->get("sku"),
                        $produtosMarketPlaces->get("descricao"),
                        $produtosMarketPlaces->get("observacoes"),
                        $modelProduto->get("codigobarra"),
                        $modelProduto->get("altura"),
                        $modelProduto->get("largura"),
                        $modelProduto->get("comprimento"),
                        $produtosMarketPlacesVO->quantidade
                    ));

                    $auth = new Marketplaces\libs\Blingv3\Auth();
                    $tokenResponse = $auth->refreshToken($gatewaymarketplace->get('identifier'), $gatewaymarketplace->get('secret'), $gatewaymarketplace->get('token'), $gatewaymarketplace->get('refreshtoken'));
                    //$tokenResponse = $auth->refreshToken("53c112a8aa4950ee925239e4e55a119e8468bc80", "3361df829a4a1214f52a8d69ce668b8fcf8e7d54ade5dcc7122ce17ce757", "fbc676468fc5e58f7c7d8977d3c8618bf32e5d4c", "6b2b6a6ce9b92f7942fadc05a28e9bc8487dd802");

                    // Atualiza o Token
                    $gatewayMktVO = new GatewayMarketplaceVO();
                    // TODO: recuperar ID do gateway mktplace
                    $gatewayMktVO->token = $tokenResponse->access_token;
                    $gatewayMktVO->refreshtoken = $tokenResponse->refresh_token;
                    $editGateway = new GatewayMarketplace();
                    $editGateway->forceFieldsEmpty();
                    $editGateway->alterarDadosAMF($gatewayMktVO);
                
                    $product = new Marketplaces\libs\Blingv3\Product($gatewaymarketplace->get('token'));
                    $produto = $product->save($body);

                    if (!isset($produto->data)) {

                        throw new SequenceException("Ocorreu um erro ao atualizar o saldo em estoque do produto " . $produtosMarketPlaces->get("descricao") .
                            ". Código do erro: " . $product->checkErrorsAPI($produto->retorno) . " | Gateway: " . $gatewaymarketplace->get('descricao'));
                    }

                    break;

                case GatewayMarketplace::api_tiny:

                    // Captura o id produto no tiny
                    if (empty($produtosMarketPlacesVO->idanuncio)) {

                        $prod = new Marketplaces\libs\Tiny\Product($gatewaymarketplace->get('token'));
                        $prod_tiny = $prod->getOneByCod($modelProduto->get("sku"));

                        if ($prod_tiny->retorno->status != "OK") {

                            $produtosMarketPlacesVO->inativar = $this->checkIfInativeProd($prod_tiny->retorno);

                            throw new SequenceException($prod->checkErrorsAPI($prod_tiny->retorno, "SKU: {$modelProduto->get('sku')}"));
                        }

                        $produtosMarketPlacesVO->idanuncio = $prod_tiny->retorno->produtos[0]->produto->id;

                    }

                    $produto = new Marketplaces\models\Produto(
                        $produtosMarketPlacesVO->idanuncio,
                        $modelProduto->get("sku"),
                        $produtosMarketPlaces->get("descricao"),
                        $produtosMarketPlaces->get("observacoes"),
                        $modelProduto->get("codigobarra"),
                        $modelProduto->get("altura"),
                        $modelProduto->get("largura"),
                        $modelProduto->get("comprimento"),
                        $produtosMarketPlacesVO->quantidade
                    );

                    $adapter = new Marketplaces\adapters\ProdutoAdapter();

                    $produto->setInformacao("Atualização de saldo por integração Sequence Web Dropshipping - SKU {$modelProduto->get("sku")} / ID {$produtosMarketPlacesVO->idanuncio}");

                    $body = $adapter->toTiny($produto);

                    $stock = new Marketplaces\libs\Tiny\Stock($gatewaymarketplace->get('token'));
                    $estoque = $stock->update($body);

                    if ($estoque->retorno->status != "OK") {
                        throw new SequenceException("Ocorreu um erro ao atualizar o saldo em estoque do produto " . $produtosMarketPlaces->get("descricao") .
                            ". Código do erro: " . $stock->checkErrorsAPI($estoque->retorno) . " | Gateway: " . $gatewaymarketplace->get('descricao'));
                    }

                    break;

                case GatewayMarketplace::api_viavarejo:

                    /**
                     * Fotos dos produtos
                     */

                    $obFotoCadastrosVO = new FotosCadastrosVO();
                    $obFotoCadastrosVO->codproduto = $produtosMarketPlaces->get("codproduto");

                    $obFotosCadastros = new FotosCadastros();
                    $obFotosCadastros->listToServices($obFotoCadastrosVO);

                    if ($obFotosCadastros->countResults == 0) {
                        throw new SequenceException("Produto sem imagem");
                    }

                    $imagens = new Marketplaces\collections\ImagemCollection();
                    for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {
                        $imagens->adicionar(new Marketplaces\models\Imagem(Helpers::getRoute("publicImage", array("lg" => Helpers::storeEncoded(), "id" => $obFotosCadastros->getItemNew("codfotocadastro", $ifot)))));
                    }

                    $produto = new Marketplaces\models\Produto(
                        $produtosMarketPlaces->get("idanuncio"),
                        $modelProduto->get("sku"),
                        $produtosMarketPlaces->get("descricao"),
                        $produtosMarketPlaces->get("observacoes"),
                        $modelProduto->get("codigobarra"),
                        $modelProduto->get("altura"),
                        $modelProduto->get("largura"),
                        $modelProduto->get("comprimento"),
                        $produtosMarketPlaces->get("quantidade"),
                        $produtosMarketPlaces->get("preco"),
                        new Marketplaces\models\Categoria($produtosMarketPlaces->get("idcategoriamarketplace")),
                        $modelMarca->get("descricao", false),
                        new Marketplaces\collections\AtributoCollection(),
                        $imagens,
                        "",
                        $modelCategoria->get("descricao", false),
                        $modelProduto->get("peso", false));

                    //Inserir Produto
                    CNovaApiLojistaV2\client\Configuration::$apiKey['client_id'] = $autenticacao->getId();
                    CNovaApiLojistaV2\client\Configuration::$apiKey['access_token'] = $autenticacao->getToken();
                    $apiClient = new CNovaApiLojistaV2\client\ApiClient('https://sandbox.cnova.com/api/v2');
                    $productAPI = new \CNovaApiLojistaV2\LoadsApi($apiClient);
                    // dd(($produtoAdapter->toViaVarejo($produto)));

                    $retorno = "";

                    try {
                        $productAPI->postProducts($produtoAdapter->toViaVarejo($produto));

                    } catch (CNovaApiLojistaV2\client\ApiException $e) {
                        $errors = $apiClient->deserialize(json_decode($e->getResponseBody()), 'Errors');

                        if ($errors != null) {
                            foreach ($errors->errors as $error) {
                                $retorno .= ($error->code . ' - ' . $error->message . "\n");
                            }
                        } else {
                            $retorno .= ($e->getMessage());
                        }
                    }

                    if (!empty($retorno)) {
                        throw new SequenceException($retorno);
                    }

                    break;

                case GatewayMarketplace::api_b2w:

                    /**
                     * Fotos dos produtos
                     */

                    $obFotoCadastrosVO = new FotosCadastrosVO();
                    $obFotoCadastrosVO->codproduto = $produtosMarketPlaces->get("codproduto");

                    $obFotosCadastros = new FotosCadastros();
                    $obFotosCadastros->listToServices($obFotoCadastrosVO);

                    if ($obFotosCadastros->countResults == 0) {
                        throw new SequenceException("Produto sem imagem");
                    }

                    $imagens = new Marketplaces\collections\ImagemCollection();
                    for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {
                        $imagens->adicionar(new Marketplaces\models\Imagem(Helpers::getRoute("publicImage", array("lg" => Helpers::storeEncoded(), "id" => $obFotosCadastros->getItemNew("codfotocadastro", $ifot)))));
                    }

                    $produto = new Marketplaces\models\Produto(
                        $produtosMarketPlaces->get("idanuncio"),
                        $modelProduto->get("sku"),
                        $produtosMarketPlaces->get("descricao"),
                        $produtosMarketPlaces->get("observacoes"),
                        $modelProduto->get("codigobarra"),
                        $modelProduto->get("altura"),
                        $modelProduto->get("largura"),
                        $modelProduto->get("comprimento"),
                        $produtosMarketPlaces->get("quantidade"),
                        $produtosMarketPlaces->get("preco"),
                        new Marketplaces\models\Categoria($produtosMarketPlaces->get("idcategoriamarketplace")),
                        $modelMarca->get("descricao", false),
                        new Marketplaces\collections\AtributoCollection(),
                        $imagens,
                        "",
                        $modelCategoria->get("descricao", false),
                        $modelProduto->get("peso", false));

                    //Inserir Produto
                    $b2wProduto = new Marketplaces\libs\b2w\Product($autenticacaoAdapter->toB2W($autenticacao));
                    $retorno = $b2wProduto->create($produtoAdapter->toB2W($produto));

                    if (!empty($retorno)) {
                        throw new SequenceException($retorno);
                    }

                    $produtosMarketPlacesVO->idanuncio = $modelProduto->get("sku");

                    break;

                case GatewayMarketplace::api_mercadolivre:

                    /**
                     * Fotos dos produtos
                     */

                    $obFotoCadastrosVO = new FotosCadastrosVO();
                    $obFotoCadastrosVO->codproduto = $produtosMarketPlaces->get("codproduto");

                    $obFotosCadastros = new FotosCadastros();
                    $obFotosCadastros->listToServices($obFotoCadastrosVO);

                    if ($obFotosCadastros->countResults == 0) {
                        throw new SequenceException("Produto sem imagem");
                    }

                    $imagens = new Marketplaces\collections\ImagemCollection();
                    for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {
                        $imagens->adicionar(new Marketplaces\models\Imagem(Helpers::getRoute("publicImage", array("lg" => Helpers::storeEncoded(), "id" => $obFotosCadastros->getItemNew("codfotocadastro", $ifot)))));
                    }

                    $retornoAdapter = new Marketplaces\adapters\RetornoAdapter();

                    $meli = new Marketplaces\libs\Mercadolivre\meli\Meli($autenticacao->getId(), $autenticacao->getSecret(), $autenticacao->getToken());

                    if (empty($produtosMarketPlaces->get("idanuncio"))) {
                        $produto = new Marketplaces\models\Produto(
                            $produtosMarketPlaces->get("idanuncio"),
                            $modelProduto->get("sku"),
                            $produtosMarketPlaces->get("descricao"),
                            $produtosMarketPlaces->get("observacoes"),
                            $modelProduto->get("codigobarra"),
                            $modelProduto->get("altura"),
                            $modelProduto->get("largura"),
                            $modelProduto->get("comprimento"),
                            $produtosMarketPlaces->get("quantidade"),
                            $produtosMarketPlaces->get("preco"),
                            new Marketplaces\models\Categoria($produtosMarketPlaces->get("idcategoriamarketplace")),
                            $modelMarca->get("descricao", false),
                            new Marketplaces\collections\AtributoCollection(),
                            $imagens,
                            "",
                            $modelCategoria->get("descricao", false),
                            $modelProduto->get("peso", false));

                        $returns = $meli->post('/items', $produtoAdapter->toMercadoLivre($produto), array("access_token" => $autenticacao->getToken()));

                        $retorno = $retornoAdapter->fromMercadoLivre($returns);

                        if ($retorno->getSuccess() == false) {
                            throw new SequenceException($retorno->getMsgsTxt());
                        }

                        $produtosMarketPlacesVO->idanuncio = $returns['body']->id;
                        $produtosMarketPlacesVO->linkproduto = $returns['body']->permalink;

                    } else {

                        $produto = new Marketplaces\models\Produto(
                            $produtosMarketPlaces->get("idanuncio"),
                            $modelProduto->get("sku"),
                            $produtosMarketPlaces->get("descricao"),
                            $produtosMarketPlaces->get("observacoes"),
                            $modelProduto->get("codigobarra"),
                            $modelProduto->get("altura"),
                            $modelProduto->get("largura"),
                            $modelProduto->get("comprimento"),
                            $produtosMarketPlaces->get("quantidade"),
                            $produtosMarketPlaces->get("preco"),
                            new Marketplaces\models\Categoria($produtosMarketPlaces->get("idcategoriamarketplace")),
                            $modelMarca->get("descricao", false),
                            new Marketplaces\collections\AtributoCollection(),
                            $imagens,
                            "",
                            $modelCategoria->get("descricao", false),
                            $modelProduto->get("peso", false));

                        $returns = $meli->put('/items/' . $produtosMarketPlaces->get("idanuncio"), $produtoAdapter->toMercadoLivre($produto), array("access_token" => $autenticacao->getToken()));

                        $retorno = $retornoAdapter->fromMercadoLivre($returns);

                        if ($retorno->getSuccess() == false) {
                            throw new SequenceException($retorno->getMsgsTxt());
                        }

                    }

                    break;

                default:
                    throw new SequenceException("Api não catalogada para atualização das categorias.");

                    break;
            }

            $produtosMarketPlacesVO->mensagem = "Sincronizado";

        } catch (GuzzleHttp\Exception\ServerException $e) {

            //dd($e->getResponse()->getBody()->getContents());

            $response = json_decode($e->getResponse()->getBody()->getContents());
            $produtosMarketPlacesVO->mensagem = "Falha Server. A API retornou o seguinte erro Server: " . $response->msg;
        } catch (GuzzleHttp\Exception\ClientException $e) {
            $response = json_decode($e->getResponse()->getBody()->getContents());
            $produtosMarketPlacesVO->mensagem = "Falha Client. A API retornou o seguinte erro Client: " . $response->msg;
        } catch (SequenceException $e) {
            $produtosMarketPlacesVO->mensagem = "Falha: " . $e->getMessage();
        } catch (Exception $e) {
            $produtosMarketPlacesVO->mensagem = "Falha: " . $e->getMessage();
        }

        // Inativa este produto de marketplace se o produto origem tambem estiver inativo
        if ($this->getBoolean($modelProduto->get('inativar'))) {
            // && ($produtosMarketPlaces->get("quantidade") <= 0)) {
            $produtosMarketPlacesVO->inativar = true;
            $produtosMarketPlacesVO->mensagem .= " - Intivado por inativação do produtos na base ";
        }

        $produtosMarketPlacesVO->dataenvio = $this->getCurrentDate();
        $produtosMarketPlacesVO->horaenvio = $this->getCurrentTime();

        $editPMP = new ProdutosMarketPlaces();
        $editPMP->forceFieldsEmpty();
        $editPMP->alterarDadosAMF($produtosMarketPlacesVO);

        return $produtosMarketPlacesVO;

    }

    /**
     * synchronize products to markeplace
     * justone product by request
     */
    public function synchronizeToWorkers(ProdutosMarketPlacesVO $dados)
    {
        $dados->mandatoryProp(array('codprodutomarketplace'));

        $produtosMarketPlaces = new ProdutosMarketPlaces();
        $produtosMarketPlaces->getAll($dados);

        $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
        $produtosMarketPlacesVO->codloja = $produtosMarketPlaces->get("codloja");
        $produtosMarketPlacesVO->codprodutomarketplace = $produtosMarketPlaces->get("codprodutomarketplace");
        $produtosMarketPlacesVO->codgatewaymarketplace = $produtosMarketPlaces->get("codgatewaymarketplace");
        $produtosMarketPlacesVO->idanuncio = $produtosMarketPlaces->get("idanuncio");
        $produtosMarketPlacesVO->quantidade = ($produtosMarketPlaces->get("quantidade") > 0 ? $produtosMarketPlaces->get("quantidade") : 0);

        $modelProduto = $this->queryManager->getRowByKey("produtos", "codproduto", $produtosMarketPlaces->get("codproduto"));

        // Produtos inativos na base, serão inativados na fila, e receberão saldo zero
        if ($this->getBoolean($modelProduto->get('inativar'))) {
            $produtosMarketPlacesVO->quantidade = 0;
        }

        try {
            // Check marketplace data for autentication
            $gatewaymarketplace = $this->queryManager->getRowByKey("gatewaymarketplace", "codgatewaymarketplace", $produtosMarketPlaces->get("codgatewaymarketplace"));

            if ($this->getBoolean($gatewaymarketplace->get("inativar"))) {
                $produtosMarketPlacesVO->inativar = true;
                throw new SequenceException("Gateways Inativo no cadastro de lojas Sequence Web");
            }

            //Autenticação
            $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"));

            $autenticacaoAdapter = new Marketplaces\adapters\AutenticacaoAdapter();
            $produtoAdapter = new Marketplaces\adapters\ProdutoAdapter();

            $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"), $gatewaymarketplace->get("refreshtoken"));

            // Captura o id do anúncio direto no produto (campo SKU)
            if (empty($produtosMarketPlacesVO->idanuncio)) {
                $produtosMarketPlacesVO->idanuncio = $modelProduto->get("sku");
            }

            /**
             * Envio para Worker
             */
            $adapter = new Marketplaces\adapters\ProdutoAdapter();

            $body = $adapter->toBling(new Marketplaces\models\Produto(
                $produtosMarketPlacesVO->idanuncio,
                $modelProduto->get("sku"),
                $produtosMarketPlaces->get("descricao"),
                $produtosMarketPlaces->get("observacoes"),
                $modelProduto->get("codigobarra"),
                $modelProduto->get("altura"),
                $modelProduto->get("largura"),
                $modelProduto->get("comprimento"),
                $produtosMarketPlacesVO->quantidade
            ));

            $product = new Marketplaces\libs\Bling\Product($gatewaymarketplace->get('token'));
            $produto = $product->save($produtosMarketPlacesVO->idanuncio, $body);

            if (!isset($produto->retorno->produtos)) {

                $produtosMarketPlacesVO->inativar = $product->checkIfInativeProd($produto->retorno);

                throw new SequenceException("Ocorreu um erro ao atualizar o saldo em estoque do produto " . $produtosMarketPlaces->get("descricao") .
                    ". Código do erro: " . $product->checkErrorsAPI($produto->retorno) . " | Gateway: " . $gatewaymarketplace->get('descricao'));
            }

            $produtosMarketPlacesVO->mensagem = "Sincronizado";

        } catch (SequenceException $e) {
            $produtosMarketPlacesVO->mensagem = "Falha: " . $e->getMessage();
        } catch (Exception $e) {
            $produtosMarketPlacesVO->mensagem = "Falha: " . $e->getMessage();
        }

        // Inativa este produto de marketplace se o produto origem tambem estiver inativo
        if ($this->getBoolean($modelProduto->get('inativar'))) {
            $produtosMarketPlacesVO->inativar = true;
            $produtosMarketPlacesVO->mensagem .= " - Inativado por inativação do produtos na base ";
        }

        $produtosMarketPlacesVO->dataenvio = $this->getCurrentDate();
        $produtosMarketPlacesVO->horaenvio = $this->getCurrentTime();

        $editPMP = new ProdutosMarketPlaces();
        $editPMP->forceFieldsEmpty();
        $editPMP->alterarDadosAMF($produtosMarketPlacesVO);

        return $produtosMarketPlacesVO;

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

    /**
     * synchronize products to markeplace
     * justone product by request
     */
    public function atualizaQuantidadeProdutosComuns(ProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codproduto"));

        $dados->dataalteracao = $this->getCurrentDate();
        $dados->horaalteracao = $this->getCurrentTime();
        $dados->mensagem = "Aguardando Sincronização";

        $this->setTable($this->getSchema("produtosmarketplaces"));
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaalteracao", $dados->horaalteracao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_time, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codproduto", $dados->codproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * synchronize products to markeplace
     * justone product by request
     */
    public function ativarProdutosComuns(ProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codproduto"));

        $dados->dataalteracao = $this->getCurrentDate();
        $dados->horaalteracao = $this->getCurrentTime();
        $dados->mensagem = "Aguardando Sincronização";
        $dados->status = ProdutosMarketPlaces::STATUS_ATIVO;

        $this->setTable($this->getSchema("produtosmarketplaces"));
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaalteracao", $dados->horaalteracao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("inativar", false, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("preco", $dados->preco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codproduto", $dados->codproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * synchronize products to markeplace
     * justone product by request
     */
    public function desativarProdutosComuns(ProdutosMarketPlacesVO $dados)
    {

        // Na inativação de produtos, o marketplace precisará receber saldo ZERO, para só então inativar
        // o PMP.
        // Tambem, os produtos de marketplace já sincronizados, precisarão ser recolocados na fila
        // para envio da informação, mas somente aqueles que tem o saldo maior que ZERO
        $dados->mandatoryProp(array("codproduto"));

        $dados->dataalteracao = $this->getCurrentDate();
        $dados->horaalteracao = $this->getCurrentTime();
        $dados->mensagem = "Aguardando Sincronização - Produto Inativado";
        $dados->status = ProdutosMarketPlaces::STATUS_INATIVO;

        $obQuery = new QueryManager();
        $obQuery->executeSql(" UPDATE {$obQuery->getSchema("produtosmarketplaces")}
                                SET
                                dataalteracao='{$this->convertDataToDb($dados->dataalteracao)}',
                                horaalteracao='{$dados->horaalteracao}',
                                quantidade=0,
                                status={$dados->status},
                                mensagem='{$dados->mensagem}'
                                WHERE codproduto = {$dados->codproduto}
                                -- AND quantidade > 0
                                AND inativar=false
                                -- AND (CAST(dataalteracao+horaalteracao AS timestamp) < CAST(dataenvio+horaenvio AS timestamp) )
                                ");

    }

    public function resetSendProduct(ProdutosMarketPlacesVO $dados)
    {
        $dados->mandatoryProp(array("codprodutomarketplace"));

        $dados->dataalteracao = $this->getCurrentDate();
        $dados->horaalteracao = $this->getCurrentTime();
        $dados->mensagem = "Aguardando Sincronização";

        $this->setTable($this->getSchema("produtosmarketplaces"));
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaalteracao", $dados->horaalteracao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("idanuncio", null, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", false, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_time, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codprodutomarketplace", $dados->codprodutomarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Replica determinado produto para todos os gatwais
     */
    public function replicateProdutoctToAllGatewys(ProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array('codloja', 'codproduto'));

        $gatewayMarketplaceVO = new GatewayMarketplaceVO();
        $gatewayMarketplaceVO->codloja = $dados->codloja;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listToReplicate($gatewayMarketplaceVO);

        for ($i = 0; $i < getCounter($gatewayMarketplace->result); $i++) {

            $dados->codgatewaymarketplace = $gatewayMarketplace->getItemNew("codgatewaymarketplace", $i);

            //if (getCounter((new ProdutosMarketPlaces())->checkExistentToReplicate($dados)) == 0) {
            (new ProdutosMarketPlaces())->replicateToMarketplace($dados);
            //}

        }

    }

    public function replicateToMarketplace(ProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array('codproduto', 'codgatewaymarketplace', 'codloja'));

        $loja = $this->row("lojas", "codloja", $dados->codloja);

        $gatewayMarketplaceVO = new GatewayMarketplaceVO();
        $gatewayMarketplaceVO->codloja = $dados->codloja;
        $gatewayMarketplaceVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listToReplicate($gatewayMarketplaceVO);

        $paramTipoOrigemEstoque = $this->getValParameter("origemquantidadepmp");

        // produtos sem permissão não são listados
        //for ($i = 0; $i < getCounter($gatewayMarketplace->result); $i++) {

        $produto = $this->row("produtos", "codproduto", $dados->codproduto);

        if (!empty($produto->get("codfornecedor"))) {

            $fornecedores = $this->row("fornecedores", "codfornecedor", $produto->get("codfornecedor"));

            if (!$this->getBoolean($fornecedores->get("sincronizaprodmktplace"))) {
                return;
            }

        }

        $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
        $produtosMarketPlacesVO->codloja = $gatewayMarketplaceVO->codloja;
        $produtosMarketPlacesVO->codproduto = $dados->codproduto;
        $produtosMarketPlacesVO->codfornecedor = $produto->get("codfornecedor");
        $produtosMarketPlacesVO->inativar = $produto->get("inativar");
        $produtosMarketPlacesVO->status = 1;

        if ($paramTipoOrigemEstoque == 'virtual') {
            $produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoquevirtual") > 0 ? $produto->get("saldoestoquevirtual") : 0;
        }

        if ($paramTipoOrigemEstoque == 'fisico') {
            $produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoque") > 0 ? $produto->get("saldoestoque") : 0;
        }

        if (!$this->getBoolean($produto->get("controlaestq"))) {
            $produtosMarketPlacesVO->quantidade = 1;
        }

        $produtosMarketPlacesVO->codgatewaymarketplace = $gatewayMarketplace->get("codgatewaymarketplace");

        // Alguns MP não usam categorias
        switch ($gatewayMarketplace->get("api")) {

            case GatewayMarketplace::api_viavarejo:
            case GatewayMarketplace::api_b2w:
            case GatewayMarketplace::api_mercadolivre:

                $produtosMarketPlacesVO->idcategoriamarketplace = trim($gatewayMarketplace->get("idcategoriamarketplace"));
                $produtosMarketPlacesVO->codcategoriamarketplace = $this->row("categoriasmarketplaces", "id", $produtosMarketPlacesVO->idcategoriamarketplace)->get("codcategoriamarketplace");
                $produtosMarketPlacesVO->preco = $produto->get("venda");
                break;

            case GatewayMarketplace::api_merchant:
                # do none on this moment...
                $produtosMarketPlacesVO->idanuncio = $produto->get("referencia");
                // $produtosMarketPlacesVO->idcategoriamarketplace = trim($gatewayMarketplace->getItemNew("idcategoriamarketplace", $i));
                // $produtosMarketPlacesVO->codcategoriamarketplace = $this->row("categoriasmarketplaces", "id", $produtosMarketPlacesVO->idcategoriamarketplace)->get("codcategoriamarketplace");
                $produtosMarketPlacesVO->linkproduto = $produto->get("link");

                if (empty($produtosMarketPlacesVO->linkproduto) && !empty($loja->get("site"))) {
                    // monta para a loja virtual
                    $produtosMarketPlacesVO->linkproduto = $loja->get("site") . "produto/" . $produto->get("codproduto") . "/" . $produto->get("slug");
                }

                $produtosMarketPlacesVO->preco = $produto->get("venda");
                break;

            case GatewayMarketplace::api_tiny:

                # do none on this moment...

                // idanuncio entrará nulo, pois no envio para o tiny
                // será buscado e gravado o ID do produto ante da sincronização.
                //$produtosMarketPlacesVO->idanuncio = $produto->get("idexterno");
                $produtosMarketPlacesVO->preco = $produto->get("custo");

                // valor negativos não precisam ser enviados para os sellers.
                // Valor zerados são suficientes.
                //$produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoquevirtual") > 0 ? $produto->get("saldoestoquevirtual") : 0;

                //$produtosMarketPlacesVO->idcategoriamarketplace = trim($dados->selects[$i]->idcategoriamarketplace);
                //$produtosMarketPlacesVO->codcategoriamarketplace = $this->row("categoriasmarketplaces", "id", $produtosMarketPlacesVO->idcategoriamarketplace)->get("codcategoriamarketplace");
                //$produtosMarketPlacesVO->linkproduto = $produto->get("link");
                break;

            case GatewayMarketplace::api_bling:

                $produtosMarketPlacesVO->preco = $produto->get("custo");
                // valor negativos não precisam ser enviados para os sellers.
                // Valor zerados são suficientes.
                //$produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoquevirtual") > 0 ? $produto->get("saldoestoquevirtual") : 0;
                break;

            case GatewayMarketplace::api_blingv3:

                $produtosMarketPlacesVO->preco = $produto->get("custo");
                // valor negativos não precisam ser enviados para os sellers.
                // Valor zerados são suficientes.
                //$produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoquevirtual") > 0 ? $produto->get("saldoestoquevirtual") : 0;
                break;

            case GatewayMarketplace::api_sequenceapi:

                $produtosMarketPlacesVO->preco = $produto->get("venda");
                // valor negativos não precisam ser enviados para os sellers.
                // Valor zerados são suficientes.
                //$produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoquevirtual") > 0 ? $produto->get("saldoestoquevirtual") : 0;
                break;

            default:
                # code...
                break;
        }

        $produtosMarketPlacesVO->descricao = $produto->get("descricao");
        $produtosMarketPlacesVO->observacoes = $produto->get("fichatecnica");

        $produtosMarketPlaces = new ProdutosMarketPlaces();
        $produtosMarketPlaces->insertNewToReplicator($produtosMarketPlacesVO);

        //}

    }

    public function toggleInativar(ProdutosMarketPlacesVO $dados)
    {
        $dados->mandatoryProp(["codprodutomarketplace", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("produtosmarketplaces"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codprodutomarketplace", $dados->codprodutomarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function toggleStatus(ProdutosMarketPlacesVO $dados)
    {
        $dados->mandatoryProp(["codprodutomarketplace", "status"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("produtosmarketplaces"));

        $this->setFieldAndValue("status", $dados->status, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codprodutomarketplace", $dados->codprodutomarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function listarDadosToApi(ProdutosMarketPlacesVO $dados = null)
    {

        $sql = " SELECT
                pmp.codprodutomarketplace AS id,
                (SELECT descricao FROM {$this->getSchema("gatewaymarketplace")} WHERE codgatewaymarketplace = pmp.codgatewaymarketplace AND reciclar = false LIMIT 1 ) AS api,
                (SELECT descricao FROM {$this->getSchema("categoriasmarketplaces")} WHERE id = pmp.idcategoriamarketplace AND reciclar = false LIMIT 1) AS categoria,
                (SELECT razao from {$this->getSchema("fornecedores")} WHERE codfornecedor = pmp.codfornecedor ) AS fornecedor,
                (SELECT COUNT(codfotocadastro) FROM {$this->getSchema("fotoscadastros")} WHERE pmp.codproduto = codproduto ) AS qtdfoto,
                pmp.*,
                p.referencia,
                p.sku,
                p.reffabricante
                FROM  {$this->getSchema('produtosmarketplaces')} pmp
                INNER JOIN {$this->getSchema("produtos")} p ON pmp.codproduto = p.codproduto
                WHERE pmp.reciclar = false ";

        if (!empty($dados->codprodutomarketplace)) {
            $sql .= " AND pmp.codprodutomarketplace = {$dados->codprodutomarketplace} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND pmp.codprodutomarketplace = {$dados->id} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND pmp.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND pmp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->idanuncio)) {
            $sql .= " AND pmp.idanuncio = '{$dados->idanuncio}' ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND pmp.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->codcategoriamarketplace)) {
            $sql .= " AND pmp.codcategoriamarketplace = {$dados->codcategoriamarketplace} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND pmp.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND pmp.descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= " AND pmp.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->mensagem)) {
            $sql .= " AND pmp.mensagem ILIKE '%{$dados->mensagem}%' ";
        }

        if (!empty($dados->dataenvioInicial)) {
            $sql .= " AND pmp.dataenvio >= '{$dados->dataenvioInicial}' ";
        }

        if (!empty($dados->dataenvioFinal)) {
            $sql .= " AND pmp.dataenvio <= '{$dados->dataenvioFinal}' ";
        }

        if (!empty($dados->dataalteracaoInicial)) {
            $sql .= " AND pmp.dataalteracao >= '{$dados->dataalteracaoInicial}' ";
        }

        if (!empty($dados->dataalteracaoFinal)) {
            $sql .= " AND pmp.dataalteracao <= '{$dados->dataalteracaoFinal}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND pmp.inativar = true ";
            } else {
                $sql .= " AND pmp.inativar = false ";
            }
        }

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

    public function countDataToApi(ProdutosMarketPlacesVO $dados = null)
    {

        $sql = " SELECT count(pmp.codprodutomarketplace) FROM {$this->getSchema('produtosmarketplaces')} pmp
                INNER JOIN {$this->getSchema("produtos")} p ON pmp.codproduto = p.codproduto
                WHERE pmp.reciclar = false ";

        if (!empty($dados->codprodutomarketplace)) {
            $sql .= " AND pmp.codprodutomarketplace = {$dados->codprodutomarketplace} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND pmp.codprodutomarketplace = {$dados->id} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND pmp.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND pmp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->idanuncio)) {
            $sql .= " AND pmp.idanuncio = '{$dados->idanuncio}' ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND pmp.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->codcategoriamarketplace)) {
            $sql .= " AND pmp.codcategoriamarketplace = {$dados->codcategoriamarketplace} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND pmp.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND pmp.descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= " AND pmp.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->mensagem)) {
            $sql .= " AND pmp.mensagem ILIKE '%{$dados->mensagem}%' ";
        }

        if (!empty($dados->dataenvioInicial)) {
            $sql .= " AND pmp.dataenvio >= '{$dados->dataenvioInicial}' ";
        }

        if (!empty($dados->dataenvioFinal)) {
            $sql .= " AND pmp.dataenvio <= '{$dados->dataenvioFinal}' ";
        }

        if (!empty($dados->dataalteracaoInicial)) {
            $sql .= " AND pmp.dataalteracao >= '{$dados->dataalteracaoInicial}' ";
        }

        if (!empty($dados->dataalteracaoFinal)) {
            $sql .= " AND pmp.dataalteracao <= '{$dados->dataalteracaoFinal}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND pmp.inativar = true ";
            } else {
                $sql .= " AND pmp.inativar = false ";
            }
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getAllToWorker(ProdutosMarketPlacesVO $dados)
    {
        $sql = " SELECT
                pmp.codprodutomarketplace AS id,
                (SELECT descricao FROM {$this->getSchema("gatewaymarketplace")} WHERE codgatewaymarketplace = pmp.codgatewaymarketplace AND reciclar = false LIMIT 1 ) AS api,
                (SELECT descricao FROM {$this->getSchema("categoriasmarketplaces")} WHERE id = pmp.idcategoriamarketplace AND reciclar = false LIMIT 1) AS categoria,
                (SELECT razao from {$this->getSchema("fornecedores")} WHERE codfornecedor = pmp.codfornecedor ) AS fornecedor,
                (SELECT COUNT(codfotocadastro) FROM {$this->getSchema("fotoscadastros")} WHERE pmp.codproduto = codproduto ) AS qtdfoto,
                pmp.*,
                p.referencia,
                p.sku,
                p.reffabricante
                FROM  {$this->getSchema('produtosmarketplaces')} pmp
                INNER JOIN {$this->getSchema("produtos")} p ON pmp.codproduto = p.codproduto
                WHERE pmp.reciclar = false
                AND pmp.inativar = false
                AND (( (CAST(pmp.dataalteracao+pmp.horaalteracao AS timestamp) > CAST(pmp.dataenvio+pmp.horaenvio AS timestamp) ) ) OR pmp.dataenvio IS NULL)
                AND (( (CAST(pmp.dataalteracao+pmp.horaalteracao AS timestamp) > CAST(pmp.dataenvioworker+pmp.horaenvioworker AS timestamp) ) ) OR pmp.dataenvioworker IS NULL )
                ORDER BY coalesce(pmp.quantidade,0) ASC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

}

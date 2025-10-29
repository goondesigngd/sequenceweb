<?php

class GatewayMarketplace extends ADAO
{

    const api_viavarejo = "viavarejo";
    const api_mercadolivre = "mercadolivre";
    const api_b2w = "b2w";
    const api_tiny = "tiny";
    const api_promob = "promob";
    const api_bling = "bling";
    const api_sequenceapi = "sequenceapi";
    const api_sequenceinterno = "sequenceinterno";
    const api_blingv3 = "blingv3";

    // google shopping
    const api_merchant = "merchant";

    const destinourl_local = 1;
    const destinourl_remoto = 2;

    public function listarDadosAMF(GatewayMarketplaceVO $dados)
    {

        $this->sql = "SELECT
        codgatewaymarketplace as id,
        *
         FROM {$this->getSchema("gatewaymarketplace")}
								WHERE reciclar = false ";

        if (!empty($dados->api)) {
            $this->sql .= "AND api = '{$dados->api}' ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $this->sql .= " AND codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->codpermissaomarketplace)) {
            $this->sql .= " AND codgatewaymarketplace IN (
                SELECT codgatewaymarketplace FROM {$this->getSchema("concessoespermissoesmarketplace")} WHERE codpermissaomarketplace = {$dados->codpermissaomarketplace}
            ) ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        $this->sql .= " ORDER BY api ASC, ambiente ASC, codgatewaymarketplace ASC  ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function listToServices(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->sql = "SELECT * FROM {$this->getSchema("gatewaymarketplace")}
								WHERE reciclar = false
								AND inativar = false
                                AND codloja = {$dados->codloja} ";

        if (!empty($dados->api)) {
            $this->sql .= " AND api = '{$dados->api}' ";
        }

        // teste
        //$this->sql .= " AND codgatewaymarketplace = 22 ";
        $this->sql .= " ORDER BY api ASC, ambiente ASC, codgatewaymarketplace ASC  ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToApi(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $sql = "SELECT

        codgatewaymarketplace AS id,
        codgatewaymarketplace,
        descricao,
        api

        FROM {$this->getSchema("gatewaymarketplace")}
								WHERE reciclar = false
								AND inativar = false
                                AND codloja = {$dados->codloja} ";

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
            $this->lock = false;
        }

        if (!empty($dados->api)) {
            $sql .= " AND api = '{$dados->api}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND codgatewaymarketplace = 0 ";
        }

        $sql .= " ORDER BY codgatewaymarketplace ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(GatewayMarketplaceVO $dados)
    {
        $dados->mandatoryProp(array("codloja"));

        $sql = " SELECT count(e.codgatewaymarketplace)
        FROM {$this->getSchema('gatewaymarketplace')} e
        WHERE e.inativar = false
        AND e.codloja = {$dados->codloja} ";

        if (!empty($dados->codloja)) {
            $sql .= " AND e.codloja = {$dados->codloja} ";
            $this->lock = false;
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND e.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND e.codendereco = 0 ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->setTable($this->getSchema("gatewaymarketplace"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
        $this->setReturningFields(array("codgatewaymarketplace"), array("proximocodigo"));

        return $this->getNewCodeByInsert();
    }

    public function alterarDadosAMF(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        // $obQuery = new QueryManager();
        // $obQuery->strartTransaction(__METHOD__);

        $this->setTable($this->getSchema("gatewaymarketplace"));
        $this->setFieldAndValue("codgateway", $dados->codgateway, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("chaveexterna", $dados->chaveexterna, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("identifier", $dados->identifier, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("secret", $dados->secret, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("token", $dados->token, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ambiente", $dados->ambiente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("api", $dados->api, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("refreshtoken", $dados->refreshtoken, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codetapapedido", $dados->codetapapedido, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codetapapedidocompra", $dados->codetapapedidocompra, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("destinourl", $dados->destinourl, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("urlbase", $dados->urlbase, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("identificador", $dados->identificador, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codetapapedvendtrans", $dados->codetapapedvendtrans, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codgatewaymarketplace", $dados->codgatewaymarketplace);

        $this->update($this->getPreparedUpdateStatement());

        // $obQuery = new QueryManager();
        // $obQuery->commitTransaction(__METHOD__);

        switch ($dados->api) {
            case self::api_viavarejo:
            case self::api_b2w:
            case self::api_mercadolivre:
                $categoriasMarketPlacesVO = new CategoriasMarketPlacesVO();
                $categoriasMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

                (new CategoriasMarketPlaces())->loadCategories($categoriasMarketPlacesVO);
                break;

            case self::api_merchant:
                break;
            case self::api_tiny:

                $categoriasMarketPlacesVO = new CategoriasMarketPlacesVO();
                $categoriasMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

                //(new CategoriasMarketPlaces())->loadCategories($categoriasMarketPlacesVO);
                break;

            default:
                # code...
                break;
        }

    }

    public function setCache(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $this->setTable($this->getSchema("gatewaymarketplace"));
        $this->setFieldAndValue("contents", $dados->contents, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValueWhereCondition("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * synchronize products to markeplace
     * justone product by request
     */
    public function synchProdGatewayFromFeed(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $this->setTable($this->getSchema("produtosmarketplaces"));
        $this->setFieldAndValue("dataenvio", $this->getCurrentDate(), QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaenvio", $this->getCurrentTime(), QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("mensagem", "Sincronizado", QueryManager::$tipo_time, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(GatewayMarketplaceVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gatewaymarketplace")}
								  WHERE codgatewaymarketplace = {$dados->codgatewaymarketplace}
								  AND codloja = {$dados->codloja} ");

        return $obQuery->getObjetoDados();

    }

    /** Set Token para mercado livre */
    public function setTokenML(GatewayMarketplaceVO $dados)
    {
        $dados->mandatoryProp(array("codgatewaymarketplace", "token", "refreshtoken"));

        $this->forceFieldsEmpty();
        $this->alterarDadosAMF($dados);
        return $dados;
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(GatewayMarketplaceVO $dados)
    {

        if (empty($dados->codgatewaymarketplace)) {
            $dados->codgatewaymarketplace = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codgatewaymarketplace", "codloja"));

        $this->alterarDadosAMF($dados);

        return $dados->codgatewaymarketplace;

    }
    public function excluir(GatewayMarketplaceVO $dados)
    {
        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gatewaymarketplace")}
									WHERE codgatewaymarketplace = {$dados->codgatewaymarketplace} ");

    }

    public function importFromMarketplace(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $dados->codgatewaymarketplace = $dados->codgatewaymarketplace;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($dados);

        $dados = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

        switch ($dados->api) {

            case GatewayMarketplace::api_tiny:

                $vo = new PedidoVendasVO();
                $vo->codloja = $dados->codloja;

                $modelPedidoVendas = new PedidoVendas();
                $modelPedidoVendas->downloadFromTiny($vo, $dados);

                break;

            case GatewayMarketplace::api_mercadolivre:
            case GatewayMarketplace::api_b2w:

                $pedidoVendasVO = new PedidoVendasVO();
                $pedidoVendasVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

                $pedidoVendas = new PedidoVendas();
                $pedidoVendas->newFromMaketPlace($pedidoVendasVO);

                break;

            default:
                throw new SequenceException("Não foi possível executar a ação, pois ela não está habilitada para o Marketplace selecionado.");
                break;
        }

    }

    public function importFromWebhook(GatewayMarketplaceVO $dados, PedidoVendasVO $pedidoVendasVO)
    {
        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $dados->codgatewaymarketplace = $dados->codgatewaymarketplace;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($dados);

        $dados = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

        switch ($dados->api) {
            case GatewayMarketplace::api_tiny:
                $pedidoVendasVO->codloja = $dados->codloja;
                (new PedidoVendas())->downloadFromWebhook($pedidoVendasVO, $dados);
                break;
            default:
                throw new SequenceException("Não foi possível executar a ação, pois ela não está habilitada para o Marketplace selecionado.");
                break;
        }
    }

    // exporta pedido de compras para o marketplace
    public function exportPurchaseOrderToMarketplace(GatewayMarketplaceVO $dados, PedidoComprasVO $pedidoCompraVO, $tipo = "PC")
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($dados);

        $dados = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

        switch ($dados->api) {

            case GatewayMarketplace::api_promob:
            case GatewayMarketplace::api_sequenceapi:

                $modelPedidoCompras = new PedidoCompras();
                $modelPedidoCompras->exportToMarketplace($pedidoCompraVO, $dados, $tipo);
                break;

            default:
                throw new SequenceException("Não foi possível executar a ação, pois ela não está habilitada para o Marketplace selecionado.");
                break;

        }

    }

    // sincroniza status de pedido de compras para o marketplace
    public function syncPurchaseOrderToMarketplace(GatewayMarketplaceVO $dados, PedidoComprasVO $pedidoCompraVO)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($dados);

        $dados = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

        switch ($dados->api) {

            case GatewayMarketplace::api_promob:

                $modelPedidoCompras = new PedidoCompras();
                $modelPedidoCompras->syncStatusToMarketplace($pedidoCompraVO, $dados);
                break;

            default:
                throw new SequenceException("Não foi possível executar a ação, pois ela não está habilitada para o Marketplace selecionado.");
                break;

        }

    }

    // public function exportSelectedToMarketplace(GatewayMarketplaceVO $dados, $pedidos = []) {
    //     $dados->mandatoryProp(array("codgatewaymarketplace"));

    //     $gatewayMarketplace = new GatewayMarketplace();
    //     $gatewayMarketplace->listarDadosAMF($dados);

    //     $dados = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

    //     switch ($dados->api) {

    //         case GatewayMarketplace::api_promob:

    //             foreach($pedidos as $pedidoCompraVO) {
    //                 $modelPedidoCompras = new PedidoCompras();
    //                 $modelPedidoCompras->exportToMarketplace($pedidoCompraVO, $dados);
    //             }

    //             break;

    //         default:
    //             throw new SequenceException("Não foi possível executar a ação, pois ela não está habilitada para o Marketplace selecionado.");
    //             break;

    //     }

    // }

    public function importInvoicesFromMarketplace(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $dados->codgatewaymarketplace = $dados->codgatewaymarketplace;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($dados);

        $dados = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

        switch ($dados->api) {

            case GatewayMarketplace::api_tiny:

                $vo = new FaturamentosVO();
                $vo->codloja = $dados->codloja;

                $modelFaturamentos = new Faturamentos();
                $modelFaturamentos->downloadFromMarketplace($vo, $dados);

                break;

            default:
                throw new SequenceException("Não foi possível executar a ação, pois ela não está habilitada para o Marketplace selecionado.");
                break;
        }

    }

    public function listToReplicate(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $sql = "SELECT
                gmp.*
                FROM {$this->getSchema("gatewaymarketplace")} gmp
                WHERE gmp.reciclar = false
                AND gmp.inativar = false
                AND gmp.codloja = {$dados->codloja}
                AND (select count(codpermissaomarketplace) FROM {$this->getSchema("concessoespermissoesmarketplace")}
                        WHERE gmp.codgatewaymarketplace = codgatewaymarketplace
                        AND codpermissaomarketplace IN (4)
                    ) = 0 ";

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND gmp.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // exporta NFs para o marketplace
    public function exportInvoiceToMarketplace(GatewayMarketplaceVO $dados, FaturamentosVO $faturamentosVO)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($dados);

        $dados = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

        switch ($dados->api) {

            case GatewayMarketplace::api_promob:

                $modelFaturamentos = new Faturamentos();
                $modelFaturamentos->exportToMarketplace($faturamentosVO, $dados);
                break;

            default:
                throw new SequenceException("Não foi possível executar a ação, pois ela não está habilitada para o Marketplace selecionado.");
                break;

        }

    }

    public function listToReport(GatewayMarketplaceVO $dados)
    {

        $this->sql = "SELECT *,
                        (SELECT descricao FROM {$this->getSchema("gatewaymarketplace")} WHERE codgatewaymarketplace = tmp.codgatewaymarketplace)
                        FROM (
                            SELECT count(pm.codprodutomarketplace) as quantidade, max(pm.codgatewaymarketplace) as codgatewaymarketplace
                            FROM {$this->getSchema("produtosmarketplaces")} pm
                            WHERE pm.inativar = false
                            AND pm.codgatewaymarketplace IS NOT NULL ";

        if (!empty($dados->codloja)) {
            $this->sql .= " AND pm.codloja = {$dados->codloja} ";
        }

        // Inativos
        if (isset($dados->status)) {
            if ($this->getBoolean($dados->status)) {
                $this->sql .= " AND pm.status = 1 ";
            } else {
                $this->sql .= " AND pm.status = 2 ";
            }
        }

        $this->sql .= " GROUP BY pm.codgatewaymarketplace ) AS tmp ORDER BY quantidade DESC  ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function importStockFromMarketplace(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(["codgatewaymarketplace"]);

        $dados->codgatewaymarketplace = $dados->codgatewaymarketplace;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($dados);

        $dados = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

        switch ($dados->api) {

            case GatewayMarketplace::api_tiny:

                $vo = new EstoquesVO();
                $vo->codloja = $dados->codloja;

                $model = new Estoques();
                $model->downloadFromTiny($vo, $dados);

                break;

            default:
                throw new SequenceException("Não foi possível executar a ação, pois ela não está habilitada para o Marketplace selecionado.");
                break;
        }

    }

    public function getTotalAtivosToDashboard(GatewayMarketplaceVO $dados = null)
    {
        $sql = "SELECT
                COUNT(codgatewaymarketplace) AS quantidade
                FROM {$this->getSchema('gatewaymarketplace')} e
                WHERE e.inativar = false ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listProdutosToReplicate(GatewayMarketplaceVO $dados)
    {
        $dados->mandatoryProp(['codloja', 'codgatewaymarketplace']);

        $sql = "
        SELECT
        p.*
        FROM {$this->getSchema("produtos")} p
        WHERE p.reciclar = false
        AND p.codloja = {$dados->codloja}
        AND p.inativar = false
        AND p.codproduto NOT IN
        (SELECT codproduto FROM {$this->getSchema("produtosmarketplaces")}
        WHERE codgatewaymarketplace = {$dados->codgatewaymarketplace} AND codloja = {$dados->codloja} )";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function replicarProdutos(GatewayMarketplaceVO $dados)
    {

        $dados->mandatoryProp(array("codloja", "codgatewaymarketplace"));

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listProdutosToReplicate($dados);

        // throw new SequenceException(getCounter($gatewayMarketplace->result) ." - ". $dados->codgatewaymarketplace ." - ". $dados->codloja );

        // loop de gateways
        foreach ($gatewayMarketplace->result as $produto) {

            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
            $produtosMarketPlacesVO->codloja = $produto->codloja;
            $produtosMarketPlacesVO->codproduto = $produto->codproduto;
            $produtosMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

            (new ProdutosMarketPlaces())->replicateToMarketplace($produtosMarketPlacesVO);

        }

    }

    // Lista todos os produtos não sincronizados
    // por qualquer motivo
    public function listaFalhasProdutosMarketplace(GatewayMarketplaceVO $dados)
    {
        $dados->mandatoryProp(["codloja", "codgatewaymarketplace"]);

        $sql = " SELECT codprodutomarketplace as id
				 FROM {$this->getSchema("produtosmarketplaces")} pmp
                 WHERE pmp.reciclar = false
                 AND pmp.inativar = false
                 AND pmp.mensagem ILIKE '%falha%'
                 AND pmp.codgatewaymarketplace = {$dados->codgatewaymarketplace}
                 AND pmp.codloja = {$dados->codloja} ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

}

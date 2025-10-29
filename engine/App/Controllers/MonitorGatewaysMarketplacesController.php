<?php

use Slim\Http\Request;
use Slim\Http\Response;

class MonitorGatewaysMarketplacesController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $monitorGatewaysMarketplacesVO = $this->setVOForCount($request, new MonitorGatewaysMarketplacesVO);

        //dd($monitorGatewaysMarketplacesVO);

        $model = new MonitorGatewaysMarketplaces();
        $total = $model->countData($monitorGatewaysMarketplacesVO)[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->getAll($this->setVO($request, new MonitorGatewaysMarketplacesVO, $order, $this->total_rows));

        $produtosVO = new ProdutosVO();
        $produtosVO->codloja = $monitorGatewaysMarketplacesVO->codloja;

        $produtos = new Produtos();
        $produtos->totalProdutosAtivosDashboard($produtosVO);

        $produtosMarketPlacesFalha = new ProdutosMarketPlaces();
        $produtosMarketPlacesFalha->listFalhaSincronizacao();

        $produtosMarketPlacesFila = new ProdutosMarketPlaces();
        $produtosMarketPlacesFila->listAguardandoSincronizacao();

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $produtos->get("total"), "countFalhas" => $produtosMarketPlacesFalha->get("total"), "countFila" => $produtosMarketPlacesFila->get("total"),
        ]], 200);
    }

    public function atribuirProdutos(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $monitorGatewaysMarketplacesVO = $this->prepareVO($this->body, new MonitorGatewaysMarketplacesVO);

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codloja = $monitorGatewaysMarketplacesVO->codloja;
            $gatewayMarketplaceVO->codgatewaymarketplace = $monitorGatewaysMarketplacesVO->codgatewaymarketplace;

            $gatewayMarketplace = new GatewayMarketplace();
            $rows = $gatewayMarketplace->replicarProdutos($gatewayMarketplaceVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('msg' => "Produtos atribuídos para este gateway."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    public function atribuirProdutosEspecificos(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $monitorGatewaysMarketplacesVO = $this->prepareVO($this->body, new MonitorGatewaysMarketplacesFilterVO);

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $monitorGatewaysMarketplacesVO->codgatewaymarketplace;

            $gatewayMarketplace = new GatewayMarketplace();
            $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

            if (empty($monitorGatewaysMarketplacesVO->skus)) {
                throw new SequenceException("Não foi informado SKU's");
            }

            $arr_skus = explode(',', $monitorGatewaysMarketplacesVO->skus);

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $msg = "";

            foreach ($arr_skus as $key => $sku) {

                # code...
                if (empty($sku)) {
                    continue;
                }

                try {

                    $produtosVO = new ProdutosVO();
                    //$produtosVO->codfornecedor = $fornecedoresVO->codfornecedor;
                    $produtosVO->sku = trim($sku);

                    $produtos = new Produtos();
                    $produtos->pesquisaParaImportacaoXml($produtosVO);

                    if (getCounter($produtos->result) > 0) {

                        if ($this->getBoolean($produtos->get('inativar'))) {

                            throw new SequenceException("SKU {$produtosVO->sku} inativo na base.\r ");

                        } else {

                            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
                            $produtosMarketPlacesVO->codloja = $produtos->get('codloja');
                            $produtosMarketPlacesVO->codproduto = $produtos->get('codproduto');
                            $produtosMarketPlacesVO->codgatewaymarketplace = $gatewayMarketplace->get('codgatewaymarketplace');

                            //Rodrigo - 05/05/2022
                            $produtosMarketPlacesVO->quantidade = $produtos->get('saldoestoquevirtual');

                            $produtosMarketPlaces = new ProdutosMarketPlaces();
                            $produtosMarketPlaces->listarDadosToApi($produtosMarketPlacesVO);

                            if (getCounter($produtosMarketPlaces->result) == 0) {
                                (new ProdutosMarketPlaces())->replicateToMarketplace($produtosMarketPlacesVO);
                            } else {
                                $produtosMarketPlacesVO->codprodutomarketplace = $produtosMarketPlaces->get('codprodutomarketplace');
                                (new ProdutosMarketPlaces())->resetSendProduct($produtosMarketPlacesVO);
                            }

                            throw new SequenceException("SKU {$produtosVO->sku} atribuído.\r ");

                        }

                    } else {
                        throw new SequenceException("SKU {$produtosVO->sku} Não encontrado. \r");
                    }

                } catch (SequenceException $e) {
                    $msg .= $e->getMessage();
                }

            }

            $msg .= "\r";
            $msg .= "Gateway: " . $gatewayMarketplace->get("descricao");

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('msg' => "Produtos atribuídos para este gateway.", 'msgReturn' => $msg), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    public function resetarFalhas(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $monitorGatewaysMarketplacesVO = $this->prepareVO($this->body, new MonitorGatewaysMarketplacesVO);

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codloja = $monitorGatewaysMarketplacesVO->codloja;
            $gatewayMarketplaceVO->codgatewaymarketplace = $monitorGatewaysMarketplacesVO->codgatewaymarketplace;

            $gatewayMarketplace = new GatewayMarketplace();
            $gatewayMarketplace->listaFalhasProdutosMarketplace($gatewayMarketplaceVO);

            foreach ($gatewayMarketplace->result as $item) {

                $vo = new ProdutosMarketPlacesVO();
                $vo->codprodutomarketplace = $item->id;

                $model = new ProdutosMarketPlaces();
                $vo = $model->resetSendProduct($vo);

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('msg' => "Produtos resetados para este gateway."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

}

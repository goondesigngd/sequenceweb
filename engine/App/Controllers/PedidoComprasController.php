<?php

use Slim\Http\Request;
use Slim\Http\Response;

class PedidoComprasController extends Controller
{

    public function getList(Request $request, Response $response, $args = null) {
        $model = new PedidoCompras();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new PedidoComprasVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "fornecedor", "referencia", "cadastro", "dataemissao"];
        $model->listarDadosAMF($this->setVO($request, new PedidoComprasVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valorfinaltotal" => $totalData->valorfinaltotal
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new PedidoComprasVO();
        $vo->codpedidocompra = $this->getVal($args, 'id');

        $model = new PedidoCompras();
        $model->listarDadosAMF($vo);

        $model->set("statusenviosapi", new StatusEnviosApiVO());

        // Status Envios API
        $statusEnvioApiVO = new StatusEnviosApiVO();
        $statusEnvioApiVO->codpedidocompra = $model->get("codpedidocompra");
        $statusEnvioApiModel = new StatusEnviosApi();
        $statusEnvioApiModel->listarDadosAMF($statusEnvioApiVO);

        if ($statusEnvioApiModel->result) {
            $model->set("statusenviosapi", $statusEnvioApiModel->result[0]);
        }

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $model = new PedidoCompras();
            $vo = $model->insertNew($this->prepareVO($this->body, new PedidoComprasVO));
            $data = array('success' => true, 'msg' => "Pedido cadastrado com sucesso.", 'id' => $vo->codpedidocompra);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args = null)
    {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    private function removeItem($id)
    {
        $vo = new PedidoComprasVO();
        $vo->codpedidocompra = $id;

        $model = new PedidoCompras();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new PedidoComprasVO();
                $vo->codpedidocompra = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new PedidoCompras();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new PedidoComprasVO();
                $vo->codpedidocompra = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new PedidoCompras();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    // Itens
    public function getListItens(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosPedidoComprasVO();
        $vo->codpedidocompra = $this->getVal($args, 'id');

        if (empty($vo->codpedidocompra)) {
            $vo->codpedidocompra = $this->getVal($args, 'codpedidocompra');
        }

        $model = new ProdutosPedidoCompras();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneItens(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosPedidoComprasVO();
        $vo->codpedidocompra = $this->getVal($args, 'codpedidocompra');
        $vo->codprodutopedidocompra = $this->getVal($args, 'codprodutopedidocompra');

        $model = new ProdutosPedidoCompras();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveItens(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ProdutosPedidoCompras();
            $vo = $this->prepareVO($body, new ProdutosPedidoComprasVO);
            $id = $model->insertNew($vo);

            $this->calculaTotaisItem($vo->codpedidocompra);
            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codpedidocompra' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeItens(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ProdutosPedidoComprasVO();
            $vo->codprodutopedidocompra = $this->getVal($args, 'codprodutopedidocompra');
            $vo->codpedidocompra = $this->getVal($args, 'codpedidocompra');

            $model = new ProdutosPedidoCompras();
            $model->excluir($vo);

            $this->calculaTotaisItem($vo->codpedidocompra);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiItens(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosPedidoComprasVO();
                $vo->codprodutopedidocompra = $this->getVal($item, 'codprodutopedidocompra');

                $model = new ProdutosPedidoCompras();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        $vo = new ProdutosPedidoComprasVO();
        $vo->codpedidocompra = $this->getVal($args, 'codpedidocompra');
        $this->calculaTotaisItem($vo->codpedidocompra);

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Etapas
    public function getListEtapas(Request $request, Response $response, $args = null)
    {
        $vo = new RelacaoEtapasPedidosCompraVO();
        $vo->codpedidocompra = $this->getVal($args, 'id');

        if (empty($vo->codpedidocompra)) {
            $vo->codpedidocompra = $this->getVal($args, 'codpedidocompra');
        }

        $model = new RelacaoEtapasPedidosCompra();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneEtapas(Request $request, Response $response, $args = null)
    {
        $vo = new RelacaoEtapasPedidosCompraVO();
        $vo->codpedidocompra = $this->getVal($args, 'codpedidocompra');
        $vo->codrelacaoetapapedidocompra = $this->getVal($args, 'codrelacaoetapapedidocompra');

        $model = new RelacaoEtapasPedidosCompra();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveEtapas(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $model = new RelacaoEtapasPedidosCompra();

            $dados = $model->insertNewBlock($this->prepareVO($body, new RelacaoEtapasPedidosCompraVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codpedidocompra' => $dados->id);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeEtapas(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new RelacaoEtapasPedidosCompraVO();
            $vo->codrelacaoetapapedidocompra = $this->getVal($args, 'codrelacaoetapapedidocompra');

            $model = new RelacaoEtapasPedidosCompra();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiEtapas(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new RelacaoEtapasPedidosCompraVO();
                $vo->codrelacaoetapapedidocompra = $this->getVal($item, 'codrelacaoetapapedidocompra');

                $model = new RelacaoEtapasPedidosCompra();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    function print(Request $request, Response $response, $args = null) {
        $vo = new PedidoComprasVO();
        $vo->codpedidocompra = $this->getVal($args, 'id');

        $model = new PedidoCompras();
        $model->listarDadosAMF($vo);

        $vo->codloja = $model->result[0]->codloja;

        return $this->printReport($response, (new PedidoCompras())->printPurchaseOrder($vo)->renderizar());
    }

    private function calculaTotaisItem($codpedidocompra)
    {

        $vo = new ProdutosPedidoComprasVO();
        $vo->codpedidocompra = $codpedidocompra;
        $model = new ProdutosPedidoCompras();
        $model->listarDadosAMF($vo);

        $pedidoVO = new PedidoComprasVO();
        $pedidoVO->codpedidocompra = $codpedidocompra;
        $pedidoModel = new PedidoCompras();
        $pedidoModel->listarDadosAMF($pedidoVO);
        $pedido = $pedidoModel->result[0];

        $pedido->valortotal = 0;
        $pedido->valordesconto = 0;
        $pedido->valorfinal = 0;

        foreach ($model->result as $item) {
            $pedido->valortotal += $item->valortotal;
            $pedido->valordesconto += $item->valordesconto;
            $pedido->valorfinal += $item->valortotalcomdesconto;
        }

        $pedidoModel->insertNew($this->prepareVO($pedido, new PedidoComprasVO));
    }

    private function tokenNeedCodFornecedor($token)
    {

        $clientVO = new ApiClientsVO();
        $clientVO->token = $token;
        $clientModel = new ApiClients();
        $clientModel->listarDadosAMF($clientVO);

        if (getCounter($clientModel->result) == 0) {
            throw new SequenceException("Token não existe");
        }

        $concessoesVO = new ConcessoesPermissoesApiVO();
        $concessoesVO->codpermissaoapi = 1; // Permissão para exigir codfornecedor no pedido de compra
        $concessoesVO->codapiclient = $clientModel->get("codapiclient");

        $concessoesModel = new ConcessoesPermissoesApi();
        $concessoesModel->listarDadosAMF($concessoesVO);

        return getCounter($concessoesModel->result) > 0;

    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {

        try {
            // Cabeçalho de validação de usuário da API
            $needCodFornecedor = $this->tokenNeedCodFornecedor($request->getHeader('token')[0]);

            $fornecedoresVO = new FornecedoresVO();

            // se obritagoriedade ativa
            if ($needCodFornecedor) {
                if (empty($request->getHeader('identificador')[0])) {
                    throw new SequenceException("O campo código do fornecedor não foi informado na requisição.");
                } else {
                    $fornecedoresVO->identificador = $request->getHeader('identificador')[0];
                }
            }

            $fornecedores = new Fornecedores();
            $fornecedores->getAll($fornecedoresVO);

            if (getCounter($fornecedores->result) == 0) {
                throw new SequenceException("Fornecedor não encontrado. Verifique o identificador com o administrador do sistema.");
            }

            $model = new PedidoCompras();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $vo = new PedidoComprasVO();
            $vo->codfornecedor = $fornecedores->get("codfornecedor");

            $total = $model->countDataToApi($this->setVOForCountToApi($request, $vo))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, $vo, $currentPage);

            $model->listarDadosToApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 404);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args)
    {

        try {

            // Cabeçalho de validação de usuário da API
            $needCodFornecedor = $this->tokenNeedCodFornecedor($request->getHeader('token')[0]);

            $fornecedoresVO = new FornecedoresVO();

            // se obritagoriedade ativa
            if ($needCodFornecedor) {
                if (empty($request->getHeader('identificador')[0])) {
                    throw new SequenceException("O campo código do fornecedor não foi informado na requisição.");
                } else {
                    $fornecedoresVO->identificador = $request->getHeader('identificador')[0];
                }
            }

            $fornecedores = new Fornecedores();
            $fornecedores->getAll($fornecedoresVO);

            if (getCounter($fornecedores->result) == 0) {
                throw new SequenceException("Fornecedor não encontrado. Verifique o identificador com o administrador do sistema.");
            }

            $vo = new PedidoComprasVO();
            $vo->codpedidocompra = (int) $this->getVal($args, 'id');

            $model = new PedidoCompras();
            $model->listarDadosToApi($vo);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            // Itens
            $produtosPedidoComprasVO = new ProdutosPedidoComprasVO();
            $produtosPedidoComprasVO->codpedidocompra = $this->getVal($args, 'id');

            $produtosPedidoComprasModel = new ProdutosPedidoCompras();
            $produtosPedidoComprasModel->listarDadosApi($produtosPedidoComprasVO);
            $model->set('itens', $produtosPedidoComprasModel->result);

            // Etapas
            $relacaoEtapasPedidosCompraVO = new RelacaoEtapasPedidosCompraVO();
            $relacaoEtapasPedidosCompraVO->codpedidocompra = $this->getVal($args, 'id');

            $relacaoEtapasPedidosCompraModel = new RelacaoEtapasPedidosCompra();
            $relacaoEtapasPedidosCompraModel->listarDadosToApi($relacaoEtapasPedidosCompraVO);
            $model->set('etapas', $relacaoEtapasPedidosCompraModel->result);

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 404);
        }

    }

    public function atualizaEtapaPedidoCompraDeFornecedor(Request $request, Response $response, $args = null)
    {

        try {

            // Cabeçalho de validação de usuário da API
            $needCodFornecedor = $this->tokenNeedCodFornecedor($request->getHeader('token')[0]);

            $fornecedoresVO = new FornecedoresVO();

            // se obritagoriedade ativa
            if ($needCodFornecedor) {
                if (empty($request->getHeader('identificador')[0])) {
                    throw new SequenceException("O campo código do fornecedor não foi informado na requisição.");
                } else {
                    $fornecedoresVO->identificador = $request->getHeader('identificador')[0];
                }
            }

            $fornecedores = new Fornecedores();
            $fornecedores->getAll($fornecedoresVO);

            if (getCounter($fornecedores->result) == 0) {
                throw new SequenceException("Fornecedor não encontrado. Verifique o identificador com o administrador do sistema.");
            }

            $vo = new PedidoComprasVO();
            $vo->codfornecedor = $fornecedores->get("codfornecedor");
            $vo->codpedidocompra = $request->getParam("codpedidocompra");

            if (empty($vo->codpedidocompra)) {
                throw new SequenceException("Informe o códido do pedido de compras.");
            }

            $model = new PedidoCompras();
            $model->listarDadosAMF($vo);

            if (getCounter($model->result) == 0) {
                throw new SequenceException("Pedido de Compras {$vo->codpedidocompra} não localizado.");
            }

            $relacaoEtapasPedidosCompraVO = new RelacaoEtapasPedidosCompraVO();
            $relacaoEtapasPedidosCompraVO->codpedidocompra = $vo->codpedidocompra;
            $relacaoEtapasPedidosCompraVO->codetapapedidocompra = $request->getParam("codetapapedidocompra");

            if (empty($relacaoEtapasPedidosCompraVO->codetapapedidocompra)) {
                throw new SequenceException("Informe o códido da etapa.");
            }

            if ($model->get("codetapapedidocompra") != $relacaoEtapasPedidosCompraVO->codetapapedidocompra) {
                (new RelacaoEtapasPedidosCompra())->insertNewBlock($relacaoEtapasPedidosCompraVO);
            }

            return $response->withJson(["success" => true, "msg" => "Etapa alterada com sucesso."]);

        } catch (SequenceException $e) {
            return $response->withJson(["success" => false, "msg" => $e->getMessage()], 404);
        }

    }

    public function exportSelectedToMarketplace(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            foreach ($this->body["items"] as $item) {

                $pedidoCompraVO = new PedidoComprasVO();
                $pedidoCompraVO->codpedidocompra = $this->getVal($item, 'codpedidocompra');

                (new GatewayMarketplace())->exportPurchaseOrderToMarketplace($gatewayMarketplaceVO, $pedidoCompraVO);
            }

            return $response->withJson(['success' => true, 'msg' => "Exportação realizada com sucesso"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function exportOneToMarketplace(Request $request, Response $response, $args = null)
    {

        try {

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            $pedidoCompraVO = new PedidoComprasVO();
            $pedidoCompraVO->codpedidocompra = $this->getVal($args, 'codpedidocompra');

            (new GatewayMarketplace())->exportPurchaseOrderToMarketplace($gatewayMarketplaceVO, $pedidoCompraVO);

            return $response->withJson(['success' => true, 'msg' => "Exportação realizada com sucesso"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function exportSelectedToMarketplaceSaleOrder(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            foreach ($this->body["items"] as $item) {

                $pedidoCompraVO = new PedidoComprasVO();
                $pedidoCompraVO->codpedidocompra = $this->getVal($item, 'codpedidocompra');

                (new GatewayMarketplace())->exportPurchaseOrderToMarketplace($gatewayMarketplaceVO, $pedidoCompraVO, "PV");
            }

            return $response->withJson(['success' => true, 'msg' => "Exportação realizada com sucesso"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function exportOneToMarketplaceSaleOrder(Request $request, Response $response, $args = null)
    {

        try {

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            $pedidoCompraVO = new PedidoComprasVO();
            $pedidoCompraVO->codpedidocompra = $this->getVal($args, 'codpedidocompra');

            (new GatewayMarketplace())->exportPurchaseOrderToMarketplace($gatewayMarketplaceVO, $pedidoCompraVO, "PV");

            return $response->withJson(['success' => true, 'msg' => "Exportação realizada com sucesso"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function syncStatusSelectedToMarketplace(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            foreach ($this->body["items"] as $item) {

                $pedidoCompraVO = new PedidoComprasVO();
                $pedidoCompraVO->codpedidocompra = $this->getVal($item, 'codpedidocompra');

                (new GatewayMarketplace())->syncPurchaseOrderToMarketplace($gatewayMarketplaceVO, $pedidoCompraVO);
            }

            return $response->withJson(['success' => true, 'msg' => "Exportação realizada com sucesso"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function syncStatusOneToMarketplace(Request $request, Response $response, $args = null)
    {

        try {

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            $pedidoCompraVO = new PedidoComprasVO();
            $pedidoCompraVO->codpedidocompra = $this->getVal($args, 'codpedidocompra');

            (new GatewayMarketplace())->syncPurchaseOrderToMarketplace($gatewayMarketplaceVO, $pedidoCompraVO);

            return $response->withJson(['success' => true, 'msg' => "Exportação realizada com sucesso"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function saveToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        try {
            $model = new PedidoCompras();
            $vo = $this->prepareVO($this->body, new PedidoComprasVO);

            // Verifica se existe o atributo cadastro na request, para inserir o cliente na base de dados
            if($vo->cadastro) {
                $cadastrosVO = new CadastrosFilterVO();
                $cadastrosVO->cpfcnpj = $this->getVal($vo->cadastro, "cpfcnpj");
                $cadastrosModel = new Cadastros();
                $cadastrosModel->getAll($cadastrosVO);
                
                $cadastrosVO = $this->prepareVO($vo->cadastro, new CadastrosVO);
                // dd(empty($cadastrosModel->result));

                if(empty($cadastrosModel->result)) {

                    $cadastrosVO->tipocadastro = Cadastros::TIPO_CADASTRO_CLIENTE;
                    $cadastrosVO->origem = Cadastros::ORIGEM_SEQUENCE;
                    $cadastrosVO->enderecos = [];

                    // CPF/CNPJ
                    $documentosVO = new DocumentosVO();

                    if ($cadastrosVO->tipopessoa == Cadastros::TIPO_PESSOA_FISICA) {
                        $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CPF;
                    }

                    if ($cadastrosVO->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA) {
                        $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CNPJ;
                    }

                    $documentosVO->numerodocumento = $this->getVal($vo->cadastro, 'cpfcnpj');

                    $cadastrosVO->documentos[] = $documentosVO;

                    // RG/IE
                    if (strlen($this->getVal($vo->cadastro, 'rgie')) > 0) {

                        $documentosVO = new DocumentosVO();

                        if ($cadastrosVO->tipopessoa == Cadastros::TIPO_PESSOA_FISICA) {
                            $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_RG;
                        }
    
                        if ($cadastrosVO->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA) {
                            $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_IE;
                        }

                        $documentosVO->numerodocumento = $this->getVal($vo->cadastro, 'rgie');

                        $cadastrosVO->documentos[] = $documentosVO;
                    }

                    // Forma contato
                    if (isset($this->body['formacontatos']) && getCounter($this->body['formacontatos']) > 0) {
                        for ($i = 0; $i < getCounter($this->body['formacontatos']); $i++) {
                            //$formasContatosVO = new FormasContatosVO();
                            $formasContatosVO = $this->prepareVO($this->body['formacontatos'][$i], new FormasContatosVO);
                            $formasContatosVO->tipocontato = FormasContatos::TIPO_CONTATO_COMERCIAL;
                            // operacao de inclusao ou update, se houver codigo do iten
                            $vo->formacontatos[] = $formasContatosVO;
                        }
                    }

                    // Forma contato
                    $formaContatoVO = new FormasContatosVO();
                    $formaContatoVO->nome = $this->getVal($vo->cadastro, 'nome');
                    $formaContatoVO->email = $this->getVal($vo->cadastro, 'email');
                    $formaContatoVO->telefone = $this->getVal($vo->cadastro, 'telefone');
                    $formaContatoVO->celular = $this->getVal($vo->cadastro, 'celular');
                    $formaContatoVO->tipocontato = FormasContatos::TIPO_CONTATO_PARTICULAR;

                    $cadastrosVO->formacontato = $formaContatoVO;

                    // Endereço
                    $cadastrosVO->enderecos = [$this->getVal($vo->cadastro, 'endereco')];

                } else {
                    $cadastrosVO->codcadastro = $cadastrosModel->get("codcadastro");
                }
            
                $cadastrosModel = new Cadastros();
                $cadastrosVO = $cadastrosModel->insertNewBlock($cadastrosVO);

                $vo->codcadastro = $cadastrosVO->codcadastro;

            }

            $vo->codpedidocompra = (int) $this->getVal($args, 'id');
            $vo->itens = $this->getVal($this->body, 'itens');

            $isInsert = empty($vo->codpedidocompra);

            $dados = $model->insertNewApi($vo);

            foreach ($vo->itens as $item) {
                $itemModel = new ProdutosPedidoCompras();
                
                $itemVO = $this->prepareVO($item, new ProdutosPedidoComprasVO);
                $itemVO->codpedidocompra = $vo->codpedidocompra;

                if(empty($itemVO->codproduto)) {

                    // Busca pelo sku caso o codproduto não seja passado
                    if($itemVO->sku) {

                        $produtosVO = new ProdutosVO();
                        $produtosVO->sku = $itemVO->sku;

                        $produtosModel = new Produtos();
                        $produtosModel->getAll($produtosVO);

                        if(empty($produtosModel->result)) {
                            throw new SequenceException("O SKU " . $itemVO->sku . " não existe na base de produtos");
                        }
                        
                        $itemVO->codproduto = $produtosModel->get("codproduto");

                    } else {
                        throw new SequenceException("Você precisa informar o SKU ou o código do produto dos itens deste pedido");
                    }

                }

                $id = $itemModel->insertNew($itemVO);
            }

            $this->calculaTotaisItem($vo->codpedidocompra);

            if ($isInsert) {
                $relacaoEtapasPedidos = new RelacaoEtapasPedidosCompra();
                $relacaoEtapasPedidos->insertNewStageDefault($vo->codpedidocompra);
            }

            // Salva o protocolo
            // if(!empty($this->getVal($this->body, "idexterno"))) {
                
            //     // Salva o ID na tabela de status
            //     $statusEnvioApiVO = new StatusEnviosApiVO();
            //     $statusEnvioApiVO->protocolo = $this->getVal($this->body, "idexterno");
            //     $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
            //     $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
            //     $statusEnvioApiVO->mensagem = "Salvo com sucesso";
            //     $statusEnvioApiVO->status = StatusEnviosApi::status_ok;
            //     $statusEnvioApiVO->codpedidocompra = $vo->codpedidocompra;

            //     $statusEnvioApiModel = new StatusEnviosApi();
            //     $statusEnvioApiModel->deleteByCodPedidoCompra($statusEnvioApiVO); // Apaga os status antidgos do pedido (caso já tenha sido enviado mas retornou erro)
            //     $statusEnvioApiModel->insertNew($statusEnvioApiVO);
            // }


            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $vo->codpedidocompra), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

}

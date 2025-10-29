<?php

use Slim\Http\Request;
use Slim\Http\Response;

class FaturamentosController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new Faturamentos();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new FaturamentosVO))[0];
        $total = $totalData->count;
        $pages = ceil($total /  $this->total_rows);

        $order = ["id", "cliente", "loja", "tiponota", "naturezaoperacao", "numeronf", "dataemissao", "datasaida"];
        $model->listarDadosAMF($this->setVO($request, new FaturamentosVO, $order,  $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valortotalnotatotal" => $totalData->valortotalnotatotal
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new FaturamentosVO();
        $vo->codfaturamento = $this->getVal($args, 'id');
        
        $model = new Faturamentos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $this->initControllers($request, $response);
        
        try {
            $vo = $this->prepareVO($this->body, new FaturamentosVO);

            $this->validator->addField($vo->numeronf, "Número")->required();
            $this->validator->addField($vo->tiponota, "Tipo")->required();
            $this->validator->addField($vo->dataemissao, "Data Emissão")->required();
            $this->validator->addField($vo->codloja, "Loja")->required();
            $this->validator->addField($vo->codcliente, "Cliente")->required();
            $this->validator->addField($vo->codendereco, "Endereço")->required();
            $this->validator->validateAll();

            $model = new Faturamentos();
            $vo = $model->insertNewBlock($vo);
            $data = array('success' => true, 'msg' => "Faturamento cadastrado com sucesso.", 'id' => $vo->codfaturamento);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args = null) {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null) {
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

    private function removeItem($id) {

        $vo = new FaturamentosVO();
        $vo->codfaturamento = $id;

        $model = new Faturamentos();
        $model->excluir($vo);

    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new FaturamentosVO();
                $vo->codfaturamento = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Faturamentos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new FaturamentosVO();
                $vo->codfaturamento = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Faturamentos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function importInvoicesFromMarketplace(Request $request, Response $response, $args = null) {
        try {
            
            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');
            
            (new GatewayMarketplace())->importInvoicesFromMarketplace($gatewayMarketplaceVO);

            return $response->withJson(['success' => true, 'msg' => "Importação realizada com sucesso"], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => "Não foi possível executar a ação. " . $e->getMessage()], 400);
        }
    }

    public function getListToApi(Request $request, Response $response, $args = null) {
        $model = new Faturamentos();
        
        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $total = $model->countDataToApi($this->setVOForCountToApi($request, new FaturamentosVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, new FaturamentosVO, $currentPage);

        $model->listarDadosToApi($vo);

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);
    }

    public function getOneToApi(Request $request, Response $response, $args) {

        $vo = new FaturamentosVO();
        $vo->codfaturamento = $this->getVal($args, 'id');
        $model = new Faturamentos();
        $model->listarDadosToApi($vo);

        $produtosVO = new ProdutosFaturamentosVO();
        $produtosVO->codfaturamento = $this->getVal($args, 'id');
        $produtosModel = new ProdutosFaturamentos();
        $produtosModel->listarDadosApi($produtosVO);

        $model->set("itens", $produtosModel->result);

        return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);
    }


    public function getOneByReferenceToApi(Request $request, Response $response, $args) {

        try{

            $vo = new FaturamentosVO();
            $vo->referencia = $this->getVal($args, 'referencia');

            $model = new Faturamentos();
            $model->listarDadosToApi($vo);

            if(getCounter($model->result) == 0){
                throw new SequenceException("Registro {$vo->referencia} não encontrado");
            }

            $produtosVO = new ProdutosFaturamentosVO();
            $produtosVO->codfaturamento = $model->get("codfaturamento");

            $produtosModel = new ProdutosFaturamentos();
            $produtosModel->listarDadosApi($produtosVO);

            $model->set("itens", $produtosModel->result);

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    // Itens
    public function getListItens(Request $request, Response $response, $args = null) {

        $vo = new ProdutosFaturamentosVO();
        $vo->codfaturamento = $this->getVal($args, 'codfaturamento');

        $model = new ProdutosFaturamentos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
        
    }

    public function getOneItens(Request $request, Response $response, $args = null) {
        $vo = new ProdutosFaturamentosVO();
        $vo->codfaturamento = $this->getVal($args, 'codfaturamento');
        $vo->codprodutofaturamento = $this->getVal($args, 'codprodutofaturamento');

        $model = new ProdutosFaturamentos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveItens(Request $request, Response $response) {
        $body = $request->getParsedBody();

        try {
            $model = new ProdutosFaturamentos();
            $vo = $this->prepareVO($body, new ProdutosFaturamentosVO);
            $id = $model->insertNewBlock($vo);

            // $this->calculaTotaisItem($vo->codfaturamento);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codfaturamento' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeItens(Request $request, Response $response, $args = null) {
        try {
            $vo = new ProdutosFaturamentosVO();
            $vo->codprodutofaturamento = $this->getVal($args, 'codprodutofaturamento');

            $model = new ProdutosFaturamentos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiItens(Request $request, Response $response, $args = null) {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosFaturamentosVO();
                $vo->codprodutofaturamento = $this->getVal($item, 'codprodutofaturamento');

                $model = new ProdutosFaturamentos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function exportSelectedToMarketplace(Request $request, Response $response, $args = null) {
        
        $this->initControllers($request, $response);

        try {

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            foreach ($this->body["items"] as $item) {
                
                $faturamentoVO = new FaturamentosVO();
                $faturamentoVO->codfaturamento = $this->getVal($item, 'codfaturamento');

                (new GatewayMarketplace())->exportInvoiceToMarketplace($gatewayMarketplaceVO, $faturamentoVO);
            }

            return $response->withJson(['success' => true, 'msg' => "Exportação realizada com sucesso"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function exportOneToMarketplace(Request $request, Response $response, $args = null) {

        try {

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            $faturamentoVO = new FaturamentosVO();
            $faturamentoVO->codfaturamento = $this->getVal($args, 'codfaturamento');
            
            (new GatewayMarketplace())->exportInvoiceToMarketplace($gatewayMarketplaceVO, $faturamentoVO);

            return $response->withJson(['success' => true, 'msg' => "Exportação realizada com sucesso"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    // private function calculaTotaisItem($codfaturamento) {

    //     $vo = new ProdutosFaturamentosVO();
    //     $vo->codfaturamento = $codfaturamento;
    //     $model = new ProdutosFaturamentos();
    //     $model->listarDadosAMF($vo);

    //     $pedidoVO = new FaturamentosVO();
    //     $pedidoVO->codfaturamento = $codfaturamento;
    //     $pedidoModel = new Faturamentos();
    //     $pedidoModel->listarDadosAMF($pedidoVO);
    //     $pedido = $pedidoModel->result[0];

    //     $pedido->valortotal = 0;
    //     $pedido->valorseguro = 0;
    //     $pedido->valorfrete = 0;
    //     $pedido->valordespesa = 0;
    //     $pedido->valordesconto = 0;
    //     $pedido->valorfinal = 0;

    //     foreach($model->result as $item) {
    //         $pedido->valortotal += $item->valortotal;
    //         $pedido->valorseguro += $item->valorseguro;
    //         $pedido->valorfrete += $item->valorfrete;
    //         $pedido->valordespesa += $item->valordespesa;
    //         $pedido->valordesconto += $item->valordesconto;
    //         $pedido->valorfinal += $item->valortotalcomdesconto;
    //     }

    //     $pedidoModel->insertNewBlock($this->prepareVO($pedido, new FaturamentosVO));
        
    // }

    public function getPreview(Request $request, Response $response, $args = null)
    {

        try {

            $gatewayVO = new GatewayMarketplaceVO();
            $gatewayVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            $vo = new FaturamentosVO();
            $vo->numeronf = $request->getParam("numeronf");
            $vo->emissaoinicial = $request->getParam("emissaoinicial");
            $vo->emissaofinal = $request->getParam("emissaofinal");
            $vo->situacao = $request->getParam("situacao");
            $vo->offset = $request->getParam("offset");
            $vo->dispensarfaturamentosimportados = $request->getParam("dispensarfaturamentosimportados");
            
            $model = new Faturamentos();
            $data = $model->getPreview($vo, $gatewayVO);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function saveFromPreview(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {

            foreach ($this->body as $item) {
                $gatewayVO = new GatewayMarketplaceVO();
                $gatewayVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

                $vo = new FaturamentosVO();
                $vo->idexterno = $item;

                $model = new Faturamentos();
                $model->downloadFromPreview($vo, $gatewayVO);

                $data = array('success' => true, 'msg' => "Importado com sucesso");
            }

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

}
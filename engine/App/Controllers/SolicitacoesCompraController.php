<?php

use Slim\Http\Request;
use Slim\Http\Response;

class SolicitacoesCompraController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new SolicitacoesCompra();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new SolicitacoesCompraVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "loja", "cliente", "datasolicitacao", "descricao"];
        $model->listarDadosAMF($this->setVO($request, new SolicitacoesCompraVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new SolicitacoesCompraVO();
        $vo->codsolicitacaocompra = $this->getVal($args, 'id');

        $model = new SolicitacoesCompra();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new SolicitacoesCompraVO);

            $this->validator->validateAllByConfig($vo, "solicitacoescompra", (empty($vo->codsolicitacaocompra) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new SolicitacoesCompra();
            $id = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Solicitação cadastrada com sucesso.", 'id' => $id);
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
        $vo = new SolicitacoesCompraVO();
        $vo->codsolicitacaocompra = $id;

        $model = new SolicitacoesCompra();
        $model->excluir($vo);
    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        try {
            $model = new SolicitacoesCompra();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, new SolicitacoesCompraVO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new SolicitacoesCompraVO, $currentPage);

            $model->listarDadosToApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new SolicitacoesCompraVO();
            $vo->codsolicitacaocompra = (int) $this->getVal($args, 'id');

            $model = new SolicitacoesCompra();
            $model->listarDadosToApi($vo);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function saveToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $model = new SolicitacoesCompra();
            $vo = $this->prepareVO($this->body, new SolicitacoesCompraVO);
            $vo->codsolicitacaocompra = (int) $this->getVal($args, 'id');

            $dados = $model->insertNewApi($vo);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $vo->codsolicitacaocompra), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function createOrderMultiple(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            // Consulta solicitação
            $vo = new SolicitacoesCompraVO();
            $vo->codsolicitacaocompra = $this->getVal($this->body["items"][0], 'id');
            $model = new SolicitacoesCompra();
            $model->listarDadosAMF($vo);

            $total = 0;

            // Cria o pedido
            $pedidoVO = new PedidoComprasVO();
            $pedidoVO->codfornecedor = $this->getValParameter("fornpadraoprod");
            $pedidoVO->codcadastro = $model->get("codcliente");
            $pedidoVO->codloja = $model->get("codloja");
            $pedidoVO->dataemissao = $this->getDate("Y-m-d");
            $pedidoVO->horaemissao = $this->getDate("H:i:s");

            $pedidoModel = new PedidoCompras();
            $dados = $pedidoModel->insertNew($pedidoVO);

            foreach ($this->body["items"] as $item) {
                $vo = new SolicitacoesCompraVO();
                $vo->codsolicitacaocompra = $this->getVal($item, 'id');
                $model = new SolicitacoesCompra();
                $model->listarDadosAMF($vo);

                // Insere os itens
                $itemVO = new ProdutosPedidoComprasVO();
                $itemVO->codpedidocompra = $dados->codpedidocompra;
                $itemVO->codsolicitacaocompra = $model->get("codsolicitacaocompra");
                $itemVO->codproduto = $this->getValParameter("codprodutopadraocheckinmercadoria");
                $itemVO->descricaoauxiliar = $model->get("descricao");
                $itemVO->quantidade = $model->get("quantidade");
                $itemVO->valorunitario = $model->get("valorunitario");
                $itemVO->valortotal = $model->get("valortotal");
                $itemVO->valortotalcomdesconto = $model->get("valortotal");
                $itemVO->observacoes = "Cor:" . $model->get("cor") . "\nTamanho:" . $model->get("tamanho") . "\nMarca:" . $model->get("marca") . "\nLink:" . $model->get("linkreferencia") . "\nObservações:" . $model->get("observacoes");

                $itemModel = new ProdutosPedidoCompras();
                $id = $itemModel->insertNew($itemVO);

                $total += $model->get("valortotal");
            }

            // Totais
            $pedidoVO->valortotal = $total;
            $pedidoVO->valorfinal = $total;
            $pedidoModel->insertNew($pedidoVO);

            return $response->withJson(['success' => true, 'msg' => "Criação de pedido realizada com sucesso", 'id' => $dados->codpedidocompra], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function createOrder(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new SolicitacoesCompraVO();
            $vo->codsolicitacaocompra = $this->getVal($args, 'id');
            $model = new SolicitacoesCompra();
            $model->listarDadosAMF($vo);

            $total = 0;

            // Cria o pedido
            $pedidoVO = new PedidoComprasVO();
            $pedidoVO->codfornecedor = $this->getValParameter("fornpadraoprod");
            $pedidoVO->codcadastro = $model->get("codcliente");
            $pedidoVO->codloja = $model->get("codloja");
            $pedidoVO->dataemissao = $this->getDate("Y-m-d");
            $pedidoVO->horaemissao = $this->getDate("H:i:s");

            $pedidoModel = new PedidoCompras();
            $dados = $pedidoModel->insertNew($pedidoVO);

            // Insere os itens
            $itemVO = new ProdutosPedidoComprasVO();
            $itemVO->codpedidocompra = $dados->codpedidocompra;
            $itemVO->codsolicitacaocompra = $model->get("codsolicitacaocompra");
            $itemVO->codproduto = $this->getValParameter("codprodutopadraocheckinmercadoria");
            $itemVO->descricaoauxiliar = $model->get("descricao");
            $itemVO->quantidade = $model->get("quantidade");
            $itemVO->valorunitario = $model->get("valorunitario");
            $itemVO->valortotal = $model->get("valortotal");
            $itemVO->valortotalcomdesconto = $model->get("valortotal");
            $itemVO->observacoes = "Cor :" . $model->get("cor") . "\nTamanho: " . $model->get("tamanho") . "\nMarca: " . $model->get("marca") . "\nLink: " . $model->get("linkreferencia") . "\nObservações: " . $model->get("observacoes");

            $total = $model->get("valortotal");

            $itemModel = new ProdutosPedidoCompras();
            $id = $itemModel->insertNew($itemVO);

            // Totais
            $pedidoVO->valortotal = $total;
            $pedidoVO->valorfinal = $total;
            $pedidoModel->insertNew($pedidoVO);

            return $response->withJson(['success' => true, 'msg' => "Criação de pedido realizada com sucesso", 'id' => $dados->codpedidocompra], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function removeToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $vo = new SolicitacoesCompraVO();
            $vo->codsolicitacaocompra = (int) $this->getVal($args, 'id');

            $model = new SolicitacoesCompra();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

}

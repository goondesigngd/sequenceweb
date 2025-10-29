<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EtapasPedidosCompraController extends Controller {

    public function getList(Request $request, Response $response, $args = null) {
        $model = new EtapasPedidosCompra();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new EtapasPedidosCompraVO))[0]->count;
        $pages = ceil($total /  $this->total_rows);

        $order = ["id", "descricao", "titulo", "sequencia"];
        $model->listarDadosAMF($this->setVO($request, new EtapasPedidosCompraVO, $order,  $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new EtapasPedidosCompraVO();
        $vo->codetapapedidocompra = $this->getVal($args, 'id');
        
        $model = new EtapasPedidosCompra();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $this->initControllers($request, $response);
        
        try {
            $model = new EtapasPedidosCompra();
            $id = $model->insertNew($this->prepareVO($this->body, new EtapasPedidosCompraVO));
            $data = array('success' => true, 'msg' => "Etapa cadastrada com sucesso.", 'id' => $id);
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
        $vo = new EtapasPedidosCompraVO();
        $vo->codetapapedidocompra = $id;

        $model = new EtapasPedidosCompra();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EtapasPedidosCompraVO();
                $vo->codetapapedidocompra = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new EtapasPedidosCompra();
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

                $vo = new EtapasPedidosCompraVO();
                $vo->codetapapedidocompra = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new EtapasPedidosCompra();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function getAllToApi(Request $request, Response $response, $args = null) {
        $model = new EtapasPedidosCompra();
        
        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $total = $model->countDataToApi($this->setVOForCountToApi($request, new EtapasPedidosCompraVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, new EtapasPedidosCompraVO, $currentPage);

        $model->listarDadosToApi($vo);

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);
    }

}

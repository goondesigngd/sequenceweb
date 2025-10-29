<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EtapasPedidosGatewayMarketplaceController extends Controller {

    public function getList(Request $request, Response $response, $args = null) {
        $model = new EtapasPedidosGatewayMarketplace();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new EtapasPedidosGatewayMarketplaceVO))[0]->count;
        $pages = ceil($total /  $this->total_rows);

        $order = ["id", "etapa", "gateway"];
        $model->listarDadosAMF($this->setVO($request, new EtapasPedidosGatewayMarketplaceVO, $order,  $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new EtapasPedidosGatewayMarketplaceVO();
        $vo->codetapapedidogatewaymarketplace = $this->getVal($args, 'id');
        
        $model = new EtapasPedidosGatewayMarketplace();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $this->initControllers($request, $response);
        
        try {
            $model = new EtapasPedidosGatewayMarketplace();
            $id = $model->insertNew($this->prepareVO($this->body, new EtapasPedidosGatewayMarketplaceVO));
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
        $vo = new EtapasPedidosGatewayMarketplaceVO();
        $vo->codetapapedidogatewaymarketplace = $id;

        $model = new EtapasPedidosGatewayMarketplace();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EtapasPedidosGatewayMarketplaceVO();
                $vo->codetapapedidogatewaymarketplace = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new EtapasPedidosGatewayMarketplace();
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

                $vo = new EtapasPedidosGatewayMarketplaceVO();
                $vo->codetapapedidogatewaymarketplace = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new EtapasPedidosGatewayMarketplace();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

}

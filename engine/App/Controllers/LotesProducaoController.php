<?php

use Slim\Http\Request;
use Slim\Http\Response;

class LotesProducaoController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new LotesProducao();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new LotesProducaoVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "numerolote"];
        $model->listarDadosAMF($this->setVO($request, new LotesProducaoVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new LotesProducaoVO();
        $vo->codloteproducao = $this->getVal($args, 'id');
        
        $model = new LotesProducao();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $this->initControllers($request, $response);
        
        try {
            $vo = $this->prepareVO($this->body, new LotesProducaoVO);

            $this->validator->addField($vo->numerolote, "Número Lote")->required();
            $this->validator->validateAll();

            $model = new LotesProducao();
            $id = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Status cadastrado com sucesso.", 'id' => $id);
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
        $vo = new LotesProducaoVO();
        $vo->codloteproducao = $id;

        $model = new LotesProducao();
        $model->excluir($vo);
    }

}

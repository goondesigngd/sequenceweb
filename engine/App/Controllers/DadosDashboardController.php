<?php

use Slim\Http\Request;
use Slim\Http\Response;

class DadosDashboardController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new DadosDashboard();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new DadosDashboardVO();
        $vo->coddadodashboard = $this->getVal($args,'id');
        
        $model = new DadosDashboard();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $body = $request->getParsedBody();
        
        try {
            $model = new DadosDashboard();
            $id = $model->insertNew($this->prepareVO($body, new DadosDashboardVO));
            $data = array('success' => true, 'msg' => "Dado de dashboard cadastrado com sucesso.", 'id' => $id);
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
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    private function removeItem($id) {
        $vo = new DadosDashboardVO();
        $vo->coddadodashboard = $id;

        $model = new DadosDashboard();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new DadosDashboardVO();
                $vo->coddadodashboard = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new DadosDashboard();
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

                $vo = new DadosDashboardVO();
                $vo->coddadodashboard = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new DadosDashboard();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null) {
        $vo = new DadosDashboardVO();
        $vo->limite = 1000;

        if(!is_null($request->getParam("pag")) && $request->getParam("pag") > 0) {
            if (!is_null($limit)) {
                $vo->limite = $limit;
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "tipo", "nome","ordem"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("id");
        }

        // if (!is_null($request->getParam("typeorder")) && in_array($request->getParam("typeorder"), ["asc", "desc"])) {
        //     $vo->typeorder = $request->getParam("typeorder");
        // } else {
        //     $vo->typeorder = "asc";
        // }

        if (!is_null($request->getParam("id"))) {
            $vo->coddadodashboard = $request->getParam("id");
        }

        if (!is_null($request->getParam("nome"))) {
            $vo->nome = $request->getParam("nome");
        }

        if (!is_null($request->getParam("tipo"))) {
            $vo->tipo = $request->getParam("tipo");
        }

        if (!is_null($request->getParam("ordem"))) {
            $vo->ordem = $request->getParam("ordem");
        }
        
        return $vo;
    }

}

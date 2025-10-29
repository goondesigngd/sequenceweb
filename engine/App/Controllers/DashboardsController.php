<?php

use Slim\Http\Request;
use Slim\Http\Response;

class DashboardsController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new Dashboards();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new DashboardsVO();
        $vo->coddashboard = $this->getVal($args,'id');
        
        $model = new Dashboards();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        
        $body = $request->getParsedBody();
        
        try {
            
            $vo = $this->prepareVO($body, new DashboardsVO);

            $model = new Dashboards();
            $vo = $model->insertNew($vo);

            // Dados
            $relacoesDashboardDadosVO = new RelacoesDashboardDadosVO();
            $relacoesDashboardDadosVO->coddashboard = $vo->coddashboard;

            $relacoesDashboardDados = new RelacoesDashboardDados();
            $relacoesDashboardDados->excluirPorDado($relacoesDashboardDadosVO);
        
            if(getCounter($vo->dados) > 0){
                foreach($vo->dados as $coddadodashboard) {

                    $relacoesDashboardDadosVO = new RelacoesDashboardDadosVO();
                    $relacoesDashboardDadosVO->coddashboard = $vo->coddashboard;
                    $relacoesDashboardDadosVO->coddadodashboard = $coddadodashboard;

                    $relacoesDashboardDados = new RelacoesDashboardDados();
                    $relacoesDashboardDados->insertDados($relacoesDashboardDadosVO);

                }
            }

            $data = array('success' => true, 'msg' => "Dashboard cadastrado com sucesso.", 'id' => $vo->coddashboard);
            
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
        $vo = new DashboardsVO();
        $vo->coddashboard = $id;

        $model = new Dashboards();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new DashboardsVO();
                $vo->coddashboard = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Dashboards();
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

                $vo = new DashboardsVO();
                $vo->coddashboard = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Dashboards();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null) {
        $vo = new DashboardsVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "descricao"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("id");
        }

        if (!is_null($request->getParam("typeorder")) && in_array($request->getParam("typeorder"), ["asc", "desc"])) {
            $vo->typeorder = $request->getParam("typeorder");
        } else {
            $vo->typeorder = "asc";
        }

        if (!is_null($request->getParam("id"))) {
            $vo->coddashboard = $request->getParam("id");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }
        
        return $vo;
    }
	
	// Dados
    public function getListDados(Request $request, Response $response, $args = null) {
        
        $pages = 1;
        $vo = new RelacoesDashboardDadosVO();
        $vo->coddashboard = $this->getVal($args,'coddashboard');
        
        $model = new RelacoesDashboardDados();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOneDados(Request $request, Response $response, $args = null) {
        $vo = new RelacoesDashboardDadosVO();
        $vo->coddashboard = $this->getVal($args,'coddashboard');
        $vo->codcodrelacaodashboarddado = $this->getVal($args,'codcodrelacaodashboarddado');

        $model = new RelacoesDashboardDados();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveDados(Request $request, Response $response) {
        $body = $request->getParsedBody();
        
        try {
            $model = new RelacoesDashboardDados();
            $vo = $this->prepareVO($body, new RelacoesDashboardDadosVO);
            
            if(is_null($vo->codcodrelacaodashboarddado)) {
                $id = $model->insertDados($vo);
            } else {
                $id = $model->updateDados($vo);
            }

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codpublicacao' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeDados(Request $request, Response $response, $args = null) {
        try {
            $vo = new RelacoesDashboardDadosVO();
            $vo->codcodrelacaodashboarddado = $this->getVal($args, 'codcodrelacaodashboarddado');
    
            $model = new RelacoesDashboardDados();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

}

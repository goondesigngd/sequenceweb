<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ComissoesOrdemServicosController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response) {
        
        $model = new ComissoesOrdemServicos();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new ComissoesOrdemServicosVO))[0]->count;

        //$this->total_rows = 5;

        $pages = ceil($total / $this->total_rows);

        $order = [];

        $model->getAll($this->setVO($request, new ComissoesOrdemServicosVO, $order, $this->total_rows));

       // dd($model->result);

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);

    }

    public function gerar(Request $request, Response $response) {
        
        $this->initControllers($request);
    
        try {
            
            $comissoesOrdemServicosVO = new ComissoesOrdemServicosVO();
            $comissoesOrdemServicosVO->selects = $request->getParam("items");

            $comissoesOrdemServicos = new ComissoesOrdemServicos();
            $comissoesOrdemServicos->gerarCommissoes($comissoesOrdemServicosVO);

            $data = array('success' => true, 'msg' => "Comissoes geradas com sucesso");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }
    
    public function getListGeradas(Request $request, Response $response, $args = null) {
        $model = new ComissoesGeradasOrdemServicos();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new ComissoesGeradasOrdemServicosVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "codordemservico", "colaborador", "produto", "datageracao"];
        $model->listarDadosAMF($this->setVO($request, new ComissoesGeradasOrdemServicosVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOneGeradas(Request $request, Response $response, $args = null) {
        $vo = new ComissoesGeradasOrdemServicosVO();
        $vo->codcomissaoordemservico = $this->getVal($args, 'id');
        
        $model = new ComissoesGeradasOrdemServicos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function marcarComoAberto(Request $request, Response $response, $args = null) {
        $this->initControllers($request, $response);
        
        try {
            $vo = new ComissoesGeradasOrdemServicosVO();
            $vo->codcomissaoordemservico = $this->getVal($args, 'id');
            $vo->posicao = 1; 

            $model = new ComissoesGeradasOrdemServicos();
            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Marcação realizada com sucesso.", 'id' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function marcarComoFechado(Request $request, Response $response, $args = null) {
        $this->initControllers($request, $response);
        
        try {
            $vo = new ComissoesGeradasOrdemServicosVO();
            $vo->codcomissaoordemservico = $this->getVal($args, 'id');
            $vo->posicao = 2; 

            $model = new ComissoesGeradasOrdemServicos();
            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Marcação realizada com sucesso.", 'id' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }


    public function removeMultiComissoesGeradas(Request $request, Response $response, $args = null)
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

    public function removeComissoesGeradas(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    private function removeItem($id)
    {
        $vo = new ComissoesGeradasOrdemServicosVO();
        $vo->codcomissaoordemservico = $id;

        $modal = new ComissoesGeradasOrdemServicos();
        $modal->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ComissoesGeradasOrdemServicosVO();
                $vo->codcomissaoordemservico = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new ComissoesGeradasOrdemServicos();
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

                $vo = new ComissoesGeradasOrdemServicosVO();
                $vo->codcomissaoordemservico = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new ComissoesGeradasOrdemServicos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function marcarSelecionadosComoAberto(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new ComissoesGeradasOrdemServicosVO();
                $vo->codcomissaoordemservico = $this->getVal($item, 'id');
                $vo->posicao = 1; 

                $model = new ComissoesGeradasOrdemServicos();
                $id = $model->insertNew($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Marcações realizadas com sucesso."), 200);
    }

    public function marcarSelecionadosComoFechado(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new ComissoesGeradasOrdemServicosVO();
                $vo->codcomissaoordemservico = $this->getVal($item, 'id');
                $vo->posicao = 2; 

                $model = new ComissoesGeradasOrdemServicos();
                $id = $model->insertNew($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Marcações realizadas com sucesso."), 200);
    }

}

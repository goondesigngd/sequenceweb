<?php

use Slim\Http\Request;
use Slim\Http\Response;

class PacotesController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new Pacotes();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new PacotesVO();
        $vo->codpacote = $this->getVal($args,'id');
        
        $model = new Pacotes();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $body = $request->getParsedBody();
        
        try {
            $model = new Pacotes();
            $id = $model->insertNew($this->prepareVO($body, new PacotesVO));
            $data = array('success' => true, 'msg' => "Pacote cadastrado com sucesso.", 'id' => $id);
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
        $vo = new PacotesVO();
        $vo->codpacote = $id;

        $model = new Pacotes();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new PacotesVO();
                $vo->codpacote = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Pacotes();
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

                $vo = new PacotesVO();
                $vo->codpacote = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Pacotes();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null) {
        $vo = new PacotesVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "maximofuncionarios", "descricao", "tipo"])) {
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
            $vo->codpacote = $request->getParam("id");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("codtipopacote"))) {
            $vo->codtipopacote = $request->getParam("codtipopacote");
        }
        
        return $vo;
	}

    /* to API */
    public function listToApi(Request $request, Response $response)
    {

       try {
            $this->initApiValidations($request, $response);
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $pacotesVO = new PacotesVO();
            $pacotesVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $pacotesVO->codtipopacote = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codtipopacote");
            
            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $pacotesVO->ordem[$key] = strip_tags($value);
                }
            }

            $pacotes = new Pacotes();
            $pacotes->listarDadosAMF($pacotesVO);

            $result = [];

            foreach($pacotes->result as $pacote) {
                $planosVO = new PlanosVO();
                $planosVO->codpacote = $pacote->codpacote;
                $planosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");

                $planos = new Planos();
                $planos->listarDadosAMF($planosVO);

                $pacote->planos  = $planos->result;

                array_push($result, $pacote);
            }

            $this->data = $this->getDataResponseClient(["result" => $result]);
            
        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }
        return $response->withJson($this->data, 200);

    }

}

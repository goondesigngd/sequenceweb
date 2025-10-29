<?php

use Slim\Http\Request;
use Slim\Http\Response;

class GruposProdutos2Controller extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new GrupoProdutos2();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new GrupoProdutos2VO();
        $vo->codgrupo2 = $this->getVal($args,'id');
        
        $model = new GrupoProdutos2();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $body = $request->getParsedBody();
        
        try {
            $model = new GrupoProdutos2();
            $vo = $model->insertNewGrupos($this->prepareVO($body, new GrupoProdutos2VO));
            $data = array('success' => true, 'msg' => "Grupo cadastrado com sucesso.", 'id' => $vo->codgrupo2);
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
        $vo = new GrupoProdutos2VO();
        $vo->codgrupo2 = $id;

        $model = new GrupoProdutos2();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new GrupoProdutos2VO();
                $vo->codgrupo2 = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new GrupoProdutos2();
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

                $vo = new GrupoProdutos2VO();
                $vo->codgrupo2 = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new GrupoProdutos2();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null) {
        $vo = new GrupoProdutos2VO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "ordenacao", "stylemenu", "desc1", "descricao"])) {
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
            $vo->codgrupo2 = $request->getParam("id");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("codgruposuperior"))) {
            $vo->codgruposuperior = $request->getParam("codgruposuperior");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }
        
        return $vo;
    }
    

    /**
     * Lista de grupos de produtos para API
     */
    public function lista(Request $request, Response $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao aobjeto VO
             */
            $grupoProdutos2VO = new GrupoProdutos2VO();
            $grupoProdutos2VO->codloja = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $grupoProdutos2VO->codgrupo1 = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo1");
            $grupoProdutos2VO->codgrupo2 = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo2");
            // $grupoProdutos2VO->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
            $grupoProdutos2VO->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $grupoProdutos2VO->ordem[$key] = strip_tags($value);
                }

            }

            if (isset($this->json_parsed->filter_params->conditions)) {

                foreach ($this->json_parsed->filter_params->conditions as $key => $value) {
                    $grupoProdutos2VO->sqlcondition[] = strip_tags($value);
                }

            }

            $grupoProdutos2 = new GrupoProdutos2();
            $grupoProdutos2->getGroupToApi($grupoProdutos2VO);

            $this->data = $this->paginations($grupoProdutos2->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }


}

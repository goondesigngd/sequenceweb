<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ParametrosController extends Controller
{

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function save(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $model = new Parametros();

            $model->insertNewBlock($this->prepareVO($this->body, new ParametrosVO()));

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new Parametros();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new ParametrosVO();
        $vo->codparametro = $this->getVal($args, 'id');

        $model = new Parametros();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function getOneByName(Request $request, Response $response, $args = null)
    {
        $vo = new ParametrosVO();
        $vo->parametro = $this->getVal($args, 'nome');

        $model = new Parametros();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function getOneByChave(Request $request, Response $response, $args = null)
    {
        $vo = new ParametrosVO();
        $vo->chave = $this->getVal($args, 'chave');

        $model = new Parametros();
        $model->getAll($vo);

        return $response->withJson($model->result, 200);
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

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ParametrosVO();
                $vo->codparametro = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Parametros();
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

                $vo = new ParametrosVO();
                $vo->codparametro = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Parametros();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null)
    {
        $vo = new ParametrosVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "descricao", "parametro"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("parametro");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("parametro"))) {
            $vo->parametro = $request->getParam("parametro");
        }

        if (!is_null($request->getParam("chave"))) {
            $vo->chave = $request->getParam("chave");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codparametro = $request->getParam("id");
        }

        if (!is_null($request->getParam("tipo"))) {
            $vo->tipo = $request->getParam("tipo");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new ParametrosVO();
        $vo->codparametro = $id;

        $modal = new Parametros();
        $modal->excluir($vo);
    }

}

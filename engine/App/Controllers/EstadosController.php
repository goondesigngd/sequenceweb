<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EstadosController extends Controller
{

    /* Lista lojas para API */
    public function lista(Request $request, Response $response)
    {

        //$embaralhar = false;
        //$just_count = false;

        try {
            $this->initApiValidations($request, $response);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $estadosVO = new EstadosVO();
            $estadosVO->codestado = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codestado");
            $estadosVO->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
            $estadosVO->codigouf = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codigouf");
            $estadosVO->sigla = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sigla");

            // havendo filtro, busca uma proxima vez com o fitro
            $estadosVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $estadosVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $estadosVO -> offset;
            $estadosVO->offset = $estadosVO->offset > 0 ? ($estadosVO->offset - 1) * $estadosVO->limite : 0;

            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $estadosVO->ordem[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->conditions)) {

                foreach ($this->json_parsed->filter_params->conditions as $key => $value) {
                    $estadosVO->sqlcondition[] = strip_tags($value);
                }
            }

            $modelEstados = new Estados();
            $modelEstados->getStatesToApi($estadosVO);

            $this->data = $this->paginations($modelEstados->result);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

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

            $model = new Estados();

            $model->insertNewBlock($this->prepareVO($this->body, new EstadosVO));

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

        $model = new Estados();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new EstadosVO();
        $vo->codestado = $this->getVal($args, 'id');

        $model = new Estados();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function getOneBySigla(Request $request, Response $response, $args = null)
    {
        $vo = new EstadosVO();
        $vo->sigla = $this->getVal($args, 'sigla');

        $model = new Estados();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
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

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EstadosVO();
                $vo->codestado = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Estados();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EstadosVO();
                $vo->codestado = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Estados();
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
        $vo = new EstadosVO();
        $vo->limite = 50;

        if (!is_null($request->getParam("pag"))) {

            if (!is_null($limit)) {
                $vo->limite = $limit;
            }

            $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "descricao", "sigla"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("descricao");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("sigla"))) {
            $vo->sigla = $request->getParam("sigla");
        }

        if (!is_null($request->getParam("seek"))) {
            $vo->seek = $request->getParam("seek");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codestado = $request->getParam("id");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new EstadosVO();
        $vo->codestado = $id;

        $modal = new Estados();
        $modal->excluir($vo);
    }

    public function getAllToApi(Request $request, Response $response)
    {
        try {

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $model = new Estados();
            $total = $model->countData($this->setVOForCountToApi($request, new EstadosVO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new EstadosVO, $currentPage);

            $model->getAll($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

}

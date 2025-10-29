<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EstagiosOrcamentoVendasController extends Controller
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

            $model = new EstagiosOrcamentoVendas();

            $model->insertNewBlock($this->prepareVO($this->body, new EstagiosOrcamentoVendasVO));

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

        $model = new EstagiosOrcamentoVendas();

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
        $vo = new EstagiosOrcamentoVendasVO();
        $vo->codestagioorcamentovenda = $this->getVal($args, 'id');

        $model = new EstagiosOrcamentoVendas();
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

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EstagiosOrcamentoVendasVO();
                $vo->codestagioorcamentovenda = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new EstagiosOrcamentoVendas();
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

                $vo = new EstagiosOrcamentoVendasVO();
                $vo->codestagioorcamentovenda = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new EstagiosOrcamentoVendas();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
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

    public function createVO($request, $limit = null)
    {
        $vo = new EstagiosOrcamentoVendasVO();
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
            $vo->addOrder("descricao");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codestagioorcamentovenda = $request->getParam("id");
        }

        if (!is_null($request->getParam("codestagioorcamentovenda"))) {
            $vo->codestagioorcamentovenda = $request->getParam("codestagioorcamentovenda");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new EstagiosOrcamentoVendasVO();
        $vo->codestagioorcamentovenda = $id;

        $modal = new EstagiosOrcamentoVendas();
        $modal->excluir($vo);
    }

/**
 * Lista de model de produtos para API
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
            $vo = new EstagiosOrcamentoVendasVO();
            $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $vo->codestagioorcamentovenda = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codestagioorcamentovenda");
            $vo->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $vo->ordem[$key] = strip_tags($value);
                }

            }

            if (isset($this->json_parsed->filter_params->conditions)) {

                foreach ($this->json_parsed->filter_params->conditions as $key => $value) {
                    $vo->sqlcondition[] = strip_tags($value);
                }

            }

            $model = new EstagiosOrcamentoVendas();
            $model->listFormProducts($vo);

            $this->data = $this->paginations($model->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {

        $model = new EstagiosOrcamentoVendas();

        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $total = $model->countDataToApi($this->setVOForCountToApi($request, new EstagiosOrcamentoVendasFilterVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, new EstagiosOrcamentoVendasFilterVO, $currentPage);

        $model->getAllToApi($vo);

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new EstagiosOrcamentoVendas();
            $vo->codestagioorcamentovenda = (int) $this->getVal($args, 'id');

            $model = new EstagiosOrcamentoVendasVO();
            $model->getAllToApi($vo);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }

    }

    public function saveToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $model = new EstagiosOrcamentoVendas();
            $vo = $this->prepareVO($this->body, new EstagiosOrcamentoVendasVO);
            $vo->codestagioorcamentovenda = (int) $this->getVal($args, 'id');

            $dados = $model->insertNewApi($vo);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codcategoriaproduto), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

}

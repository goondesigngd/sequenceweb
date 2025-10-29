<?php

use Slim\Http\Request;
use Slim\Http\Response;

class MotivosTicketsAtendimentoController extends Controller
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

            $model = new MotivosTicketsAtendimento();

            $model->insertNewBlock($this->prepareVO($this->body, new MotivosTicketsAtendimentoVO));

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new MotivosTicketsAtendimento();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new MotivosTicketsAtendimentoVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id"];
        $model->getAll($this->setVO($request, new MotivosTicketsAtendimentoVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new MotivosTicketsAtendimentoVO();
        $vo->codmotivoticketatendimento = $this->getVal($args, 'id');

        $model = new MotivosTicketsAtendimento();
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

                $vo = new MotivosTicketsAtendimentoVO();
                $vo->codmotivoticketatendimento = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new MotivosTicketsAtendimento();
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

                $vo = new MotivosTicketsAtendimentoVO();
                $vo->codmotivoticketatendimento = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new MotivosTicketsAtendimento();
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

    private function removeItem($id)
    {
        $vo = new MotivosTicketsAtendimentoVO();
        $vo->codmotivoticketatendimento = $id;

        $modal = new MotivosTicketsAtendimento();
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
            $vo = new MotivosTicketsAtendimentoVO();
            $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $vo->codmotivoticketatendimento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codmotivoticketatendimento");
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

            $model = new MotivosTicketsAtendimento();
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

        $model = new MotivosTicketsAtendimento();

        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $total = $model->countDataToApi($this->setVOForCountToApi($request, new MotivosTicketsAtendimentoFilterVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, new MotivosTicketsAtendimentoFilterVO, $currentPage);

        $model->getAllToApi($vo);

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new MotivosTicketsAtendimentoFilterVO();
            $vo->codmotivoticketatendimento = (int) $this->getVal($args, 'codmotivo');

            $model = new MotivosTicketsAtendimento();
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
            $model = new MotivosTicketsAtendimento();
            $vo = $this->prepareVO($this->body, new MotivosTicketsAtendimentoVO);
            $vo->codmotivoticketatendimento = (int) $this->getVal($args, 'id');

            $dados = $model->insertNewApi($vo);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codcategoriaproduto), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function saveEtapas(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $model = new EtapasMotivosTicketsAtendimentos();

            $model->insertNewBlock($this->prepareVO($this->body, new EtapasMotivosTicketsAtendimentosVO));

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getListEtapas(Request $request, Response $response, $args = null)
    {

        $model = new EtapasMotivosTicketsAtendimentos();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $vo = $this->prepareVO($request, new EtapasMotivosTicketsAtendimentosVO);
        $vo->codmotivoticketatendimento = $this->getVal($args, 'id');
        $vo->mandatoryProp(["codmotivoticketatendimento"]);
        $vo->addOrder("id", "ASC");

        $total = $model->countData($vo)[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($vo, $this->total_rows);

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOneEtapas(Request $request, Response $response, $args)
    {
        $vo = new EtapasMotivosTicketsAtendimentosVO();
        $vo->codetapamotivoticketatendimento = $this->getVal($args, 'codetapa');

        $model = new EtapasMotivosTicketsAtendimentos();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function removeEtapas(Request $request, Response $response, $args)
    {
        try {
            $this->removeItemEtapas($this->getVal($args, 'codetapa'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function activateMultiEtapas(Request $request, Response $response, $args)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EtapasMotivosTicketsAtendimentosVO();
                $vo->codetapamotivoticketatendimento = $this->getVal($item, "codetapa");
                $vo->inativar = "f";

                $model = new EtapasMotivosTicketsAtendimentos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function deactivateMultiEtapas(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EtapasMotivosTicketsAtendimentosVO();
                $vo->codetapamotivoticketatendimento = $this->getVal($item, "codetapa");
                $vo->inativar = "t";

                $model = new EtapasMotivosTicketsAtendimentos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function removeMultiEtapas(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $this->removeItemEtapas($item['codetapa']);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    private function removeItemEtapas($id)
    {

        $vo = new EtapasMotivosTicketsAtendimentosVO();
        $vo->codetapamotivoticketatendimento = $id;

        $modal = new EtapasMotivosTicketsAtendimentos();
        $modal->excluir($vo);
    }

}

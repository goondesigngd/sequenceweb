<?php

use Slim\Http\Request;
use Slim\Http\Response;

class TagsTicketsAtendimentoController extends Controller
{

    /* to API */
    public function lista(Request $request, Response $response)
    {

        try {

            $this->initApiValidations($request, $response);
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $vo = new TagsTicketsAtendimentoVO();
            $vo->codtagticketatendimento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codtagticketatendimento");
            $vo->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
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

            $model = new TagsTicketsAtendimento();
            $model->listToServices($vo);

            $this->data = $this->paginations($model->result);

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

            $model = new TagsTicketsAtendimento();

            $model->insertNewBlock($this->prepareVO($this->body, new TagsTicketsAtendimentoVO));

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

        $model = new TagsTicketsAtendimento();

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
        $vo = new TagsTicketsAtendimentoVO();
        $vo->codtagticketatendimento = $this->getVal($args, 'id');

        $model = new TagsTicketsAtendimento();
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

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new TagsTicketsAtendimentoVO();
                $vo->codtagticketatendimento = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new TagsTicketsAtendimento();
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

                $vo = new TagsTicketsAtendimentoVO();
                $vo->codtagticketatendimento = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new TagsTicketsAtendimento();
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
        $vo = new TagsTicketsAtendimentoVO();
        $vo->limite = 50;

        if(!is_null($request->getParam("pag")) && $request->getParam("pag") > 0) {
            if (!is_null($limit)) {
                $vo->limite = $limit;
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "descricao"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "codtagticketatendimento"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("descricao");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codtagticketatendimento = $request->getParam("id");
        }

        if (!is_null($request->getParam("ids"))) {
            $vo->ids = $request->getParam("ids");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new TagsTicketsAtendimentoVO();
        $vo->codtagticketatendimento = $id;

        $modal = new TagsTicketsAtendimento();
        $modal->excluir($vo);
    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(TagsTicketsAtendimentoVO $dados)
    {

        $model = new TagsTicketsAtendimento();
        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codbairro)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codbairro = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

}

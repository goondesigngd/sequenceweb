<?php

use Slim\Http\Request;
use Slim\Http\Response;

class CondicoesFinanceiraController extends Controller
{

    /* Lista lojas para API */
    public function lista($request, $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $condicoesFinanceirasVO = new CondicoesFinanceirasVO();
            $condicoesFinanceirasVO->codcondicaofinanceira = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcondicaofinanceira");
            $condicoesFinanceirasVO->codfinanceira = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfinanceira");
            $condicoesFinanceirasVO->parcela = $this->getObjectElementByProperty($this->json_parsed->filter_params, "parcela");
            $condicoesFinanceirasVO->prazo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "prazo");
            $condicoesFinanceirasVO->inativar = true;

            // havendo filtro, busca uma proxima vez com o fitro
            $condicoesFinanceirasVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $condicoesFinanceirasVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $condicoesFinanceirasVO -> offset;
            $condicoesFinanceirasVO->offset = $condicoesFinanceirasVO->offset > 0 ? ($condicoesFinanceirasVO->offset - 1) * $condicoesFinanceirasVO->limite : 0;

            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $condicoesFinanceirasVO->ordem[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->conditions)) {

                foreach ($this->json_parsed->filter_params->conditions as $key => $value) {
                    $condicoesFinanceirasVO->sqlcondition[] = strip_tags($value);
                }
            }

            $modelCondicoesFinanceira = new CondicoesFinanceira();
            $modelCondicoesFinanceira->listToServices($condicoesFinanceirasVO);

            $this->data = $this->paginations($modelCondicoesFinanceira->result);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);
    }

    /* Lista lojas para API */
    public function freeConditions($request, $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $condicoesFinanceirasVO = new CondicoesFinanceirasVO();
            $condicoesFinanceirasVO->codcondicaofinanceira = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcondicaofinanceira");
            $condicoesFinanceirasVO->codfinanceira = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfinanceira");
            $condicoesFinanceirasVO->parcela = $this->getObjectElementByProperty($this->json_parsed->filter_params, "parcela");
            $condicoesFinanceirasVO->prazo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "prazo");
            $condicoesFinanceirasVO->inativar = true;

            // havendo filtro, busca uma proxima vez com o fitro
            $condicoesFinanceirasVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $condicoesFinanceirasVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $condicoesFinanceirasVO -> offset;
            $condicoesFinanceirasVO->offset = $condicoesFinanceirasVO->offset > 0 ? ($condicoesFinanceirasVO->offset - 1) * $condicoesFinanceirasVO->limite : 0;

            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $condicoesFinanceirasVO->ordem[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->conditions)) {

                foreach ($this->json_parsed->filter_params->conditions as $key => $value) {
                    $condicoesFinanceirasVO->sqlcondition[] = strip_tags($value);
                }
            }

            $modelCondicoesFinanceira = new CondicoesFinanceira();
            $modelCondicoesFinanceira->listFreeConditions($condicoesFinanceirasVO);

            $this->data = $this->paginations($modelCondicoesFinanceira->result);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new CondicoesFinanceira();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new CondicoesFinanceirasVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "codfinanceira", "prazo", "parcela"];
        $model->listarDadosAMF($this->setVO($request, new CondicoesFinanceirasVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne($request, $response, $args = null)
    {
        $vo = new CondicoesFinanceirasVO();
        $vo->codcondicaofinanceira = $this->getVal($args, 'id');

        $model = new CondicoesFinanceira();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save($request, $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new CondicoesFinanceira();
            $id = $model->insertNew($this->prepareVO($body, new CondicoesFinanceirasVO));
            $data = array('success' => true, 'msg' => "Condição cadastrada com sucesso.", 'id' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove($request, $response, $args = null)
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

    private function removeItem($id)
    {
        $vo = new CondicoesFinanceirasVO();
        $vo->codcondicaofinanceira = $id;

        $model = new CondicoesFinanceira();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new CondicoesFinanceirasVO();
                $vo->codcondicaofinanceira = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new CondicoesFinanceira();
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

                $vo = new CondicoesFinanceirasVO();
                $vo->codcondicaofinanceira = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new CondicoesFinanceira();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

}

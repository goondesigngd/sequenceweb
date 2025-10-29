<?php

use Slim\Http\Request;
use Slim\Http\Response;

class PlanoContasController extends Controller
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

            $model = new PlanoContas();

            $vo = $this->prepareVO($this->body, new PlanoContasVO);

            $this->validator->addField($vo->codigocontabil, "Código Contábil")->required();
            $this->validator->addField($vo->descricao, "Descrição")->required();
            $this->validator->addField($vo->tipoconta, "Tipo Conta")->required();
            $this->validator->addField($vo->movimento, "Movimento")->required();
            $this->validator->validateAll();

            $model->insertNew($vo);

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
        $this->total_rows = 500;
        
        $model = new PlanoContas();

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
        $vo = new PlanoContasVO();
        $vo->codplanoconta = $this->getVal($args, 'id');

        $model = new PlanoContas();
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

                $vo = new PlanoContasVO();
                $vo->codplanoconta = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new PlanoContas();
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

                $vo = new PlanoContasVO();
                $vo->codplanoconta = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new PlanoContas();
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
        $vo = new PlanoContasVO();
        $vo->limite = 500;

        if(!is_null($request->getParam("pag"))) {
            
            if (!is_null($limit)) {
                $vo->limite = $limit;
            }

            $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "descricao"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("codigocontabil");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("identacao"))) {
            $vo->identacao = $request->getParam("identacao");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codplanoconta = $request->getParam("id");
        }

        if (!is_null($request->getParam("movimento"))) {
            $vo->movimento = $request->getParam("movimento");
        }

        if (!is_null($request->getParam("tipoconta"))) {
            $vo->tipoconta = $request->getParam("tipoconta");
        }

        if (!is_null($request->getParam("contasuperior"))) {
            $vo->contasuperior = $request->getParam("contasuperior");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new PlanoContasVO();
        $vo->codplanoconta = $id;

        $modal = new PlanoContas();
        $modal->excluir($vo);
    }

}

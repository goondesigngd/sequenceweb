<?php

use Slim\Http\Request;
use Slim\Http\Response;

class DepartamentosTicketAtendimentoController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new DepartamentosTicketAtendimento();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new DepartamentosTicketAtendimentoVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao", "departamento"];
        $model->listarDadosAMF($this->setVO($request, new DepartamentosTicketAtendimentoVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new DepartamentosTicketAtendimentoVO();
        $vo->coddepartamentoticketatendimento = $this->getVal($args, 'id');
        
        $model = new DepartamentosTicketAtendimento();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $this->initControllers($request, $response);
        
        try {
            $vo = $this->prepareVO($this->body, new DepartamentosTicketAtendimentoVO);

            $this->validator->addField($vo->coddepartamentousuario, "Departamento do Usuário")->required();
            $this->validator->addField($vo->descricao, "Descrição")->required();
            $this->validator->validateAll();

            $model = new DepartamentosTicketAtendimento();
            $id = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Departamento cadastrado com sucesso.", 'id' => $id);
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

    private function removeItem($id) {
        $vo = new DepartamentosTicketAtendimentoVO();
        $vo->coddepartamentoticketatendimento = $id;

        $model = new DepartamentosTicketAtendimento();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new DepartamentosTicketAtendimentoVO();
                $vo->coddepartamentoticketatendimento = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new DepartamentosTicketAtendimento();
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

                $vo = new DepartamentosTicketAtendimentoVO();
                $vo->coddepartamentoticketatendimento = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new DepartamentosTicketAtendimento();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function getAllToApi(Request $request, Response $response, $args = null) {
        $model = new DepartamentosTicketAtendimento();
        $model->listarDadosApi(new DepartamentosTicketAtendimentoVO());
        return $response->withJson(["result" => $model->result], 200);
    }

}

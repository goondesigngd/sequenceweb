<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AgendamentosController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new Agendamentos();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new AgendamentosVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "dataagendamento", "paciente", "funcionario"];
        $model->listarDadosAMF($this->setVO($request, new AgendamentosVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new AgendamentosVO();
        $vo->codagendamento = $this->getVal($args, 'id');
        
        $model = new Agendamentos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $this->initControllers($request, $response);
        
        try {
            $vo = $this->prepareVO($this->body, new AgendamentosVO);

            // Validações básicas
            $this->validator->validateAllByConfig($vo, "agendamentos", (empty($vo->codagendamento) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            // Valida se o horário da consulta está liberado para o atendente
            $horariosVO = new HorariosFornecedorVO();
            $horariosVO->codfornecedor = $vo->codfornecedor;
            $horariosVO->diasemana = date("w", strtotime($vo->dataagendamento));
            $horariosVO->horarioinicial = $vo->horainicio;
            $horariosModel = new HorariosFornecedor();
            $horariosModel->checkFornecedorAtendeHorario($horariosVO);

            // Faz o agendamento
            $model = new Agendamentos();
            $vo = $model->insertNew($vo);
            
            $data = ['success' => true, 'msg' => "Agendamento salvo com sucesso.", 'id' => $vo->codagendamento];
        } catch (SequenceException $e) {
            $data = ['success' => false, 'msg' => $e->getMessage()];
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args = null) {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(['msg' => "Registo excluído com sucesso."], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null) {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $this->removeItem($this->getVal($item, 'id'));
            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros excluídos com sucesso."], 200);
    }

    private function removeItem($id) {
        $vo = new AgendamentosVO();
        $vo->codagendamento = $id;

        $model = new Agendamentos();
        $model->excluir($vo);
    }

}

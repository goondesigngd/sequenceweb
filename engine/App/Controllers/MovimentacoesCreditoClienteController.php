<?php

use Slim\Http\Request;
use Slim\Http\Response;

class MovimentacoesCreditoClienteController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new MovimentacoesCreditoCliente();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new MovimentacoesCreditoClienteVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "datamovimento", "paciente", "funcionario"];
        $model->listarDadosAMF($this->setVO($request, new MovimentacoesCreditoClienteVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new MovimentacoesCreditoClienteVO();
        $vo->codmovimetacaocreditocliente = $this->getVal($args, 'id');
        
        $model = new MovimentacoesCreditoCliente();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $this->initControllers($request, $response);
        
        try {
            $vo = $this->prepareVO($this->body, new MovimentacoesCreditoClienteVO);

            // Validações básicas
            $this->validator->validateAllByConfig($vo, "movimentacoescreditocliente", (empty($vo->codmovimetacaocreditocliente) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            // Salva
            $model = new MovimentacoesCreditoCliente();
            $vo = $model->insertNew($vo);
            
            $data = ['success' => true, 'msg' => "Movimentação salvo com sucesso.", 'id' => $vo->codmovimetacaocreditocliente];
        } catch (SequenceException $e) {
            $data = ['success' => false, 'msg' => $e->getMessage()];
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }
    
    public function getAllToApi(Request $request, Response $response, $args = null) {
        try {
            $model = new MovimentacoesCreditoCliente();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, new MovimentacoesCreditoClienteVO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new MovimentacoesCreditoClienteVO, $currentPage);
            $model->listarDadosApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

}

<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EstoquesEpiController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new EstoquesEpi();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new EstoquesEpiVO();
        $vo->codestoqueepi = $this->getVal($args,'id');
        
        $model = new EstoquesEpi();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $body = $request->getParsedBody();
        
        try {
            $model = new EstoquesEpi();
            $id = $model->insertNewEstoquesEpi($this->prepareVO($body, new EstoquesEpiVO));
            $data = array('success' => true, 'msg' => "Estoque lançado com sucesso.", 'id' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EstoquesEpiVO();
                $vo->codestoqueepi = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new EstoquesEpi();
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

                $vo = new EstoquesEpiVO();
                $vo->codestoqueepi = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new EstoquesEpi();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null) {
        $vo = new EstoquesEpiVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "datamovimento", "cliente", "produto", "funcionario", "tipomovimento", "quantidade"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("id");
        }

        if (!is_null($request->getParam("typeorder")) && in_array($request->getParam("typeorder"), ["asc", "desc"])) {
            $vo->typeorder = $request->getParam("typeorder");
        } else {
            $vo->typeorder = "asc";
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codestoqueepi = $request->getParam("id");
        }

        if (!is_null($request->getParam("ca"))) {
            $vo->ca = $request->getParam("ca");
        }

        if (!is_null($request->getParam("codcliente"))) {
            $vo->codcliente = $request->getParam("codcliente");
        }

        if (!is_null($request->getParam("codfuncionario"))) {
            $vo->codfuncionario = $request->getParam("codfuncionario");
        }

        if (!is_null($request->getParam("codproduto"))) {
            $vo->codproduto = $request->getParam("codproduto");
        }

        if (!is_null($request->getParam("tipomovimento"))) {
            $vo->tipomovimento = $request->getParam("tipomovimento");
        }

        if (!is_null($request->getParam("datamovimentoinicial"))) {
            $vo->datamovimentoinicial = $request->getParam("datamovimentoinicial");
        }

        if (!is_null($request->getParam("datamovimentofinal"))) {
            $vo->datamovimentofinal = $request->getParam("datamovimentofinal");
        }
        
        return $vo;
	}

}

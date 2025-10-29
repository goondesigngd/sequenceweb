<?php

use Slim\Http\Request;
use Slim\Http\Response;

class TiposEmbalagemController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new TiposEmbalagem();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new TiposEmbalagemVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->listarDadosAMF($this->setVO($request, new TiposEmbalagemVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new TiposEmbalagemVO();
        $vo->codtipoembalagem = $this->getVal($args, 'id');
        
        $model = new TiposEmbalagem();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $this->initControllers($request, $response);
        
        try {
            $vo = $this->prepareVO($this->body, new TiposEmbalagemVO);

            $this->validator->validateAllByConfig($vo, "tiposembalagem", (empty($vo->codtipoembalagem) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new TiposEmbalagem();
            $vo = $model->insertNew($vo);
            $data = ['success' => true, 'msg' => "Embalagem salva com sucesso.", 'id' => $vo->codtipoembalagem]; 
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
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros excluídos com sucesso."], 200);
    }

    private function removeItem($id) {
        $vo = new TiposEmbalagemVO();
        $vo->codtipoembalagem = $id;

        $model = new TiposEmbalagem();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new TiposEmbalagemVO();
                $vo->codtipoembalagem = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new TiposEmbalagem();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);
            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros ativados com sucesso."], 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new TiposEmbalagemVO();
                $vo->codtipoembalagem = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new TiposEmbalagem();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);
            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros inativados com sucesso."], 200);
    }

    public function getAllToApi(Request $request, Response $response) {
        try {
            $model = new TiposEmbalagem();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, new TiposEmbalagemVO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new TiposEmbalagemVO, $currentPage);
            $model->listarDadosApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args = null) {
        $vo = new TiposEmbalagemVO();
        $vo->codtipoembalagem = (int) $this->getVal($args, 'id');

        if (empty($vo->codtipoembalagem)) {
            return $response->withJson($this->prepareErrorResponseToApi("Código da embalagem não fornecido"), 400);
        }

        $model = new TiposEmbalagem();
        $model->listarDadosApi($vo);

        if (empty($model->result)) {
            return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
        }

        return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

    }

}

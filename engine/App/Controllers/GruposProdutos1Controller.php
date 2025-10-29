<?php

use Slim\Http\Request;
use Slim\Http\Response;

class GruposProdutos1Controller extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new GrupoProdutos1();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new GrupoProdutos1VO();
        $vo->codgrupo1 = $this->getVal($args,'id');

        $model = new GrupoProdutos1();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new GrupoProdutos1();
            $vo = $model->insertNewGrupos($this->prepareVO($body, new GrupoProdutos1VO));
            $data = array('success' => true, 'msg' => "Grupo cadastrado com sucesso.", 'id' => $vo->codgrupo1);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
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
        $vo = new GrupoProdutos1VO();
        $vo->codgrupo1 = $id;

        $model = new GrupoProdutos1();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new GrupoProdutos1VO();
                $vo->codgrupo1 = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new GrupoProdutos1();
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

                $vo = new GrupoProdutos1VO();
                $vo->codgrupo1 = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new GrupoProdutos1();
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
        $vo = new GrupoProdutos1VO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "codigo", "descricao"])) {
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
            $vo->codgrupo1 = $request->getParam("id");
        }

        if (!is_null($request->getParam("codigo"))) {
            $vo->codigo = $request->getParam("codigo");
        }

        if (!is_null($request->getParam("codloja"))) {
            $vo->codloja = $request->getParam("codloja");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        try {
            $model = new GrupoProdutos1();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, new GrupoProdutos1VO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new GrupoProdutos1VO, $currentPage);

            $model->listarDadosToApi($vo);

            for ($i = 0; $i < getCounter($model->result); $i++) {
                $voGrupo2 = new GrupoProdutos2VO();
                $voGrupo2->codgruposuperior = (int) $model->result[$i]->id;

                $modelGrupo2 = new GrupoProdutos2();
                $modelGrupo2->listarDadosApi($voGrupo2);

                for ($i2 = 0; $i2 < getCounter($modelGrupo2->result); $i2++) {
                    $voGrupo3 = new GrupoProdutos3VO();
                    $voGrupo3->codgruposuperior = (int) $modelGrupo2->result[$i2]->id;

                    $modelGrupo3 = new GrupoProdutos3();
                    $modelGrupo3->listarDadosApi($voGrupo3);

                    for ($i3 = 0; $i3 < getCounter($modelGrupo3->result); $i3++) {
                        $voGrupo4 = new GrupoProdutos4VO();
                        $voGrupo4->codgruposuperior = (int) $modelGrupo3->result[$i3]->id;

                        $modelGrupo4 = new GrupoProdutos4();
                        $modelGrupo4->listarDadosApi($voGrupo4);

                        $modelGrupo3->result[$i3]->subgrupos = $modelGrupo4->result;
                    }

                    $modelGrupo2->result[$i2]->subgrupos = $modelGrupo3->result;
                }

                $model->result[$i]->subgrupos = $modelGrupo2->result;
            }

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args)
    {
        try {
            $vo = new GrupoProdutos1VO();
            $vo->codgrupo1 = (int) $this->getVal($args, 'id');

            $model = new GrupoProdutos1();
            $model->listarDadosToApi($vo);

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
            $model = new GrupoProdutos1();
            $vo = $this->prepareVO($this->body, new GrupoProdutos1VO);
            $vo->codgrupo1 = (int) $this->getVal($args, 'id');

            $dados = $model->insertNewApi($vo);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codgrupo1), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }

    }

}

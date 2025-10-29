<?php

use Slim\Http\Request;
use Slim\Http\Response;

class GrupoEspecificacoesController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $this->total_rows = 100;

        $model = new GrupoEspecificacoesProduto();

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
        $vo = new GrupoEspecificacoesProdutoVO();
        $vo->codgrupoespecificacaoproduto = $this->getVal($args, 'id');

        $model = new GrupoEspecificacoesProduto();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new GrupoEspecificacoesProduto();
            $vo = $model->insertNewGrupoEspecificacoesProduto($this->prepareVO($body, new GrupoEspecificacoesProdutoVO));
            $data = array('success' => true, 'msg' => "Grupo cadastrado com sucesso.", 'id' => $vo->codgrupoespecificacaoproduto);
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
        $vo = new GrupoEspecificacoesProdutoVO();
        $vo->codgrupoespecificacaoproduto = $id;

        $model = new GrupoEspecificacoesProduto();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new GrupoEspecificacoesProdutoVO();
                $vo->codgrupoespecificacaoproduto = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new GrupoEspecificacoesProduto();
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

                $vo = new GrupoEspecificacoesProdutoVO();
                $vo->codgrupoespecificacaoproduto = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new GrupoEspecificacoesProduto();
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
        $vo = new GrupoEspecificacoesProdutoVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "descricao"])) {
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
            $vo->codgrupoespecificacaoproduto = $request->getParam("id");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("relacao"))) {
            $vo->relacao = $request->getParam("relacao");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        $model = new GrupoEspecificacoesProduto();

        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $total = $model->countDataToApi($this->setVOForCountToApi($request, new GrupoEspecificacoesProdutoVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, new GrupoEspecificacoesProdutoVO, $currentPage);

        $model->listarDadosToApi($vo);

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new GrupoEspecificacoesProdutoVO();
            $vo->codgrupoespecificacaoproduto = (int) $this->getVal($args, 'id');

            $model = new GrupoEspecificacoesProduto();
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

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $this->initControllers($request, $response);

        try {
            $model = new GrupoEspecificacoesProduto();
            $vo = $this->prepareVO($this->body, new GrupoEspecificacoesProdutoVO);
            $vo->codgrupoespecificacaoproduto = (int) $this->getVal($args, 'id');

            $dados = $model->insertNewApi($vo);

            if (!empty($this->getVal($this->body, 'especificacoes'))) {
                if (is_array($this->getVal($this->body, 'especificacoes'))) {
                    foreach ($this->getVal($this->body, 'especificacoes') as $especificacao) {
                        $especificacoesModel = new EspecificacoesProduto();
                        $especificacoesVO = $this->prepareVO($especificacao, new EspecificacoesProdutoVO);
                        $especificacoesVO->codgrupoespecificacao = (int) $dados->codgrupoespecificacaoproduto;
                        $especificacoesModel->insertNewApi($especificacoesVO);
                    }
                }
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codgrupoespecificacaoproduto), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

}

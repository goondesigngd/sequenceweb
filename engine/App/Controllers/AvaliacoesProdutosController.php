<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AvaliacoesProdutosController extends Controller
{

    /* Lista AvaliacoesProdutos para API */
    public function lista($request, $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao objeto VO
             */
            $avaliacoesProdutosVO = new AvaliacoesProdutosVO();

            $avaliacoesProdutosVO->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
            $avaliacoesProdutosVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
            //$avaliacoesProdutosVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
            //$avaliacoesProdutosVO->cep = $this->getObjectElementByProperty($this->json_parsed->filter_params, "cep");
            //$avaliacoesProdutosVO -> usuario = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "usuario");
            // /$avaliacoesProdutosVO -> senha = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "senha");

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $avaliacoesProdutosVO->addOrder($key, strip_tags($value));
                }

            }

            // havendo filtro, busca uma proxima vez com o fitro
            $avaliacoesProdutosVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $avaliacoesProdutosVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $avaliacoesProdutosVO -> offset;
            $avaliacoesProdutosVO->offset = $avaliacoesProdutosVO->offset > 0 ? ($avaliacoesProdutosVO->offset - 1) * $avaliacoesProdutosVO->limite : 0;

            $modelAvaliacoesProdutos = new AvaliacoesProdutos();
            $modelAvaliacoesProdutos->listToServices($avaliacoesProdutosVO);

            $this->data = $this->paginations($modelAvaliacoesProdutos->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Lista de grupos de produtos para API
     */
    public function add(Request $request, Response $response)
    {

        $arrInf = array();

        $arr_returns = array();

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao aobjeto VO
             */

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            for ($i = 0; $i < getCounter($this->json_parsed->evaluation); $i++) {

                $avaliacoesProdutosVO = new AvaliacoesProdutosVO();
                $avaliacoesProdutosVO->codavaliacaoproduto = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "codavaliacaoproduto");
                $avaliacoesProdutosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "codloja", true);
                $avaliacoesProdutosVO->codcliente = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "codcliente", true);
                $avaliacoesProdutosVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "codproduto", true);
                $avaliacoesProdutosVO->pontuacao = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "pontuacao");
                $avaliacoesProdutosVO->comentario = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "comentario");
                $avaliacoesProdutosVO->recomendacao = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "recomendacao");
                $avaliacoesProdutosVO->situacao = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "situacao");

                //***** ANALIZER ACCESS
                // if (!isset($this->json_parsed->analizer) || getCounter($this->json_parsed->analizer) == 0) {
                //     throw new SequenceException("sorry, but analizer has been sent empty");
                // }

                $avaliacoesProdutosVO->ip = $this->getObjectElementByProperty($this->json_parsed->analizer, "ip");

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                if ($this->getSearchedOptions("e-false-f", $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho
                    $modelAvaliacoesProdutos = new AvaliacoesProdutos();
                    $modelAvaliacoesProdutos->deletarDadosAMF($avaliacoesProdutosVO);

                    if (!isset($arrInf[$modelAvaliacoesProdutos->lastOperation])) {
                        $arrInf[$modelAvaliacoesProdutos->lastOperation] = 0;
                    }
                    $arrInf[$modelAvaliacoesProdutos->lastOperation]++;

                } else {

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelAvaliacoesProdutos = new AvaliacoesProdutos();
                    $modelAvaliacoesProdutos->insertNewBlock($avaliacoesProdutosVO);

                    $arr_returns[] = $modelAvaliacoesProdutos->result[0];

                    if (!isset($arrInf[$modelAvaliacoesProdutos->lastOperation])) {
                        $arrInf[$modelAvaliacoesProdutos->lastOperation] = 0;
                    }
                    $arrInf[$modelAvaliacoesProdutos->lastOperation]++;
                }

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $this->data = $this->paginations($arr_returns);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new AvaliacoesProdutos();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countDados($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new AvaliacoesProdutosVO();
        $vo->codavaliacaoproduto = $this->getVal($args,'id');

        $model = new AvaliacoesProdutos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new AvaliacoesProdutos();
            $vo = $model->insertNewAvaliacoesProdutos($this->prepareVO($body, new AvaliacoesProdutosVO));
            $data = array('success' => true, 'msg' => "Avaliação cadastrada com sucesso.", 'id' => $vo->id);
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
        $vo = new AvaliacoesProdutosVO();
        $vo->codavaliacaoproduto = $id;

        $model = new AvaliacoesProdutos();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new AvaliacoesProdutosVO();
                $vo->codavaliacaoproduto = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new AvaliacoesProdutos();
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

                $vo = new AvaliacoesProdutosVO();
                $vo->codavaliacaoproduto = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new AvaliacoesProdutos();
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
        $vo = new AvaliacoesProdutosVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "cliente", "produto", "pontuacao", "recomendacao", "situacao", "dataavaliacao"])) {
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
            $vo->codavaliacaoproduto = $request->getParam("id");
        }

        if (!is_null($request->getParam("codproduto"))) {
            $vo->codproduto = $request->getParam("codproduto");
        }

        if (!is_null($request->getParam("codcliente"))) {
            $vo->codcliente = $request->getParam("codcliente");
        }

        if (!is_null($request->getParam("pontuacao"))) {
            $vo->pontuacao = $request->getParam("pontuacao");
        }

        if (!is_null($request->getParam("situacao"))) {
            $vo->situacao = $request->getParam("situacao");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

}

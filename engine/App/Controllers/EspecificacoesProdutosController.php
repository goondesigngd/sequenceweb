<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EspecificacoesProdutosController extends Controller
{

    public function getListTabelaEspecificacoesProduto(Request $request, Response $response, $args = null)
    {

        // $total = $model->countData($this->createVO($request))[0]->count;
        // $pages = ceil($total / $this->total_rows);

        // $model->getAll($this->createVO($request, $this->total_rows));

        // return $response->withJson(["result" => $model->result, "pages" => $pages], 200);

        $this->total_rows = 100;

        $model = new EspecificacoesProduto();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new EspecificacoesProdutoVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->getAll($this->setVO($request, new EspecificacoesProdutoVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);

    }

    public function getOneTabelaEspecificacoesProduto(Request $request, Response $response, $args = null)
    {
        $vo = new EspecificacoesProdutoVO();
        $vo->codespecificacaoproduto = $this->getVal($args, 'id');

        $model = new EspecificacoesProduto();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveTabelaEspecificacoesProduto(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new EspecificacoesProdutoVO);

            $this->validator->addField($vo->descricao, "Descrição")->required();
            $this->validator->validateAll();

            $model = new EspecificacoesProduto();
            $id = $model->insertNew($this->prepareVO($body, new EspecificacoesProdutoVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codproduto' => $id);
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

    private function removeItem($id)
    {
        $vo = new EspecificacoesProdutoVO();
        $vo->codespecificacaoproduto = $id;

        $model = new EspecificacoesProduto();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EspecificacoesProdutoVO();
                $vo->codespecificacaoproduto = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new EspecificacoesProduto();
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

                $vo = new EspecificacoesProdutoVO();
                $vo->codespecificacaoproduto = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new EspecificacoesProduto();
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
        $vo = new EspecificacoesProdutoVO();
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
            $vo->addOrder("descricao");
        }

        return $vo;
    }

    // Upload de emails separados por ponto e vírgula
    public function importPlan(Request $request, Response $response)
    {

        try {

            $file = $request->getUploadedFiles();

            if (in_array($file["filesInput"][0]->getClientMediaType(), ["application/octet-stream", "application/vnd.ms-excel"])) {

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                $arrayExcel = (new ExcelImportClass($file["filesInput"][0]->file, 1))->getRows();

                for ($i = 0; $i < (getCounter($arrayExcel) + 1); $i++) {

                    /**
                     * Inicia do indice 1 pois o ZERO é o cabeçalho
                     */
                    if ($i > 1) {

                        // Preenchimento do Objeto
                        $vo = new EspecificacoesProdutoImportacaoVO();

                        foreach ($arrayExcel[1] as $key => $value) {

                            if (!empty($value)) {
                                $vo->$value = $arrayExcel[$i][$key];
                            }

                        }

                        if (empty($vo->descricao)) {
                            throw new SequenceException("Coluna 'descrição' não informada na linha {$i} da planilha. ");
                        }

                        // if (empty($produtosVO->codloja)) {
                        //     throw new SequenceException("Coluna 'codloja' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
                        // }


                        if (!empty($vo->grupo)) {

                            $grupoEspecificacoesProdutoVO = new GrupoEspecificacoesProdutoVO();
                            $grupoEspecificacoesProdutoVO->descricao = $vo->grupo;

                            $grupoEspecificacoesProduto = new GrupoEspecificacoesProduto();
                            $grupoEspecificacoesProduto->listToImports($grupoEspecificacoesProdutoVO);

                            if (getCounter($grupoEspecificacoesProduto->result) == 0) {
                                throw new SequenceException(" Grupo de especificacação {$vo->grupo} não encontrado.");
                            }

                            $vo->codgrupoespecificacao = $grupoEspecificacoesProduto->get('codgrupoespecificacaoproduto');

                        }

                        if (empty($vo->codgrupoespecificacao)) {
                            throw new SequenceException("Coluna 'codgrupoespecificacao' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
                        }

                        $vo->descricao = TrataCaracteres::EncodingUTF8($vo->descricao);
                        $vo->inativar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $vo->inativar, "true", "false"));

                        // if (empty($produtosVO->slug)) {
                        //     $produtosVO->slug = $this->createSlug($produtosVO->descricao);
                        // }

                        $model = new EspecificacoesProduto();
                        $model->insertNewBlock($vo);

                    }
                }

                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

                return $response->withJson(array('msg' => "OK"), 200);

            }

            throw new SequenceException("Arquivo incompativel.");

        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    /**
     * Lista de produtos para API Angular
     */
    public function exportPlan(Request $request, Response $response, array $args = null)
    {

        try {

            $this->initApiValidations($request, $response, false);

            $vo = $this->prepareVO($this->json_parsed->filter_params, new EspecificacoesProdutoVO);
            $vo->codloja = (int) $this->getVal($args, 'codloja');

            $model = new EspecificacoesProduto();
            $model->listToDownloadPlan($vo);

            if ($model->countResults == 0) {
                throw new SequenceException("Não há registros de produtos para esta loja.");
            }

            return $this->getExcel($model->result, "espec-products-sequenceweb-emp-{$this->lojaMain()}-loja-{$vo->codloja}.xls", "Especificacoes de Produtos Sequence Web", "Produtos Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        $model = new EspecificacoesProduto();

        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $vo = $this->setVOForCountToApi($request, new EspecificacoesProdutoVO);
        $vo->codgrupoespecificacao = (int) $this->getVal($args, 'id');

        $total = $model->countDataToApi($vo)[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, new EspecificacoesProdutoVO, $currentPage);
        $vo->codgrupoespecificacao = (int) $this->getVal($args, 'id');

        $model->listarDadosToApi($vo);

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new EspecificacoesProdutoVO();
            $vo->codgrupoespecificacao = (int) $this->getVal($args, 'id');
            $vo->codespecificacaoproduto = (int) $this->getVal($args, 'codespecificacaoproduto');

            $model = new EspecificacoesProduto();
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
            $model = new EspecificacoesProduto();
            $vo = $this->prepareVO($this->body, new EspecificacoesProdutoVO);
            $vo->codgrupoespecificacao = (int) $this->getVal($args, 'id');
            $vo->codespecificacaoproduto = (int) $this->getVal($args, 'codespecificacaoproduto');

            $dados = $model->insertNewApi($vo);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codespecificacaoproduto), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

}

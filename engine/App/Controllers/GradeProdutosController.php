<?php

use Slim\Http\Request;
use Slim\Http\Response;

class GradeProdutosController extends Controller
{

    public function getList(Request $request, Response $response, $args = null)
    {

        $this->total_rows = 100;

        $model = new GradeProdutos();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new GradeProdutosVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id"];
        $model->getAll($this->setVO($request, new GradeProdutosVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);

    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new GradeProdutosVO();
        $vo->codgradeproduto = $this->getVal($args, 'id');

        $model = new GradeProdutos();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new GradeProdutosVO);

            $this->validator->addField($vo->codproduto, "Produto")->required();
            $this->validator->addField($vo->codespecificacaoproduto, "Especificação")->required();
            $this->validator->validateAll();

            $model = new GradeProdutos();
            $vo = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codproduto' => $vo->id);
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
        $vo = new GradeProdutosVO();
        $vo->codgradeproduto = $id;

        $model = new GradeProdutos();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new GradeProdutosVO();
                $vo->codgradeproduto = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new GradeProdutos();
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

                $vo = new GradeProdutosVO();
                $vo->codgradeproduto = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new GradeProdutos();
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
        $vo = new GradeProdutosVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            //$vo->addOrder("descricao");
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
                        $vo = new GradeProdutosVO();

                        foreach ($arrayExcel[1] as $key => $value) {

                            if (!empty($value)) {
                                $vo->$value = $arrayExcel[$i][$key];
                            }

                        }

                        if (empty($vo->especificacao)) {
                            throw new SequenceException("Coluna 'descrição' não informada na linha {$i} da planilha. ");
                        }

                        if (empty($vo->referencia)) {
                            throw new SequenceException("Coluna 'referencia' não informada na linha {$i} da planilha. ");
                        }

                        // Busca especificacao
                        $especificacoesProdutoVO = new EspecificacoesProdutoVO();
                        $especificacoesProdutoVO->descricao = TrataCaracteres::EncodingUTF8($vo->especificacao);

                        $especificacoesProduto = new EspecificacoesProduto();
                        $especificacoesProduto->checkDescription($especificacoesProdutoVO);
                        $vo->codespecificacaoproduto = $especificacoesProduto->get("codespecificacaoproduto");

                        if (empty($vo->codespecificacaoproduto)) {
                            throw new SequenceException("Especificação '{$especificacoesProdutoVO->descricao}' da linha {$i} não encontrada. ");
                        }

                        // Busca produto
                        $vo->codproduto = $especificacoesProduto->row("produtos", "referencia", $vo->referencia)->get("codproduto");

                        if (empty($vo->codproduto)) {
                            throw new SequenceException("Referência de produto da linha {$i} não encontrada. ");
                        }

                        //dd($vo);

                        //$vo->especificacao =
                        // $vo->inativar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $vo->inativar, "true", "false"));

                        // if (empty($produtosVO->slug)) {
                        //     $produtosVO->slug = $this->createSlug($produtosVO->descricao);
                        // }

                        $model = new GradeProdutos();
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

            $vo = $this->prepareVO($this->json_parsed->filter_params, new GradeProdutosVO);
            //$vo->codloja = (int) $this->getVal($args, 'codloja');

            if (isset($vo->inativar)) {
                $vo->inativar = $this->getSearchedOptions("true-1-t", $vo->inativar, 'true', 'false');
            }

            $model = new GradeProdutos();
            $model->listToDownloadPlan($vo);

            if ($model->countResults == 0) {
                throw new SequenceException("Não há registros de produtos para esta loja.");
            }

            return $this->getExcel($model->result, "grade-products-sequenceweb-emp-{$this->lojaMain()}-loja-{$vo->codloja}.xls", "Grade de Produtos Sequence Web", "Grade de Produtos Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        $model = new GradeProdutos();

        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $vo = $this->setVOForCountToApi($request, new GradeProdutosVO);
        $vo->codproduto = (int) $this->getVal($args, 'id');

        $total = $model->countDataToApi($vo)[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, new GradeProdutosVO, $currentPage);
        $vo->codproduto = (int) $this->getVal($args, 'id');

        $model->listarDadosToApi($vo);

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new GradeProdutosVO();
            $vo->codproduto = (int) $this->getVal($args, 'id');
            $vo->codgradeproduto = (int) $this->getVal($args, 'codgradeproduto');

            $model = new GradeProdutos();
            $model->listarDadosToApi($vo);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }

    }

    public function saveToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            // Se passa a chave especificacoes, é em lote
            if (!empty($this->getVal($this->body, 'especificacoes'))) {

                if (is_array($this->getVal($this->body, 'especificacoes'))) {

                    $arrIds = [];

                    foreach ($this->getVal($this->body, 'especificacoes') as $especificacao) {

                        $vo = $this->prepareVO($especificacao, new GradeProdutosVO);
                        $vo->codproduto = (int) $this->getVal($args, 'id');
                        $vo->codgradeproduto = (int) $this->getVal($args, 'codgradeproduto');

                        // para casos onde o código da grade não é passado.
                        if (empty($vo->codgradeproduto)) {
                            (new GradeProdutos())->excluirRegistroComposto($vo);
                        }

                        //throw new SequenceException("teste");

                        $model = new GradeProdutos();
                        $dados = $model->insertNewApi($vo);

                        array_push($arrIds, [
                            "codgradeproduto" => $dados->codgradeproduto,
                            "codespecificacaoproduto" => $dados->codespecificacaoproduto,
                        ]);
                    }

                    return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $arrIds), 200);
                }

            } else {

                $model = new GradeProdutos();
                $vo = $this->prepareVO($this->body, new GradeProdutosVO);
                $vo->codproduto = (int) $this->getVal($args, 'id');
                $vo->codgradeproduto = (int) $this->getVal($args, 'codgradeproduto');
                $dados = $model->insertNewApi($vo);

                return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codgradeproduto), 200);

            }

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }
    }

    // Exclui e reeinsere todos os itens da grade
    public function redefineToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            // Se passa a chave especificacoes, é em lote
            if (empty($this->getVal($this->body, 'especificacoes'))) {
                throw new SequenceException("Não houve especificações para este produto.");
            }

            if (is_array($this->getVal($this->body, 'especificacoes'))) {

                $arrIds = [];

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                $vo = new GradeProdutosVO();
                $vo->codproduto = (int) $this->getVal($args, 'id');

                if (empty($vo->codproduto)) {
                    throw new SequenceException("Necessário informar o código do produto");
                }

                $model = new GradeProdutos();
                $dados = $model->excluirGradeProduto($vo);

                foreach ($this->getVal($this->body, 'especificacoes') as $key => $especificacao) {

                    $vo = $this->prepareVO($especificacao, new GradeProdutosVO);
                    $vo->codproduto = (int) $this->getVal($args, 'id');

                    if (empty($vo->codespecificacaoproduto)) {
                        throw new SequenceException("Código da especificação " . $key . " não informada.");
                    }

                    $model = new GradeProdutos();
                    $dados = $model->insertNewApi($vo);

                    array_push($arrIds, [
                        "codgradeproduto" => $dados->codgradeproduto,
                        "codespecificacaoproduto" => $dados->codespecificacaoproduto,
                    ]);
                }

                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

                return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $arrIds), 200);
            }

            throw new SequenceException("Não houve especificações para este produto.");

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }
    }

    public function inativarToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $model = new GradeProdutos();

            $vo = $this->prepareVO($this->body, new GradeProdutosVO);
            $vo->codgradeproduto = (int) $this->getVal($args, 'codgradeproduto');
            $vo->inativar = 't';

            $dados = $model->toggleInativarApi($vo);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro inativado com sucesso", $dados->codgradeproduto), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }
    }

    public function excluirToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            // Se passa a chave especificacoes, é em lote
            if (!empty($this->getVal($this->body, 'especificacoes'))) {

                if (is_array($this->getVal($this->body, 'especificacoes'))) {

                    $arrIds = [];

                    foreach ($this->getVal($this->body, 'especificacoes') as $especificacao) {
                        $model = new GradeProdutos();
                        $vo = $this->prepareVO($especificacao, new GradeProdutosVO);
                        $vo->codproduto = (int) $this->getVal($args, 'id');

                        $dados = $model->excluirRegistroComposto($vo);

                        array_push($arrIds, [
                            "codgradeproduto" => $dados->codgradeproduto,
                            "codespecificacaoproduto" => $dados->codespecificacaoproduto,
                        ]);
                    }

                    return $response->withJson($this->prepareSuccessResponseToApi([], "Registros excluídos com sucesso"), 200);
                }

            } else {

                $model = new GradeProdutos();
                $vo = $this->prepareVO($this->body, new GradeProdutosVO);
                $vo->codproduto = (int) $this->getVal($args, 'id');
                $dados = $model->excluirRegistroComposto($vo);

                return $response->withJson($this->prepareSuccessResponseToApi([], "Registro excluído com sucesso"), 200);

            }

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }
    }

    public function ativarToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $model = new GradeProdutos();

            $vo = $this->prepareVO($this->body, new GradeProdutosVO);
            $vo->codgradeproduto = (int) $this->getVal($args, 'codgradeproduto');
            $vo->inativar = 'f';

            $dados = $model->toggleInativarApi($vo);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro ativado com sucesso", $dados->codgradeproduto), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }
    }

}

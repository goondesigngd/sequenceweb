<?php

use Slim\Http\Request;
use Slim\Http\Response;

class FornecedoresController extends Controller
{

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function save(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $model = new Fornecedores();

            $vo = $model->insertNewBlock($this->prepareVO($this->body, new FornecedoresVO));

            $this->arrMsgSuccess = array('success' => true, 'msg' => "Fornecedor cadastrado com sucesso.", 'id' => $vo->codfornecedor);

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new Fornecedores();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args)
    {
        $vo = new FornecedoresVO();
        $vo->codfornecedor = $this->getVal($args, 'id');

        $model = new Fornecedores();
        $model->getAll($vo);

        // Imagens
        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codfornecedor = $vo->codfornecedor;
        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->listToServices($fotosCadastrosVO);

        $model->set("imgs", $fotosCadastros->result);

        return $response->withJson($model->result[0], 200);
    }

    public function remove(Request $request, Response $response, $args)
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

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new FornecedoresVO();
                $vo->codfornecedor = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Fornecedores();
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

                $vo = new FornecedoresVO();
                $vo->codfornecedor = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Fornecedores();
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
        $vo = new FornecedoresVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "razao"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("razao");
        }

        if (!is_null($request->getParam("ids"))) {
            $vo->ids = $request->getParam("ids");
        }

        if (!is_null($request->getParam("codfornecedor"))) {
            $vo->codfornecedor = $request->getParam("codfornecedor");
        }

        if (!is_null($request->getParam("razao"))) {
            $vo->razao = $request->getParam("razao");
        }

        if (!is_null($request->getParam("fantasia"))) {
            $vo->fantasia = $request->getParam("fantasia");
        }

        if (!is_null($request->getParam("fornecedor"))) {
            $vo->fornecedor = $request->getParam("fornecedor");
        }

        if (!is_null($request->getParam("transportadora"))) {
            $vo->transportadora = $request->getParam("transportadora");
        }

        if (!is_null($request->getParam("colaborador"))) {
            $vo->colaborador = $request->getParam("colaborador");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codfornecedor = $request->getParam("id");
        }

        if (!is_null($request->getParam("seek"))) {
            $vo->seek = $request->getParam("seek");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new FornecedoresVO();
        $vo->codfornecedor = $id;

        $modal = new Fornecedores();
        $modal->excluir($vo);
    }

    // Condições Financeiras do Fornecedor
    public function getListCondicoesFinanceirasFornecedores(Request $request, Response $response, $args = null)
    {
        $vo = new CondicoesFinanceirasFornecedoresVO();
        $vo->codfornecedor = $this->getVal($args, 'codfornecedor');

        $model = new CondicoesFinanceirasFornecedores();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneCondicoesFinanceirasFornecedores(Request $request, Response $response, $args = null)
    {
        $vo = new CondicoesFinanceirasFornecedoresVO();
        $vo->codfornecedor = $this->getVal($args, 'codfornecedor');
        $vo->codcondicaofinanceirafornecedor = $this->getVal($args, 'codcondicaofinanceirafornecedor');

        $model = new CondicoesFinanceirasFornecedores();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveCondicoesFinanceirasFornecedores(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new CondicoesFinanceirasFornecedores();
            $id = $model->insertNew($this->prepareVO($body, new CondicoesFinanceirasFornecedoresVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codfornecedor' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeCondicoesFinanceirasFornecedores(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new CondicoesFinanceirasFornecedoresVO();
            $vo->codcondicaofinanceirafornecedor = $this->getVal($args, 'codcondicaofinanceirafornecedor');

            $model = new CondicoesFinanceirasFornecedores();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiCondicoesFinanceirasFornecedores(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new CondicoesFinanceirasFornecedoresVO();
                $vo->codcondicaofinanceirafornecedor = $this->getVal($item, 'codcondicaofinanceirafornecedor');

                $model = new CondicoesFinanceirasFornecedores();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function getListProdutosColaboradores(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosColaboradoresVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');

        $model = new ProdutosColaboradores();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => 1], 200);
    }

    public function getOneProdutosColaboradores(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosColaboradoresVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');
        $vo->codfornecedor = $this->getVal($args, 'codfornecedor');

        $model = new ProdutosColaboradores();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        try {
            $model = new Fornecedores();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, new FornecedoresVO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new FornecedoresVO, $currentPage);

            //dd($vo);

            $model->listarDadosToApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new FornecedoresVO();
            $vo->codfornecedor = (int) $this->getVal($args, 'id');

            $model = new Fornecedores();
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

            $vo = $this->prepareVO($this->body, new FornecedoresVO);

            $this->validator->addField($vo->razao, "Razão")->required();
            $this->validator->addField($vo->fantasia, "Fantasia")->required();
            $this->validator->validateAll();

            $vo->codfornecedor = (int) $this->getVal($args, 'id');

            if (isset($this->body['uf']) && !empty($this->body['uf'])) {

                $vo->codestado = (new Fornecedores())->row("estados", "sigla", $this->body['uf'])->get("codestado");

                $cidadesVO = new CidadesVO();
                $cidadesVO->descricao = $this->body['cidade'];
                $cidadesVO->siglaestado = $this->body['uf'];

                $cidadesModel = new Cidades();
                $cidadesModel->consultaPorNome($cidadesVO);

                if (empty($cidadesModel->result)) {

                    $cidadesVO = new CidadesVO();
                    $cidadesVO->descricao = $this->body['cidade'];
                    $cidadesVO->siglaestado = $this->body['uf'];

                    $cidadesModel = new Cidades();
                    $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

                    $vo->codcidade = $cidadesVO->codcidade;

                } else {
                    $vo->codcidade = $cidadesModel->get('codcidade');
                }

            }

            if (isset($this->body['pais']) && !empty($this->body['pais'])) {
                $vo->codpais = (new Fornecedores())->row("paises", "descricao", $this->body['pais'])->get("codpais");
            }

            $model = new Fornecedores();
            $model->forceFieldsEmpty();

            $dados = $model->insertNewBlock($vo);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codfornecedor), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }

    }

    // Horários
    public function getListHorarios(Request $request, Response $response, $args)
    {
        $vo = new HorariosFornecedorVO();
        $vo->codfornecedor = $this->getVal($args, 'id');

        if (empty($vo->codfornecedor)) {
            $vo->codfornecedor = $this->getVal($args, 'codfornecedor');
        }

        $model = new HorariosFornecedor();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneHorarios(Request $request, Response $response, $args)
    {
        $vo = new HorariosFornecedorVO();
        $vo->codfornecedor = $this->getVal($args, 'codfornecedor');
        $vo->codhorariofornecedor = $this->getVal($args, 'codhorariofornecedor');

        $model = new HorariosFornecedor();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveHorarios(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new HorariosFornecedor();

            $vo = $this->prepareVO($body, new HorariosFornecedorVO);

            $this->validator->validateAllByConfig($vo, "horariosfornecedor", (empty($vo->codhorariofornecedor) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            // Verifica se a hora de início é maior que a de término
            if ($vo->horarioinicial >= $vo->horariofinal) {
                throw new SequenceException("Não foi possível salvar o registro pois os horários estão inválidos");
            }

            // Valida conflitos de horários
            $model->checkConflitoHorario($vo);

            $vo = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codfornecedor' => $vo->codhorariofornecedor);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeHorarios(Request $request, Response $response, $args)
    {
        try {

            $vo = new HorariosFornecedorVO();
            $vo->codfornecedor = $this->getVal($args, 'codfornecedor');
            $vo->codhorariofornecedor = $this->getVal($args, 'codhorariofornecedor');

            $model = new HorariosFornecedor();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    public function removeMultiHorarios(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new HorariosFornecedorVO();
                $vo->codhorariofornecedor = $this->getVal($item, 'codhorariofornecedor');

                $model = new HorariosFornecedor();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {
            $body = $request->getParsedBody();

            $vo = new FornecedoresVO();
            $vo->codfornecedor = $this->getVal($args, 'id');

            $model = new Fornecedores();
            $model->listarDadosAMF($vo);

            $paginasVO = new PaginasVO();
            $paginasVO->codpagina = $this->getVal($body, 'codpagina');

            $paginas = new Paginas();
            $paginas->listarDadosAMF($paginasVO);

            $paginasVO->tipodimensaopq = $paginas->result[0]->tipodimensaopq;
            $paginasVO->tipodimensaogd = $paginas->result[0]->tipodimensaogd;
            $paginasVO->dimensaofixapq = $paginas->result[0]->dimensaofixapq;
            $paginasVO->dimensaofixagd = $paginas->result[0]->dimensaofixagd;
            $paginasVO->alturafixapq = $paginas->result[0]->alturafixapq;
            $paginasVO->largurafixapq = $paginas->result[0]->largurafixapq;
            $paginasVO->alturafixagd = $paginas->result[0]->alturafixagd;
            $paginasVO->largurafixagd = $paginas->result[0]->largurafixagd;
            $paginasVO->qualidadeimg = (int) $paginas->result[0]->qualidadeimg;
            $paginasVO->qualidadeimg = ($paginasVO->qualidadeimg == 0 ? null : $paginasVO->qualidadeimg);

            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];
            for ($i = 0; $i < getCounter($_FILES['imagesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['imagesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['imagesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['imagesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['imagesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['imagesInput'] = $file;

                $obFotoCadastrosVO = new FotosCadastrosVO();
                $obFotoCadastrosVO->codfornecedor = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codfornecedor, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codfornecedor, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codfornecedor, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codfornecedor, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codfornecedor, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codfornecedor, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codfornecedor, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codfornecedor, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();
                $obFotosCadastros->cadastraImgFornecedor($obFotoCadastrosVO);
            }

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function updateImage(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        try {
            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');
            $fotosCadastroVO->title = $this->getVal($body, 'title');

            $model = new FotosCadastros();
            $model->alterarDescricao($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function definirCapaImage(Request $request, Response $response, $args = null)
    {
        try {
            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codfornecedor = $this->getVal($args, 'id');
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->definirImagemCapa($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteImage(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new FotosCadastrosVO();
            $vo->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteMultiImage(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new FotosCadastrosVO();
                $vo->codfotocadastro = $this->getVal($item, 'codfotocadastro');

                $model = new FotosCadastros();
                $model->deletarDadosAMF($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function orderImages(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            foreach ($body as $i => $item) {
                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codfotocadastro = $this->getVal($this->getVal($item, 'item'), 'codfotocadastro');
                $fotosCadastrosVO->ordem = $i + 1;

                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->orderItem($fotosCadastrosVO);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Ordenação realizada com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

}

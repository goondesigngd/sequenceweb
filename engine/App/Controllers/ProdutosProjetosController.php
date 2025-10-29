<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ProdutosProjetosController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new ProdutosProjetos();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new ProdutosProjetosVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "fornecedor", "cliente", "datacriacao", "referencia"];

        $model->listarDadosAMF($this->setVO($request, new ProdutosProjetosVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valorfinaltotal" => $totalData->valorfinaltotal,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args)
    {

        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'id');

        $model = new ProdutosProjetos();
        $model->listarDadosAMF($vo);

        $projeto = $model->result[0];

        // Arquivos
        $filesVO = new FilesVO();
        $filesVO->codprojeto = $vo->codprojeto;

        $files = new Files();
        $files->listToServices($filesVO);

        $projeto->files = $files->result;
        $projeto->countfiles = $files->getCount();

        return $response->withJson($projeto, 200);
    }

    public function save(Request $request, Response $response)
    {

        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ProdutosProjetosVO);

            $this->validator->addField($vo->codcliente, "Cliente")->required();

            // atribuido para o arquivo field
            //$this->validator->addField($vo->codtransportadora, "Transportadora")->required();
            $this->validator->validateAll();

            $this->validator->validateAllByConfig($vo, "projetos", (empty($vo->codprojeto) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            if (!empty($vo->codprojeto)) {
                //$this->validator->addField($vo->codfinanceira, "Tabela de condições.")->required();
                //$this->validator->addField($vo->codcondicaofinanceira, "Condição da tabela.")->required();
                //$this->validator->addField($vo->primeirovencimento, "Informe a data do primeiro pagamento.")->required();
                $this->validator->validateAll();
            }

            $model = new ProdutosProjetos();
            $vo = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Orçamento Cadastrado com sucesso.", 'id' => $vo->codprojeto);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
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

    public function removeMulti(Request $request, Response $response, $args)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('success' => true, 'msg' => "Registros excluídos com sucesso."), 200);
    }

    private function removeItem($id)
    {
        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $id;

        $model = new ProdutosProjetos();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ProdutosProjetosVO();
                $vo->codprojeto = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new ProdutosProjetos();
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

                $vo = new ProdutosProjetosVO();
                $vo->codprojeto = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new ProdutosProjetos();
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
        $vo = new ProdutosProjetosVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "fornecedor", "cliente", "datacriacao"])) {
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
            $vo->codprojeto = $request->getParam("id");
        }

        if (!is_null($request->getParam("codcliente"))) {
            $vo->codcliente = $request->getParam("codcliente");
        }

        if (!is_null($request->getParam("codfornecedor"))) {
            $vo->codfornecedor = $request->getParam("codfornecedor");
        }

        if (!is_null($request->getParam("datacriacaoinicial"))) {
            $vo->datacriacaoinicial = $request->getParam("datacriacaoinicial");
        }

        if (!is_null($request->getParam("datacriacaofinal"))) {
            $vo->datacriacaofinal = $request->getParam("datacriacaofinal");
        }

        return $vo;
    }

    // Itens
    public function getListProducts(Request $request, Response $response, $args)
    {
        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'id');

        if (empty($vo->codprojeto)) {
            $vo->codprojeto = $this->getVal($args, 'codprojeto');
        }

        $model = new ProdutosProjetos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneProducts(Request $request, Response $response, $args)
    {
        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'codprojeto');
        $vo->codprodutoprojeto = $this->getVal($args, 'codprodutoprojeto');

        $model = new ProdutosProjetos();
        $model->listarDadosAMF($vo);

        $especVO = new EspecProdProjetosVO();
        $especVO->codprodutoprojeto = $this->getVal($args, 'codprodutoprojeto');
        $espec = new EspecProdProjetos();
        $espec->listarDadosAMF($especVO);

        $model->result[0]->filtrosespecificacoes = $this->getFiltrosGruposEspecificacoes($espec->result);
        $model->result[0]->especificacoes = $espec->result;

        // Arquivos
        $filesVO = new FilesVO();
        $filesVO->codprodutoprojeto = $vo->codprodutoprojeto;

        $files = new Files();
        $files->listToServices($filesVO);

        $model->result[0]->files = $files->result;
        $model->result[0]->countfiles = $files->getCount();

        return $response->withJson($model->result[0], 200);
    }

    public function saveProducts(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ProdutosProjetosVO);

            $this->validator->addField($vo->quantidade, "Quantidade")->required();
            //$this->validator->addField($vo->valorunitario, "Valor Unitário")->required();
            //$this->validator->addField($vo->valortotal, "Valor Total")->required();
            $this->validator->addField($vo->codestagioprodutoprojeto, "Estágio")->required();
            $this->validator->validateAll();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new ProdutosProjetos();
            $vo = $model->insertNew($vo);

            //$this->calculaTotaisItem($vo->codprojeto);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'id' => $vo->codprodutoprojeto);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeProducts(Request $request, Response $response, $args)
    {

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = new ProdutosProjetosVO();
            $vo->codprojeto = $this->getVal($args, 'codprojeto');
            $vo->codprodutoprojeto = $this->getVal($args, 'codprodutoprojeto');

            $model = new ProdutosProjetos();
            $model->excluir($vo);

            $this->calculaTotaisItem($vo->codprojeto);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    public function removeMultiProducts(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosProjetosVO();
                $vo->codprodutoprojeto = $this->getVal($item, 'codprodutoprojeto');

                $model = new ProdutosProjetos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'codprojeto');

        $this->calculaTotaisItem($vo->codprojeto);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function insertFileProducts(Request $request, Response $response, $args)
    {

        try {
            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];

            for ($i = 0; $i < getCounter($_FILES['filesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['filesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['filesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['filesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['filesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {

                $_FILES['filesInput'] = $file;

                $filesVO = new FilesVO();
                $filesVO->codprodutoprojeto = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $filesVO->codprodutoprojeto, DIRFILES, ConexaoPadrao::getSchema());

                $filesVO->link = $obImag->getNovoNome();
                $filesVO->nome = $obImag->getName();
                $filesVO->tamanho = $obImag->getTamanho();
                $filesVO->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($filesVO);
            }

            return $response->withJson(array('success' => true, 'msg' => "Arquivo anexado com sucesso"), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function deleteFileProducts(Request $request, Response $response, $args)
    {
        try {

            $vo = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');

            $model = new Files();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('success' => true, 'msg' => "Arquivo removido com sucesso"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function updateFileProducts(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        try {

            $vo = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');
            $vo->descricao = $this->getVal($body, 'descricao');

            $model = new Files();
            $model->alterarDescricao($vo);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    // Projects
    public function getListProjects(Request $request, Response $response, $args)
    {
        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'id');

        if (empty($vo->codprojeto)) {
            $vo->codprojeto = $this->getVal($args, 'codprojeto');
        }

        $model = new ProdutosProjetos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneProjects(Request $request, Response $response, $args)
    {
        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'codprojeto');

        $model = new ProdutosProjetos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveProjects(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ProdutosProjetosVO);

            $this->validator->addField($vo->titulo, "Título")->required();
            $this->validator->addField($vo->codprojeto, "Código de Orçamento de vendas ")->required();
            //$this->validator->addField($vo->valorunitario, "Valor Unitário")->required();
            //$this->validator->addField($vo->valortotal, "Valor Total")->required();
            $this->validator->validateAll();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new ProdutosProjetos();
            $vo = $model->insertNew($vo);

            // $this->calculaTotaisItem($vo->codprojeto);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'id' => $vo->id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeProjects(Request $request, Response $response, $args)
    {

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = new ProdutosProjetosVO();
            $vo->codprojeto = $this->getVal($args, 'codprojeto');
            //$vo->codprojeto = $this->getVal($args, 'codprojeto');

            $model = new ProdutosProjetos();
            $model->excluir($vo);

            // $this->calculaTotaisItem($vo->codprojeto);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    public function insertFile(Request $request, Response $response, $args)
    {

        try {
            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];

            for ($i = 0; $i < getCounter($_FILES['filesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['filesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['filesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['filesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['filesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {

                $_FILES['filesInput'] = $file;

                $filesVO = new FilesVO();
                $filesVO->codprojeto = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $filesVO->codprojeto, DIRFILES, ConexaoPadrao::getSchema());

                $filesVO->link = $obImag->getNovoNome();
                $filesVO->nome = $obImag->getName();
                $filesVO->tamanho = $obImag->getTamanho();
                $filesVO->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($filesVO);
            }

            return $response->withJson(array('success' => true, 'msg' => "Arquivo anexado com sucesso"), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function deleteFile(Request $request, Response $response, $args)
    {
        try {

            $vo = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');

            $model = new Files();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('success' => true, 'msg' => "Comrpovante removido com sucesso"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    private function calculaTotaisItem($codprojeto)
    {

        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $codprojeto;

        $model = new ProdutosProjetos();
        $model->listarDadosAMF($vo);

        $projetoVO = new ProdutosProjetosVO();
        $projetoVO->codprojeto = $codprojeto;

        $projetoModel = new ProdutosProjetos();
        $projetoModel->listarDadosAMF($projetoVO);

        $projeto = $projetoModel->result[0];

        $projeto->valortotal = 0;
        $projeto->valorseguro = 0;
        $projeto->valorfrete = 0;
        //$projeto->valordespesa = 0;
        $projeto->valordesconto = 0;
        $projeto->valorfinal = 0;

        foreach ($model->result as $item) {
            $projeto->valortotal += $item->valortotal;
            $projeto->valorseguro += $item->valorseguro;
            $projeto->valorfrete += $item->valorfrete;
            //$projeto->valordespesa += $item->valordespesa;
            $projeto->valordesconto += $item->valordesconto;
            //$projeto->valorfinal += $item->valortotalcomdesconto;

            $projeto->valorfinal += $item->valortotalfinal;
        }

        $projetoModel->insertNew($this->prepareVO($projeto, new ProdutosProjetosVO));
    }

    /// Comissoes do orçamento

    public function incluirComissionado(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ComissoesProjetosVO);

            $vo->codprojeto = $this->getVal($args, 'id');

            $comissoesProjetos = new ComissoesProjetos();
            $comissoesProjetos->getAll($vo);

            if (getCounter($comissoesProjetos->result) > 0) {
                throw new SequenceException("Comissionado já está incluso nas comissões desde orçamento.");
            }

            if ($vo->formacalculo == 1 && empty($vo->percentual)) {
                throw new SequenceException(" Necessário informar um percencual de comissão.");
            }

            if ($vo->formacalculo == 2 && empty($vo->valor)) {
                throw new SequenceException(" Necessário informar um valor de comissão.");
            }

            $fornecedores = (new Fornecedores())->row("fornecedores", "codfornecedor", $vo->codcomissionado);

            //$vo->codvendedor = $fornecedores->get("codfornecedor");
            $vo->codgrupocolaborador = $fornecedores->get("codgrupocolaborador");

            if (empty($fornecedores->get("codgrupocolaborador"))) {
                throw new SequenceException("Não foi informado grupo para este colaborador");
            }

            // $grupoColaboradores = (new GrupoColaboradores())->row("grupocolaboradores", "codgrupocolaborador", $fornecedores->get("codgrupocolaborador"));

            // // % ou $
            // $projetoVendasVO = new ProdutosProjetosVO();
            // $projetoVendasVO->codprojeto = $vo->codprojeto;

            // $model = new ProdutosProjetos();
            // $model->listarDadosAMF($projetoVendasVO);

            // // etapa dos calculos
            // if ($vo->formatodesconto == 1) {
            //     $vo->valordesconto = (((($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - $model->get("valordesconto")) / 100) * $vo->percdesconto);
            //     $vo->valorcalculado = ((($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - $model->get("valordesconto")) - $vo->valordesconto);
            // }

            // // etapa dos calculos
            // if ($vo->formatodesconto == 2) {
            //     $vo->percdesconto = ($vo->valordesconto / (($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - $model->get("valordesconto"))) * 100;
            //     $vo->valorcalculado = ($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - ($model->get("valordesconto") + $vo->valordesconto);
            // }

            // $descontosProjetos = new DescontosProjetos();
            // $descontosProjetos->getTotalPercDescontoGrupoColab($vo);

            // if (($descontosProjetos->get("somapercdesconto") + $vo->percdesconto) > $grupoColaboradores->get("margemdesconto")) {
            //     throw new SequenceException("Soma dos percentuais maior que a margem desde usuário.");
            // }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $descontosProjetos = new ComissoesProjetos();
            $descontosProjetos->insertNew($vo);

            // atusalização do valor do orçamento

            // $projetoVendasVO = new ProdutosProjetosVO();
            // $projetoVendasVO->codprojeto = $vo->codprojeto;
            // $projetoVendasVO->valordesconto = ($vo->valordesconto + $model->get("valordesconto"));
            // $projetoVendasVO->valorfinal = $vo->valorcalculado;

            // $model = new ProdutosProjetos();
            // $model->forceFieldsEmpty(false);
            // $model->alterarDadosAMF($projetoVendasVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(['success' => false, 'msg' => 'OK'], 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function listComissionados(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        $vo = new ComissoesProjetosVO();
        $vo->codprojeto = (int) $this->getVal($args, 'id');

        //$vo->codprojeto = 50;

        $descontosProjetos = new ComissoesProjetos();
        $descontosProjetos->getAll($vo);

        return $response->withJson(["result" => $descontosProjetos->result], 200);
    }

    public function removerComissionado(Request $request, Response $response, $args)
    {

        // $body = $request->getParsedBody();

        // try {

        //     $obQuery = new QueryManager();
        //     $obQuery->strartTransaction(__METHOD__);

        //     $vo = new ComissoesProjetosVO();
        //     $vo->codprojeto = (int) $this->getVal($args, 'id');
        //     $vo->codcomissaoorcamentovenda = (int) $this->getVal($args, 'idcomissao');

        //     $descontosProjetos = new ComissoesProjetos();
        //     $descontosProjetos->excluir($vo);

        //     // $descontosProjetos = new DescontosProjetos();
        //     // $descontosProjetos->getTotalDescontoOrcamento($vo);

        //     // % ou $
        //     // $projetosVO = new ProdutosProjetosVO();
        //     // $projetosVO->codprojeto = $vo->codprojeto;

        //     // $model = new ProdutosProjetos();
        //     // $model->listarDadosAMF($projetosVO);

        //     // atusalização do valor do orçamento
        //     // $projetosVO = new ProdutosProjetosVO();
        //     // $projetosVO->codprojeto = $vo->codprojeto;
        //     // $projetosVO->valordesconto = $descontosProjetos->get("somavalordesconto");
        //     // $projetosVO->valorfinal = (($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - $descontosProjetos->get("somavalordesconto"));

        //     // $model = new ProdutosProjetos();
        //     // $model->forceFieldsEmpty(false);
        //     // $model->alterarDadosAMF($projetosVO);

        //     $obQuery = new QueryManager();
        //     $obQuery->commitTransaction(__METHOD__);

        //     return $response->withJson($vo, 200);

        // } catch (SequenceException $e) {
        //     $data = array('success' => false, 'msg' => $e->getMessage());
        //     return $response->withJson($data, 400);
        // }

    }

    private function getFiltrosGruposEspecificacoes($especificacoes)
    {
        $arrFiltros = [];
        $arrRetorno = [];

        // Percorre as especificações do orçamento
        foreach ($especificacoes as $especificacao) {
            // Apenas indexa no array de filtros se existir uma relação
            if (!empty($especificacao->relacaoespecificacao)) {
                // Cria um objeto com as informações do item do filtro (grupo de especificação no caso)
                $filtro = new \stdClass();
                $filtro->codgrupoespecificacaoproduto = $especificacao->codgrupo;
                $filtro->descricao = $especificacao->grupo;
                // Joga no array de filtros
                $arrFiltros[$especificacao->relacaoespecificacao][] = $filtro;
            }
        }

        // Percorre o array de filtros para criar os objetos referentes ao filtro (grupo de grupo de filtros)
        foreach ($arrFiltros as $relacao => $filtros) {
            // Cria o objeto com as informações do filtro
            $grupo = new \stdClass();
            $grupo->relacao = $relacao;
            $grupo->grupos = $filtros;
            // Joga no array para retornar
            array_push($arrRetorno, $grupo);
        }

        return $arrRetorno;
    }

    public function print(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'id');

        $model = new ProdutosProjetos();
        $model->listarDadosAMF($vo);

        $vo->codloja = $model->get("codloja");

        return $this->printReport($response, (new ProdutosProjetos())->printPreOrder($vo)->renderizar());
    }

}

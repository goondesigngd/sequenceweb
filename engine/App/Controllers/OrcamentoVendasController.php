<?php

use Slim\Http\Request;
use Slim\Http\Response;

class OrcamentoVendasController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new OrcamentoVendas();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new OrcamentoVendasVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "fornecedor", "cliente", "datacriacao", "referencia"];

        $model->listarDadosAMF($this->setVO($request, new OrcamentoVendasVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valorfinaltotal" => $totalData->valorfinaltotal,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args)
    {

        try {

            $vo = new OrcamentoVendasVO();
            $vo->codorcamentovenda = $this->getVal($args, 'id');
            $vo->codfornecedor = $request->getParam("codfornecedor");

            $model = new OrcamentoVendas();
            $model->listarDadosAMF($vo);

            if (getCounter($model->result) > 0) {

                $orcamento = $model->result[0];

                // Arquivos
                $filesVO = new FilesVO();
                $filesVO->codorcamentovenda = $vo->codorcamentovenda;

                $files = new Files();
                $files->listToServices($filesVO);

                $orcamento->files = $files->result;
                $orcamento->countfiles = $files->getCount();

                return $response->withJson($orcamento, 200);
            }

            throw new SequenceException("Registro não encontrado");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function save(Request $request, Response $response)
    {

        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new OrcamentoVendasVO);

            $this->validator->addField($vo->codcliente, "Cliente")->required();

            // atribuido para o arquivo field
            //$this->validator->addField($vo->codtransportadora, "Transportadora")->required();
            $this->validator->validateAll();

            $this->validator->validateAllByConfig($vo, "orcamentovendas", (empty($vo->codorcamentovenda) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            if (!empty($vo->codorcamentovenda)) {
                //$this->validator->addField($vo->codfinanceira, "Tabela de condições.")->required();
                //$this->validator->addField($vo->codcondicaofinanceira, "Condição da tabela.")->required();
                //$this->validator->addField($vo->primeirovencimento, "Informe a data do primeiro pagamento.")->required();
                $this->validator->validateAll();
            }

            $model = new OrcamentoVendas();
            $vo = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Orçamento Cadastrado com sucesso.", 'id' => $vo->codorcamentovenda);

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
        $vo = new OrcamentoVendasVO();
        $vo->codorcamentovenda = $id;

        $model = new OrcamentoVendas();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new OrcamentoVendasVO();
                $vo->codorcamentovenda = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new OrcamentoVendas();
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

                $vo = new OrcamentoVendasVO();
                $vo->codorcamentovenda = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new OrcamentoVendas();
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
        $vo = new OrcamentoVendasVO();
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
            $vo->codorcamentovenda = $request->getParam("id");
        }

        if (!is_null($request->getParam("tagsorcamentovendas"))) {
            $vo->tagsorcamentovendas = $request->getParam("tagsorcamentovendas");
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
    public function getListItens(Request $request, Response $response, $args)
    {
        $vo = new ProdutosOrcamentoVendaVO();
        $vo->codorcamentovenda = $this->getVal($args, 'id');

        if (empty($vo->codorcamentovenda)) {
            $vo->codorcamentovenda = $this->getVal($args, 'codorcamentovenda');
        }

        $model = new ProdutosOrcamentoVendas();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneItens(Request $request, Response $response, $args)
    {
        $vo = new ProdutosOrcamentoVendaVO();
        $vo->codorcamentovenda = $this->getVal($args, 'codorcamentovenda');
        $vo->codprodutoorcamentovenda = $this->getVal($args, 'codprodutoorcamentovenda');

        $model = new ProdutosOrcamentoVendas();
        $model->listarDadosAMF($vo);

        $especVO = new EspecProdOrcamentoVendasVO();
        $especVO->codprodutoorcamentovenda = $this->getVal($args, 'codprodutoorcamentovenda');
        $espec = new EspecProdOrcamentoVendas();
        $espec->listarDadosAMF($especVO);

        $model->result[0]->filtrosespecificacoes = $this->getFiltrosGruposEspecificacoes($espec->result);
        $model->result[0]->especificacoes = $espec->result;

        return $response->withJson($model->result[0], 200);
    }

    public function saveItens(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ProdutosOrcamentoVendaVO);

            $this->validator->addField($vo->quantidade, "Quantidade")->required();
            $this->validator->addField($vo->valorunitario, "Valor Unitário")->required();
            $this->validator->addField($vo->valortotal, "Valor Total")->required();
            $this->validator->validateAll();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new ProdutosOrcamentoVendas();
            $id = $model->insertNew($vo);

            $this->calculaTotaisItem($vo->codorcamentovenda);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codorcamentovenda' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeItens(Request $request, Response $response, $args)
    {

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = new ProdutosOrcamentoVendaVO();
            $vo->codorcamentovenda = $this->getVal($args, 'codorcamentovenda');
            $vo->codprodutoorcamentovenda = $this->getVal($args, 'codprodutoorcamentovenda');

            $model = new ProdutosOrcamentoVendas();
            $model->excluir($vo);

            $this->calculaTotaisItem($vo->codorcamentovenda);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    public function removeMultiItens(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosOrcamentoVendaVO();
                $vo->codprodutoorcamentovenda = $this->getVal($item, 'codprodutoorcamentovenda');

                $model = new ProdutosOrcamentoVendas();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        $vo = new ProdutosOrcamentoVendaVO();
        $vo->codorcamentovenda = $this->getVal($args, 'codorcamentovenda');

        $this->calculaTotaisItem($vo->codorcamentovenda);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Projects
    public function getListProjects(Request $request, Response $response, $args)
    {
        $vo = new ProjetosVO();
        $vo->codorcamentovenda = $this->getVal($args, 'id');

        if (empty($vo->codorcamentovenda)) {
            $vo->codorcamentovenda = $this->getVal($args, 'codorcamentovenda');
        }

        $projetosModel = new Projetos();
        $projetosModel->listarDadosAMF($vo);

        for ($i = 0; $i < getCounter($projetosModel->result); $i++) {

            # code...
            $produtosProjetosVO = new ProdutosProjetosVO();
            $produtosProjetosVO->codprojeto = $projetosModel->getItemNew("codprojeto", $i);

            $produtosProjetos = new ProdutosProjetos();
            $produtosProjetos->listarDadosAMF($produtosProjetosVO);

            //dd($produtosProjetos->result);

            $projetosModel->result[$i]->itens = $produtosProjetos->result;
        }

        return $response->withJson(["result" => $projetosModel->result], 200);
    }

    public function getOneProjects(Request $request, Response $response, $args)
    {
        $vo = new ProjetosVO();
        $vo->codorcamentovenda = $this->getVal($args, 'codorcamentovenda');
        $vo->codprojeto = $this->getVal($args, 'codprojeto');

        $model = new Projetos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveProjects(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ProjetosVO);

            $this->validator->addField($vo->titulo, "Título")->required();
            $this->validator->addField($vo->codorcamentovenda, "Código de Orçamento de vendas ")->required();
            //$this->validator->addField($vo->valorunitario, "Valor Unitário")->required();
            //$this->validator->addField($vo->valortotal, "Valor Total")->required();
            $this->validator->validateAll();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $orcamento = (new Projetos())->row("orcamentovendas", "codorcamentovenda", $vo->codorcamentovenda);

            $vo->codcliente = $orcamento->get("codcliente");
            $vo->codendereco = $orcamento->get("codendereco");

            $model = new Projetos();
            $vo = $model->insertNew($vo);

            // $this->calculaTotaisItem($vo->codorcamentovenda);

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

            $vo = new ProjetosVO();
            $vo->codprojeto = $this->getVal($args, 'codprojeto');
            $vo->codorcamentovenda = $this->getVal($args, 'codorcamentovenda');

            $model = new Projetos();
            $model->excluir($vo);

            // $this->calculaTotaisItem($vo->codorcamentovenda);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    public function removeMultiProjects(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProjetosVO();
                $vo->codprojeto = $this->getVal($item, 'codprojeto');

                $model = new Projetos();
                $model->excluir($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Projects
    public function getListItensProjects(Request $request, Response $response, $args)
    {
        $orcamentoVendasVO = new OrcamentoVendasVO();
        $orcamentoVendasVO->codorcamentovenda = $this->getVal($args, 'id');

        if (empty($orcamentoVendasVO->codorcamentovenda)) {
            $orcamentoVendasVO->codorcamentovenda = $this->getVal($args, 'codorcamentovenda');
        }

        $orcamentoVendas = new OrcamentoVendas();
        $orcamentoVendas->listAllProductsProjectsFromPreOrder($orcamentoVendasVO);

        return $response->withJson(["result" => $orcamentoVendas->result], 200);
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
                $filesVO->codorcamentovenda = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $filesVO->codorcamentovenda, DIRFILES, ConexaoPadrao::getSchema());

                $filesVO->link = $obImag->getNovoNome();
                $filesVO->nome = $obImag->getName();
                $filesVO->tamanho = $obImag->getTamanho();
                $filesVO->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($filesVO);
            }

            return $response->withJson(array('success' => true, 'msg' => "Comprovante anexado com sucesso"), 200);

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

    private function calculaTotaisItem($codorcamentovenda)
    {

        $vo = new ProdutosOrcamentoVendaVO();
        $vo->codorcamentovenda = $codorcamentovenda;

        $model = new ProdutosOrcamentoVendas();
        $model->listarDadosAMF($vo);

        $orcamentoVO = new OrcamentoVendasVO();
        $orcamentoVO->codorcamentovenda = $codorcamentovenda;

        $orcamentoModel = new OrcamentoVendas();
        $orcamentoModel->listarDadosAMF($orcamentoVO);

        $orcamento = $orcamentoModel->result[0];

        $orcamento->valortotal = 0;
        $orcamento->valorseguro = 0;
        $orcamento->valorfrete = 0;
        //$orcamento->valordespesa = 0;
        $orcamento->valordesconto = 0;
        $orcamento->valorfinal = 0;

        foreach ($model->result as $item) {
            $orcamento->valortotal += $item->valortotal;
            $orcamento->valorseguro += $item->valorseguro;
            $orcamento->valorfrete += $item->valorfrete;
            //$orcamento->valordespesa += $item->valordespesa;
            $orcamento->valordesconto += $item->valordesconto;
            //$orcamento->valorfinal += $item->valortotalcomdesconto;

            $orcamento->valorfinal += $item->valortotalfinal;
        }

        $orcamentoModel->insertNew($this->prepareVO($orcamento, new OrcamentoVendasVO));
    }

    public function efetivarPedido(Request $request, Response $response, $args)
    {

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = new OrcamentoVendasVO();
            $vo->codorcamentovenda = $this->getVal($args, 'id');

            $model = new OrcamentoVendas();
            $model->listarDadosAMF($vo);

            $pedidoVO = new PedidoVendasVO();
            $pedidoVO->codorcamentovenda = $model->get("codorcamentovenda");
            $pedidoVO->codloja = $model->get("codloja");
            $pedidoVO->codfornecedor = $model->get("codfornecedor");
            $pedidoVO->codcliente = $model->get("codcliente");
            $pedidoVO->codtransportadora = $model->get("codtransportadora");
            $pedidoVO->codendereco = $model->get("codendereco");

            // Se houver permissão, leva persiste a data do orçamento no pedido de vendas.
            if ($this->getValParamForceFalse("dataorcamentonopedidovendaefetivacao")) {
                $pedidoVO->emissao = $model->get("datacriacao");
            }

            $loja = (new Lojas())->row("lojas", "codloja", $pedidoVO->codloja);

            if ((int) $loja->get("prazoentrega") > 0) {
                $pedidoVO->dataprevisaoentrega = $this->getCurrentDate((int) $loja->get("prazoentrega"));
            }

            $pedidoVO->observacoes = $model->get("observacoes");
            $pedidoVO->referencia = $model->get("referencia");
            $pedidoVO->ordemcompra = $model->get("ordemcompra");

            $pedidoVO->origem = PedidoVendas::ORIGEM_ORCAMENTO;
            $pedidoVO->tipopedido = PedidoVendas::TIPO_PEDIDO_NORMAL;

            $pedidoVO->valorfrete = $model->get("valorfrete");
            $pedidoVO->valorseguro = $model->get("valorseguro");
            $pedidoVO->valordesconto = $model->get("valordesconto");
            $pedidoVO->valortotal = $model->get("valortotal");
            $pedidoVO->valorfinal = $model->get("valorfinal");
            $pedidoVO->parcela = $model->get("parcela");
            $pedidoVO->codcondicaofinanceira = $model->get("codcondicaofinanceira");
            $pedidoVO->codfinanceira = $model->get("codfinanceira");
            $pedidoVO->valorentrada = $model->get("valorentrada");
            $pedidoVO->primeirovencimento = $model->get("primeirovencimento");

            $this->validator->addField($pedidoVO->codendereco, "Endereço")->required();
            $this->validator->validateAll();

            $pedidoModel = new PedidoVendas();
            $newPedidoModel = $pedidoModel->insertNewBlock($pedidoVO);
            $pedidoVO->codpedidovenda = $newPedidoModel[0]->codpedidovenda;

            $itensVO = new ProdutosOrcamentoVendaVO();
            $itensVO->codorcamentovenda = $model->get("codorcamentovenda");

            $itensModel = new ProdutosOrcamentoVendas();
            $itensModel->listarDadosAMF($itensVO);

            if (getCounter($itensModel->result) == 0) {
                throw new SequenceException("Não existem itens para efetivar o oçamento.");
            }

            $pedidoVO->pesobrutomercadoria = 0;
            $pedidoVO->pesoliquidomercadoria = 0;

            foreach ($itensModel->result as $itemOrcamento) {

                $produto = (new Produtos())->row("produtos", "codproduto", $itemOrcamento->codproduto);

                $pedidoVO->pesobrutomercadoria += $produto->get("peso");
                $pedidoVO->pesoliquidomercadoria += $produto->get("peso");

                $pedidoItemVO = new ProdutosPedidoVendasVO();
                $pedidoItemVO->codpedidovenda = $pedidoVO->codpedidovenda;
                $pedidoItemVO->codproduto = $itemOrcamento->codproduto;
                $pedidoItemVO->descricaoauxiliar = $itemOrcamento->descricaoauxiliar;
                $pedidoItemVO->item = $itemOrcamento->item;
                $pedidoItemVO->referencia = $itemOrcamento->referencia;
                $pedidoItemVO->quantidade = $itemOrcamento->quantidade;
                $pedidoItemVO->codpes = $itemOrcamento->codpes;
                $pedidoItemVO->valorfrete = $itemOrcamento->valorfrete;
                $pedidoItemVO->valorseguro = $itemOrcamento->valorseguro;
                $pedidoItemVO->percipi = $itemOrcamento->percipi;
                $pedidoItemVO->baseipi = $itemOrcamento->baseipi;
                $pedidoItemVO->valoripi = $itemOrcamento->valoripi;
                $pedidoItemVO->percicms = $itemOrcamento->percicms;
                $pedidoItemVO->baseicms = $itemOrcamento->baseicms;
                $pedidoItemVO->valoricms = $itemOrcamento->valoricms;
                $pedidoItemVO->valorunitario = $itemOrcamento->valorunitario;
                $pedidoItemVO->valortotal = $itemOrcamento->valortotal;
                $pedidoItemVO->percdesconto = $itemOrcamento->percdesconto;
                $pedidoItemVO->valordesconto = $itemOrcamento->valordesconto;
                $pedidoItemVO->descricaocomplementar = $itemOrcamento->observacoes;
                $pedidoItemVO->valortotalcomdesconto = $itemOrcamento->valortotalcomdesconto;
                $pedidoItemVO->valortotalfinal = $itemOrcamento->valortotalfinal;

                /**
                 * @var $valortotal = soma dos itens do pedido (valor bruto)
                 */

                //$pedidoVO->valortotal += $pedidoItemVO->valortotal;
                //$pedidoVO->valordesconto += $pedidoItemVO->valordesconto;

                $pedidoItemModel = new ProdutosPedidoVendas();
                $pedidoItemModel->insertNew($pedidoItemVO);
            }

            /**
             * @var Valor final
             * $valor final = ($valortotal + $valordespesa + $valorseguro + $valorfrete) - $valordesconto;
             */
            //$pedidoVO->valorfinal = ($pedidoVO->valortotal + $pedidoVO->valorfrete + $pedidoVO->valordespesa) - $pedidoVO->valordesconto;

            //$pedidoVO->valortotal += $pedidoItemVO->valortotal;
            //$pedidoVO->valordesconto += $pedidoItemVO->valordesconto;

            // validação dos dados para efetivação do orçamento
            $this->validator->validateAllByConfig($model->result[0], "efetivacaoorcamentovendas", Validator::ACTION_INSERT);

            $cadastroEfetivacaoVO = new CadastrosVO();
            $cadastroEfetivacaoVO->codcadastro = $pedidoVO->codcliente;

            $cadastroEfetivacao = new Cadastros();
            $cadastroEfetivacao->listToEfetivacao($cadastroEfetivacaoVO);

            $this->validator->validateAllByConfig($cadastroEfetivacao->result[0], "efetivacaoorcamentovendas_cliente", Validator::ACTION_INSERT);

            $enderecoVOEfetivacaoVO = new EnderecosVO();
            $enderecoVOEfetivacaoVO->codcadastro = $pedidoVO->codcliente;
            $enderecoVOEfetivacaoVO->codendereco = $pedidoVO->codendereco;

            $enderecoEfetivacao = new Enderecos();
            $enderecoEfetivacao->getAll($enderecoVOEfetivacaoVO);

            $this->validator->validateAllByConfig($enderecoEfetivacao->result[0], "efetivacaoorcamentovendas_endereco", Validator::ACTION_INSERT);

            $pedidoModel = new PedidoVendas();
            $newPedidoModel = $pedidoModel->insertNewBlock($pedidoVO);

            // $pedidoModel = new PedidoVendas();
            // $pedidoModel->insertNewBlock($pedidoVO);

            (new OrcamentoVendas())->newFlowStageForIdForm(1, 3, 'pedidovendas', $pedidoVO->codpedidovenda, 'orcamentovendas', $model->get("codorcamentovenda"));

            // Insere primeira etapa no pedido
            $relacaoEtapasPedidos = new RelacaoEtapasPedidos();
            $relacaoEtapasPedidos->insertNewStageDefault($pedidoVO->codpedidovenda);

            //$this->createSoundNotification("nv-ped-vend.ogg", "Novo Pedido de vendas " . $pedidoVO->codpedidovenda);

            $data = array('success' => true, 'msg' => "Pedido de venda gerado com sucesso.", 'id' => $pedidoVO->codpedidovenda);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function converterPedido(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = new OrcamentoVendasVO();
            $vo->codorcamentovenda = $this->getVal($args, 'id');

            $model = new OrcamentoVendas();
            $model->listarDadosAMF($vo);

            $pedidoVO = new PedidoVendasVO();
            $pedidoVO->codorcamentovenda = $model->get("codorcamentovenda");
            $pedidoVO->codloja = $model->get("codloja");
            $pedidoVO->codfornecedor = $model->get("codfornecedor");
            $pedidoVO->codcliente = $model->get("codcliente");
            $pedidoVO->codtransportadora = $model->get("codtransportadora");
            $pedidoVO->codendereco = $model->get("codendereco");

            // Se houver permissão, leva persiste a data do orçamento no pedido de vendas.
            if ($this->getValParamForceFalse("dataorcamentonopedidovendaefetivacao")) {
                $pedidoVO->emissao = $model->get("datacriacao");
            }

            $loja = (new Lojas())->row("lojas", "codloja", $pedidoVO->codloja);

            if ((int) $loja->get("prazoentrega") > 0) {
                $pedidoVO->dataprevisaoentrega = $this->getCurrentDate((int) $loja->get("prazoentrega"));
            }

            $pedidoVO->observacoes = $model->get("observacoes");
            $pedidoVO->referencia = $model->get("referencia");
            $pedidoVO->ordemcompra = $model->get("ordemcompra");

            $pedidoVO->origem = PedidoVendas::ORIGEM_ORCAMENTO;
            $pedidoVO->tipopedido = PedidoVendas::TIPO_PEDIDO_NORMAL;

            $pedidoVO->valorfrete = $model->get("valorfrete");
            $pedidoVO->valorseguro = $model->get("valorseguro");
            $pedidoVO->valordesconto = $model->get("valordesconto");
            $pedidoVO->valortotal = $model->get("valortotal");
            $pedidoVO->valorfinal = $model->get("valorfinal");
            $pedidoVO->parcela = $model->get("parcela");
            $pedidoVO->codcondicaofinanceira = $model->get("codcondicaofinanceira");
            $pedidoVO->codfinanceira = $model->get("codfinanceira");
            $pedidoVO->valorentrada = $model->get("valorentrada");
            $pedidoVO->primeirovencimento = $model->get("primeirovencimento");

            $this->validator->addField($pedidoVO->codendereco, "Endereço")->required();
            $this->validator->validateAll();

            $pedidoModel = new PedidoVendas();
            $newPedidoModel = $pedidoModel->insertNewBlock($pedidoVO);
            $pedidoVO->codpedidovenda = $newPedidoModel[0]->codpedidovenda;

            $pedidoVO->pesobrutomercadoria = 0;
            $pedidoVO->pesoliquidomercadoria = 0;

            if (isset($this->body["items"])) {

                foreach ($this->body["items"] as $item) {

                    $produtosProjetosVO = $this->prepareVO($item, new ProdutosProjetosVO);

                    $produto = (new Produtos())->row("produtos", "codproduto", $produtosProjetosVO->codproduto);

                    $pedidoVO->pesobrutomercadoria += $produto->get("peso");
                    $pedidoVO->pesoliquidomercadoria += $produto->get("peso");

                    $pedidoItemVO = new ProdutosPedidoVendasVO();
                    $pedidoItemVO->codpedidovenda = $pedidoVO->codpedidovenda;
                    $pedidoItemVO->codproduto = $produtosProjetosVO->codproduto;
                    $pedidoItemVO->descricaoauxiliar = $produtosProjetosVO->descricaoauxiliar;
                    $pedidoItemVO->item = $produtosProjetosVO->item;
                    $pedidoItemVO->referencia = $produtosProjetosVO->referencia;
                    $pedidoItemVO->quantidade = $produtosProjetosVO->quantidade;
                    //$pedidoItemVO->codpes = $produtosProjetosVO->codpes;
                    //$pedidoItemVO->valorfrete = $produtosProjetosVO->valorfrete;
                    //$pedidoItemVO->valorseguro = $produtosProjetosVO->valorseguro;
                    //$pedidoItemVO->percipi = $produtosProjetosVO->percipi;
                    //$pedidoItemVO->baseipi = $produtosProjetosVO->baseipi;
                    //$pedidoItemVO->valoripi = $produtosProjetosVO->valoripi;
                    //$pedidoItemVO->percicms = $produtosProjetosVO->percicms;
                    //$pedidoItemVO->baseicms = $produtosProjetosVO->baseicms;
                    //$pedidoItemVO->valoricms = $produtosProjetosVO->valoricms;
                    $pedidoItemVO->valorunitario = $produtosProjetosVO->valorunitario;
                    $pedidoItemVO->valortotal = $produtosProjetosVO->valortotal;
                    $pedidoItemVO->percdesconto = $produtosProjetosVO->percdesconto;
                    $pedidoItemVO->valordesconto = $produtosProjetosVO->valordesconto;
                    $pedidoItemVO->descricaocomplementar = $produtosProjetosVO->descricaocomplementar;
                    $pedidoItemVO->valortotalcomdesconto = $produtosProjetosVO->valortotalcomdesconto;
                    $pedidoItemVO->valortotalfinal = $produtosProjetosVO->valortotalfinal;

                    /**
                     * @var $valortotal = soma dos itens do pedido (valor bruto)
                     */

                    if (empty($pedidoItemVO->valortotal)) {
                        throw new SequenceException("Item {$pedidoItemVO->referencia}/{$pedidoItemVO->item} sem valor para gerar pedido.");
                    }

                    $pedidoVO->valortotal += $pedidoItemVO->valortotal;
                    $pedidoVO->valordesconto += $pedidoItemVO->valordesconto;

                    $pedidoItemModel = new ProdutosPedidoVendas();
                    $pedidoItemVO = $pedidoItemModel->insertNew($pedidoItemVO);

                    // Consulta files do produto do projeto
                    $filesVO = new FilesVO();
                    $filesVO->codprodutoprojeto = (int) $produtosProjetosVO->codprodutoprojeto;

                    $filesVO->addOrder("codfile", "DESC");
                    $filesVO->addLimit(1);

                    $files = new Files();
                    $files->listToServices($filesVO);

                    //dd($filesVO, $files->result);

                    if (getCounter($files->result) > 0) {

                        $filesVO = new FilesVO();
                        $filesVO->codprodutopedidovenda = $pedidoItemVO->codprodutopedidovenda;
                        $filesVO->tipo = $files->getItemNew("tipo", 0);
                        $filesVO->nome = $files->getItemNew("nome", 0);
                        $filesVO->tamanho = $files->getItemNew("tamanho", 0);
                        $filesVO->link = $files->copiaArquivoFisico($files->getItemNew("link", 0));

                        $files = new Files();
                        $files->inserirDadosAMF($filesVO);

                    }

                }

            }

            /**
             * @var Valor final
             * $valor final = ($valortotal + $valordespesa + $valorseguro + $valorfrete) - $valordesconto;
             */
            $pedidoVO->valorfinal = ($pedidoVO->valortotal + $pedidoVO->valorfrete + $pedidoVO->valordespesa) - $pedidoVO->valordesconto;

            //$pedidoVO->valortotal += $pedidoItemVO->valortotal;
            //$pedidoVO->valordesconto += $pedidoItemVO->valordesconto;

            // validação dos dados para efetivação do orçamento
            $this->validator->validateAllByConfig($model->result[0], "efetivacaoorcamentovendas", Validator::ACTION_INSERT);

            $cadastroEfetivacaoVO = new CadastrosVO();
            $cadastroEfetivacaoVO->codcadastro = $pedidoVO->codcliente;

            $cadastroEfetivacao = new Cadastros();
            $cadastroEfetivacao->listToEfetivacao($cadastroEfetivacaoVO);

            $this->validator->validateAllByConfig($cadastroEfetivacao->result[0], "efetivacaoorcamentovendas_cliente", Validator::ACTION_INSERT);

            $enderecoVOEfetivacaoVO = new EnderecosVO();
            $enderecoVOEfetivacaoVO->codcadastro = $pedidoVO->codcliente;
            $enderecoVOEfetivacaoVO->codendereco = $pedidoVO->codendereco;

            $enderecoEfetivacao = new Enderecos();
            $enderecoEfetivacao->getAll($enderecoVOEfetivacaoVO);

            $this->validator->validateAllByConfig($enderecoEfetivacao->result[0], "efetivacaoorcamentovendas_endereco", Validator::ACTION_INSERT);

            $pedidoModel = new PedidoVendas();
            $newPedidoModel = $pedidoModel->insertNewBlock($pedidoVO);

            // $pedidoModel = new PedidoVendas();
            // $pedidoModel->insertNewBlock($pedidoVO);

            (new OrcamentoVendas())->newFlowStageForIdForm(1, 3, 'pedidovendas', $pedidoVO->codpedidovenda, 'orcamentovendas', $model->get("codorcamentovenda"));

            // Insere primeira etapa no pedido
            $relacaoEtapasPedidos = new RelacaoEtapasPedidos();
            $relacaoEtapasPedidos->insertNewStageDefault($pedidoVO->codpedidovenda);

            //$this->createSoundNotification("nv-ped-vend.ogg", "Novo Pedido de vendas " . $pedidoVO->codpedidovenda);

            $data = array('success' => true, 'msg' => "Pedido de venda gerado com sucesso.", 'id' => $pedidoVO->codpedidovenda);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function autorizarDesconto(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new DescontosOrcamentoVendasVO);

            $vo->codorcamentovenda = $this->getVal($args, 'id');

            $usuarios = new Usuarios();
            $usuarios->validateAccess((new UsuariosVO())
                    ->setProp('usuario', $vo->usuario)
                    ->setProp('senha', $this->encrypt($vo->senha)));

            if (getCounter($usuarios->result) == 0) {
                throw new SequenceException("Usuário não identificado.");
            }

            if (empty($usuarios->get("codcolaboradorpadrao"))) {
                throw new SequenceException("Não existe código de colaborador para este usuário.");
            }

            $fornecedores = (new Fornecedores())->row("fornecedores", "codfornecedor", $usuarios->get("codcolaboradorpadrao"));

            $vo->codvendedor = $fornecedores->get("codfornecedor");
            $vo->codgrupocolaborador = $fornecedores->get("codgrupocolaborador");

            if (empty($fornecedores->get("codgrupocolaborador"))) {
                throw new SequenceException("Não foi informado grupo para este colaborador");
            }

            $grupoColaboradores = (new GrupoColaboradores())->row("grupocolaboradores", "codgrupocolaborador", $fornecedores->get("codgrupocolaborador"));

            // % ou $
            $orcamentoVendasVO = new OrcamentoVendasVO();
            $orcamentoVendasVO->codorcamentovenda = $vo->codorcamentovenda;

            $model = new OrcamentoVendas();
            $model->listarDadosAMF($orcamentoVendasVO);

            // etapa dos calculos
            if ($vo->formatodesconto == 1) {
                $vo->valordesconto = (((($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - $model->get("valordesconto")) / 100) * $vo->percdesconto);
                $vo->valorcalculado = ((($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - $model->get("valordesconto")) - $vo->valordesconto);
            }

            // etapa dos calculos
            if ($vo->formatodesconto == 2) {
                $vo->percdesconto = ($vo->valordesconto / (($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - $model->get("valordesconto"))) * 100;
                $vo->valorcalculado = ($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - ($model->get("valordesconto") + $vo->valordesconto);
            }

            $descontosOrcamentoVendas = new DescontosOrcamentoVendas();
            $descontosOrcamentoVendas->getTotalPercDescontoGrupoColab($vo);

            if (($descontosOrcamentoVendas->get("somapercdesconto") + $vo->percdesconto) > $grupoColaboradores->get("margemdesconto")) {
                throw new SequenceException("Soma dos percentuais maior que a margem desde usuário.");
            }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $descontosOrcamentoVendas = new DescontosOrcamentoVendas();
            $descontosOrcamentoVendas->insertNew($vo);

            // atusalização do valor do orçamento

            $orcamentoVendasVO = new OrcamentoVendasVO();
            $orcamentoVendasVO->codorcamentovenda = $vo->codorcamentovenda;
            $orcamentoVendasVO->valordesconto = ($vo->valordesconto + $model->get("valordesconto"));
            $orcamentoVendasVO->valorfinal = $vo->valorcalculado;

            $model = new OrcamentoVendas();
            $model->forceFieldsEmpty(false);
            $model->alterarDadosAMF($orcamentoVendasVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($orcamentoVendasVO, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function descontoAutorizados(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        $vo = new DescontosOrcamentoVendasVO();
        $vo->codorcamentovenda = (int) $this->getVal($args, 'id');

        //$vo->codorcamentovenda = 50;

        $descontosOrcamentoVendas = new DescontosOrcamentoVendas();
        $descontosOrcamentoVendas->getAll($vo);

        return $response->withJson(["result" => $descontosOrcamentoVendas->result], 200);
    }

    public function removerDescontoAutorizado(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = new DescontosOrcamentoVendasVO();
            $vo->codorcamentovenda = (int) $this->getVal($args, 'id');
            $vo->coddescontoorcamentovenda = (int) $this->getVal($args, 'iddesconto');

            $descontosOrcamentoVendas = new DescontosOrcamentoVendas();
            $descontosOrcamentoVendas->excluir($vo);

            $descontosOrcamentoVendas = new DescontosOrcamentoVendas();
            $descontosOrcamentoVendas->getTotalDescontoOrcamento($vo);

            // % ou $
            $orcamentoVendasVO = new OrcamentoVendasVO();
            $orcamentoVendasVO->codorcamentovenda = $vo->codorcamentovenda;

            $model = new OrcamentoVendas();
            $model->listarDadosAMF($orcamentoVendasVO);

            // atusalização do valor do orçamento
            $orcamentoVendasVO = new OrcamentoVendasVO();
            $orcamentoVendasVO->codorcamentovenda = $vo->codorcamentovenda;
            $orcamentoVendasVO->valordesconto = $descontosOrcamentoVendas->get("somavalordesconto");
            $orcamentoVendasVO->valorfinal = (($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - $descontosOrcamentoVendas->get("somavalordesconto"));

            $model = new OrcamentoVendas();
            $model->forceFieldsEmpty(false);
            $model->alterarDadosAMF($orcamentoVendasVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($orcamentoVendasVO, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    /// Comissoes do orçamento

    public function incluirComissionado(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ComissoesOrcamentoVendasVO);

            $vo->codorcamentovenda = $this->getVal($args, 'id');

            $comissoesOrcamentoVendas = new ComissoesOrcamentoVendas();
            $comissoesOrcamentoVendas->getAll($vo);

            if (getCounter($comissoesOrcamentoVendas->result) > 0) {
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
            // $orcamentoVendasVO = new OrcamentoVendasVO();
            // $orcamentoVendasVO->codorcamentovenda = $vo->codorcamentovenda;

            // $model = new OrcamentoVendas();
            // $model->listarDadosAMF($orcamentoVendasVO);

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

            // $descontosOrcamentoVendas = new DescontosOrcamentoVendas();
            // $descontosOrcamentoVendas->getTotalPercDescontoGrupoColab($vo);

            // if (($descontosOrcamentoVendas->get("somapercdesconto") + $vo->percdesconto) > $grupoColaboradores->get("margemdesconto")) {
            //     throw new SequenceException("Soma dos percentuais maior que a margem desde usuário.");
            // }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $descontosOrcamentoVendas = new ComissoesOrcamentoVendas();
            $descontosOrcamentoVendas->insertNew($vo);

            // atusalização do valor do orçamento

            // $orcamentoVendasVO = new OrcamentoVendasVO();
            // $orcamentoVendasVO->codorcamentovenda = $vo->codorcamentovenda;
            // $orcamentoVendasVO->valordesconto = ($vo->valordesconto + $model->get("valordesconto"));
            // $orcamentoVendasVO->valorfinal = $vo->valorcalculado;

            // $model = new OrcamentoVendas();
            // $model->forceFieldsEmpty(false);
            // $model->alterarDadosAMF($orcamentoVendasVO);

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

        $vo = new ComissoesOrcamentoVendasVO();
        $vo->codorcamentovenda = (int) $this->getVal($args, 'id');

        //$vo->codorcamentovenda = 50;

        $descontosOrcamentoVendas = new ComissoesOrcamentoVendas();
        $descontosOrcamentoVendas->getAll($vo);

        return $response->withJson(["result" => $descontosOrcamentoVendas->result], 200);
    }

    public function removerComissionado(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = new ComissoesOrcamentoVendasVO();
            $vo->codorcamentovenda = (int) $this->getVal($args, 'id');
            $vo->codcomissaoorcamentovenda = (int) $this->getVal($args, 'idcomissao');

            $descontosOrcamentoVendas = new ComissoesOrcamentoVendas();
            $descontosOrcamentoVendas->excluir($vo);

            // $descontosOrcamentoVendas = new DescontosOrcamentoVendas();
            // $descontosOrcamentoVendas->getTotalDescontoOrcamento($vo);

            // % ou $
            // $orcamentoVendasVO = new OrcamentoVendasVO();
            // $orcamentoVendasVO->codorcamentovenda = $vo->codorcamentovenda;

            // $model = new OrcamentoVendas();
            // $model->listarDadosAMF($orcamentoVendasVO);

            // atusalização do valor do orçamento
            // $orcamentoVendasVO = new OrcamentoVendasVO();
            // $orcamentoVendasVO->codorcamentovenda = $vo->codorcamentovenda;
            // $orcamentoVendasVO->valordesconto = $descontosOrcamentoVendas->get("somavalordesconto");
            // $orcamentoVendasVO->valorfinal = (($model->get("valortotal") + $model->get("valorseguro") + $model->get("valorfrete")) - $descontosOrcamentoVendas->get("somavalordesconto"));

            // $model = new OrcamentoVendas();
            // $model->forceFieldsEmpty(false);
            // $model->alterarDadosAMF($orcamentoVendasVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($vo, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function simulacaoRentabilidade(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        $vo = new OrcamentoVendasVO();
        $vo->codorcamentovenda = (int) $this->getVal($args, 'id');

        $orcamentoVendas = new OrcamentoVendas();
        $orcamentoVendas->simulacaoRentabilidade($vo);

        return $response->withJson(["result" => $orcamentoVendas->result], 200);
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
        $vo = new OrcamentoVendasVO();
        $vo->codorcamentovenda = $this->getVal($args, 'id');

        $model = new OrcamentoVendas();
        $model->listarDadosAMF($vo);

        $vo->codloja = $model->get("codloja");

        return $this->printReport($response, (new OrcamentoVendas())->printPreOrder($vo)->renderizar());
    }

    public function printProject(Request $request, Response $response, $args = null)
    {
        $vo = new ProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'codprojeto');

        //return (new Projetos())->printPreOrderProjet($vo);
        return $this->printReport($response, (new Projetos())->printPreOrderProjet($vo)->renderizar());
    }

    public function addMultiEstagios(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            foreach ($this->body as $item) {

                $orcamentoVendasVO = new OrcamentoVendasVO();
                $orcamentoVendasVO->codorcamentovenda = $item['codorcamentovenda'];
                $orcamentoVendasVO->codestagioorcamentovenda = $this->getVal($args, 'codestagio');

                if (empty($orcamentoVendasVO->codestagioorcamentovenda)) {
                    throw new SequenceException("Informe o código da etapa.");
                }

                $orcamentoVendas = new OrcamentoVendas();
                $orcamentoVendas->forceFieldsEmpty();
                $orcamentoVendas->alterarDadosAMF($orcamentoVendasVO);

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

        return $response->withJson(array('msg' => "Etapas incluídas com sucesso."), 200);
    }

}

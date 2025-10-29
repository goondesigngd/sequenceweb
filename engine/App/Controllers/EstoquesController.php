<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EstoquesController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new Estoques();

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
        $vo = new EstoquesVO();
        $vo->codestoque = $this->getVal($args,'id');

        $model = new Estoques();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new Estoques();
            $estoquesVO = $model->insertNewEstoques($this->prepareVO($body, new EstoquesVO));
            $data = array('success' => true, 'msg' => "Estoque lançado com sucesso.", 'id' => $estoquesVO->id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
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
                        $estoquesVO = new EstoquesVO();

                        foreach ($arrayExcel[1] as $key => $value) {

                            if (!empty($value)) {
                                $estoquesVO->$value = $arrayExcel[$i][$key];
                            }

                        }

                        if (empty($estoquesVO->sku)) {
                            continue;
                            //throw new SequenceException("Coluna 'descrição' não informada na linha {$i} da planilha. ");
                        }

                        $estoquesVO->sku = trim($estoquesVO->sku);

                        if (empty($estoquesVO->codloja)) {
                            throw new SequenceException("Valor não informado na coluna 'codloja' e linha {$i}");
                        }

                        if (empty($estoquesVO->sku)) {
                            throw new SequenceException("Valor não informado na coluna 'SKU' e linha {$i}");
                        }

                        if (empty($estoquesVO->codfornecedor)) {
                            $estoquesVO->codfornecedor = (new Produtos())->row("produtos", "sku", $estoquesVO->sku)->get("codfornecedor");
                        }

                        if (empty($estoquesVO->codfornecedor)) {
                            throw new SequenceException("Valor não informado na coluna 'codfornecedor' e linha {$i}");
                        }

                        if (empty($estoquesVO->coddeposito)) {

                            $estoquesVO->coddeposito = $this->getValParameter("deppadraomovprod");

                            if ((int) $estoquesVO->coddeposito < 1) {
                                throw new SequenceException("Coluna 'coddeposito' não informado na linha {$i}, também não encontrado depósito padrão encontrado nos parâmetros.");
                            }

                        }

                        $skuVO = new ProdutosVO();
                        $skuVO->sku = trim($estoquesVO->sku);
                        $skuVO->codfornecedor = $estoquesVO->codfornecedor;

                        $skuModel = new Produtos();
                        $skuModel->pesquisaParaImportacaoXml($skuVO);

                        if (getCounter($skuModel->result) == 0) {
                            throw new SequenceException("SKU {$skuVO->sku} da linha {$i}, não localizado no banco de dados.");
                        }

                        $estoquesVO->codproduto = $skuModel->get("codproduto");
                        $estoquesVO->origem = Estoques::ORIGEM_ACERTO_ESTOQUE;

                        switch (strtoupper($estoquesVO->tipomovimento)) {
                            case 'E':
                                // E - Entrada
                                $estoquesVO->tipomovimento = Estoques::MOVIMENTO_ENTRADA;
                                break;
                            case 'S':
                                // S - Saída
                                $estoquesVO->tipomovimento = Estoques::MOVIMENTO_SAIDA;
                                break;
                            case 'B':
                                // B - Balanço
                                $estoquesVO->tipomovimento = Estoques::MOVIMENTO_BALANCO;
                                break;
                            default:

                                if (!isset($estoquesVO->tipomovimento) || empty($estoquesVO->tipomovimento)) {
                                    $estoquesVO->tipomovimento = Estoques::MOVIMENTO_BALANCO;
                                }

                                break;
                        }

                        switch (strtoupper($estoquesVO->tipoestoque)) {
                            case 'V':
                                // V - Virtual
                                $estoquesVO->tipoestoque = Estoques::TIPOESTOQUE_VIRTUAL;
                                break;
                            case 'F':
                                // F - Fisico
                                $estoquesVO->tipoestoque = Estoques::TIPOESTOQUE_FISICO;
                                break;
                            default:

                                if (!isset($estoquesVO->tipoestoque) || empty($estoquesVO->tipoestoque)) {
                                    $estoquesVO->tipoestoque = Estoques::TIPOESTOQUE_VIRTUAL;
                                }

                                break;
                        }

                        if (empty($estoquesVO->observacao)) {
                            $estoquesVO->observacao = "Movimento por importação de planilha de estoque";
                        }

                        //dd($estoquesVO->quantidade, $skuModel->get("saldoestoquevirtual"), $skuModel->result);

                        // Discarta produtos com o saldo igual
                        // Não há necessidade de movimentar produtos cujo o saldo é o mesmo
                        if ($estoquesVO->tipoestoque == Estoques::TIPOESTOQUE_VIRTUAL) {
                            if ((float) $estoquesVO->quantidade == (float) $skuModel->get("saldoestoquevirtual")) {
                                //continue;
                            }
                        }

                        // Discarta produtos com o saldo igual
                        // Não há necessidade de movimentar produtos cujo o saldo é o mesmo
                        if ($estoquesVO->tipoestoque == Estoques::TIPOESTOQUE_FISICO) {
                            if ((float) $estoquesVO->quantidade == (float) $skuModel->get("saldoestoque")) {
                                //continue;
                            }
                        }

                        //dd($estoquesVO->quantidade, $skuModel->get("saldoestoquevirtual"), $skuModel->result);

                        $estoques = new Estoques();
                        $estoques->insertNewBlock($estoquesVO);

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

    public function createVO($request, $limit = null)
    {
        $vo = new EstoquesVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "datamovimento", "codproduto", "produto", "sku", "deposito", "tipomovimento", "tipoestoque", "quantidade", "saldoestoque", "saldoestoquevirtual"])) {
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
            $vo->codestoque = $request->getParam("id");
        }

        if (!is_null($request->getParam("codproduto"))) {
            $vo->codproduto = $request->getParam("codproduto");
        }

        if (!is_null($request->getParam("observacao"))) {
            $vo->observacao = $request->getParam("observacao");
        }

        if (!is_null($request->getParam("codfornecedor"))) {
            $vo->codfornecedor = $request->getParam("codfornecedor");
        }

        if (!is_null($request->getParam("codloja"))) {
            $vo->codloja = $request->getParam("codloja");
        }

        if (!is_null($request->getParam("coddeposito"))) {
            $vo->coddeposito = $request->getParam("coddeposito");
        }

        if (!is_null($request->getParam("origem"))) {
            $vo->origem = $request->getParam("origem");
        }

        if (!is_null($request->getParam("tipomovimento"))) {
            $vo->tipomovimento = $request->getParam("tipomovimento");
        }

        if (!is_null($request->getParam("datamovimentoInicial"))) {
            $vo->datamovimentoInicial = $request->getParam("datamovimentoInicial");
        }

        if (!is_null($request->getParam("datamovimentoFinal"))) {
            $vo->datamovimentoFinal = $request->getParam("datamovimentoFinal");
        }

        return $vo;
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EstoquesVO();
                $vo->codestoque = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Estoques();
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

                $vo = new EstoquesVO();
                $vo->codestoque = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Estoques();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function importStockFromMarketplace(Request $request, Response $response, $args = null)
    {
        try {
            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            (new GatewayMarketplace())->importStockFromMarketplace($gatewayMarketplaceVO);

            return $response->withJson(['success' => true, 'msg' => "Importação realizada com sucesso"], 200);

        } catch (SequenceException $e) {

            return $response->withJson(['success' => false, 'msg' => "Não foi possível executar a ação. " . $e->getMessage()], 400);

        }
    }

    public function saveToApi(Request $request, Response $response, $args = null) {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $produtosVO = new ProdutosVO();
            $produtosVO->codproduto = (int) $this->getVal($args, 'id');

            $produtosModel = new Produtos();
            $dados = $produtosModel->listarDadosAMF($vo);

            $vo = $this->prepareVO($this->body, new EstoquesApiVO);

            if ($vo->tipoestoque == Estoques::TIPOESTOQUE_FISICO) {
                (new Produtos())->movimentarEstoqueFisicoBalanco(
                    $produtosModel->get("codproduto"),
                    (float) $vo->quantidade,
                    Estoques::ORIGEM_ACERTO_ESTOQUE,
                    "Movimento de estoque do produto por cadsatro de produtos via API. ",
                    $produtosModel->get("codloja"),
                    $produtosModel->get("codfornecedor")
                );
            } else {
                (new Produtos())->movimentarEstoqueVirtualBalanco(
                    $produtosModel->get("codproduto"),
                    (float) $vo->quantidade,
                    Estoques::ORIGEM_ACERTO_ESTOQUE,
                    "Movimento de estoque do produto por cadsatro de produtos via API. ",
                    $produtosModel->get("codloja"),
                    $produtosModel->get("codfornecedor")
                );
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $produtosModel->get("codproduto")), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }

    }

    public function saveSkuToApi(Request $request, Response $response, $args = null) {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $produtosVO = new ProdutosVO();
            $produtosVO->sku = $this->getVal($args, 'sku');

            $produtosModel = new Produtos();
            $dados = $produtosModel->listarDadosBySKU($produtosVO);

            $vo = $this->prepareVO($this->body, new EstoquesApiVO);

            if ($vo->tipoestoque == Estoques::TIPOESTOQUE_FISICO) {
                (new Produtos())->movimentarEstoqueFisicoBalanco(
                    $produtosModel->get("codproduto"),
                    (float) $vo->quantidade,
                    Estoques::ORIGEM_ACERTO_ESTOQUE,
                    "Movimento de estoque do produto por cadsatro de produtos via API. ",
                    $produtosModel->get("codloja"),
                    $produtosModel->get("codfornecedor")
                );
            } else {
                (new Produtos())->movimentarEstoqueVirtualBalanco(
                    $produtosModel->get("codproduto"),
                    (float) $vo->quantidade,
                    Estoques::ORIGEM_ACERTO_ESTOQUE,
                    "Movimento de estoque do produto por cadsatro de produtos via API. ",
                    $produtosModel->get("codloja"),
                    $produtosModel->get("codfornecedor")
                );
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $produtosModel->get("codproduto")), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }

    }

}

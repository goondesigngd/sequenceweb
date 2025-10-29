<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ProdutosMarketPlacesController extends Controller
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

            $model = new ProdutosMarketPlaces();

            $dados = $model->insertNew($this->prepareVO($this->body, new ProdutosMarketPlacesVO));

            $this->arrMsgSuccess['id'] = $dados->codprodutomarketplace;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    /**
     * Recepciona dados do formulário para delete
     */
    public function delete(Request $request, Response $response)
    {

        $body = $request->getParsedBody();

        try {
            /**
             * Listagem de emails
             */
            $vo = new ProdutosMarketPlacesVO();
            $vo->codprodutomarketplace = $this->getVal($body, 'id', true);

            $model = new ProdutosMarketPlacesVO();
            $model->excluir($vo);

            $data = array('success' => true, 'msg' => "Registo excluído com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
        }

        return $response->withJson($data, 200);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new ProdutosMarketPlaces();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new ProdutosMarketPlacesVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];

        $model->getAll($this->setVO($request, new ProdutosMarketPlacesVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {

        $vo = new ProdutosMarketPlacesVO();
        $vo->codprodutomarketplace = $this->getVal($args, 'id');

        $model = new ProdutosMarketPlaces();
        $model->getAll($vo);

        $model->result[0]->countimgs = 0;

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codproduto = (int) $model->getItem(0, "codproduto");
        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->listToServices($fotosCadastrosVO);

        $model->result[0]->countimgs = $fotosCadastros->countResults;

        for ($i = 0; $i < getCounter($fotosCadastros->result); $i++) {
            if (!empty($fotosCadastros->result[$i]->fotogd)) {
                $arr = explode(".", $fotosCadastros->result[$i]->fotogd);
                $fotosCadastros->result[$i]->extension = $arr[getCounter($arr) - 1];
            }
        }

        $model->result[0]->imgs = $fotosCadastros->result;

        return $response->withJson($model->result[0], 200);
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

        $vo = new ProdutosMarketPlacesVO();
        $vo->codprodutomarketplace = $id;

        $model = new ProdutosMarketPlaces();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ProdutosMarketPlacesVO();
                $vo->codprodutomarketplace = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new ProdutosMarketPlaces();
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

                $vo = new ProdutosMarketPlacesVO();
                $vo->codprodutomarketplace = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new ProdutosMarketPlaces();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function statusActivateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ProdutosMarketPlacesVO();
                $vo->codprodutomarketplace = $this->getVal($item, "id");
                $vo->status = 1;

                $model = new ProdutosMarketPlaces();
                $model->forceFieldsEmpty();
                $model->toggleStatus($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function statusDeactivateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ProdutosMarketPlacesVO();
                $vo->codprodutomarketplace = $this->getVal($item, "id");
                $vo->status = 2;

                $model = new ProdutosMarketPlaces();
                $model->forceFieldsEmpty();
                $model->toggleStatus($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function feed(Request $request, Response $response, $args)
    {

        try {

            /**
             * Abre conexao mediante autorizacao de loja
             */

            $this->authStore($this->getVal($args, 'lg'), true);

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codloja = $this->getVal($args, 'id', true);
            $gatewayMarketplaceVO->api = $this->getVal($args, 'api', true);

            $gatewayMarketplace = new GatewayMarketplace();
            $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

            if (getCounter($gatewayMarketplace->result) == 0) {
                throw new SequenceException("Marketplace não localizado.");
            }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
            $produtosMarketPlacesVO->codloja = $gatewayMarketplace->get('codloja');
            $produtosMarketPlacesVO->codgatewaymarketplace = $gatewayMarketplace->get('codgatewaymarketplace');

            $produtosMarketPlaces = new ProdutosMarketPlaces();
            $this->data = $produtosMarketPlaces->synchronizeFiles($produtosMarketPlacesVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $response->write($this->data, 200);
            return $response->withHeader("Content-Type", "application/xml");
            // ->withHeader('Content-Length', strlen($this->data))
            // ->withHeader('Content-Description', 'File Transfer')
            // ->withHeader('Content-Transfer-Encoding', 'binary')
            // ->withHeader('Content-Disposition', 'attachment; filename="merchant.xml"')
            // ->withHeader('Expires', '0')
            // ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            // ->withHeader('Pragma', 'public');

        } catch (SequenceException $e) {
            $this->data = $e->getMessage();
        }

        return $response->withJson($this->data, 400);

    }

    private function tokenNeedCodFornecedor($token)
    {

        $clientVO = new ApiClientsVO();
        $clientVO->token = $token;
        $clientModel = new ApiClients();
        $clientModel->listarDadosAMF($clientVO);

        if (getCounter($clientModel->result) == 0) {
            throw new SequenceException("Token não existe");
        }

        $concessoesVO = new ConcessoesPermissoesApiVO();
        $concessoesVO->codpermissaoapi = 3; // Permissão para exigir codfornecedor no produto do marketplace
        $concessoesVO->codapiclient = $clientModel->get("codapiclient");

        $concessoesModel = new ConcessoesPermissoesApi();
        $concessoesModel->listarDadosAMF($concessoesVO);

        return getCounter($concessoesModel->result) > 0;

    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        try {

            $this->initControllers($request, $response);

            $needCodFornecedor = $this->tokenNeedCodFornecedor($request->getHeader('token')[0]);

            $fornecedoresVO = new FornecedoresVO();

            // se obritagoriedade ativa
            if ($needCodFornecedor) {

                if (empty($request->getHeader('identificador')[0])) {
                    throw new SequenceException("O campo código do fornecedor não foi informado na requisição.");
                }

                $fornecedoresVO->identificador = $request->getHeader('identificador')[0];

                $fornecedores = new Fornecedores();
                $fornecedores->getAll($fornecedoresVO);

                if (getCounter($fornecedores->result) == 0) {
                    throw new SequenceException("Fornecedor não encontrado. Verifique o identificador com o administrador do sistema.");
                }

                $fornecedoresVO->codfornecedor = $fornecedores->get("codfornecedor");
            }

            $model = new ProdutosMarketPlaces();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $vo = new ProdutosMarketPlacesVO();
            $vo->codfornecedor = $fornecedoresVO->codfornecedor;

            $total = $model->countDataToApi($this->setVOForCountToApi($request, $vo))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, $vo, $currentPage);

            $model->listarDadosToApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    // Retorna os produtos do SKU
    public function getProdBySkuToApi(Request $request, Response $response, $args)
    {
        try {

            $this->initControllers($request, $response);

            // valida necessidade de identificação do fonecedor.
            $needCodFornecedor = $this->tokenNeedCodFornecedor($request->getHeader('token')[0]);

            $fornecedoresVO = new FornecedoresVO();

            // se obritagoriedade ativa
            if ($needCodFornecedor) {

                if (empty($request->getHeader('identificador')[0])) {
                    throw new SequenceException("O campo código do fornecedor não foi informado na requisição.");
                }

                $fornecedoresVO->identificador = $request->getHeader('identificador')[0];

                $fornecedores = new Fornecedores();
                $fornecedores->getAll($fornecedoresVO);

                if (getCounter($fornecedores->result) == 0) {
                    throw new SequenceException("Fornecedor não encontrado. Verifique o identificador com o administrador do sistema.");
                }

                $fornecedoresVO->codfornecedor = $fornecedores->get("codfornecedor");
            }

            $idgateway = $this->getVal($args, 'idgateway');

            $gatewaymarketplace = (new Fornecedores())->row("gatewaymarketplace", "codgatewaymarketplace", $idgateway);

            $skus = $request->getParam("skus");

            if (empty($skus)) {
                throw new SequenceException('Não informado SKU para consulta.');
            }

            $arr_skus = explode(',', $skus);

            $result_prod = array();

            foreach ($arr_skus as $key => $sku) {

                $produtoStd = new stdClass;
                $produtoStd->marketplace = $gatewaymarketplace->get('descricao');
                $produtoStd->sku = trim($sku);
                $produtoStd->produto = '';
                $produtoStd->info = '';
                $produtoStd->estoque = 0;
                $produtoStd->alteracao = '';
                $produtoStd->ultimoenvio = '';

                try {

                    $produtosVO = new ProdutosVO();
                    $produtosVO->codfornecedor = $fornecedoresVO->codfornecedor;
                    $produtosVO->sku = $produtoStd->sku;

                    $produtos = new Produtos();
                    $produtos->pesquisaParaImportacaoXml($produtosVO);

                    //dd($produtos->result);

                    if (getCounter($produtos->result) == 0) {
                        throw new SequenceException('SKU inexistente na base - informe seu fornecedor');
                    }

                    $produtoStd->produto = $produtos->get('descricao');

                    if ($this->getBoolean($produtos->get('inativar'))) {
                        throw new SequenceException('SKU está inativado na base do fornecedor');
                    }

                    $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
                    $produtosMarketPlacesVO->codfornecedor = $fornecedores->get("codfornecedor");
                    $produtosMarketPlacesVO->codgatewaymarketplace = $gatewaymarketplace->get('codgatewaymarketplace');
                    $produtosMarketPlacesVO->codproduto = $produtos->get('codproduto');

                    $produtosMarketPlaces = new ProdutosMarketPlaces();
                    $produtosMarketPlaces->listarDadosToApi($produtosMarketPlacesVO);

                    $produtoStd->info = $produtosMarketPlaces->get('mensagem');

                    if (getCounter($produtosMarketPlaces->result) == 0) {
                        $produtoStd->info = 'SKU não atribuido ao seu token - solicitar reparo';
                    }

                    $produtoStd->estoque = (float) $produtosMarketPlaces->get('quantidade');
                    $produtoStd->produto = $produtosMarketPlaces->get('descricao');
                    $produtoStd->alteracao = $this->convertDataToBrasilian($produtosMarketPlaces->get('dataalteracao')) . " às " . $produtosMarketPlaces->get('horaalteracao');
                    $produtoStd->ultimoenvio = $this->convertDataToBrasilian($produtosMarketPlaces->get('dataenvio')) . " às " . $produtosMarketPlaces->get('horaenvio');

                    if ($this->getBoolean($produtosMarketPlaces->get('inativar'))) {
                        $produtoStd->info = 'SKU reprovado por não existir no canal de destino';
                    }

                    $produtoStd->produto = $produtosMarketPlaces->get('descricao');

                } catch (SequenceException $e) {
                    $produtoStd->info = $e->getMessage();
                }

                $result_prod[$key] = $produtoStd;

            }

            return $response->withJson($result_prod, 200);

            //return $this->getExcel($produtos->result, "products-by-sku-sequenceweb-{$gatewaymarketplace->get('descricao')}.xls", "Check Products by SKUs", "Check Products by SKUs");

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    // Retorna os produtos do SKU
    public function depurarProdutosToApi(Request $request, Response $response, $args)
    {
        try {

            $this->initControllers($request, $response);

            // valida necessidade de identificação do fonecedor.
            $needCodFornecedor = $this->tokenNeedCodFornecedor($request->getHeader('token')[0]);

            $fornecedoresVO = new FornecedoresVO();

            // se obritagoriedade ativa
            if ($needCodFornecedor) {

                if (empty($request->getHeader('identificador')[0])) {
                    throw new SequenceException("O campo código do fornecedor não foi informado na requisição.");
                }

                $fornecedoresVO->identificador = $request->getHeader('identificador')[0];

                $fornecedores = new Fornecedores();
                $fornecedores->getAll($fornecedoresVO);

                if (getCounter($fornecedores->result) == 0) {
                    throw new SequenceException("Fornecedor não encontrado. Verifique o identificador com o administrador do sistema.");
                }

                $fornecedoresVO->codfornecedor = $fornecedores->get("codfornecedor");
            }

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($this->body, 'codgatewaymarketplace');

            $gatewayMarketplace = new GatewayMarketplace();
            $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

            $fornecedoresVO = new FornecedoresVO();
            //$fornecedoresVO->codfornecedor = $this->getVal($this->body, 'codfornecedor');
            $fornecedoresVO->codfornecedor = $fornecedoresVO->codfornecedor;

            $skus = $this->body['skus'];

            if (empty($skus)) {
                throw new SequenceException("Não foi informado SKU's");
            }

            $arr_skus = explode(',', $skus);

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $msg = "";

            foreach ($arr_skus as $key => $sku) {
                # code...

                if (empty($skus)) {
                    continue;
                }

                try {

                    $produtosVO = new ProdutosVO();
                    $produtosVO->codfornecedor = $fornecedoresVO->codfornecedor;
                    $produtosVO->sku = trim($sku);

                    $produtos = new Produtos();
                    $produtos->pesquisaParaImportacaoXml($produtosVO);

                    if (getCounter($produtos->result) > 0) {

                        if ($this->getBoolean($produtos->get('inativar'))) {

                            throw new SequenceException("SKU {$produtosVO->sku} inativo na base.\n\r ");

                        } else {

                            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
                            $produtosMarketPlacesVO->codloja = $produtos->get('codloja');
                            $produtosMarketPlacesVO->codproduto = $produtos->get('codproduto');
                            $produtosMarketPlacesVO->codgatewaymarketplace = $gatewayMarketplace->get('codgatewaymarketplace');

                            //Rodrigo - 05/05/2022
                            $produtosMarketPlacesVO->quantidade = $produtos->get('saldoestoquevirtual');

                            $produtosMarketPlaces = new ProdutosMarketPlaces();
                            $produtosMarketPlaces->listarDadosToApi($produtosMarketPlacesVO);

                            if (getCounter($produtosMarketPlaces->result) == 0) {
                                (new ProdutosMarketPlaces())->replicateToMarketplace($produtosMarketPlacesVO);
                            } else {
                                $produtosMarketPlacesVO->codprodutomarketplace = $produtosMarketPlaces->get('codprodutomarketplace');
                                (new ProdutosMarketPlaces())->resetSendProduct($produtosMarketPlacesVO);
                            }

                            throw new SequenceException("SKU {$produtosVO->sku} resolvido.\n\r ");

                        }

                    } else {
                        throw new SequenceException("SKU {$produtosVO->sku} inexistente na base. \n\r");
                    }

                } catch (SequenceException $e) {
                    $msg .= $e->getMessage();
                }

            }

            $msg .= "Gateway: " . $gatewayMarketplace->get("descricao");

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi([], $msg), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {

        try {

            $this->initControllers($request, $response);

            $needCodFornecedor = $this->tokenNeedCodFornecedor($request->getHeader('token')[0]);

            $fornecedoresVO = new FornecedoresVO();

            // se obritagoriedade ativa
            if ($needCodFornecedor) {

                if (empty($request->getHeader('identificador')[0])) {
                    throw new SequenceException("O campo código do fornecedor não foi informado na requisição.");
                }

                $fornecedoresVO->identificador = $request->getHeader('identificador')[0];

                $fornecedores = new Fornecedores();
                $fornecedores->getAll($fornecedoresVO);

                if (getCounter($fornecedores->result) == 0) {
                    throw new SequenceException("Fornecedor não encontrado. Verifique o identificador com o administrador do sistema.");
                }

                $fornecedoresVO->codfornecedor = $fornecedores->get("codfornecedor");
            }

            $vo = new ProdutosMarketPlacesVO();
            $vo->codprodutomarketplace = $request->getParam("id");
            $vo->codfornecedor = $fornecedoresVO->codfornecedor;

            $model = new ProdutosMarketPlaces();
            $model->listarDadosToApi($vo);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function saveByAnuncioToApi(Request $request, Response $response, $args)
    {

        try {

            $this->initControllers($request, $response);

            // valida o token e permissão do fornecedor
            $needCodFornecedor = $this->tokenNeedCodFornecedor($request->getHeader('token')[0]);

            $fornecedoresVO = new FornecedoresVO();

            // se obritagoriedade ativa
            if ($needCodFornecedor) {

                if (empty($request->getHeader('identificador')[0])) {
                    throw new SequenceException("O campo código do fornecedor não foi informado na requisição.");
                }

                $fornecedoresVO->identificador = $request->getHeader('identificador')[0];

                $fornecedores = new Fornecedores();
                $fornecedores->getAll($fornecedoresVO);

                if (getCounter($fornecedores->result) == 0) {
                    throw new SequenceException("Fornecedor não encontrado. Verifique o identificador com o administrador do sistema.");
                }

                $fornecedoresVO->codfornecedor = $fornecedores->get("codfornecedor");
            }

            $produtosMarketPlacesVO = $this->prepareVO($this->body, new ProdutosMarketPlacesVO);
            $produtosMarketPlacesVO->codfornecedor = $fornecedoresVO->codfornecedor;
            $produtosMarketPlacesVO->idanuncio = $this->getVal($args, 'idanuncio');

            if (empty($produtosMarketPlacesVO->idanuncio)) {
                throw new SequenceException("Id do anúncio não informado para produto {$produtosMarketPlacesVO->descricao}.");
            }

            $model = new ProdutosMarketPlaces();
            $model->getAll($produtosMarketPlacesVO);

            if (getCounter($model->result) == 0) {
                throw new SequenceException("Produto não localizado para este fornecedor. ");
            }

            $produtosMarketPlacesVO->codprodutomarketplace = $model->get("codprodutomarketplace");
            $produtosMarketPlacesVO->codloja = $model->get("codloja");
            $produtosMarketPlacesVO->codproduto = $model->get("codproduto");
            $produtosMarketPlacesVO->codgatewaymarketplace = $model->get("codgatewaymarketplace");
            $produtosMarketPlacesVO->codfornecedor = $model->get("codfornecedor");

            if (empty($produtosMarketPlacesVO->codprodutomarketplace)) {
                throw new SequenceException("ID do produto não localizado.");
            }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new ProdutosMarketPlaces();
            $model->forceFieldsEmpty();
            $model->insertNew($produtosMarketPlacesVO);

            /**
             * Rodrigo Werlin - 17/jun/2021
             * Este código foi colocado aqui temporariamente para ataulizar o saldo do produto e por consequencia,
             * a qualidade do produto do marketplace, pois alguns softwares integrados
             * utilizam esta rota para atualizar o saldo de produtos
             */

            $estoquesVO = new EstoquesVO();
            $estoquesVO->codloja = $produtosMarketPlacesVO->codloja;
            $estoquesVO->codfornecedor = $produtosMarketPlacesVO->codfornecedor;
            $estoquesVO->codproduto = $produtosMarketPlacesVO->codproduto;
            $estoquesVO->quantidade = (empty($produtosMarketPlacesVO->quantidade) ? 0 : $produtosMarketPlacesVO->quantidade);

            $estoquesVO->tipomovimento = Estoques::MOVIMENTO_BALANCO;
            $estoquesVO->origem = Estoques::ORIGEM_ACERTO_ESTOQUE;
            $estoquesVO->tipoestoque = Estoques::TIPOESTOQUE_VIRTUAL;
            $estoquesVO->observacao = "Movimento de balanço inicial referente a cadastro de novo produto por importação de pedido de venda.";

            if (empty($estoquesVO->coddeposito)) {

                $estoquesVO->coddeposito = $this->getValParameter("deppadraomovprod");

                if ((int) $estoquesVO->coddeposito < 1) {
                    throw new SequenceException("Não encontrado depósito padrão nos parâmetros para inserir balanço para produto {$estoquesVO->codproduto}.");
                }

            }

            $estoques = new Estoques();
            $estoques->insertNewBlock($estoquesVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso"), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function synchronize(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $vo = new ProdutosMarketPlacesVO();
            $vo->codprodutomarketplace = $this->getVal($args, 'id');

            $model = new ProdutosMarketPlaces();
            $vo = $model->synchronize($vo);

            return $response->withJson($vo->mensagem);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    public function resetToSendSelecteds(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {

                $vo = new ProdutosMarketPlacesVO();
                $vo->codprodutomarketplace = $this->getVal($item, 'id');

                $model = new ProdutosMarketPlaces();
                $vo = $model->resetSendProduct($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function receiverFromWorkers(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            // Percorre os itens
            foreach ($body["items"] as $i => $item) {
                // Obtém o registro no banco
                $vo = new ProdutosMarketPlacesVO();
                $vo->codprodutomarketplace = $this->getVal($item, "codprodutomarketplace");
                $model = new ProdutosMarketPlaces();
                $model->getAll($vo);

                // Atualiza com as informações de retorno e limpa as informações do worker
                $vo = $this->prepareVO($model->result[0], new ProdutosMarketPlacesVO());

                // Só atualiza o envio se não teve alteração posterior
                if (!empty($vo->dataenvioworker) && !empty($vo->horaenvioworker) && !empty($vo->codinstanciaworker)) {
                    $vo->idanuncio = $item["idanuncio"];
                    $vo->dataenvio = $item["dataenvio"];
                    $vo->horaenvio = $item["horaenvio"];
                    $vo->dataenvioworker = null;
                    $vo->horaenvioworker = null;
                    $vo->codinstanciaworker = null;
                }

                $vo->mensagem = $item["mensagem"];

                $model->alterarDadosAMF($vo);
            }

            return $response->withJson(['msg' => "Lote recebido com sucesso", 'data' => $this->getCurrentDate(), 'hora' => $this->getCurrentTime()], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }

    }

}

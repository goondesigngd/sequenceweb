<?php

use Slim\Http\Request;
use Slim\Http\Response;

class GatewayPagamentoController extends Controller
{

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new GatewayPagamentoVO();
            $model = new GatewayPagamento();

            $vo->codloja = (int) $this->getVal($args, 'id');

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, $vo))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new GatewayPagamentoVO, $currentPage);
            $vo->codloja = (int) $this->getVal($args, 'id');

            $model->listarDadosToApi($vo);

            foreach ($model->result as $i => $item) {

                $model->result[$i]->imgpublicacao = null;

                if ($item->codpublicacao) {

                    $fotosVO = new FotosCadastrosVO();
                    $fotosVO->codpublicacao = $item->codpublicacao;

                    $fotos = new FotosCadastros();
                    $fotos->listToServices($fotosVO);

                    if (getCounter($fotos->result) > 0) {
                        $model->result[$i]->imgpublicacao = $fotos->result[0];
                    }

                }
            }

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new GatewayPagamentoVO();
            $vo->codloja = (int) $this->getVal($args, 'id');
            $vo->codgatewaypagamento = (int) $this->getVal($args, 'codgatewaypagamento');

            $model = new GatewayPagamento();
            $model->listarDadosToApi($vo);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function processaPagamentoPedidoVenda(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = new GatewayPagamentoVO();
            $vo->codloja = (int) $this->getVal($args, 'id');
            $vo->codgatewaypagamento = (int) $this->getVal($args, 'codgatewaypagamento');

            $gatewayPagamento = new GatewayPagamento();
            $gatewayPagamento->listarDadosAMF($vo);

            if (getCounter($gatewayPagamento->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Gateway não encontrado"), 404);
            }

            $loja = (new Lojas())->row("lojas", "codloja", $vo->codloja);

            $pedidoVO = new PedidoVendasFilterVO();
            $pedidoVO->codpedidovenda = (int) $this->getVal($args, 'codpedidovenda');
            $pedidoModel = new PedidoVendas();
            $pedidoModel->listarDadosToApi($pedidoVO);

            if (getCounter($pedidoModel->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Pedido não encontrado"), 404);
            }

            //Atualização do valor do pedido de vendas
            if (!empty($this->getVal($this->body, "valorPedido"))) {

                //               dd($this->body);

                /**
                 * Padrões para campos de valores
                 */
                $this->validateNumberException($this->body, 'valorBase');
                $this->validateNumberException($this->body, 'valorPedido');
                $this->validateNumberException($this->body, 'valorFrete');
                $this->validateNumberException($this->body, 'valorDesconto');

                $pedidoVO->valortotal = $this->getVal($this->body, "valorBase");
                $pedidoVO->valorfrete = $this->getVal($this->body, "valorFrete");
                $pedidoVO->valordesconto = $this->getVal($this->body, "valorDesconto");
                $pedidoVO->valorfinal = $this->getVal($this->body, "valorPedido");

                if ($this->getVal($this->body, "idCondicao") > 0) {
                    $pedidoVO->codcondicaofinanceira = (int) $this->getVal($this->body, "idCondicao");
                    $condicaofinanceira = (new CondicoesFinanceira())->row("condicoesfinanceiras", "codcondicaofinanceira", $pedidoVO->codcondicaofinanceira);
                    $pedidoVO->codfinanceira = $condicaofinanceira->get("codfinanceira");
                    $pedidoVO->parcela = $condicaofinanceira->get("parcela");
                }

                $pedidoModel = new PedidoVendas();
                $pedidoModel->forceFieldsEmpty(false);
                $pedidoModel->alterarDadosAMF($pedidoVO);

                $pedidoModel = new PedidoVendas();
                $pedidoModel->listarDadosToApi($pedidoVO);

                if (getCounter($pedidoModel->result) == 0) {
                    return $response->withJson($this->prepareErrorResponseToApi("Pedido não encontrado"), 404);
                }

            }

            // Obter informações do cliente
            $cadastroVO = new CadastrosVO();
            $cadastroVO->codcadastro = $pedidoModel->get("codcliente");
            $cadastroModel = new Cadastros();
            $cadastroModel->listarDadosApi($cadastroVO);

            // Obtém informações de endereço
            $enderecoVO = new EnderecosVO();
            $enderecoVO->codcadastro = $pedidoModel->get("codcliente");
            $enderecoVO->codendereco = $pedidoModel->get("codendereco");
            $enderecoModel = new Enderecos();
            $enderecoModel->listarDadosToApi($enderecoVO);

            // Obtém informações de contato
            $formaContatoVO = new FormasContatosVO();
            $formaContatoVO->codcadastro = $pedidoModel->get("codcliente");
            $formaContatoModel = new FormasContatos();
            $formaContatoModel->listarDadosAMF($formaContatoVO);

            // tratamento de numero telefonico para a API
            $phone = $this->cleanTexts(!empty($formaContatoModel->get("telefone")) ? $formaContatoModel->get("telefone") : $formaContatoModel->get("celular"));

            // Cria as models da integração
            $cliente = new Pagamentos\models\Cliente($cadastroModel->get("codcadastro"), $cadastroModel->get("nome"),
                ($cadastroModel->get("tipopessoa") == 1 ? "CPF" : "CNPJ"),
                ($cadastroModel->get("tipopessoa") == 1 ? $cadastroModel->get("cpf") : $cadastroModel->get("cnpj")),
                $phone, $cadastroModel->get("usuario"));

            $endereco = new Pagamentos\models\Endereco($enderecoModel->get("endereco"), $enderecoModel->get("numero"), $enderecoModel->get("complemento"), $enderecoModel->get("adicional2"), $enderecoModel->get("adicional1"), $enderecoModel->get("uf"), $enderecoModel->get("pais"), $enderecoModel->get("cep"), null);

            $pagamento = new Pagamentos\models\PagamentoSimplificado(
                $pedidoModel->get("id"),
                Pagamentos\utils\Utilities::PREFIX_PV . $pedidoModel->get("referencia"),
                $pedidoModel->get("valorfinal"),
                $this->getVal($this->body, "url"),
                $this->getVal($this->body, "url"),
                $cliente,
                $endereco,
                $this->getVal($this->body, "formaPagamento"));

            if ($gatewayPagamento->get("codgateway") == GatewayPagamento::API_PAGARME) {

                // Se for pagar.me, atribui os campos do checkout transparente
                $pagamento = new Pagamentos\models\PagamentoTransparente(
                    $pedidoModel->get("id"),
                    Pagamentos\utils\Utilities::PREFIX_PV . $pedidoModel->get("referencia"),
                    $this->floatToInt($pedidoModel->get("valorfinal")),
                    "",
                    "",
                    $cliente,
                    $endereco,
                    $this->getVal($this->body, "formaPagamento"),
                    "",
                    null,
                    $this->getVal($this->body, "qtdeParcelas"), $this->floatToInt($pedidoModel->get("valorfrete")));

                // Busca a transportadora
                $transportadoraVO = new FornecedoresVO();
                $transportadoraVO->codfornecedor = $pedidoModel->get("codtransportadora");
                $transportadoraModel = new Fornecedores();
                $transportadoraModel->listarDadosAMF($transportadoraVO);

                $pagamento->setDescricaoFrete($transportadoraModel->get("razao"));

                // Busca os itens do pedido
                $pedidoItensVO = new ProdutosPedidoVendasVO();
                $pedidoItensVO->codpedidovenda = (int) $this->getVal($args, 'codpedidovenda');
                $pedidoItensModel = new ProdutosPedidoVendas();
                $pedidoItensModel->listarDadosAMF($pedidoItensVO);

                foreach ($pedidoItensModel->result as $pedidoItem) {
                    // pagar.me não aceita produtos sem valor, que é o caso dos itens de KIT.
                    if (!empty($pedidoItem->valorunitario)) {
                        $pagamento->getItens()->adicionar(new Pagamentos\models\PagamentoItem($pedidoItem->codproduto, $pedidoItem->produto, $this->floatToInt($pedidoItem->valortotalfinal / $pedidoItem->quantidade), $pedidoItem->quantidade));
                    }
                }

                // Se for pagamento via cartão de crédito, passa as informações do cartão
                if ($pagamento->getFormaPagamento() == Pagamentos\utils\Utilities::FORMA_PAGAMENTO_CARTAO) {

                    if (empty($this->getVal($this->body, "qtdeParcelas"))) {
                        throw new SequenceException("Parcelamento não informado.");
                    }

                    $pagamento->setCartaoCredito(new Pagamentos\models\CartaoCredito(0, $this->getVal($this->body, "numeroCartao"), $this->getVal($this->body, "nomeCartao"), $this->getVal($this->body, "documentoCartao"), $this->getVal($this->body, "mesExpiracao"), $this->getVal($this->body, "anoExpiracao"), $this->getVal($this->body, "cvv")));
                }

                $pedidoVO->metodopagamento = $pagamento->getFormaPagamento();

            }

            if ($gatewayPagamento->get("codgateway") == GatewayPagamento::API_IPAG_GATEWAY) {

                $cliente->setIp($this->getVal($this->body, "ip"));

                // Se for pagar.me, atribui os campos do checkout transparente
                $pagamento = new Pagamentos\models\PagamentoTransparente(
                    $pedidoModel->get("id"),
                    Pagamentos\utils\Utilities::PREFIX_PV . $pedidoModel->get("referencia"),
                    $this->monetaryRound($pedidoModel->get("valorfinal")),
                    "",
                    "",
                    $cliente,
                    $endereco,
                    $this->getVal($this->body, "formaPagamento"),
                    "",
                    null,
                    $this->getVal($this->body, "qtdeParcelas"), $this->floatToInt($pedidoModel->get("valorfrete")));

                // Busca a transportadora
                $transportadoraVO = new FornecedoresVO();
                $transportadoraVO->codfornecedor = $pedidoModel->get("codtransportadora");
                $transportadoraModel = new Fornecedores();
                $transportadoraModel->listarDadosAMF($transportadoraVO);

                $pagamento->setDescricaoFrete($transportadoraModel->get("razao"));

                // vendedor
                $pagamento->setVendedor(new Pagamentos\models\Vendedor($loja->get("codloja"), $this->getLimitedCardText($loja->get("fantasia"), 14)));

                // Busca os itens do pedido
                $pedidoItensVO = new ProdutosPedidoVendasVO();
                $pedidoItensVO->codpedidovenda = (int) $this->getVal($args, 'codpedidovenda');
                $pedidoItensModel = new ProdutosPedidoVendas();
                $pedidoItensModel->listarDadosAMF($pedidoItensVO);

                foreach ($pedidoItensModel->result as $pedidoItem) {
                    // pagar.me não aceita produtos sem valor, que é o caso dos itens de KIT.
                    if (!empty($pedidoItem->valorunitario)) {
                        $pagamento->getItens()->adicionar(new Pagamentos\models\PagamentoItem($pedidoItem->codproduto, $pedidoItem->produto, $this->monetaryRound($pedidoItem->valortotalfinal / $pedidoItem->quantidade), $pedidoItem->quantidade));
                    }
                }

                // Se for pagamento via cartão de crédito, passa as informações do cartão
                if ($pagamento->getFormaPagamento() == Pagamentos\utils\Utilities::FORMA_PAGAMENTO_CARTAO) {

                    if (empty($this->getVal($this->body, "qtdeParcelas"))) {
                        throw new SequenceException("Parcelamento não informado.");
                    }

                    $pagamento->setCartaoCredito(new Pagamentos\models\CartaoCredito(0, $this->getVal($this->body, "numeroCartao"), $this->getVal($this->body, "nomeCartao"), $this->getVal($this->body, "documentoCartao"), $this->getVal($this->body, "mesExpiracao"), $this->getVal($this->body, "anoExpiracao"), $this->getVal($this->body, "cvv"), $this->getVal($this->body, "bandeiraCartao")));
                }

                $pedidoVO->metodopagamento = $pagamento->getFormaPagamento();

            }

            if ($gatewayPagamento->get("codgateway") == GatewayPagamento::API_CREDITO_CLIENTE) {

                // Se for crédito do cliente, valida se existe crédito suficiente
                if (empty($pedidoModel->get("codgatewaypagamento"))) {

                    if ($cadastroModel->get("creditofinanceiro") < $pedidoModel->get("valorfinal")) {
                        throw new SequenceException("Crédito insuficiente para o pagamento do pedido.");
                    }

                    // Se existe saldo suficiente, gera a movimentação de crédito
                    (new MovimentacoesCreditoCliente())->movimentarCreditoCliente($pedidoModel->get("codcliente"), $pedidoModel->get("valorfinal"), MovimentacoesCreditoCliente::TIPO_MOVIMENTO_DEBITO, "Movimento referente ao pedido de venda " . $pedidoModel->get("referencia"));

                    $pedidoVO->metodopagamento = "Carteira";
                }

            }

            if ($gatewayPagamento->get("codgateway") == GatewayPagamento::API_PIX) {
                $pagamento->setId($pedidoModel->get("id"));
                $pedidoVO->metodopagamento = "pix";
            }

            // Processa o Pagamento
            $retornoPagamento = $this->processaPagamento($gatewayPagamento, $pagamento);

            $pedidoVO->codgatewaypagamento = $gatewayPagamento->get("codgatewaypagamento");

            if ($retornoPagamento->getId()) {
                $pedidoVO->transactioncode = $retornoPagamento->getId();
            }

            if ($retornoPagamento->getUrlBoleto()) {
                $pedidoVO->linkboleto = $retornoPagamento->getUrlBoleto();
            }

            if ($retornoPagamento->getUrlPix()) {
                $pedidoVO->linkboleto = $retornoPagamento->getUrlPix();
            }

            if ($retornoPagamento->getSucesso() !== true) {
                return $response->withJson($this->prepareErrorResponseToApi($retornoPagamento->getMensagem()), 400);
            }

            $pedidoModel = new PedidoVendas();
            $pedidoModel->forceFieldsEmpty(false);
            $pedidoModel->alterarDadosAMF($pedidoVO);

            if (!empty($gatewayPagamento->get("codetapapedido"))) {
                // Altera o status do pedido
                $etapaVO = new RelacaoEtapasPedidosVO();
                $etapaVO->codpedidovenda = $pedidoVO->codpedidovenda;
                $etapaVO->codetapapedido = $gatewayPagamento->get("codetapapedido");

                $etapaModel = new RelacaoEtapasPedidos();
                if ($etapaModel->checkExist($etapaVO)) {
                    throw new SequenceException("Etapa já existente no pedido de vendas: {$pedidoVO->codpedidovenda} ");
                }

                $etapaspedidos = (new RelacaoEtapasPedidos())->row("etapaspedidos", "codetapapedido", $etapaVO->codetapapedido);

                // Altera o status do pedido
                $etapaVO = new RelacaoEtapasPedidosVO();
                $etapaVO->codpedidovenda = $pedidoVO->codpedidovenda;
                $etapaVO->codetapapedido = $etapaspedidos->get('codetapapedido');
                $etapaVO->enviaemaillojped = $etapaspedidos->get('enviaemaillojped');
                $etapaVO->enviaemailcliped = $etapaspedidos->get('enviaemailcliped');
                $etapaVO->enviaemailvendped = $etapaspedidos->get('enviaemailvendped');
                $etapaVO->datainclusao = $this->getCurrentDate();
                $etapaVO->horainclusao = $this->getCurrentTime();

                $etapaModel = new RelacaoEtapasPedidos();
                $etapaModel->insertNew($etapaVO);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi($retornoPagamento, "Processamento realizado."), 200);

        } catch (GuzzleHttp\Exception\ClientException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getResponse()->getBody()->getContents()), 400);
        } catch (GuzzleHttp\Exception\ServerException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getResponse()->getBody()->getContents()), 500);
        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function processaPagamentoPedidoCompra(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $vo = new GatewayPagamentoVO();
            $vo->codloja = (int) $this->getVal($args, 'id');
            $vo->codgatewaypagamento = (int) $this->getVal($args, 'codgatewaypagamento');
            $gatewayPagamento = new GatewayPagamento();
            $gatewayPagamento->listarDadosAMF($vo);

            if (getCounter($gatewayPagamento->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Gateway não encontrado"), 404);
            }

            $pedidoVO = new PedidoComprasVO();
            $pedidoVO->codpedidocompra = (int) $this->getVal($args, 'codpedidocompra');
            $pedidoModel = new PedidoCompras();
            $pedidoModel->listarDadosToApi($pedidoVO);

            if (getCounter($pedidoModel->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Pedido não encontrado"), 404);
            }

            // Obter informações do cliente
            $cadastroVO = new CadastrosVO();
            $cadastroVO->codcadastro = $pedidoModel->get("codcadastro");
            $cadastroModel = new Cadastros();
            $cadastroModel->listarDadosApi($cadastroVO);

            // Obtém informações de endereço
            $enderecoVO = new EnderecosVO();
            $enderecoVO->codcadastro = $pedidoModel->get("codcadastro");
            $enderecoVO->codendereco = $pedidoModel->get("codendereco");
            $enderecoModel = new Enderecos();
            $enderecoModel->listarDadosToApi($enderecoVO);

            // Obtém informações de contato
            $formaContatoVO = new FormasContatosVO();
            $formaContatoVO->codcadastro = $pedidoModel->get("codcadastro");
            $formaContatoModel = new FormasContatos();
            $formaContatoModel->listarDadosAMF($formaContatoVO);

            // tratamento de numero telefonico para a API
            $phone = $this->cleanTexts(!empty($formaContatoModel->get("telefone")) ? $formaContatoModel->get("telefone") : $formaContatoModel->get("celular"));

            // Cria as models da integração
            $cliente = new Pagamentos\models\Cliente($cadastroModel->get("codcadastro"), $cadastroModel->get("nome"), null, $cadastroModel->get("cpf"), $phone, $cadastroModel->get("usuario"));
            $endereco = new Pagamentos\models\Endereco($enderecoModel->get("endereco"), $enderecoModel->get("numero"), $enderecoModel->get("complemento"), $enderecoModel->get("bairro"), $enderecoModel->get("cidade"), $enderecoModel->get("uf"), $enderecoModel->get("pais"), $enderecoModel->get("cep"), null);

            $pagamento = new Pagamentos\models\PagamentoSimplificado(
                $pedidoModel->get("id"),
                Pagamentos\utils\Utilities::PREFIX_PC . $pedidoModel->get("referencia"),
                $pedidoModel->get("valorfinal"),
                $this->getVal($this->body, "url"),
                $this->getVal($this->body, "url"),
                $cliente,
                $endereco,
                $this->getVal($this->body, "formaPagamento"));

            if ($gatewayPagamento->get("codgateway") == GatewayPagamento::API_PAGARME) {

                // Se for pagar.me, atribui os campos do checkout transparente
                $pagamento = new Pagamentos\models\PagamentoTransparente(
                    $pedidoModel->get("id"),
                    Pagamentos\utils\Utilities::PREFIX_PC . $pedidoModel->get("referencia"),
                    $pedidoModel->get("valorfinal"),
                    "",
                    "",
                    $cliente,
                    $endereco,
                    $this->getVal($this->body, "formaPagamento"),
                    $gatewayPagamento->get("descricao"),
                    null, $this->getVal($this->body, "qtdeParcelas"), $pedidoModel->get("valorfrete"));

                // Busca a transportadora
                $transportadoraVO = new FornecedoresVO();
                $transportadoraVO->codfornecedor = $pedidoModel->get("codtransportadora");
                $transportadoraModel = new Fornecedores();
                $transportadoraModel->listarDadosAMF($transportadoraVO);

                $pagamento->setDescricaoFrete($transportadoraModel->get("razao"));

                // Busca os itens do pedido
                $pedidoItensVO = new ProdutosPedidoComprasVO();
                $pedidoItensVO->codpedidocompra = (int) $this->getVal($args, 'codpedidocompra');
                $pedidoItensModel = new ProdutosPedidoCompras();
                $pedidoItensModel->listarDadosAMF($pedidoItensVO);

                foreach ($pedidoItensModel->result as $pedidoItem) {
                    $pagamento->getItens()->adicionar(new Pagamentos\models\PagamentoItem($pedidoItem->codproduto, $pedidoItem->produto, $pedidoItem->valorunitario, $pedidoItem->quantidade));
                }

                // Se for pagamento via cartão de crédito, passa as informações do cartão
                if ($pagamento->getFormaPagamento() == Pagamentos\utils\Utilities::FORMA_PAGAMENTO_CARTAO) {
                    $pagamento->setCartaoCredito(new Pagamentos\models\CartaoCredito(0, $this->getVal($this->body, "numeroCartao"), $this->getVal($this->body, "nomeCartao"), $this->getVal($this->body, "documentoCartao"), $this->getVal($this->body, "mesExpiracao"), $this->getVal($this->body, "anoExpiracao"), $this->getVal($this->body, "cvv")));
                }

            } elseif ($gatewayPagamento->get("codgateway") == GatewayPagamento::API_CREDITO_CLIENTE) {

                // Se for crédito do cliente, valida se existe crédito suficiente
                if (empty($pedidoModel->get("codgatewaypagamento"))) {

                    if ($cadastroModel->get("creditofinanceiro") <= $pedidoModel->get("valortotal")) {
                        throw new SequenceException("Crédito insuficiente para pagamento do pedido.");
                    }

                    (new MovimentacoesCreditoCliente())->movimentarCreditoCliente($pedidoModel->get("codcadastro"), $pedidoModel->get("valortotal"), MovimentacoesCreditoCliente::TIPO_MOVIMENTO_DEBITO, "Movimento referente ao pedido de compra " . $pedidoModel->get("referencia"));
                }

            }

            if ($gatewayPagamento->get("codgateway") == GatewayPagamento::API_PIX) {
                $pagamento->setId($pedidoModel->get("id"));
                //$pedidoVO->metodopagamento = "pix";
            }

            // Processa o Pagamento
            $retornoPagamento = $this->processaPagamento($gatewayPagamento, $pagamento);

            // Atualiza o pedido com o gateway, o link do boleto e o transactioncode
            $pedidoVO = new PedidoComprasVO();
            $pedidoVO->codpedidocompra = (int) $this->getVal($args, 'codpedidocompra');
            $pedidoVO->codgatewaypagamento = $this->getVal($args, 'codgatewaypagamento');

            if ($retornoPagamento->getId()) {
                $pedidoVO->transactioncode = $retornoPagamento->getId();
            }

            if ($retornoPagamento->getUrlBoleto()) {
                $pedidoVO->linkboleto = $retornoPagamento->getUrlBoleto();
            }

            if ($retornoPagamento->getUrlPix()) {
                $pedidoVO->linkboleto = $retornoPagamento->getUrlPix();
            }

            //dd($pedidoVO);

            $pedidoModel = new PedidoCompras();
            $pedidoModel->forceFieldsEmpty(false);
            $newModel = $pedidoModel->alterarDadosAMF($pedidoVO);

            if ($retornoPagamento->getSucesso()) {
                return $response->withJson($this->prepareSuccessResponseToApi($retornoPagamento, "Pagamento gerado com sucesso"), 200);
            } else {
                return $response->withJson($this->prepareErrorResponseToApi($retornoPagamento->getMensagem()), 400);
            }

        } catch (GuzzleHttp\Exception\ClientException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getResponse()->getBody()->getContents()), 400);
        } catch (GuzzleHttp\Exception\ServerException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getResponse()->getBody()->getContents()), 500);
        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    private function processaPagamento(GatewayPagamento $gateway, Pagamentos\models\Pagamento $pagamento)
    {
        // Cria os adapters
        $adapter = new Pagamentos\adapters\PagamentoAdapter();
        $retornoAdapter = new Pagamentos\adapters\RetornoAdapter();

        // Define se o gateway trabalha em ambiente de teste ou produção
        $enviroment = ($gateway->get("ambiente") == 1);

        // Verifica o gateway
        switch ($gateway->get("codgateway")) {

            case GatewayPagamento::API_PARCELADOSUSA:
                $auth = (new Pagamentos\libs\ParceladosUSA\Auth("", $enviroment))->login($gateway->get("senha"), $gateway->get("usuario"));
                $order = (new Pagamentos\libs\ParceladosUSA\Order($auth->token, $enviroment))->create($adapter->toParceladosUsa($pagamento));
                $retornoPagamento = $retornoAdapter->fromParceladosUsa($order);
                break;

            case GatewayPagamento::API_GLIN:
                $order = (new Pagamentos\libs\Glin\Remittance($gateway->get("usuario"), $gateway->get("senha"), $enviroment))->create($adapter->toGlin($pagamento));
                $retornoPagamento = $retornoAdapter->fromGlin($order);
                break;

            case GatewayPagamento::API_PAGARME:
                $order = (new Pagamentos\libs\Pagarme\Order($gateway->get("usuario"), $gateway->get("senha")))->create($adapter->toPagarme($pagamento));
                $retornoPagamento = $retornoAdapter->fromPagarme($order);
                break;

            case GatewayPagamento::API_IPAG_GATEWAY:
                $order = (new Pagamentos\libs\Ipag\Order($gateway->get("usuario"), $gateway->get("senha"), $enviroment))->create($adapter->toIpagGateway($pagamento));
                $retornoPagamento = $retornoAdapter->fromIpagGateway($order);
                break;

            case GatewayPagamento::API_CAMBIO_REAL:
                $order = (new Pagamentos\libs\Cambioreal\Payment($gateway->get("usuario"), $gateway->get("senha"), $enviroment))->create($adapter->toCambioReal($pagamento));
                $retornoPagamento = $retornoAdapter->fromCambioReal($order);
                break;

            case GatewayPagamento::API_CREDITO_CLIENTE:
                $retornoPagamento = new Pagamentos\models\Retorno();
                $retornoPagamento->setId($pagamento->getId());
                break;

            case GatewayPagamento::API_PIX:
                $retornoPagamento = new Pagamentos\models\Retorno();
                $retornoPagamento->setId($pagamento->getId());
                break;

            case GatewayPagamento::API_DEPOSITO_BANCARIO:
                $retornoPagamento = new Pagamentos\models\Retorno();
                $retornoPagamento->setId($pagamento->getId());
                break;

            default:
                throw new SequenceException("O gateway não está habilitado para transações.");
                break;

        }

        $retornoPagamento->setNumeroMaximoParcelas($gateway->get("maxparcelas"));

        return $retornoPagamento;
    }

    public function webhookProcessamento(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            $vo = new GatewayPagamentoVO();
            $vo->codgatewaypagamento = (int) $this->getVal($args, 'id');
            $gatewayPagamento = new GatewayPagamento();
            $gatewayPagamento->listarDadosAMF($vo);

            if (getCounter($gatewayPagamento->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Gateway não encontrado"), 404);
            }

            $enviroment = ($gatewayPagamento->get("ambiente") == 1);

            switch ($gatewayPagamento->get("codgateway")) {

                case GatewayPagamento::API_PARCELADOSUSA:

                    $auth = (new Pagamentos\libs\ParceladosUSA\Auth("", $enviroment))->login($gatewayPagamento->get("senha"), $gatewayPagamento->get("usuario"));
                    $order = (new Pagamentos\libs\ParceladosUSA\Order($auth->token, $enviroment))->get($this->getVal($this->body, 'orderId'));

                    $transactioncode = $order->invoice;
                    $status = $this->getVal($this->body, 'status');

                    break;

                case GatewayPagamento::API_GLIN:

                    $objGlin = $this->getVal($this->body, 'object');

                    $transactioncode = $this->getVal($objGlin, 'clientReferenceId');
                    $status = $this->getVal($objGlin, 'status');

                    break;

                case GatewayPagamento::API_PAGARME:

                    $webhookType = $this->getVal($this->body, 'type');

                    if (strpos($webhookType, "order.") === false) {
                        throw new SequenceException("O webhook não está habilitado para receber este tipo de atualização");
                    }

                    $objPagarme = $this->getVal($this->body, 'data');

                    $transactioncode = $this->getVal($objPagarme, 'code');
                    $status = $this->getVal($objPagarme, 'status');

                    break;

                case GatewayPagamento::API_IPAG_GATEWAY:

                    $webhookType = $this->getVal($this->body, 'resource');

                    if ($webhookType !== "transactions") {
                        throw new SequenceException("O webhook não está habilitado para receber este tipo de atualização");
                    }

                    $objIpag = $this->body['attributes'];

                    $transactioncode = $objIpag['order_id'];

                    $status = $objIpag['status']['message'];

                    break;

                case GatewayPagamento::API_CAMBIO_REAL:

                    $order = (new Pagamentos\libs\Cambioreal\Payment($gatewayPagamento->get("usuario"), $gatewayPagamento->get("senha"), $enviroment))->get($this->getVal($this->body, 'token'));

                    $transactioncode = $order->data->token;
                    $status = $order->data->status;

                    break;

                default:

                    throw new SequenceException("O gateway não possui webhook configurado.");
                    break;

            }

            // http_response_code(403);
            // die($status);

            $statusexterno = $this->mergeStatusExternoPagamentos($status);

            // http_response_code(403);
            // die($statusexterno);

            if (!empty($statusexterno)) {

                $siglaIdentificacaoModulo = substr($transactioncode, 0, 2);
                $referencia = substr($transactioncode, 2);

                switch ($siglaIdentificacaoModulo) {

                    case Pagamentos\utils\Utilities::PREFIX_PV:

                        // Obtem o pedido pelo transactioncode
                        $pedidoVO = new PedidoVendasFilterVO();
                        $pedidoVO->codloja = $gatewayPagamento->get("codloja");
                        $pedidoVO->referencia = $referencia;

                        $pedidoModel = new PedidoVendas();
                        $pedidoModel->listarDadosAMF($pedidoVO);

                        // Obtem a etapa pelo status externo
                        $etapasPedidosVO = new EtapasPedidosVO();
                        $etapasPedidosVO->statusexterno = $statusexterno;
                        $modelEtapasPedidos = new EtapasPedidos();
                        $modelEtapasPedidos->listToServices($etapasPedidosVO);

                        if (getCounter($modelEtapasPedidos->result) == 0) {
                            throw new SequenceException("Não existe Etapa de Pedido para o status externo: {$statusexterno} ");
                        }

                        // Altera o status do pedido
                        $etapaVO = new RelacaoEtapasPedidosVO();
                        $etapaVO->codpedidovenda = $pedidoModel->get('codpedidovenda');
                        $etapaVO->codetapapedido = $modelEtapasPedidos->get('codetapapedido');

                        $etapaModel = new RelacaoEtapasPedidos();
                        if ($etapaModel->checkExist($etapaVO)) {
                            throw new SequenceException("Etapa já existente no pedido de vendas: {$statusexterno} ");
                        }

                        // Altera o status do pedido
                        $etapaVO = new RelacaoEtapasPedidosVO();
                        $etapaVO->codpedidovenda = $pedidoModel->get('codpedidovenda');
                        $etapaVO->codetapapedido = $modelEtapasPedidos->get('codetapapedido');
                        $etapaVO->enviaemaillojped = $modelEtapasPedidos->get('enviaemaillojped');
                        $etapaVO->enviaemailcliped = $modelEtapasPedidos->get('enviaemailcliped');
                        $etapaVO->enviaemailvendped = $modelEtapasPedidos->get('enviaemailvendped');
                        $etapaVO->datainclusao = $this->getCurrentDate();
                        $etapaVO->horainclusao = $this->getCurrentTime();

                        $etapaModel = new RelacaoEtapasPedidos();
                        $etapaModel->insertNew($etapaVO);

                        break;

                    case Pagamentos\utils\Utilities::PREFIX_PC:

                        // Obtem o pedido pelo transactioncode
                        $pedidoVO = new PedidoComprasVO();
                        $pedidoVO->codloja = $gatewayPagamento->get("codloja");
                        $pedidoVO->referencia = $referencia;
                        $pedidoModel = new PedidoCompras();
                        $pedidoModel->listarDadosAMF($pedidoVO);

                        // Obtem a etapa pelo status externo
                        $etapasPedidosVO = new EtapasPedidosCompraVO();
                        $etapasPedidosVO->statusexterno = $statusexterno;
                        $modelEtapasPedidos = new EtapasPedidosCompra();
                        $modelEtapasPedidos->listarDadosAMF($etapasPedidosVO);

                        if (getCounter($modelEtapasPedidos->result) == 0) {
                            throw new SequenceException("Não existe Etapa de Pedido para o status externo: {$statusexterno} ");
                        }

                        // Altera o status do pedido
                        $etapaVO = new RelacaoEtapasPedidosCompraVO();
                        $etapaVO->codpedidocompra = $pedidoModel->get('codpedidocompra');
                        $etapaVO->codetapapedidocompra = $modelEtapasPedidos->get('codetapapedidocompra');

                        $etapaModel = new RelacaoEtapasPedidosCompra();
                        if ($etapaModel->checkExist($etapaVO)) {
                            throw new SequenceException("Etapa já existente no pedido de compra: {$statusexterno} ");
                        }

                        // Altera o status do pedido
                        $etapaVO = new RelacaoEtapasPedidosCompraVO();
                        $etapaVO->codpedidocompra = $pedidoModel->get('codpedidocompra');
                        $etapaVO->codetapapedidocompra = $modelEtapasPedidos->get('codetapapedidocompra');
                        $etapaVO->datainclusao = $this->getCurrentDate();
                        $etapaVO->horainclusao = $this->getCurrentTime();

                        $etapaModel = new RelacaoEtapasPedidosCompra();
                        $etapaModel->insertNewBlock($etapaVO);

                        break;

                    default:
                        throw new SequenceException("O pedido não pode ser localizado por não possuir a sigla de identificação do módulo.");
                        break;

                }

            }

            return $response->withJson(['success' => true, 'msg' => "Atualização realizada com sucesso"], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => "Não foi possível executar a ação. " . $e->getMessage()], 400);
        }

    }

    private function mergeStatusExternoPagamentos($statusexterno)
    {
        $statusexterno = strtolower($statusexterno);

        if (in_array($statusexterno, ["created", "ordering", "open", "pending", "analysis", "pendente_account", "aguardando_cliente", "boleto_gerado", "in analisys", "waiting payment"])) {
            return "aguardando";
        }

        if (in_array($statusexterno, ["paid", "approved", "solicitacao_pago", "solicitacao_finalizada", "captured"])) {
            return "aprovado";
        }

        if (in_array($statusexterno, ["canceled", "expired", "aborted", "failed", "boleto_expirado", "boleto_cancelado", "solicitacao_recusada", "solicitacao_invalida", "solicitacao_cancelada", "solicitacao_expirada", "declined", "canceled"])) {
            return "cancelado";
        }

        return "";
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new GatewayPagamento();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new GatewayPagamentoVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->listarDadosAMF($this->setVO($request, new GatewayPagamentoVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new GatewayPagamentoVO();
        $vo->codgatewaypagamento = $this->getVal($args, 'id');

        $model = new GatewayPagamento();
        $model->listarDadosAMF($vo);

        // Arquivos
        $filesVO = new FilesVO();
        $filesVO->codgatewaypagamento = $vo->codgatewaypagamento;
        $files = new Files();
        $files->listToServices($filesVO);

        $model->set("files", $files->result);
        $model->set("countfiles", getCounter($files->result));
        $model->set("urlwebhook", API_BASE_URL . base64_encode($model->get("codloja")) . "/webhooks/gateways-pagamento/" . $model->get("codgatewaypagamento"));
        $model->set("webhooks", []);

        // Se for Glin busca os webhooks
        if ($model->get("codgateway") == GatewayPagamento::API_GLIN) {
            try {
                $enviroment = $model->get("ambiente") == 1;
                $webhooks = (new Pagamentos\libs\Glin\Webhook($model->get("usuario"), $model->get("senha"), $enviroment))->get();
                $model->set("webhooks", $webhooks);
            } catch (GuzzleHttp\Exception\ClientException $e) {}
        }

        return $response->withJson($model->result[0], 200);
    }

    public function criarWebhooks(Request $request, Response $response, $args = null)
    {
        $vo = new GatewayPagamentoVO();
        $vo->codgatewaypagamento = $this->getVal($args, 'id');

        $model = new GatewayPagamento();
        $model->listarDadosAMF($vo);

        // Se for Glin cadastra os webhooks
        if ($model->get("codgateway") == GatewayPagamento::API_GLIN) {

            try {

                $enviroment = $model->get("ambiente") == 1;
                $url = API_BASE_URL . base64_encode($this->getVal($args, "codloja")) . "/webhooks/gateways-pagamento/" . $this->getVal($args, "codgatewaypagamento");

                $webhook = new Pagamentos\libs\Glin\Webhook($model->get("usuario"), $model->get("senha"), $enviroment);
                $webhook->create($url);

            } catch (GuzzleHttp\Exception\ClientException $e) {
                $data = ['success' => false, 'msg' => "Erro ao enviar os webhooks para a API: " . utf8_encode($e->getResponse()->getBody()->getContents())];
                return $response->withJson($data, 500);
            } catch (SequenceException $e) {
                $data = ['success' => false, 'msg' => "Erro ao conectar com a API para cadastrar os webhooks: " . $e->getMessage()];
                return $response->withJson($data, 500);
            }

            $data = ['success' => true, 'msg' => 'Webhooks cadastrados com sucesso.'];

        } else {
            $data = ['success' => false, 'msg' => "Este gateway não possui a opção para criação dos webhooks"];
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function excluirWebhooks(Request $request, Response $response, $args = null)
    {
        $vo = new GatewayPagamentoVO();
        $vo->codgatewaypagamento = $this->getVal($args, 'id');

        $model = new GatewayPagamento();
        $model->listarDadosAMF($vo);

        // Se for Glin exclui o webhook
        if ($model->get("codgateway") == GatewayPagamento::API_GLIN) {
            try {
                $enviroment = $model->get("ambiente") == 1;
                $webhook = new Pagamentos\libs\Glin\Webhook($model->get("usuario"), $model->get("senha"), $enviroment);
                $webhook->delete($this->getVal($args, "codwebhook"));
            } catch (GuzzleHttp\Exception\ClientException $e) {
                $data = ['success' => false, 'msg' => "Erro ao excluir os webhooks na a API: " . utf8_encode($e->getResponse()->getBody()->getContents())];
                return $response->withJson($data, 500);
            } catch (SequenceException $e) {
                $data = ['success' => false, 'msg' => "Erro ao conectar com a API para excluir o webhook: " . $e->getMessage()];
                return $response->withJson($data, 500);
            }

            $data = ['success' => true, 'msg' => 'Webhook excluído com sucesso.'];
        } else {
            $data = ['success' => false, 'msg' => "Este gateway não possui a opção para exclusão de webhooks"];
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new GatewayPagamentoVO);

            $this->validator->validateAllByConfig($vo, "gatewaypagamento", (empty($vo->codgatewaypagamento) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new GatewayPagamento();
            $id = $model->insertNew($vo);
            $data = ['success' => true, 'msg' => "Gateway salvo com sucesso.", 'id' => $id];
        } catch (SequenceException $e) {
            $data = ['success' => false, 'msg' => $e->getMessage()];
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args = null)
    {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(['msg' => "Registo excluído com sucesso."], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros excluídos com sucesso."], 200);
    }

    private function removeItem($id)
    {
        $vo = new GatewayPagamentoVO();
        $vo->codgatewaypagamento = $id;

        $model = new GatewayPagamento();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new GatewayPagamentoVO();
                $vo->codgatewaypagamento = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new GatewayPagamento();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros ativados com sucesso."], 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new GatewayPagamentoVO();
                $vo->codgatewaypagamento = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new GatewayPagamento();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros inativados com sucesso."], 200);
    }

    public function insertFile(Request $request, Response $response, $args = null)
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

                $vo = new FilesVO();
                $vo->codgatewaypagamento = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codgatewaypagamento, DIRFILES, ConexaoPadrao::getSchema());

                $vo->link = $obImag->getNovoNome();
                $vo->nome = $obImag->getName();
                $vo->tamanho = $obImag->getTamanho();
                $vo->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($vo);
            }

            return $response->withJson(['success' => true, 'msg' => "Comprovante anexado com sucesso"], 200);

        } catch (Exception $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function deleteFile(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');

            $model = new Files();
            $model->deletarDadosAMF($vo);

            return $response->withJson(['success' => true, 'msg' => "Comrpovante removido com sucesso"], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function check(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new GatewayPagamentoVO);

            // Define se o gateway trabalha em ambiente de teste ou produção
            $enviroment = ($vo->ambiente == 1);

            // Verifica o gateway
            switch ($vo->codgateway) {

                case GatewayPagamento::API_PARCELADOSUSA:

                    // Valida campos obrigatórios para este gateway
                    if (empty($vo->usuario) || empty($vo->senha) || empty($vo->ambiente)) {
                        throw new SequenceException("Você precisa preencher os campos ambiente, usuário e senha do gateway");
                    }

                    $auth = (new Pagamentos\libs\ParceladosUSA\Auth("", $enviroment))->login($vo->senha, $vo->usuario);
                    break;

                case GatewayPagamento::API_GLIN:

                    // Valida campos obrigatórios para este gateway
                    if (empty($vo->usuario) || empty($vo->senha) || empty($vo->ambiente)) {
                        throw new SequenceException("Você precisa preencher os campos ambiente, usuário e senha do gateway");
                    }

                    $order = (new Pagamentos\libs\Glin\Remittance($vo->usuario, $vo->senha, $enviroment))->paymentTerms(100);
                    break;

                case GatewayPagamento::API_PAGARME:

                    // Valida campos obrigatórios para este gateway
                    if (empty($vo->usuario)) {
                        throw new SequenceException("Você precisa preencher o campo usuário do gateway");
                    }

                    $order = (new Pagamentos\libs\Pagarme\Order($vo->usuario, $vo->senha))->getAll();
                    break;

                case GatewayPagamento::API_IPAG_GATEWAY:

                    // Valida campos obrigatórios para este gateway
                    if (empty($vo->usuario)) {
                        throw new SequenceException("Você precisa preencher o campo usuário do gateway");
                    }

                    $order = (new Pagamentos\libs\Ipag\Order($vo->usuario, $vo->senha, $enviroment))->getAll();
                    break;

                case GatewayPagamento::API_CAMBIO_REAL:

                    // Valida campos obrigatórios para este gateway
                    if (empty($vo->usuario) || empty($vo->senha) || empty($vo->ambiente)) {
                        throw new SequenceException("Você precisa preencher os campos ambiente, usuário e senha do gateway");
                    }

                    $order = (new Pagamentos\libs\Cambioreal\Payment($vo->usuario, $vo->senha, $enviroment))->get(1);
                    break;

                default:

                    throw new SequenceException("O gateway não está habilitado para transações.");
                    break;

            }

            return $response->withJson(['msg' => "As configurações utilizadas são válidas!"], 200);

        } catch (GuzzleHttp\Exception\ClientException $e) {

            $message = $e->getResponse()->getBody()->getContents();

            if (empty($message)) {
                return $response->withJson($this->prepareErrorResponseToApi("Ocorreu uma falha na autenticação"), 400);
            } else {
                return $response->withJson($this->prepareErrorResponseToApi($message), 400);
            }

        } catch (GuzzleHttp\Exception\ServerException $e) {

            $message = $e->getResponse()->getBody()->getContents();

            if (empty($message)) {
                return $response->withJson($this->prepareErrorResponseToApi("Ocorreu uma falha na autenticação"), 500);
            } else {
                return $response->withJson($this->prepareErrorResponseToApi($message), 500);
            }

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

}

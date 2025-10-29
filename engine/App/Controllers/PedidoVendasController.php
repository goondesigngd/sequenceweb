<?php

use Slim\Http\Request;
use Slim\Http\Response;

class PedidoVendasController extends Controller
{

    use CuponsTools;

    /* Lista lojas para API */
    public function lista(Request $request, Response $response)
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
            $pedidoVendasVO = new PedidoVendasVO();

            $pedidoVendasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $pedidoVendasVO->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
            $pedidoVendasVO->transactioncode = $this->getObjectElementByProperty($this->json_parsed->filter_params, "transactioncode");
            $pedidoVendasVO->codpedidovenda = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpedidovenda");
            $pedidoVendasVO->codtransportadora = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codtransportadora");

            $pedidoVendasVO->withtransactioncode = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "withtransactioncode"), 1);

            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $pedidoVendasVO->addOrder($key, strip_tags($value));
                }
            }

            // havendo filtro, busca uma proxima vez com o fitro
            $pedidoVendasVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $pedidoVendasVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $pedidoVendasVO -> offset;
            $pedidoVendasVO->offset = $pedidoVendasVO->offset > 0 ? ($pedidoVendasVO->offset - 1) * $pedidoVendasVO->limite : 0;

            $modelPedidoVendas = new PedidoVendas();
            $modelPedidoVendas->listToServices($pedidoVendasVO);

            for ($i = 0; $i < getCounter($modelPedidoVendas->result); $i++) {

                $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
                $produtosPedidoVendasVO->codpedidovenda = $modelPedidoVendas->getItemNew('codpedidovenda', $i);

                $produtosPedidoVendas = new ProdutosPedidoVendas();
                $produtosPedidoVendas->listToServices($produtosPedidoVendasVO);

                // Emcapsulamento dos produtos do pedido de vendas
                //$modelPedidoVendas -> result[$i] -> products = array();
                //$modelPedidoVendas -> result[$i] -> products[] -> imgs = array();
                for ($i2 = 0; $i2 < getCounter($produtosPedidoVendas->result); $i2++) {

                    // incapsula imagem:
                    $fotosCadastrosVO = new FotosCadastrosVO();
                    $fotosCadastrosVO->codproduto = (int) $produtosPedidoVendas->getItemNew("codproduto", $i2);
                    // trata valor propriedade de foto capa
                    $fotosCadastrosVO->fotocapa = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "fotocapa"), 1);

                    $fotosCadastros = new FotosCadastros();
                    $fotosCadastros->listToServices($fotosCadastrosVO);

                    $produtosPedidoVendas->result[$i2]->countimgs = $fotosCadastros->countResults;
                    $produtosPedidoVendas->result[$i2]->imgs = $fotosCadastros->result;
                }

                $modelPedidoVendas->result[$i]->products = $produtosPedidoVendas->result;

                // Se pesquisado um pedido específico
                if (!empty($pedidoVendasVO->codpedidovenda)) {

                    //GET ADRESS
                    $enderecosVO = new EnderecosVO();
                    $enderecosVO->codcadastro = $modelPedidoVendas->get('codcliente');
                    $enderecosVO->codendereco = $modelPedidoVendas->get('codendereco');

                    $modelEnderecos = new Enderecos();
                    $modelEnderecos->listToServices($enderecosVO);

                    $modelPedidoVendas->result[$i]->address = $modelEnderecos->result;

                    //GET TRANSPORTADOR
                    $fornecedoresVO = new FornecedoresVO();
                    $fornecedoresVO->codfornecedor = $modelPedidoVendas->get('codtransportadora');

                    $modelFornecedores = new Fornecedores();
                    $modelFornecedores->listarDadosAMF($fornecedoresVO);

                    $modelPedidoVendas->result[$i]->transporter = $modelFornecedores->result;

                    //GET TRANSPORTADOR
                    $relacaoEtapasPedidosVO = new RelacaoEtapasPedidosVO();
                    $relacaoEtapasPedidosVO->codpedidovenda = $modelPedidoVendas->get('codpedidovenda');

                    $modelRelacaoEtapasPedidos = new RelacaoEtapasPedidos();
                    $modelRelacaoEtapasPedidos->listToServices($relacaoEtapasPedidosVO);

                    $modelPedidoVendas->result[$i]->stages = $modelRelacaoEtapasPedidos->result;

                    $filesVO = new FilesVO();
                    $filesVO->codpedidovenda = (int) $modelPedidoVendas->getItem($i, 'codpedidovenda');
                    $filesVO->codfile = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfile");
                    $filesVO->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "filelimite");

                    $modelFiles = new Files();
                    $modelFiles->listToServices($filesVO);

                    $modelPedidoVendas->result[$i]->countfiles = $modelFiles->countResults;
                    $modelPedidoVendas->result[$i]->files = $modelFiles->result;

                }

            }

            $this->data = $this->paginations($modelPedidoVendas->result);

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
             * Atribuindo valores ao objeto VO
             */

            for ($i = 0; $i < getCounter($this->json_parsed->salesorder); $i++) {

                $pedidoVendasVO = new PedidoVendasVO();
                $pedidoVendasVO->codpedidovenda = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "codpedidovenda");
                $pedidoVendasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "codloja", true);
                $pedidoVendasVO->codendereco = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "codendereco");
                $pedidoVendasVO->codcliente = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "codcliente");
                $pedidoVendasVO->observacoes = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "observacoes");
                $pedidoVendasVO->origem = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "origem");
                $pedidoVendasVO->transactioncode = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "transactioncode");
                $pedidoVendasVO->linkboleto = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "linkboleto");
                $pedidoVendasVO->metodopagamento = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "metodopagamento");
                $pedidoVendasVO->valorfrete = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "valorfrete");
                $pedidoVendasVO->pesobrutomercadoria = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "pesobrutomercadoria");
                $pedidoVendasVO->pesoliquidomercadoria = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "pesoliquidomercadoria");
                $pedidoVendasVO->codtransportadora = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "codtransportadora");
                $pedidoVendasVO->valorfinal = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "valorfinal");
                $pedidoVendasVO->formaentrega = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "formaentrega");
                $pedidoVendasVO->cupom = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "cupom");

                $opcaodesconto = 0;
                $cupons = new Cupons();

                $loja = $this->row("lojas", "codloja", $pedidoVendasVO->codloja);

                // Check cupom
                if (!empty($pedidoVendasVO->cupom)) {

                    $pedidoVendasVO->cupom = trim(strtoupper($pedidoVendasVO->cupom));

                    $cuponsVO = new CuponsVO();
                    $cuponsVO->cupom = trim($pedidoVendasVO->cupom);

                    $cupons->validateCupom($cuponsVO);

                    if ($cupons->getCount() == 0) {
                        throw new SequenceException("Cupom {$cuponsVO->cupom} inválido ou fora do período de validade.");
                    }

                    //Check limite de uso por cupom
                    // o cupom possui limite de uso
                    if ($cupons->get("limiteporcupom") > 0 && $this->limitBySalesOrder($pedidoVendasVO->cupom, $cupons->get("limiteporcupom"))) {
                        throw new SequenceException("Excedido o limite de uso desde cupom.");
                    }

                    //Check limite de uso por cliente
                    if ($cupons->get("limiteporcliente") > 0 && $this->limitBySalesOrder($pedidoVendasVO->cupom, $cupons->get("limiteporcliente"), $pedidoVendasVO->codcliente)) {
                        throw new SequenceException("Excedido o limite de uso deste cupom por cliente.");
                    }

                    // if ($this->limitBySalesOrder($pedidoVendasVO->cupom, $cupons->get("limiteporpedido"))) {
                    //     throw new SequenceException("Este cupom excedeu o limite de uso por pedido.");
                    // }

                    $opcaodesconto = $cupons->get("opcaodesconto");

                }

                // Seta codfornecedor padrão caso necessário
                if (empty($pedidoVendasVO->codfornecedor)) {
                    if ($this->getValParameter("forcefornpadraoimportpedvend") == 'S') {
                        $pedidoVendasVO->codfornecedor = $this->getValParameter("fornpadraopedvendporapi");
                    }
                }

                /**
                 * Padrões para campos de valores
                 */
                $this->validateNumberException($pedidoVendasVO, 'valorfinal');
                $this->validateNumberException($pedidoVendasVO, 'valorfrete');

                /**
                 * para avaliar se é um novo pedido
                 */
                $there_is_id = empty($pedidoVendasVO->codpedidovenda);

                $opencartnumber = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "opencartnumber");

                // Obriga a inclusão de um pedido contendo produtos
                $has_products = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "hasproducts"));

                // origem padrao, loja virtual
                if (empty($dados->origem)) {
                    $pedidoVendasVO->origem = 3;
                }

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                if ($this->getSearchedOptions("e-false-f", $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho
                    $modelPedidoVendas = new PedidoVendas();
                    //$modelPedidoVendas -> deletarDadosAMF($pedidoVendasVO);
                    // talvez criar uma rota para exclusão de pedidos

                    if (!isset($arrInf[$modelPedidoVendas->lastOperation])) {
                        $arrInf[$modelPedidoVendas->lastOperation] = 0;
                    }
                    $arrInf[$modelPedidoVendas->lastOperation]++;

                } else {

                    $obQuery = new QueryManager();
                    $obQuery->strartTransaction(__METHOD__);

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelPedidoVendas = new PedidoVendas();
                    $modelPedidoVendas->insertNewBlock($pedidoVendasVO);

                    /**
                     * ADD product by opencart number
                     *
                     */

                    if (!empty($opencartnumber)) {

                        $itensOpenCartVO = new ItensOpenCartVO();
                        $itensOpenCartVO->opencartnumber = $opencartnumber;
                        //$itensOpenCartVO -> estagio = 1;

                        $itensOpenCart = new ItensOpenCart();
                        $itensOpenCart->listToServices($itensOpenCartVO);

                        // loop especificacoes
                        for ($i2 = 0; $i2 < getCounter($itensOpenCart->result); $i2++) {

                            /**
                             * Itens de opencart podem conter especificações de tamanhos, cores, texturas, etc...
                             * Se tipo for igual a 4 (composto, verifica especificacoes do produto)
                             */
                            if ($itensOpenCart->result[$i2]->tipo == 4) {

                                $especProdItensOpencartVO = new EspecProdItensOpencartVO();
                                $especProdItensOpencartVO->coditenopencart = $itensOpenCart->result[$i2]->coditenopencart;
                                $especProdItensOpencartVO->codproduto = $itensOpenCart->result[$i2]->codproduto;

                                $especProdItensOpencart = new EspecProdItensOpencart();
                                $especProdItensOpencart->listToServices($especProdItensOpencartVO);

                                $itensOpenCart->result[$i2]->especificacoes = $especProdItensOpencart->result;

                            }
                        }

                        // Atribui os itens que opencart ao array da propriedade client
                        $this->json_parsed->salesorder[$i]->products = $itensOpenCart->result;

                        /**
                         * Change the itensopencart status by number opencart
                         */

                        $itensOpenCartVO->estagio = 2;
                        $modelCheckItensOpenCart = new ItensOpenCart();
                        $modelCheckItensOpenCart->changeStatusItensOpenCart($itensOpenCartVO);

                    }

                    /**
                     * ADD product by API json
                     *
                     */

                    // Acumula (SUM) o valor dos produtos
                    $sum_valor_total = 0;
                    $sum_qtd_total_itens = 0;

                    if (isset($this->json_parsed->salesorder[$i]->products)) {

                        // loop para somatório dos produtos
                        for ($i2 = 0; $i2 < getCounter($this->json_parsed->salesorder[$i]->products); $i2++) {

                            $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
                            $produtosPedidoVendasVO->quantidade = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i]->products[$i2], "quantidade");
                            $produtosPedidoVendasVO->valorunitario = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i]->products[$i2], "venda");
                            $produtosPedidoVendasVO->valortotal = ($produtosPedidoVendasVO->valorunitario * $produtosPedidoVendasVO->quantidade);

                            // soma quantidade total dos itens para validar quantidade mínima de produtos.
                            $sum_qtd_total_itens += $produtosPedidoVendasVO->quantidade;

                            $produtosPedidoVendasVO->percdesconto = 0;
                            $produtosPedidoVendasVO->valordesconto = 0;

                            $produtosPedidoVendasVO->valordesconto = ($produtosPedidoVendasVO->valortotal * $produtosPedidoVendasVO->percdesconto) / 100;

                            $produtosPedidoVendasVO->valortotalcomdesconto = ($produtosPedidoVendasVO->valortotal - $produtosPedidoVendasVO->valordesconto);

                            //$sum_valor_total += $this->monetaryRound($produtosPedidoVendasVO->valortotalcomdesconto);

                            $sum_valor_total += $produtosPedidoVendasVO->valortotal;

                        }

                        // Valida valor minimo de cupom
                        if ($opcaodesconto > 0) {

                            if ($sum_valor_total < $cupons->get("valorminimo")) {
                                throw new SequenceException("O valor mínimo do pedido para este cupom é de {$this->getCurrencyPrefix()} {$this->getCurrencyFormat($cupons->get("valorminimo"))} ");
                            }
                        }

                        if ($loja->get("qtdminitenspedvend") > 0 && ($sum_qtd_total_itens < $loja->get("qtdminitenspedvend"))) {
                            throw new SequenceException("Quantidade de itens do pedido é inferior ao mínimo necessário de {$loja->get('qtdminitenspedvend')}. ");
                        }

                        // Alcança o % de frete, somente se enviado o frete
                        $perc_frete = 0;

                        if (($pedidoVendasVO->valorfrete > 0) && ($sum_valor_total > 0)) {
                            $perc_frete = ($pedidoVendasVO->valorfrete / $sum_valor_total) * 100;
                        }

                        // loop para cadastro
                        for ($i2 = 0; $i2 < getCounter($this->json_parsed->salesorder[$i]->products); $i2++) {

                            // loop de todas as especificacoes de cada produtos para concatenação das descrições
                            $desc_prod_comp = "";

                            if (isset($this->json_parsed->salesorder[$i]->products[$i2]->especificacoes)) {

                                for ($i3 = 0; $i3 < getCounter($this->json_parsed->salesorder[$i]->products[$i2]->especificacoes); $i3++) {

                                    $especProdPedidoVendasVO = new EspecProdPedidoVendasVO();
                                    $especProdPedidoVendasVO->codespecificacaoproduto = $this->json_parsed->salesorder[$i]->products[$i2]->especificacoes[$i3]->codespecificacaoproduto;

                                    $especProdPedidoVendasVO->mandatoryProp(array("codespecificacaoproduto"));

                                    $especificacoesproduto = $this->queryManager->getRowByKey("especificacoesproduto", "codespecificacaoproduto", $especProdPedidoVendasVO->codespecificacaoproduto);
                                    $desc_prod_comp .= $especificacoesproduto->get("descricao") . " ";

                                }
                            }

                            // Atribuição dos valores
                            $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
                            $produtosPedidoVendasVO->codpedidovenda = $modelPedidoVendas->get('codpedidovenda');
                            $produtosPedidoVendasVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i]->products[$i2], "codproduto");

                            $produto = (new Produtos())->row("produtos", "codproduto", $produtosPedidoVendasVO->codproduto);

                            $produtosPedidoVendasVO->descricaoauxiliar = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i]->products[$i2], "descricaoauxiliar");
                            $produtosPedidoVendasVO->descricaoauxiliar = ($produtosPedidoVendasVO->descricaoauxiliar . " " . $desc_prod_comp);

                            if ($this->getBoolean($this->getObjectElementByProperty($this->json_parsed->salesorder[$i]->products[$i2], "fretegratis"))) {
                                $produtosPedidoVendasVO->descricaocomplementar = "Produtos com Frete Grátis\n";
                            }

                            $produtosPedidoVendasVO->quantidade = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i]->products[$i2], "quantidade");
                            $produtosPedidoVendasVO->valorunitario = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i]->products[$i2], "venda");

                            $produtosPedidoVendasVO->valortotal = ($produtosPedidoVendasVO->valorunitario * $produtosPedidoVendasVO->quantidade);
                            $produtosPedidoVendasVO->valorfrete = ($produtosPedidoVendasVO->valortotal * $perc_frete) / 100;

                            $produtosPedidoVendasVO->percdesconto = 0;
                            $produtosPedidoVendasVO->valordesconto = 0;

                            // Opção de desconto por percentual
                            if ($opcaodesconto == Cupons::OPCAO_DESC_PERCENTUAL_PEDIDO) {
                                $produtosPedidoVendasVO->percdesconto = $cupons->get("valor");
                            }

                            // Opção de desconto por valor fixo para cada item
                            if ($opcaodesconto == Cupons::OPCAO_DESC_FIXO_ITEM) {
                                // Se valor unitário for maior que o valor fixo
                                if ($produtosPedidoVendasVO->valorunitario >= $cupons->get("valor")) {
                                    $produtosPedidoVendasVO->percdesconto = (($cupons->get("valor") * $produtosPedidoVendasVO->quantidade) / $produtosPedidoVendasVO->valortotal) * 100;
                                }
                            }

                            // Opção de desconto por valor fixo para cada item
                            if ($opcaodesconto == Cupons::OPCAO_DESC_FIXO_PEDIDO) {
                                // Se valor unitário for maior que o valor fixo
                                if ($sum_valor_total >= $cupons->get("valor")) {
                                    $produtosPedidoVendasVO->percdesconto = (($cupons->get("valor") / getCounter($this->json_parsed->salesorder[$i]->products)) / $produtosPedidoVendasVO->valortotal) * 100;
                                }
                            }

                            $produtosPedidoVendasVO->valordesconto = ($produtosPedidoVendasVO->valortotal * $produtosPedidoVendasVO->percdesconto) / 100;
                            //$produtosPedidoVendasVO->valortotalcomdesconto = ($produtosPedidoVendasVO->valortotal - $produtosPedidoVendasVO->valordesconto) + $produtosPedidoVendasVO->valorfrete;
                            $produtosPedidoVendasVO->valortotalcomdesconto = ($produtosPedidoVendasVO->valortotal - $produtosPedidoVendasVO->valordesconto);
                            $produtosPedidoVendasVO->valortotalfinal = ($produtosPedidoVendasVO->valortotal - $produtosPedidoVendasVO->valordesconto) + $produtosPedidoVendasVO->valorfrete;

                            $pedidoVendasVO->valordesconto += $produtosPedidoVendasVO->valordesconto;

                            // Operacao de inclusao ou update do produto no pedido de vendas
                            $modelProdutosPedidoVendas = new ProdutosPedidoVendas();
                            $produtosPedidoVendasVO = $modelProdutosPedidoVendas->insertNewBlock($produtosPedidoVendasVO);

                            // Identifica se é produto kit
                            if ($this->getBoolean($produto->get('kit'))) {

                                $produtosKitsVO = new ProdutosKitsVO();
                                $produtosKitsVO->codproduto = $produtosPedidoVendasVO->codproduto;

                                $produtosKits = new ProdutosKits();
                                $produtosKits->listarDadosAMF($produtosKitsVO);

                                for ($iKit = 0; $iKit < getCounter($produtosKits->result); $iKit++) {

                                    // Atribuição dos valores dos kits
                                    $produtosPedidoVendasKitVO = new ProdutosPedidoVendasVO();
                                    $produtosPedidoVendasKitVO->codpedidovenda = $modelPedidoVendas->get('codpedidovenda');
                                    $produtosPedidoVendasKitVO->codproduto = $produtosKits->getItemNew("codkit", $iKit);

                                    $produtoKit = (new Produtos())->row("produtos", "codproduto", $produtosPedidoVendasKitVO->codproduto);

                                    $produtosPedidoVendasKitVO->descricaoauxiliar = $produtoKit->get("descricao");
                                    $produtosPedidoVendasKitVO->descricaocomplementar = "Produtos do kit " . $produto->get("descricao");
                                    $produtosPedidoVendasKitVO->quantidade = $produtosPedidoVendasVO->quantidade;
                                    $produtosPedidoVendasKitVO->valorunitario = 0;
                                    $produtosPedidoVendasKitVO->valortotal = 0;
                                    $produtosPedidoVendasKitVO->valorfrete = 0;
                                    $produtosPedidoVendasKitVO->percdesconto = 0;
                                    $produtosPedidoVendasKitVO->valordesconto = 0;
                                    $produtosPedidoVendasKitVO->valordesconto = 0;
                                    $produtosPedidoVendasKitVO->valortotalcomdesconto = 0;
                                    $produtosPedidoVendasKitVO->valortotalfinal = 0;

                                    // Operacao de inclusao ou update do produto no pedido de vendas
                                    $modelProdutosPedidoVendas = new ProdutosPedidoVendas();
                                    $modelProdutosPedidoVendas->insertNewBlock($produtosPedidoVendasKitVO);

                                }

                            }

                            // Operacao de inclusao ou update da especificacao do produto no
                            // produto do pedido de vendas
                            if (isset($this->json_parsed->salesorder[$i]->products[$i2]->especificacoes)) {

                                for ($i3 = 0; $i3 < getCounter($this->json_parsed->salesorder[$i]->products[$i2]->especificacoes); $i3++) {

                                    $especProdPedidoVendasVO = new EspecProdPedidoVendasVO();
                                    $especProdPedidoVendasVO->codprodutopedidovenda = $produtosPedidoVendasVO->codprodutopedidovenda;
                                    $especProdPedidoVendasVO->codproduto = $this->json_parsed->salesorder[$i]->products[$i2]->especificacoes[$i3]->codproduto;
                                    $especProdPedidoVendasVO->codespecificacaoproduto = $this->json_parsed->salesorder[$i]->products[$i2]->especificacoes[$i3]->codespecificacaoproduto;

                                    $modelEspecProdPedidoVendas = new EspecProdPedidoVendas();
                                    $modelEspecProdPedidoVendas->insertNewBlock($especProdPedidoVendasVO);

                                }

                            }

                        }
                    }

                    // se produtos for obrigatório
                    if ($has_products) {
                        if (!isset($this->json_parsed->salesorder[$i]->products) || getCounter($this->json_parsed->salesorder[$i]->products) == 0) {
                            throw new SequenceException("É obrigatório envio de produtos para incluir este pedido");
                        }
                    }

                    $totaisPedidoVendasVO = new PedidoVendasVO();
                    $totaisPedidoVendasVO->codpedidovenda = $modelPedidoVendas->get('codpedidovenda');
                    $totaisPedidoVendasVO->codloja = $modelPedidoVendas->get('codloja');

                    /**
                     * @var $valortotal = soma dos itens do pedido (valor bruto)
                     */

                    $totaisPedidoVendasVO->valortotal = $sum_valor_total;
                    // $totaisPedidoVendasVO -> valorseguro;

                    //throw new SequenceException($totaisPedidoVendasVO -> valortotal);

                    /**
                     * @var $valorfrete
                     */
                    $totaisPedidoVendasVO->valorfrete = $pedidoVendasVO->valorfrete;

                    $totaisPedidoVendasVO->valordespesa = 0;

                    /**
                     * @var $valordesconto
                     */

                    $totaisPedidoVendasVO->valordesconto = $pedidoVendasVO->valordesconto;

                    /**
                     * @var Valor final
                     * $valor final = ($valortotal + $valordespesa + $valorseguro + $valorfrete) - $valordesconto;
                     */
                    $totaisPedidoVendasVO->valorfinal = ($totaisPedidoVendasVO->valortotal + $totaisPedidoVendasVO->valorfrete + $totaisPedidoVendasVO->valordespesa) - $totaisPedidoVendasVO->valordesconto;

                    // se não houver valor no pedido não valida.
                    if ($totaisPedidoVendasVO->valorfinal > 0 && $loja->get("valminpedvend") > 0 && ($totaisPedidoVendasVO->valorfinal < $loja->get("valminpedvend"))) {
                        throw new SequenceException("O Valor total do pedido é inferior ao mínimo de {$this->getCurrencyPrefix()} " . $this->getCurrencyFormat($loja->get("valminpedvend")));
                    }

                    $modelPedidoVendas->insertNewBlock($totaisPedidoVendasVO);

                    /**
                     * Insere estágio padrão de Novo Pedido
                     * Precisa do código do pedido de venda
                     * Ao mesmo tempo precisa ser chamado em
                     * uma altura onde passe apenas uma vez
                     */
                    if ($there_is_id) {
                        $relacaoEtapasPedidos = new RelacaoEtapasPedidos();
                        $relacaoEtapasPedidos->insertNewStageDefault($modelPedidoVendas->get('codpedidovenda'));

                        //$this->createSoundNotification("nv-ped-vend.ogg", "Novo Pedido de vendas " . $modelPedidoVendas->get('codpedidovenda'));
                    }

                    // Lista para retornar a API
                    $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
                    $produtosPedidoVendasVO->codpedidovenda = $modelPedidoVendas->get('codpedidovenda');

                    $produtosPedidoVendas = new ProdutosPedidoVendas();
                    $produtosPedidoVendas->listToServices($produtosPedidoVendasVO);

                    // Emcapsulamento dos produtos do pedido de vendas
                    for ($i2 = 0; $i2 < getCounter($produtosPedidoVendas->result); $i2++) {
                        $modelPedidoVendas->result[$i]->products[] = $produtosPedidoVendas->result[$i2];
                    }

                    $arr_returns[] = $modelPedidoVendas->result[$i];

                    if (!isset($arrInf[$modelPedidoVendas->lastOperation])) {
                        $arrInf[$modelPedidoVendas->lastOperation] = 0;
                    }
                    $arrInf[$modelPedidoVendas->lastOperation]++;

                    $obQuery = new QueryManager();
                    $obQuery->commitTransaction(__METHOD__);

                }

            }

            $this->data = $this->paginations($arr_returns);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

    public function marketplaceNotification(Request $request, Response $response, $args)
    {
        try {
            $this->initApiValidations($request, $response);
            $this->authStore($this->getVal($args, 'lg'));

            $pedidoVendasVO = new PedidoVendasVO();
            $pedidoVendasVO->codloja = $this->getVal($args, 'codloja');
            $pedidoVendasVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            $data = json_decode(file_get_contents("php://input"));
            $pedidoVendasVO->referencia = substr($data->resource, 8);

            $pedidoVendas = new PedidoVendas();
            $pedidoVendas->newFromMaketPlace($pedidoVendasVO);

        } catch (SequenceException $e) {
            $data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withStatus(200);
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new PedidoVendas();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->createVO($request))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valorfinaltotal" => $totalData->valorfinaltotal,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {

        try {

            $vo = new PedidoVendasFilterVO();
            $vo->codpedidovenda = $this->getVal($args, 'id');
            $vo->codfornecedor = $request->getParam("codfornecedor");

            $model = new PedidoVendas();
            $model->listarDadosAMF($vo);

            if (getCounter($model->result) > 0) {

                $pedido = $model->result[0];

                // Arquivos
                $filesVO = new FilesVO();
                $filesVO->codpedidovenda = $vo->codpedidovenda;

                $files = new Files();
                $files->listToServices($filesVO);
                $pedido->files = $files->result;
                $pedido->countfiles = getCounter($files->result);

                return $response->withJson($pedido, 200);

            }

            throw new SequenceException("Registro não encontrado");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = $this->prepareVO($this->body, new PedidoVendasVO);

            $this->validator->addField($vo->codcliente, "Cliente")->required();
            //$this->validator->addField($vo->codendereco, "Endereço")->required();
            $this->validator->addField($vo->emissao, "Data Emissão")->required();
            $this->validator->addField($vo->horaemissao, "Hora Emissão")->required();
            $this->validator->addField($vo->codloja, "Loja")->required();
            $this->validator->validateAll();

            $this->validator->validateAllByConfig($vo, "pedidovendas", (empty($vo->codpedidovenda) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new PedidoVendas();
            $newModel = $model->insertNew($vo);

            $this->arrMsgSuccess["id"] = $newModel->codpedidovenda;

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);
        }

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

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new PedidoVendasVO();
                $vo->codpedidovenda = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new PedidoVendas();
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

                $vo = new PedidoVendasVO();
                $vo->codpedidovenda = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new PedidoVendas();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function downloadMultiFile(Request $request, Response $response, $args = null)
    {

        $arr_codes = explode(',', $request->getParam("codes"));

        $filesVO = new FilesVO();
        $filesVO->codpedidovenda = (int) $this->getVal($args, 'id');

        try {

            foreach ($arr_codes as $item) {

                $filesVO->codfile = (int) $item;

                $model = new Files();
                $model->listarDadosAMF($filesVO);

                $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $model->get('link');
                $arr_files[] = ['path' => $link, 'name' => $model->get('link')];
            }

            $stdFile = $this->compressFiles($arr_files);

            $mime_type = $this->filenameToType($stdFile->path);

            $response->write(file_get_contents($stdFile->path));
            return $response->withHeader('Content-Type', $mime_type)
                ->withHeader('Content-Length', filesize($stdFile->path))
                ->withHeader('Content-Description', 'File Transfer')
                ->withHeader('Content-Transfer-Encoding', 'binary')
                ->withHeader('Content-Disposition', 'attachment; filename="' . $stdFile->filename . '"')
                ->withHeader('Expires', '0')
                ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                ->withHeader('Pragma', 'public');

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    public function prepararProducao(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {

                $pedidoVendasVO = new PedidoVendasVO();
                $pedidoVendasVO->codpedidovenda = $item['id'];

                (new PedidoVendas())->insertANewProductionOrderBySalesOrder($pedidoVendasVO);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Ordens de produção geradas com sucesso."), 200);
    }

    public function createVO($request, $limit = null)
    {
        $vo = new PedidoVendasFilterVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "referencia", "cliente", "emissao", "loja", "etapa", "origem", "id"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("id", 'DESC');
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codpedidovenda = $request->getParam("id");
        }

        if (!is_null($request->getParam("tagspedidovendas"))) {
            $vo->tagspedidovendas = $request->getParam("tagspedidovendas");
        }

        if (!is_null($request->getParam("referencia"))) {
            $vo->referencia = $request->getParam("referencia");
        }

        if (!is_null($request->getParam("ordemcompra"))) {
            $vo->ordemcompra = $request->getParam("ordemcompra");
        }

        if (!is_null($request->getParam("observacoes"))) {
            $vo->observacoes = $request->getParam("observacoes");
        }

        if (!is_null($request->getParam("codloja"))) {
            $vo->codloja = $request->getParam("codloja");
        }

        if (!is_null($request->getParam("codetapapedido"))) {
            $vo->codetapapedido = $request->getParam("codetapapedido");
        }

        if (!is_null($request->getParam("codgatewaymarketplace"))) {
            $vo->codgatewaymarketplace = $request->getParam("codgatewaymarketplace");
        }

        if (!is_null($request->getParam("codcliente"))) {
            $vo->codcliente = $request->getParam("codcliente");
        }

        if (!is_null($request->getParam("codfornecedor"))) {
            $vo->codfornecedor = $request->getParam("codfornecedor");
        }

        if (!is_null($request->getParam("codorcamentovenda"))) {
            $vo->codorcamentovenda = $request->getParam("codorcamentovenda");
        }

        if (!is_null($request->getParam("cupom"))) {
            $vo->cupom = $request->getParam("cupom");
        }

        if (!is_null($request->getParam("seek"))) {
            $vo->seek = $request->getParam("seek");
        }

        if (!is_null($request->getParam("transactioncode"))) {
            $vo->transactioncode = $request->getParam("transactioncode");
        }

        if (!is_null($request->getParam("origem"))) {
            $vo->origem = $request->getParam("origem");
        }

        if (!is_null($request->getParam("emissaoInicial"))) {
            $vo->emissaoInicial = $request->getParam("emissaoInicial");
        }

        if (!is_null($request->getParam("emissaoFinal"))) {
            $vo->emissaoFinal = $request->getParam("emissaoFinal");
        }

        if (!is_null($request->getParam("dataPrevisaoEntregaInicial"))) {
            $vo->dataPrevisaoEntregaInicial = $request->getParam("dataPrevisaoEntregaInicial");
        }

        if (!is_null($request->getParam("dataPrevisaoEntregaFinal"))) {
            $vo->dataPrevisaoEntregaFinal = $request->getParam("dataPrevisaoEntregaFinal");
        }

        if (!is_null($request->getParam("dataEtapaInicial"))) {
            $vo->dataEtapaInicial = $request->getParam("dataEtapaInicial");
        }

        if (!is_null($request->getParam("dataEtapaFinal"))) {
            $vo->dataEtapaFinal = $request->getParam("dataEtapaFinal");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        if (!is_null($request->getParam("tipopedido"))) {
            $vo->tipopedido = $request->getParam("tipopedido");
        }

        return $vo;
    }

    public function deleteMultiFile(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new FilesVO();
                $vo->codfile = $this->getVal($item, 'codfile');
                $vo->codpedidovenda = $this->getVal($args, 'id');

                $model = new Files();
                $model->deletarDadosAMF($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    private function removeItem($id)
    {
        $vo = new PedidoVendasVO();
        $vo->codpedidovenda = $id;

        $model = new PedidoVendas();
        $model->excluir($vo);
    }

    // Itens
    public function getListItens(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosPedidoVendasVO();
        $vo->codpedidovenda = $this->getVal($args, 'codpedidovenda');

        $model = new ProdutosPedidoVendas();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneItens(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosPedidoVendasVO();
        $vo->codpedidovenda = $this->getVal($args, 'codpedidovenda');
        $vo->codprodutopedidovenda = $this->getVal($args, 'codprodutopedidovenda');

        $model = new ProdutosPedidoVendas();
        $model->listarDadosAMF($vo);

        $especVO = new EspecProdPedidoVendasVO();
        $especVO->codprodutopedidovenda = $this->getVal($args, 'codprodutopedidovenda');
        $espec = new EspecProdPedidoVendas();
        $espec->listarDados($especVO);

        $model->result[0]->filtrosespecificacoes = $this->getFiltrosGruposEspecificacoes($espec->result);
        $model->result[0]->especificacoes = $espec->result;

        // Arquivos
        $filesVO = new FilesVO();
        $filesVO->codprodutopedidovenda = $vo->codprodutopedidovenda;
        $filesVO->addOrder('codfile', 'DESC');

        $files = new Files();
        $files->listToServices($filesVO);

        $model->result[0]->files = $files->result;
        $model->result[0]->countfiles = $files->getCount();

        return $response->withJson($model->result[0], 200);
    }

    public function saveItens(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ProdutosPedidoVendas();
            $vo = $this->prepareVO($body, new ProdutosPedidoVendasVO);
            $vo = $model->insertNew($vo);

            $this->calculaTotaisItem($vo->codpedidovenda);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $vo->codprodutopedidovenda);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeItens(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ProdutosPedidoVendasVO();
            $vo->codprodutopedidovenda = $this->getVal($args, 'codprodutopedidovenda');

            $model = new ProdutosPedidoVendas();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiItens(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosPedidoVendasVO();
                $vo->codprodutopedidovenda = $this->getVal($item, 'codprodutopedidovenda');

                $model = new ProdutosPedidoVendas();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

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
                $filesVO->codprodutopedidovenda = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $filesVO->codprodutopedidovenda, DIRFILES, ConexaoPadrao::getSchema());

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

    private function calculaTotaisItem($codpedidovenda)
    {

        $vo = new ProdutosPedidoVendasVO();
        $vo->codpedidovenda = $codpedidovenda;

        $model = new ProdutosPedidoVendas();
        $model->listarDadosAMF($vo);

        $pedidoVO = new PedidoVendasFilterVO();
        $pedidoVO->codpedidovenda = $codpedidovenda;

        $pedidoModel = new PedidoVendas();
        $pedidoModel->listarDadosAMF($pedidoVO);
        $pedidoVO->codloja = $pedidoModel->get("codloja");

        $pedidoVO->valortotal = 0;
        $pedidoVO->valorseguro = 0;
        $pedidoVO->valorfrete = 0;
        $pedidoVO->valordespesa = 0;
        $pedidoVO->valordesconto = 0;
        $pedidoVO->valorfinal = 0;

        foreach ($model->result as $item) {
            $pedidoVO->valortotal += $item->valortotal;
            $pedidoVO->valorseguro += $item->valorseguro;
            $pedidoVO->valorfrete += $item->valorfrete;
            $pedidoVO->valordespesa += $item->valordespesa;
            $pedidoVO->valordesconto += $item->valordesconto;
            //$pedidoVO->valorfinal += $item->valortotalcomdesconto;
        }

        $pedidoVO->valorfinal = ($pedidoVO->valortotal + $pedidoVO->valorfrete + $pedidoVO->valordespesa) - $pedidoVO->valordesconto;

        $pedidoModel = new PedidoVendas();
        $pedidoModel->forceFieldsEmpty();
        $pedidoModel->insertNewBlock($pedidoVO);

    }

    // Etapas
    public function getListEtapas(Request $request, Response $response, $args = null)
    {
        $vo = new RelacaoEtapasPedidosVO();
        $vo->codpedidovenda = $this->getVal($args, 'codpedidovenda');

        $model = new RelacaoEtapasPedidos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneEtapas(Request $request, Response $response, $args = null)
    {
        $vo = new RelacaoEtapasPedidosVO();
        $vo->codpedidovenda = $this->getVal($args, 'codpedidovenda');
        $vo->codrelacaoetapapedido = $this->getVal($args, 'codrelacaoetapapedido');

        $model = new RelacaoEtapasPedidos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveEtapas(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new RelacaoEtapasPedidos();
            $id = $model->insertNew($this->prepareVO($body, new RelacaoEtapasPedidosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeEtapas(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new RelacaoEtapasPedidosVO();
            $vo->codrelacaoetapapedido = $this->getVal($args, 'codrelacaoetapapedido');

            $model = new RelacaoEtapasPedidos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiEtapas(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new RelacaoEtapasPedidosVO();
                $vo->codrelacaoetapapedido = $this->getVal($item, 'codrelacaoetapapedido');

                $model = new RelacaoEtapasPedidos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Parcelas
    public function getListParcelas(Request $request, Response $response, $args = null)
    {
        $vo = new ParcelasOrcamentoVO();
        $vo->codpedidovenda = $this->getVal($args, 'codpedidovenda');

        $model = new ParcelasOrcamento();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneParcelas(Request $request, Response $response, $args = null)
    {
        $vo = new ParcelasOrcamentoVO();
        $vo->codpedidovenda = $this->getVal($args, 'codpedidovenda');
        $vo->codparcelaorcamento = $this->getVal($args, 'codparcelaorcamento');

        $model = new ParcelasOrcamento();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveParcelas(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ParcelasOrcamento();
            $id = $model->insertNew($this->prepareVO($body, new ParcelasOrcamentoVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeParcelas(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ParcelasOrcamentoVO();
            $vo->codparcelaorcamento = $this->getVal($args, 'codparcelaorcamento');

            $model = new ParcelasOrcamento();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiParcelas(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ParcelasOrcamentoVO();
                $vo->codparcelaorcamento = $this->getVal($item, 'codparcelaorcamento');

                $model = new ParcelasOrcamento();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Cheques
    public function getListCheques(Request $request, Response $response, $args = null)
    {
        $vo = new ChequesParcelasOrcamentosVO();
        $vo->codparcelaorcamento = $this->getVal($args, 'codparcelaorcamento');

        $model = new ChequesParcelasOrcamentos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneCheques(Request $request, Response $response, $args = null)
    {
        $vo = new ChequesParcelasOrcamentosVO();
        $vo->codparcelaorcamento = $this->getVal($args, 'codparcelaorcamento');
        $vo->codchequeparcelaorcamento = $this->getVal($args, 'codchequeparcelaorcamento');

        $model = new ChequesParcelasOrcamentos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveCheques(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ChequesParcelasOrcamentos();
            $id = $model->insertNew($this->prepareVO($body, new ChequesParcelasOrcamentosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeCheques(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ChequesParcelasOrcamentosVO();
            $vo->codchequeparcelaorcamento = $this->getVal($args, 'codchequeparcelaorcamento');

            $model = new ChequesParcelasOrcamentos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiCheques(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ChequesParcelasOrcamentosVO();
                $vo->codchequeparcelaorcamento = $this->getVal($item, 'codchequeparcelaorcamento');

                $model = new ChequesParcelasOrcamentos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function addMultiEtapas(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            foreach ($this->body as $item) {

                $relacaoEtapasPedidosVendaVO = new RelacaoEtapasPedidosVO();
                $relacaoEtapasPedidosVendaVO->codpedidovenda = $item['codpedidovenda'];
                $relacaoEtapasPedidosVendaVO->codetapapedido = $this->getVal($args, 'codetapapedido');

                if (empty($relacaoEtapasPedidosVendaVO->codetapapedido)) {
                    throw new SequenceException("Informe o código da etapa.");
                }

                (new RelacaoEtapasPedidos())->insertNewBlock($relacaoEtapasPedidosVendaVO);

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

        return $response->withJson(array('msg' => "Etapas incluídas com sucesso."), 200);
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
                $vo->codpedidovenda = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codpedidovenda, DIRFILES, ConexaoPadrao::getSchema());

                $vo->link = $obImag->getNovoNome();
                $vo->nome = $obImag->getName();
                $vo->tamanho = $obImag->getTamanho();
                $vo->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($vo);
            }

            return $response->withJson(array('success' => true, 'msg' => "Comprovante anexado com sucesso"), 200);

        } catch (Exception $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function deleteFile(Request $request, Response $response, $args = null)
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

    public function print(Request $request, Response $response, $args = null)
    {
        $vo = new PedidoVendasFilterVO();
        $vo->codpedidovenda = $this->getVal($args, 'id');

        $model = new PedidoVendas();
        $model->listarDadosAMF($vo);

        $vo->codloja = $model->result[0]->codloja;

        return $this->printReport($response, (new PedidoVendas())->printSalesOrder($vo)->renderizar());
    }

    public function printProductsImg(Request $request, Response $response, $args = null)
    {
        $vo = new PedidoVendasFilterVO();
        $vo->codpedidovenda = $this->getVal($args, 'id');

        $model = new PedidoVendas();
        $model->listarDadosAMF($vo);

        $vo->codloja = $model->result[0]->codloja;

        return $this->printReport($response, (new PedidoVendas())->printSalesOrderWithProducts($vo)->renderizar());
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

    public function desmembrarPedidoVendaParaPedidoCompra(Request $request, Response $response, $args = null)
    {

        try {

            // Obtém as informações do Pedido
            $pedidoVendasVO = new PedidoVendasVO();
            $pedidoVendasVO->codpedidovenda = $this->getVal($args, 'id');

            (new PedidoVendas())->desmembrarParaPedidoCompra($pedidoVendasVO);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }

        return $response->withJson(['success' => true, 'msg' => "Pedido desmembrado com sucesso"], 200);
    }

    public function importSalesOrderFromMarketplace(Request $request, Response $response, $args = null)
    {

        try {
            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            (new GatewayMarketplace())->importFromMarketplace($gatewayMarketplaceVO);

            return $response->withJson(['success' => true, 'msg' => "Importação realizada com sucesso"], 200);

        } catch (SequenceException $e) {

            return $response->withJson(['success' => false, 'msg' => "Não foi possível executar a ação. " . $e->getMessage()], 400);

        }
    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        try {

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $vo = $this->setVOForCountToApi($request, new PedidoVendasFilterVO);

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
                    throw new SequenceException("Fornecedor / Representante não encontrado. Verifique o identificador com o administrador do sistema.");
                }

                $fornecedoresVO->codfornecedor = $fornecedores->get("codfornecedor");
            }

            $vo->codfornecedor = $fornecedoresVO->codfornecedor;

            $model = new PedidoVendas();
            $total = $model->countDataToApi($vo)[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new PedidoVendasFilterVO, $currentPage);
            $vo->codfornecedor = $fornecedoresVO->codfornecedor;

            $model->listarDadosToApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new PedidoVendasFilterVO();
            $vo->codpedidovenda = (int) $this->getVal($args, 'id');

            $model = new PedidoVendas();
            $model->listarDadosToApi($vo);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            // Itens
            $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
            $produtosPedidoVendasVO->codpedidovenda = $this->getVal($args, 'id');

            $produtosPedidoVendasModel = new ProdutosPedidoVendas();
            $produtosPedidoVendasModel->listarDadosAMF($produtosPedidoVendasVO);
            $model->set('itens', $produtosPedidoVendasModel->result);

            // Etapas
            $relacaoEtapasPedidosVendaVO = new RelacaoEtapasPedidosVO();
            $relacaoEtapasPedidosVendaVO->codpedidovenda = $this->getVal($args, 'id');

            $relacaoEtapasPedidosVendaModel = new RelacaoEtapasPedidos();
            $relacaoEtapasPedidosVendaModel->listarDadosApi($relacaoEtapasPedidosVendaVO);
            $model->set('etapas', $relacaoEtapasPedidosVendaModel->result);

            // Anexos
            $filesVO = new FilesVO();
            $filesVO->codpedidovenda = $model->get("id");

            $files = new Files();
            $files->listToApi($filesVO);
            $model->set("files", $files->result);

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }

    }

    public function saveToApi(Request $request, Response $response, $args = null)
    {

        try {

            $this->initControllers($request, $response);

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = $this->prepareVO($this->body, new PedidoVendasApiVO);

            if (empty($vo->emissao)) {
                $vo->emissao = $this->getCurrentDate();
            }

            if (empty($vo->horaemissao)) {
                $vo->horaemissao = $this->getCurrentTime();
            }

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
                    throw new SequenceException("Fornecedor / Representante não encontrado. Verifique o identificador com o administrador do sistema.");
                }

                $fornecedoresVO->codfornecedor = $fornecedores->get("codfornecedor");
            }

            $vo->codfornecedor = $fornecedoresVO->codfornecedor;

            // Verifica se existe o atributo cadastro na request, para inserir o cliente na base de dados
            if (!empty($vo->cadastro)) {

                $cadastrosVO = new CadastrosFilterVO();
                $cadastrosVO->cpfcnpj = $this->getVal($vo->cadastro, "cpfcnpj");
                $cadastrosModel = new Cadastros();
                $cadastrosModel->getAll($cadastrosVO);

                $cadastrosVO = $this->prepareVO($vo->cadastro, new CadastrosFilterVO);

                if (empty($cadastrosModel->result)) {

                    $cadastrosVO->tipocadastro = Cadastros::TIPO_CADASTRO_CLIENTE;
                    $cadastrosVO->origem = Cadastros::ORIGEM_SEQUENCE;
                    $cadastrosVO->enderecos = [];

                    // CPF/CNPJ
                    $documentosVO = new DocumentosVO();

                    if ($cadastrosVO->tipopessoa == Cadastros::TIPO_PESSOA_FISICA) {
                        $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CPF;
                    }

                    if ($cadastrosVO->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA) {
                        $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CNPJ;
                    }

                    $documentosVO->numerodocumento = $this->getVal($vo->cadastro, 'cpfcnpj');

                    $cadastrosVO->documentos[] = $documentosVO;

                    // RG/IE
                    if (strlen($this->getVal($vo->cadastro, 'rgie')) > 0) {

                        $documentosVO = new DocumentosVO();

                        if ($cadastrosVO->tipopessoa == Cadastros::TIPO_PESSOA_FISICA) {
                            $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_RG;
                        }

                        if ($cadastrosVO->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA) {
                            $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_IE;
                        }

                        $documentosVO->numerodocumento = $this->getVal($vo->cadastro, 'rgie');

                        $cadastrosVO->documentos[] = $documentosVO;
                    }

                    // Forma contato
                    $formaContatoVO = new FormasContatosVO();
                    $formaContatoVO->nome = $this->getVal($vo->cadastro, 'nome');
                    $formaContatoVO->email = $this->getVal($vo->cadastro, 'email');
                    $formaContatoVO->telefone = $this->getVal($vo->cadastro, 'telefone');
                    $formaContatoVO->celular = $this->getVal($vo->cadastro, 'celular');
                    $formaContatoVO->tipocontato = FormasContatos::TIPO_CONTATO_PARTICULAR;

                    $cadastrosVO->formacontato = $formaContatoVO;

                } else {

                    $cadastrosVO->codcadastro = $cadastrosModel->get("codcadastro");

                }

                $cadastrosModel = new Cadastros();
                $cadastrosVO = $cadastrosModel->insertNewBlock($cadastrosVO);

                // Endereço
                $endereco = (object) $this->getVal($vo->cadastro, 'endereco');

                $enderecosVO = new EnderecosVO();
                $enderecosVO->codcadastro = $cadastrosVO->codcadastro;
                $enderecosVO->tipoimovel = 1;
                //$enderecosVO->principal = true;

                if (!empty($endereco->cidade) && !empty($endereco->uf)) {

                    $cidadesVO = new CidadesVO();
                    $cidadesVO->descricao = TrataCaracteres::scapes($endereco->cidade);
                    $cidadesVO->siglaestado = $endereco->uf;

                    $cidadesModel = new Cidades();
                    $cidadesModel->consultaPorNome($cidadesVO);

                    if (empty($cidadesModel->result)) {

                        //$cidadesVO = new CidadesVO();
                        $cidadesVO->descricao = $endereco->cidade;
                        $cidadesVO->siglaestado = $endereco->uf;

                        $cidadesModel = new Cidades();
                        $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

                    } else {
                        $cidadesVO->codcidade = $cidadesModel->get("codcidade");
                    }

                    $enderecosVO->codcidade = $cidadesVO->codcidade;
                    $enderecosVO->adicional1 = $cidadesVO->descricao;

                }

                if (!empty($endereco->bairro)) {

                    $bairrosVO = new BairrosVO();
                    $bairrosVO->descricao = $endereco->bairro;

                    $bairros = new Bairros();
                    $bairros->getAll($bairrosVO);

                    if (empty($bairros->result)) {
                        //$bairrosVO = new BairrosVO();
                        $bairrosVO->descricao = $endereco->bairro;
                        $bairrosModel = new Bairros();
                        $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);
                    } else {
                        $bairrosVO->codbairro = $bairros->get("codbairro");
                    }

                    $enderecosVO->codbairro = $bairrosVO->codbairro;
                    $enderecosVO->adicional2 = $bairrosVO->descricao;
                }

                $enderecosVO->endereco = $endereco->endereco;
                $enderecosVO->numero = $endereco->numero;
                @$enderecosVO->complemento = $endereco->complemento;
                $enderecosVO->cep = $endereco->cep;

                $enderecosVO->codestado = (new Enderecos())->row("estados", "sigla", $endereco->uf)->get("codestado");

                if (isset($endereco->pais) && empty($endereco->pais)) {
                    throw new SequenceException("Informe o pais.");
                }

                $enderecosVO->codpais = (new Enderecos())->row("paises", "descricao", $endereco->pais)->get("codpais");

                $modelEnderecos = new Enderecos();
                $modelEnderecos->checkEnderecoPorConjuntoDados($enderecosVO);

                if (getCounter($modelEnderecos->result) == 0) {
                    $enderecosVO = $modelEnderecos->insertNewEndereco($enderecosVO);
                } else {
                    $enderecosVO->codendereco = $modelEnderecos->get("codendereco");
                }

                $vo->codcliente = $cadastrosVO->codcadastro;
                $vo->codendereco = $enderecosVO->codendereco;

            }

            if (empty($vo->codpedidovenda) && empty($vo->codcliente)) {
                throw new SequenceException("Necessário informar o cadastro para introdução de novos pedidos.");
            }

            $vo->codpedidovenda = (int) $this->getVal($args, 'id');
            $vo->origem = PedidoVendas::ORIGEM_API_SEQUENCE;

            $isInsert = empty($vo->codpedidovenda);

            $model = new PedidoVendas();
            $dados = $model->insertNewApi($vo);

            /**
             * Padrões para campos de valores
             */
            $this->validateNumberException($vo, 'valorfinal');
            $this->validateNumberException($vo, 'valorfrete');
            $this->validateNumberException($vo, 'valordesconto');

            $vo->itens = $this->getVal($this->body, 'itens');

            $perc_frete = 0;
            $perc_desconto = 0;

            // Adicionado para tratar pedidos cujo a soma dos valores dos itens seja zero
            $pedidoZerado = false;

            // Tratamento caso existência de valor de frete no pedido
            //if ((float) $vo->valorfrete > 0) {

            $sum_valor_total = 0;
            $sum_qtd_total_itens = 0;

            foreach ($vo->itens as $key => $item) {
                $item = (object) $item;
                $sum_qtd_total_itens += $item->quantidade;
                $item->valortotal = ($item->valorunitario * $item->quantidade);
                $sum_valor_total += $item->valortotal;

            }

            //if ((float) $vo->valorfrete > 0) {
            // Alcança o % de frete, somente se enviado o frete
            if (((float) $vo->valorfrete > 0) && ($sum_valor_total > 0)) {
                $perc_frete = ($vo->valorfrete / $sum_valor_total) * 100;
            }

            // Adicionado para tratar pedidos cujo a soma dos valores dos itens seja zero
            if ($sum_valor_total == 0) {
                $pedidoZerado = true;
                $valorFretePedidoZerado = $vo->valorfrete;
            }

            //}

            // tratamento para existencia de valor de desconto
            if ((float) $vo->valordesconto > 0) {
                $perc_desconto = ($vo->valordesconto / $sum_valor_total) * 100;
            }

            //dd($perc_desconto, $sum_valor_total);

            // zerando valor do frete para não duplicar;
            $vo->valorfrete = 0;
            $vo->valordesconto = 0;
            $vo->valortotal = 0;
            $vo->valordespesa = 0;
            $vo->valorseguro = 0;

            foreach ($vo->itens as $item) {

                $itemVO = $this->prepareVO($item, new ProdutosPedidoVendasVO);
                $itemVO->codpedidovenda = $vo->codpedidovenda;

                if (empty($itemVO->codproduto)) {

                    // Busca pelo sku caso o codproduto não seja passado
                    if ($itemVO->sku) {

                        $produtosVO = new ProdutosVO();
                        $produtosVO->sku = $itemVO->sku;

                        $produtosModel = new Produtos();
                        $produtosModel->getAll($produtosVO);

                        if (empty($produtosModel->result)) {
                            throw new SequenceException("O SKU " . $itemVO->sku . " não existe na base de produtos");
                        }

                        $itemVO->codproduto = $produtosModel->get("codproduto");
                        $itemVO->referencia = $produtosModel->get("referencia");

                    } else {
                        throw new SequenceException("Você precisa informar o SKU ou o código do produto dos itens deste pedido");
                    }

                }

                // Adicionado para tratar pedidos cujo a soma dos valores dos itens seja zero
                if ($pedidoZerado) {
                    $itemVO->valorfrete = ($valorFretePedidoZerado / $sum_qtd_total_itens) * $itemVO->quantidade;
                } else {
                    $itemVO->valorfrete = ($itemVO->valortotal * $perc_frete) / 100;
                }

                $itemVO->percdesconto = $perc_desconto;
                $itemVO->valordesconto = ($itemVO->valortotal * $perc_desconto) / 100;
                $itemVO->valortotalcomdesconto = ($itemVO->valortotal - $itemVO->valordesconto);
                $itemVO->valortotalfinal = ($itemVO->valortotal - $itemVO->valordesconto) + $itemVO->valorfrete;

                $itemModel = new ProdutosPedidoVendas();
                $itemModel->insertNew($itemVO);

                $vo->valortotal += (float) $itemVO->valortotal;
                $vo->valorfrete += (float) $itemVO->valorfrete;
                $vo->valordesconto += (float) $itemVO->valordesconto;
                $vo->valordespesa += (float) $itemVO->valordespesa;
                $vo->valorseguro += (float) 0;

            }

            $vo->valorfinal = ($vo->valortotal + $vo->valorfrete + $vo->valordespesa) - $vo->valordesconto;

            $model = new PedidoVendas();
            $model->insertNewBlock($vo);

            $file_size = '5M';

            //Recupera, anexos do pedidos em BASE64
            if (isset($vo->filesBase64)) {

                foreach ($vo->filesBase64 as $key => $item) {

                    if (isset($item['base64'])) {

                        $imageInfo = explode(";base64,", $item['base64']);
                        $data_base = explode("/", $imageInfo[0]);
                        $imgExt = str_replace($data_base[0] . '/', '', $imageInfo[0]);
                        $image = str_replace(' ', '+', $imageInfo[1]);

                        $file = $this->saveBase64AsFile($image);
                        $file->setExtension($imgExt);

                        copy($file->getPath(), $file->getPath() . "." . $file->getExtension());

                        $obImag = new Imagens("", $file->getPath() . "." . $file->getExtension());
                        $obImag->justCopyFiles('_fl_' . $vo->codpedidovenda, DIRFILES, ConexaoPadrao::getSchema());

                        $filesVO = new FilesVO();

                        // verifica tamanho do arquivo
                        if ($this->checkFileSize($file->getSize(), $file_size) == false) {
                            throw new SequenceException("O arquivo enviado deve ser menor que {$file_size} para o campo: " . $key);
                        }

                        $filesVO->codpedidovenda = $vo->codpedidovenda;
                        $filesVO->nome = $item['name'];
                        $filesVO->link = $obImag->getNovoNome();
                        $filesVO->tamanho = $obImag->getTamanho();
                        $filesVO->tipo = $obImag->getMime();

                        $model = new Files();
                        $model->inserirDadosAMF($filesVO);

                    }

                }
            }

            if ($isInsert) {
                $relacaoEtapasPedidos = new RelacaoEtapasPedidos();
                $relacaoEtapasPedidos->insertNewStageDefault($vo->codpedidovenda);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $vo->codpedidovenda), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function atualizaEtapaPedidoVenda(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new PedidoVendasFilterVO();
            $vo->codpedidovenda = $request->getParam("codpedidovenda");

            if (empty($vo->codpedidovenda)) {
                throw new SequenceException("Informe o códido do pedido de vendas.");
            }

            $model = new PedidoVendas();
            $model->listarDadosAMF($vo);

            if (getCounter($model->result) == 0) {
                throw new SequenceException("Pedido de Vendas {$vo->codpedidovenda} não localizado.");
            }

            $relacaoEtapasPedidosVendaVO = new RelacaoEtapasPedidosVO();
            $relacaoEtapasPedidosVendaVO->codpedidovenda = $vo->codpedidovenda;
            $relacaoEtapasPedidosVendaVO->codetapapedido = $request->getParam("codetapapedido");
            $relacaoEtapasPedidosVendaVO->mensagemcomprador = $request->getParam("mensagemcomprador");

            if (empty($relacaoEtapasPedidosVendaVO->codetapapedido)) {
                throw new SequenceException("Informe o código da etapa.");
            }

            if ($model->get("codetapapedido") != $relacaoEtapasPedidosVendaVO->codetapapedido) {
                (new RelacaoEtapasPedidos())->insertNewBlock($relacaoEtapasPedidosVendaVO);
            }

            return $response->withJson(["success" => true, "msg" => "Etapa alterada com sucesso."]);

        } catch (SequenceException $e) {
            return $response->withJson(["success" => false, "msg" => $e->getMessage()], 404);
        }

    }

    public function getListItensMultiplosPedidos(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosPedidoVendasVO();
        $vo->idspedidovenda = $request->getParam("idspedidovenda");

        $model = new ProdutosPedidoVendas();
        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result], 200);
    }

    public function saveFaturamentosPedidosItens(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new PreparaNotasVO);

            $this->validator->addField($vo->codcliente, "Cliente")->required();
            $this->validator->addField($vo->codserienota, "Série")->required();
            $this->validator->addField($vo->dataemissao, "Data Emissão")->required();
            $this->validator->addField($vo->proximanota, "Número Próxima Nota")->required();
            $this->validator->addField($vo->ambiente, "Ambiente")->required();
            $this->validator->validateAll();

            $model = new PreparaNotas();
            $msg = $model->inserirDadosAMF($vo);

            $data = array('success' => true, 'msg' => $msg);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function getPreview(Request $request, Response $response, $args = null)
    {

        try {

            $vo = new PedidoVendasFilterVO();
            $vo->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');
            $vo->referencia = $request->getParam("referencia");
            $vo->emissaoInicial = $request->getParam("emissaoInicial");
            $vo->emissaoFinal = $request->getParam("emissaoFinal");
            $vo->seek = $request->getParam("seek");
            $vo->situacao = $request->getParam("situacao");
            $vo->offset = $request->getParam("offset");
            $vo->dispensarpedidosimportados = $request->getParam("dispensarpedidosimportados");

            $model = new PedidoVendas();
            $data = $model->getPreview($vo);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function saveFromPreview(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {

            foreach ($this->body as $item) {
                $gatewayVO = new GatewayMarketplaceVO();
                $gatewayVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

                $vo = new PedidoVendasVO();
                $vo->idexterno = $item;

                $model = new PedidoVendas();
                $model->downloadFromPreview($vo, $gatewayVO);

                $data = array('success' => true, 'msg' => "Importado com sucesso");
            }

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function exportSelectedToMarketplace(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            foreach ($this->body["items"] as $item) {

                $pedidoVendaVO = new PedidoVendasVO();
                $pedidoVendaVO->codpedidovenda = $this->getVal($item, 'codpedidovenda');

                (new GatewayMarketplace())->exportSaleOrderToMarketplace($gatewayMarketplaceVO, $pedidoVendaVO);
            }

            return $response->withJson(['success' => true, 'msg' => "Pedido transmitido com sucesso!"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }
    //
    // Export to MarketPlace
    //
    public function exportToMarketplace(Request $request, Response $response, $args)
    {

        try {

            $pedidoVendaVO = new PedidoVendasVO();
            $pedidoVendaVO->codpedidovenda = $this->getVal($args, 'codpedidovenda');
            $pedidoVendaVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            (new PedidoVendas())->exportSaleOrder($pedidoVendaVO);

            return $response->withJson(['success' => true, 'msg' => "O pedido {$pedidoVendaVO->codpedidovenda} transmitido."], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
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
        $concessoesVO->codpermissaoapi = 4; // Permissão para exigir codfornecedor no pedido de vendas
        $concessoesVO->codapiclient = $clientModel->get("codapiclient");

        $concessoesModel = new ConcessoesPermissoesApi();
        $concessoesModel->listarDadosAMF($concessoesVO);

        return getCounter($concessoesModel->result) > 0;

    }

    public function signDocument(Request $request, Response $response, $args = null)
    {
        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $this->throwLine($this->getVal($args, "codfile"), ADAO::MODULO_PEDIDO_VENDAS, $this->getVal($args, "id"), "codpedidovenda");

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('success' => true, 'msg' => "Documento elegido para processo de assinatura."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

}

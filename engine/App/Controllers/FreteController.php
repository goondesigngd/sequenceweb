<?php

use EscapeWork\Frete\Correios\ConsultaCEP;
use EscapeWork\Frete\Correios\Data;
use EscapeWork\Frete\Correios\PrecoPrazo;
use EscapeWork\Frete\FreteException;
use Slim\Http\Request;
use Slim\Http\Response;

class FreteController extends Controller
{

    /**
     * Lista de produtos para API
     */
    public function calcular(Request $request, Response $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao aobjeto VO
             */
            $produtosVO = new ProdutosFretesVO();

            $produtosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja", true);
            $produtosVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
            $produtosVO->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
            $produtosVO->codgrupo1 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo1");
            $produtosVO->codgrupo2 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo2");
            $produtosVO->codgrupo3 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo3");
            $produtosVO->codgrupo4 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo4");
            $produtosVO->quantidade = $this->getObjectElementByProperty($this->json_parsed->filter_params, "quantidade");

            $produtosVO->tipofrete = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipofrete");

            // consulta o frete de todos os itens do carrinho se informado
            $produtosVO->opencartnumber = $this->getObjectElementByProperty($this->json_parsed->filter_params, "opencartnumber");

            // Obrigatório CEP origem
            $produtosVO->zipcodefrom = $this->getObjectElementByProperty($this->json_parsed->filter_params, "zipcodefrom");

            // Obrigatório CEP destino
            $produtosVO->zipcodeto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "zipcodeto", true);

            // if (empty($produtosVO->codloja)) {
            //     throw new SequenceException("É necessário informar o código da loja, quando não foi passado o CEP de origem.");
            // }

            $lojas = $this->row("lojas", "codloja", (int) $produtosVO->codloja);

            /**
             * Lista Cadastros de Transportadoras integradas
             */
            $transportadorasLojasVO = new TransportadorasLojasVO();
            $transportadorasLojasVO->codloja = $produtosVO->codloja;

            $modelTransportadorasLojas = new TransportadorasLojas();
            $modelTransportadorasLojas->listToServices($transportadorasLojasVO);

            // Definição do frete de origem
            if (is_null($produtosVO->zipcodefrom)) {

                $produtosVO->zipcodefrom = $this->cleanTexts($lojas->get('cep'));

                if (empty($produtosVO->zipcodefrom)) {
                    throw new SequenceException("CEP origem não informado para loja: " . $lojasVO->codloja);
                }

            }

            $produtosVO->prazoadicional = (int) $lojas->get('prazoentrega');

            /*******************************************
             *
             * ANALIZER
             *
             * ****************************************/
            $this->defaultAnalizer($this->json_parsed);

            if (is_null($produtosVO->zipcodeto)) {
                throw new SequenceException("Não foi informado o CEP de destino.");
            }

            if (is_null($produtosVO->tipofrete)) {
                $produtosVO->tipofrete = $this->getValParameter("tipofrete");
            }

            /**
             * Atribuir o CEP a todos os itens do CARRINHO
             */

            $produtosVO->tipofrete = $this->explodeNoEmptyValue($produtosVO->tipofrete);

            if (!empty($produtosVO->opencartnumber)) {

                $itensOpenCartVO = new ItensOpenCartVO();
                $itensOpenCartVO->opencartnumber = $produtosVO->opencartnumber;
                $itensOpenCartVO->cep = $produtosVO->zipcodeto;

                $itensOpenCart = new ItensOpenCart();
                $itensOpenCart->setCepItensOpenCart($itensOpenCartVO);

                $produtosVO = $this->getProdutoFromOpencart($produtosVO);

            } else {

                $produtosVO = $this->getProduto($produtosVO);

                if ($produtosVO->peso <= 0) {
                    throw new SequenceException("Não existe peso para calcular o frete no produto: " . $produtosVO->descricao);
                }
            }

            $this->data = $this->getFrete($produtosVO, $modelTransportadorasLojas);

            $this->data = $this->paginations($this->data);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    private function getProdutoFromOpencart($produtosVO)
    {

        /**
         * Pode se definir um peso padrão para todos os produtos
         */

        $pesopadraoproduto = $this->getValParameter("pesopadraoproduto");

        /**
         * Pode se definir uma altura padrão para todos os produtos
         */
        $alturapadraoproduto = $this->getValParameter("alturapadraoproduto");

        /**
         * Pode se definir uma largura padrão para todos os produtos
         */
        $largurapadraoproduto = $this->getValParameter("largurapadraoproduto");

        /**
         * Pode se definir um comprimento padrão para todos os produtos
         */
        $comprimentopadraoproduto = $this->getValParameter("comprimentopadraoproduto");

        /**
         * Não havendo número de opencart, fará o uso dos itens do carrinho para somar os pesos
         */

        $produtosVO->quantidade = 0;
        /**
         * Resgata o valor de frete de todos os itens do carrinho para apresentar
         * na tela de confirmação do pedido.
         */

        $itensOpenCartVO = new ItensOpenCartVO();
        $itensOpenCartVO->opencartnumber = $produtosVO->opencartnumber;

        $itensOpenCart = new ItensOpenCart();
        $itensOpenCart->listToCalcFrete($itensOpenCartVO);

        for ($i = 0; $i < getCounter($itensOpenCart->result); $i++) {

            // Busca produto no banco
            $produtos = $this->row("produtos", "codproduto", (int) $itensOpenCart->getItemNew('codproduto', $i));

            // if ($this->getBoolean($produtos->get('fretegratis'))) {
            //     continue;
            // }

            $produtosVO->descricao = $produtos->get('descricao');
            $produtosVO->altura = $produtos->get('altura');
            $produtosVO->largura = $produtos->get('largura');
            $produtosVO->comprimento = $produtos->get('comprimento');
            $produtosVO->diametro = $produtos->get('diametro');
            $produtosVO->tipo = $produtos->get('tipo');
            $produtosVO->fretegratis = $produtos->get('fretegratis');
            $produtosVO->formatoencomenda = $produtos->get('formatoencomenda');

            if (empty($produtosVO->altura)) {
                $produtosVO->altura = (float) $alturapadraoproduto;
            }

            if (empty($produtosVO->largura)) {
                $produtosVO->largura = (float) $largurapadraoproduto;
            }

            if (empty($produtosVO->comprimento)) {
                $produtosVO->comprimento = (float) $comprimentopadraoproduto;
            }

            $produtosVO->valordeclarado += (float) $produtos->get('valordeclarado');

            $produtosVO->quantidade += (int) $itensOpenCart->getItemNew('quantidade', $i);

            // soma o peso somente dos produto não marcados como frete grátis.
            if (!$this->getBoolean($produtos->get('fretegratis'))) {

                //$produtosVO->quantidade += (int) $itensOpenCart->getItemNew('quantidade', $i);
                $produtosVO->peso += ($produtos->get('peso') * (int) $itensOpenCart->getItemNew('quantidade', $i));
                $produtosVO->venda += ($produtos->get('venda') * (int) $itensOpenCart->getItemNew('quantidade', $i));

                if (empty($produtos->get('peso'))) {
                    // Usa peso padrão do produto
                    $produtosVO->peso += (float) ($pesopadraoproduto * (int) $itensOpenCart->getItemNew('quantidade', $i));
                }

                if ($produtosVO->peso <= 0) {
                    throw new SequenceException("Não existe peso para calcular o frete no produto: " . $produtosVO->descricao);
                }

            }

        }

        // if ($this->getBoolean($produtos->get('fretegratis')) && empty($produtosVO->peso)) {
        //     // numero hipotético apenas para buscar o prazo de entrega no site dos correios
        //     $produtosVO->peso = $pesopadraoproduto;
        //     //$produtosVO->venda = 2;
        // }

        $produtosVO->peso = $this->decimalController((float) $produtosVO->peso);

        return $produtosVO;

    }

    /**
     * Estrutura propriedade necessárias de produtos para uso de calculo de frete
     * @var $individual se true faz o cálculo individual com base em um código de produto especifico
     * caso contrário, verifica a lista de produtos do carrinho de compra e soma os valores de frete
     */
    private function getProduto(ProdutosVO $produtosVO)
    {

        /**
         * Pode se definir um peso padrão para todos os produtos
         */

        $pesopadraoproduto = $this->getValParameter("pesopadraoproduto");

        /**
         * Pode se definir uma altura padrão para todos os produtos
         */
        $alturapadraoproduto = $this->getValParameter("alturapadraoproduto");

        /**
         * Pode se definir uma largura padrão para todos os produtos
         */
        $largurapadraoproduto = $this->getValParameter("largurapadraoproduto");

        /**
         * Pode se definir um comprimento padrão para todos os produtos
         */
        $comprimentopadraoproduto = $this->getValParameter("comprimentopadraoproduto");

        /**
         * Não havendo número de opencart, fará o uso dos itens do carrinho para somar os pesos
         */

        // se foi passado um código de produto ou referência
        if (empty($produtosVO->codproduto) && empty($produtosVO->referencia)) {
            throw new SequenceException("Não foi encontrado código ou referencia do produto.");
        }

        //$produtosVO->infoproduto = false;

        $produtos = new Produtos();
        $produtos->getProductsToApi($produtosVO);

        if (getCounter($produtos->result) == 0) {
            throw new SequenceException("Produto(s) não localizado.");
        }

        // captura nome do produto
        $produtosVO->descricao = $produtos->get('descricao');

        for ($i = 0; $i < getCounter($produtos->result); $i++) {

            $produtosVO->altura = $produtos->getItemNew("altura", $i);
            $produtosVO->largura = $produtos->getItemNew("largura", $i);
            $produtosVO->comprimento = $produtos->getItemNew("comprimento", $i);
            $produtosVO->diametro = $produtos->getItemNew("diametro", $i);
            $produtosVO->tipo = $produtos->getItemNew("tipo", $i);
            $produtosVO->fretegratis = $produtos->getItemNew("fretegratis", $i);
            $produtosVO->formatoencomenda = $produtos->get('formatoencomenda');

            if ((float) $produtosVO->altura == 0) {
                $produtosVO->altura = $alturapadraoproduto;
            }

            if ((float) $produtosVO->largura == 0) {
                $produtosVO->largura = $largurapadraoproduto;
            }

            if ((float) $produtosVO->comprimento == 0) {
                $produtosVO->comprimento = $comprimentopadraoproduto;
            }

            $produtosVO->peso = $produtos->getItemNew("peso", $i);

            $produtosVO->venda = $produtos->getItemNew("venda", $i);

            if ((float) $produtosVO->peso == 0) {
                // Usa peso padrão do produto
                $produtosVO->peso = $pesopadraoproduto;
            }

            $produtosVO->valordeclarado = $produtos->getItemNew("valordeclarado", $i);
            // calculo padrão recomendado pelos correios
            //$produtosVO -> diametro = 0;

        }

        if ($this->getBoolean($produtos->get('fretegratis')) && $produtosVO->peso == 0) {
            // numero hipotético apenas para buscar o prazo de entrega no site dos correios
            $produtosVO->peso = $pesopadraoproduto;
            //$produtosVO->venda = 2;
        }

        $produtosVO->peso = $this->decimalController((float) $produtosVO->peso);

        return $produtosVO;

    }

    private function getFrete(ProdutosVO $produtosVO, TransportadorasLojas $modelTransportadorasLojas)
    {

        $arrServicos = array();
        $arrServicos['40010'] = 'SEDEX';
        $arrServicos['40045'] = 'SEDEX A COBRAR';
        $arrServicos['40215'] = 'SEDEX 10';
        $arrServicos['40290'] = 'SEDEX HOJE';
        $arrServicos['41106'] = 'PAC';

        // if ($produtosVO->peso <= 0) {
        //     throw new SequenceException("Não existe peso para calcular o frete no produto: " . $produtosVO->descricao);
        // }

        if (getCounter($produtosVO->tipofrete) == 0) {
            throw new SequenceException("Não foi informado o tipo de frete nos parametros do sistema, ou o valor informado não é válido");
        }

        // Valida regras do pedido de vendas
        $regrasPedidoVendasVO = new RegrasPedidoVendasVO();
        $regrasPedidoVendasVO->codloja = $produtosVO->codloja;
        $regrasPedidoVendasVO->acao = RegrasPedidoVendas::OPCAO_DESC_PERCENTUAL_FRETE;
        $regrasPedidoVendasVO->valorminimo = $produtosVO->venda;

        $regrasPedidoVendas = new RegrasPedidoVendas();
        $regrasPedidoVendas->validateRule($regrasPedidoVendasVO);

        $per_desconto_pedido = 0;

        if (getCounter($regrasPedidoVendas->result) > 0) {
            $per_desconto_pedido = $regrasPedidoVendas->get("valor");
        }

        // throw new SequenceException($per_desconto_pedido);

        $transpadraoloja = (int) $this->getValParamForceFalse("transpadraoloja", true);

        $produtosVO->zipcodeto = $this->cleanTexts($produtosVO->zipcodeto);

        $arr_opcoes_frete = array();

        try {

            // busca dados do endereço
            $resultEndereco = ConsultaCEP::search($produtosVO->zipcodeto);

            if (is_null($resultEndereco)) {
                throw new SequenceException("CEP não localizado na base.");
            }

            $estado = $this->row("estados", "sigla", $resultEndereco->uf);
            //$estado = $this->row("estados", "sigla", 'RS');

            // Checa se há regras de frete para esta loja
            $regrasFreteLojasVO = new RegrasFreteLojasVO();
            $regrasFreteLojasVO->codloja = $produtosVO->codloja;
            $regrasFreteLojasVO->cepinicial = $produtosVO->zipcodeto;
            $regrasFreteLojasVO->codestado = $estado->get('codestado');
            //$regrasFreteLojasVO->codestado = 9099;
            $regrasFreteLojasVO->peso = $produtosVO->peso;

            $regrasFreteLojas = new RegrasFreteLojas();
            $regrasFreteLojas->listToServices($regrasFreteLojasVO);

            $filter_transp = 0;
            // Tratamento de frete próprio através da regra de frete
            // Listgem das regras de frete
            for ($i = 0; $i < getCounter($regrasFreteLojas->result); $i++) {

                if ($filter_transp == $this->getProp($regrasFreteLojas->result, "codtransportadora", $i)) {
                    continue;
                }

                $filter_transp = $this->getProp($regrasFreteLojas->result, "codtransportadora", $i);

                $ob = new \stdClass;
                $ob->codigo = $this->getProp($regrasFreteLojas->result, "codregrafreteloja", $i);
                $ob->valor = $this->getCurrencyFormat($this->getProp($regrasFreteLojas->result, "valor", $i));

                // verifica se o produto esta habilitado para frete grátis
                if ($this->getBoolean($produtosVO->fretegratis)) {

                    $ob->valor = $this->getCurrencyFormat(0.00);

                } else {

                    // Checa checa oferta de frete
                    if ($this->getProp($regrasFreteLojas->result, "valorminimo", $i) > 0 && $produtosVO->venda >= $this->getProp($regrasFreteLojas->result, "valorminimo", $i)) {
                        $ob->valor = $this->getCurrencyFormat($this->getProp($regrasFreteLojas->result, "ofertacondicionada", $i));
                        //throw new SequenceException($ob->valor);
                    }

                    if ($this->convertNumberToDb($ob->valor) > 0) {
                        $ob->valor = $this->getCurrencyFormat($this->calcPerc($this->getProp($regrasFreteLojas->result, "valor", $i), $per_desconto_pedido));
                    }

                }

                // soma o prazo para que o lojista tenha tempo para prepara-lo
                $ob->prazoentrega = ($this->getBoolean($this->getProp($regrasFreteLojas->result, "ignorarprazoadicional", $i)) ? $this->getProp($regrasFreteLojas->result, "prazo", $i) : $this->getProp($regrasFreteLojas->result, "prazo", $i) + $prazoadicional);
                $ob->valorsemadicionais = 0;
                $ob->valormaopropria = 0;
                $ob->valoravisorecebimento = 0;
                $ob->valorvalordeclarado = 0;
                $ob->entregadomiciliar = "N";
                $ob->entregasabado = $this->getBoolean($this->getProp($regrasFreteLojas->result, "entregasabado", $i)) ? "S" : "N";
                $ob->erro = "";
                $ob->msgerro = null;
                $ob->obsfim = "";
                $ob->bairro = str_replace("'", ".", $resultEndereco->bairro);
                //$ob->bairro = $resultEndereco->bairro;
                $ob->cep = $resultEndereco->cep;
                $ob->cidade = str_replace("'", ".", $resultEndereco->cidade);
                $ob->complemento = str_replace("'", ".", $resultEndereco->complemento);
                $ob->complemento2 = str_replace("'", ".", $resultEndereco->complemento2);
                $ob->endereço = $resultEndereco->end;
                $ob->uf = $resultEndereco->uf;
                $ob->cdescservico = $this->getProp($regrasFreteLojas->result, "descricao", $i);
                $ob->peso = $produtosVO->peso;
                $ob->codigotransp = $transpadraoloja;
                // mensagens de frete
                $ob->mensagem = $this->getProp($regrasFreteLojas->result, "mensagem", $i);

                /** Não havendo código de tranportador na regra do frete, usa-se o tranportador do parâmetro padrâo */
                if (!empty($this->getProp($regrasFreteLojas->result, "codtransportadora", $i))) {
                    $ob->codigotransp = (int) $this->getProp($regrasFreteLojas->result, "codtransportadora", $i);
                }

                $arr_opcoes_frete[] = $ob;

            }

            /**
             * Busca na API dos correios
             */

            // Verifica se o pesso não excede o permitido pelos correios

            for ($i = 0; $i < $modelTransportadorasLojas->getCount(); $i++) {
                # code...

                /**
                 * SE CORREIOS
                 */
                if ($modelTransportadorasLojas->getItemNew("api", $i) === TransportadorasLojas::api_correios) {

                    try {

                        if ($produtosVO->peso < 30) {

                            $frete = new PrecoPrazo();

                            $frete->setCodigoServico($tipofrete);

                            if (!empty($modelTransportadorasLojas->getItemNew("identifier", $i, false))) {
                                $frete->setCodigoEmpresa($modelTransportadorasLojas->getItemNew("identifier", $i)); # opcional
                                $frete->setSenha($modelTransportadorasLojas->getItemNew("secret", $i)); # opcional
                            }

                            $frete->setCepOrigem($produtosVO->zipcodefrom);
                            # apenas numeros, sem hifen(-)
                            $frete->setCepDestino($produtosVO->zipcodeto);

                            //A altura não pode ser inferior a 1 cm.
                            if ($produtosVO->altura < 1) {
                                $produtosVO->altura = 1;
                            }

                            //A largura não pode ser inferior a 10 cm.
                            if ($produtosVO->largura < 10) {
                                $produtosVO->largura = 10;
                            }

                            //O comprimento não pode ser inferior a 15 cm.
                            if ($produtosVO->comprimento < 15) {
                                $produtosVO->comprimento = 15;
                            }

                            $frete->setAltura($produtosVO->altura);
                            $frete->setLargura($produtosVO->largura);
                            $frete->setComprimento($produtosVO->comprimento);
                            $frete->setDiametro($produtosVO->diametro);
                            $frete->setPeso($produtosVO->peso);
                            $frete->setFormato($produtosVO->formatoencomenda);

                            $frete->setMaoPropria("N");

                            // Resultado dos correios
                            $resultPrazoValor = $frete->calculate();

                            if (isset($resultPrazoValor['cServico'])) {
                                $resultPrazoValor = array($resultPrazoValor['cServico']);
                            }

                            foreach ($resultPrazoValor as $key => $value) {

                                $result = (object) $resultPrazoValor[$key];

                                $ob = new \stdClass;

                                $ob->codigo = $result->Codigo;
                                $ob->valor = $result->Valor;

                                // verifica se o produto esta habilitado para frete grátis
                                if ($this->getBoolean($produtosVO->fretegratis)) {

                                    $ob->valor = $this->getCurrencyFormat(0.00);

                                } else {

                                    if ($modelTransportadorasLojas->getItemNew("percadicional", $i) > 0) {
                                        $ob->valor = $this->convertNumberToDb($ob->valor);
                                        $ob->valor = $this->getCurrencyFormat((($modelTransportadorasLojas->getItemNew("percadicional", $i) * $ob->valor) / 100) + $ob->valor);
                                    }

                                    if ($modelTransportadorasLojas->getItemNew("valoradicional", $i, false) > 0) {
                                        $ob->valor = $this->convertNumberToDb($ob->valor);
                                        $ob->valor = $this->getCurrencyFormat($modelTransportadorasLojas->getItemNew("valoradicional", $i) + $ob->valor);
                                    }

                                    $ob->valor = $this->convertNumberToDb($ob->valor);
                                    $ob->valor = $this->getCurrencyFormat($this->calcPerc($ob->valor, $per_desconto_pedido));

                                }

                                // soma o prazo para que o lojista tenha tempo para prepara-lo
                                $ob->prazoentrega = $result->PrazoEntrega += $produtosVO->prazoadicional;
                                $ob->valorsemadicionais = $result->ValorSemAdicionais;
                                $ob->valormaopropria = $result->ValorMaoPropria;
                                $ob->valoravisorecebimento = $result->ValorAvisoRecebimento;
                                $ob->valorvalordeclarado = $result->ValorValorDeclarado;
                                $ob->entregadomiciliar = $result->EntregaDomiciliar;
                                $ob->entregasabado = $result->EntregaSabado;
                                $ob->erro = $this->getErroCorreio($result->Erro);
                                $ob->msgerro = $result->MsgErro;
                                $ob->obsfim = $result->obsFim;

                                $ob->bairro = str_replace("'", ".", $resultEndereco->bairro);
                                //$ob->bairro = $resultEndereco->bairro;
                                $ob->cep = $resultEndereco->cep;
                                //$ob->cidade = $resultEndereco->cidade;
                                $ob->cidade = str_replace("'", ".", $resultEndereco->cidade);
                                $ob->complemento = str_replace("'", ".", $resultEndereco->complemento);
                                $ob->complemento2 = str_replace("'", ".", $resultEndereco->complemento2);
                                $ob->endereço = $resultEndereco->end;
                                $ob->uf = $resultEndereco->uf;
                                $ob->cdescservico = $arrServicos[$result->Codigo];
                                $ob->peso = $produtosVO->peso;
                                $ob->codigotransp = $transpadraoloja;
                                $ob->mensagem = "";

                                $arr_opcoes_frete[] = $ob;

                            }
                        }

                    } catch (FreteException $e) {

                        // se houver transportadora
                        // não apresenta o erro do correio
                        if (getCounter($arr_opcoes_frete) == 0) {

                            if ($this->getErroCorreio($e->getErrorCode()) !== false) {
                                throw new SequenceException($this->getErroCorreio($e->getErrorCode()) . " no produto: " . $produtosVO->descricao);
                            }

                            throw new SequenceException($e->getMessage());

                        }
                    }

                }

                /**
                 * FRENET
                 */
                if ($modelTransportadorasLojas->getItemNew("api", $i) === TransportadorasLojas::api_frenet) {

                    try {

                        $itensCollection = new FretesApi\collections\ItensCollection();
                        $itensCollection->adicionar(new FretesApi\models\Itens($produtosVO->peso, $produtosVO->largura, $produtosVO->altura, $produtosVO->comprimento, null, "345553", "234", 1, true));
                        //$itensCollection->adicionar(new FretesApi\models\Itens(0.5, 3, 2, 3, 19, "345553", "234", 22, true));

                        $model_shipping = new FretesApi\models\Shipping($produtosVO->zipcodefrom, $produtosVO->zipcodeto, 0, $produtosVO->itensCollection);

                        $fretesApi = new FretesApi\adapters\ShippingAdapter();

                        $request = new FretesApi\libs\frenet\Shipping(new FretesApi\models\Autenticacao($modelTransportadorasLojas->getItemNew("identifier", $i)));

                        $retornoAdapter = new FretesApi\adapters\RetornoAdapter();
                        $retorno = $retornoAdapter->fromFrenet($request->quote($fretesApi->toFrenet($model_shipping)));

                        if ($retorno === false) {
                            throw new SequenceException("Erro integração frenet " . $retornoAdapter->msg_error);
                        }

                        foreach ($retorno as $key => $result) {

                            $ob = new \stdClass;

                            $ob->codigo = $result->ServiceCode;
                            $ob->valor = $result->ShippingPrice;

                            // verifica se o produto esta habilitado para frete grátis
                            if ($this->getBoolean($produtosVO->fretegratis)) {

                                $ob->valor = $this->getCurrencyFormat(0.00);

                            } else {

                                if ($modelTransportadorasLojas->getItemNew("percadicional", $i) > 0) {
                                    $ob->valor = $this->convertNumberToDb($ob->valor);
                                    $ob->valor = $this->getCurrencyFormat((($modelTransportadorasLojas->getItemNew("percadicional", $i) * $ob->valor) / 100) + $ob->valor);
                                }

                                if ($modelTransportadorasLojas->getItemNew("valoradicional", $i, false) > 0) {
                                    $ob->valor = $this->convertNumberToDb($ob->valor);
                                    $ob->valor = $this->getCurrencyFormat($modelTransportadorasLojas->getItemNew("valoradicional", $i) + $ob->valor);
                                }

                                $ob->valor = $this->convertNumberToDb($ob->valor);
                                $ob->valor = $this->getCurrencyFormat($this->calcPerc($ob->valor, $per_desconto_pedido));

                            }

                            // soma o prazo para que o lojista tenha tempo para prepara-lo
                            $ob->prazoentrega = $result->DeliveryTime += $produtosVO->prazoadicional;
                            $ob->valorsemadicionais = "";
                            $ob->valormaopropria = "N";
                            $ob->valoravisorecebimento = "0.00";
                            $ob->valorvalordeclarado = "0.00";
                            $ob->entregadomiciliar = "N";
                            $ob->entregasabado = "N";
                            $ob->erro = "";
                            $ob->msgerro = "";
                            $ob->obsfim = "";

                            //$ob->bairro = $resultEndereco->bairro;
                            $ob->bairro = str_replace("'", ".", $resultEndereco->bairro);
                            $ob->cep = $resultEndereco->cep;

                            //$ob->cidade = $resultEndereco->cidade;
                            $ob->cidade = str_replace("'", ".", $resultEndereco->cidade);
                            $ob->complemento = str_replace("'", ".", $resultEndereco->complemento);
                            $ob->complemento2 = str_replace("'", ".", $resultEndereco->complemento2);
                            $ob->endereço = $resultEndereco->end;
                            $ob->uf = $resultEndereco->uf;
                            $ob->cdescservico = $result->ServiceDescription;
                            $ob->peso = $produtosVO->peso;
                            $ob->codigotransp = $transpadraoloja;
                            $ob->mensagem = "";

                            $arr_opcoes_frete[] = $ob;

                        }

                    } catch (Exception $e) {
                        throw new SequenceException($e->getMessage());
                    }

                }

                /**
                 * FLIXLOG
                 */
                if ($modelTransportadorasLojas->getItemNew("api", $i) === TransportadorasLojas::api_flixlog) {

                    try {

                        if (empty($produtosVO->quantidade)) {
                            throw new SequenceException("Quantidade precisas ser informada");
                        }

                        $produtosVO->largura = ($produtosVO->largura / 100);
                        $produtosVO->altura = ($produtosVO->altura / 100);
                        $produtosVO->comprimento = ($produtosVO->comprimento / 100);

                        $itensCollection = new FretesApi\collections\ItensCollection();
                        $itensCollection->adicionar(new FretesApi\models\Itens($produtosVO->peso, $produtosVO->largura, $produtosVO->altura, $produtosVO->comprimento, null, "PRODUTOS", "", $produtosVO->quantidade, true, $produtosVO->venda));
                        //$itensCollection->adicionar(new FretesApi\models\Itens(0.5, 3, 2, 3, 19, "345553", "234", 22, true));

                        $model_shipping = new FretesApi\models\Shipping($produtosVO->zipcodefrom, $produtosVO->zipcodeto, 0, $itensCollection);

                        $fretesApi = new FretesApi\adapters\ShippingAdapter();

                        $request = new FretesApi\libs\flixlog\Shipping(new FretesApi\models\Autenticacao($modelTransportadorasLojas->getItemNew("identifier", $i)));

                        $retornoAdapter = new FretesApi\adapters\RetornoAdapter();
                        $retorno = $retornoAdapter->fromFlixlog($request->quote($fretesApi->toFlixlog($model_shipping)));

                        if ($retorno === false) {
                            throw new SequenceException("Erro integração flixlog " . $retornoAdapter->msg_error);
                        }

                        foreach ($retorno as $key => $result) {

                            $ob = new \stdClass;

                            $ob->codigo = $result->id;
                            $ob->valor = $result->estimated_cost;

                            // verifica se o produto esta habilitado para frete grátis
                            if ($this->getBoolean($produtosVO->fretegratis)) {

                                $ob->valor = $this->getCurrencyFormat(0.00);

                            } else {

                                if ($modelTransportadorasLojas->getItemNew("percadicional", $i) > 0) {
                                    $ob->valor = $this->convertNumberToDb($ob->valor);
                                    $ob->valor = $this->getCurrencyFormat((($modelTransportadorasLojas->getItemNew("percadicional", $i) * $ob->valor) / 100) + $ob->valor);
                                }

                                if ($modelTransportadorasLojas->getItemNew("valoradicional", $i, false) > 0) {
                                    $ob->valor = $this->convertNumberToDb($ob->valor);
                                    $ob->valor = $this->getCurrencyFormat($modelTransportadorasLojas->getItemNew("valoradicional", $i) + $ob->valor);
                                }

                                $ob->valor = $this->convertNumberToDb($ob->valor);
                                $ob->valor = $this->getCurrencyFormat($this->calcPerc($ob->valor, $per_desconto_pedido));

                            }

                            // soma o prazo para que o lojista tenha tempo para prepara-lo
                            $ob->prazoentrega = ($result->delivery_days + $produtosVO->prazoadicional);
                            $ob->valorsemadicionais = "";
                            $ob->valormaopropria = "N";
                            $ob->valoravisorecebimento = "0.00";
                            $ob->valorvalordeclarado = "0.00";
                            $ob->entregadomiciliar = "N";
                            $ob->entregasabado = "N";
                            $ob->erro = "";
                            $ob->msgerro = "";
                            $ob->obsfim = "";

                            //$ob->bairro = $resultEndereco->bairro;
                            $ob->bairro = str_replace("'", ".", $resultEndereco->bairro);
                            $ob->cep = $resultEndereco->cep;

                            //$ob->cidade = $resultEndereco->cidade;
                            $ob->cidade = str_replace("'", ".", $resultEndereco->cidade);
                            $ob->complemento = str_replace("'", ".", $resultEndereco->complemento);
                            $ob->complemento2 = str_replace("'", ".", $resultEndereco->complemento2);
                            $ob->endereço = $resultEndereco->end;
                            $ob->uf = $resultEndereco->uf;
                            $ob->cdescservico = $result->service;
                            $ob->peso = $produtosVO->peso;
                            $ob->codigotransp = $transpadraoloja;
                            $ob->mensagem = "";

                            $arr_opcoes_frete[] = $ob;

                        }

                    } catch (Exception $e) {
                        throw new SequenceException($e->getMessage());
                    }

                }

            }

            if (getCounter($arr_opcoes_frete) == 0) {
                throw new SequenceException("Não há regras de frete disponível para esta região, UF: " . $resultEndereco->uf);
            }

        } catch (SequenceException $e) {
            throw new SequenceException($e->getMessage());
        } catch (FreteException $e) {
            throw new SequenceException($e->getMessage());
        }

        return $arr_opcoes_frete;

    }

    public function calcPerc($valor, $perc)
    {

        return $valor - (($valor * $perc) / 100);
    }

    /**
     * Array de mensagens de erros dos correios
     */
    public function getErroCorreio($code)
    {

        $arrErros = array();
        $arrErros['0'] = 'Processamento com sucesso';
        $arrErros['-1'] = ' Código de serviço inválido';
        $arrErros['-2'] = ' CEP de origem inválido';
        $arrErros['-3'] = ' CEP de destino inválido';
        $arrErros['-4'] = ' Peso excedido';
        $arrErros['-5'] = ' O Valor Declarado não deve exceder R$ 10.000,00';
        $arrErros['-6'] = ' Serviço indisponível para o trecho informado';
        $arrErros['-7'] = ' O Valor Declarado é obrigatório para este serviço';
        $arrErros['-8'] = ' Este serviço não aceita Mão Própria';
        $arrErros['-9'] = ' Este serviço não aceita Aviso de Recebimento';
        $arrErros['-10'] = 'Precificação indisponível para o trecho informado';
        $arrErros['-11'] = ' Para definição do preço deverão ser informados, também, o comprimento, a largura e altura do objeto em centímetros (cm).';
        $arrErros['-12'] = ' Comprimento inválido.';
        $arrErros['-13'] = ' Largura inválida.';
        $arrErros['-14'] = ' Altura inválida.';
        $arrErros['-15'] = ' O comprimento não pode ser maior que 105 cm.';
        $arrErros['-16'] = ' A largura não pode ser maior que 105 cm.';
        $arrErros['-17'] = ' A altura não pode ser maior que 105 cm.';
        $arrErros['-18'] = ' A altura não pode ser inferior a 2 cm.';
        $arrErros['-20'] = ' A largura não pode ser inferior a 11 cm.';
        $arrErros['-22'] = ' O comprimento não pode ser inferior a 16 cm.';
        $arrErros['-23'] = ' A soma resultante do comprimento + largura + altura não deve superar a 200 cm.';
        $arrErros['-24'] = ' Comprimento inválido.';
        $arrErros['-25'] = ' Diâmetro inválido';
        $arrErros['-26'] = ' Informe o comprimento.';
        $arrErros['-27'] = ' Informe o diâmetro.';
        $arrErros['-28'] = ' O comprimento não pode ser maior que 105 cm.';
        $arrErros['-29'] = ' O diâmetro não pode ser maior que 91 cm.';
        $arrErros['-30'] = ' O comprimento não pode ser inferior a 18 cm';
        $arrErros['-31'] = ' O diâmetro não pode ser inferior a 5 cm.';
        $arrErros['-32'] = ' A soma resultante do comprimento + o dobro do diâmetro não deve superar a 200 cm.';
        $arrErros['-33'] = ' Sistema temporariamente fora do ar. Favor tentar mais tarde.';
        $arrErros['-34'] = ' Código Administrativo ou Senha inválidos.';
        $arrErros['-35'] = ' Senha incorreta.';
        $arrErros['-36'] = ' Cliente não possui contrato vigente com os Correios.';
        $arrErros['-37'] = ' Cliente não possui serviço ativo em seu contrato.';
        $arrErros['-38'] = ' Serviço indisponível para este código administrativo.';
        $arrErros['-39'] = ' Peso excedido para o formato envelope';
        $arrErros['-40'] = ' Para definicao do preco deverao ser informados, tambem, o comprimento e a largura e altura do objeto em centimetros (cm).';
        $arrErros['-41'] = ' O comprimento não pode ser maior que 60 cm.';
        $arrErros['-42'] = ' O comprimento não pode ser inferior a 16 cm.';
        $arrErros['-43'] = ' A soma resultante do comprimento + largura não deve superar a 120 cm.';
        $arrErros['-44'] = ' A largura não pode ser inferior a 11 cm.';
        $arrErros['-45'] = ' A largura não pode ser maior que 60 cm.';
        $arrErros['-888'] = ' Erro ao calcular a tarifa';
        $arrErros['006'] = ' Localidade de origem não abrange o serviço informado';
        $arrErros['007'] = ' Localidade de destino não abrange o serviço informado';
        $arrErros['008'] = ' Serviço indisponível para o trecho informado';
        $arrErros['009'] = ' CEP inicial pertencente a Área de Risco.';
        $arrErros['010'] = ' Área com entrega temporariamente sujeita a prazo diferenciado.';
        $arrErros['011'] = ' CEP inicial e final pertencentes a Área de Risco';
        $arrErros['7'] = ' Serviço indisponível, tente mais tarde';
        $arrErros['99'] = ' Outros erros diversos do .Net';

        if (isset($arrErros[$code])) {

            return $arrErros[$code];

        }

        return false;

    }

    /**
     * Consulta de regra pelo peso
     */
    public function getBySize(Request $request, Response $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Lista Cadastros de Transportadoras integradas
             */
            // Checa se há regras de frete para esta loja
            $regrasFreteLojasVO = new RegrasFreteLojasVO();
            $regrasFreteLojasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja", true);
            $regrasFreteLojasVO->peso = $this->getObjectElementByProperty($this->json_parsed->filter_params, "peso", true);

            $regrasFreteLojas = new RegrasFreteLojas();
            $regrasFreteLojas->listBySize($regrasFreteLojasVO);

            $this->data = $this->paginations($regrasFreteLojas->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

}

<?php

/**************************************************
 * ************************************************
 * ************************************************
 *     CONTROLES DE SUBSCRIBE E UNSUBCRIBE MAILS
 * ************************************************
 * ************************************************
 */

use Slim\Http\Request;
use Slim\Http\Response;

class ContasReceberController extends Controller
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

            $model = new ContasReceber();

            $model->insertNewBlock($this->prepareVO($this->body, new ContasReceberVO));

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new ContasReceber();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->createVO($request))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valorcontatotal" => $totalData->valorcontatotal,
            "valorpagototal" => $totalData->valorpagototal,
            "valorsaldototal" => $totalData->valorsaldototal
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new ContasReceberVO();
        $vo->codcontareceber = $this->getVal($args, 'id');

        $model = new ContasReceber();
        $model->getAll($vo);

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

                $vo = new ContasReceberVO();
                $vo->codcontareceber = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new ContasReceber();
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

                $vo = new ContasReceberVO();
                $vo->codcontareceber = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new ContasReceber();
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
        $vo = new ContasReceberFilterVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "numero", "parcela"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("cr.posicao");
            $vo->addOrder("cr.vencimento");
        }

        if (!is_null($request->getParam("documento"))) {
            $vo->documento = $request->getParam("documento");
        }

        if (!is_null($request->getParam("parcela"))) {
            $vo->parcela = $request->getParam("parcela");
        }

        if (!is_null($request->getParam("posicao"))) {
            $vo->posicao = $request->getParam("posicao");
        }

        if (!is_null($request->getParam("codloja"))) {
            $vo->codloja = $request->getParam("codloja");
        }

        if (!is_null($request->getParam("codplanoconta"))) {
            $vo->codplanoconta = $request->getParam("codplanoconta");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codcontareceber = $request->getParam("id");
        }

        if (!is_null($request->getParam("codcliente"))) {
            $vo->codcliente = $request->getParam("codcliente");
        }

        if (!is_null($request->getParam("parcelainicial"))) {
            $vo->pacelainicial = $request->getParam("parcelainicial");
        }

        if (!is_null($request->getParam("parcelafinal"))) {
            $vo->parcelafinal = $request->getParam("parcelafinal");
        }

        if (!is_null($request->getParam("emissaoinicial"))) {
            $vo->emissaoinicial = $request->getParam("emissaoinicial");
        }

        if (!is_null($request->getParam("emissaofinal"))) {
            $vo->emissaofinal = $request->getParam("emissaofinal");
        }

        if (!is_null($request->getParam("vencimentoinicial"))) {
            $vo->vencimentoinicial = $request->getParam("vencimentoinicial");
        }

        if (!is_null($request->getParam("vencimentofinal"))) {
            $vo->vencimentofinal = $request->getParam("vencimentofinal");
        }

        if (!is_null($request->getParam("pagamentoinicial"))) {
            $vo->pagamentoinicial = $request->getParam("pagamentoinicial");
        }

        if (!is_null($request->getParam("pagamentofinal"))) {
            $vo->pagamentofinal = $request->getParam("pagamentofinal");
        }

        if (!is_null($request->getParam("seek"))) {
            $vo->seek = $request->getParam("seek");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new ContasReceberVO();
        $vo->codcontareceber = $id;

        $modal = new ContasReceber();
        $modal->excluir($vo);
    }

    /**
     * Apresenta formulário de inscriçao para cliente externo
     */
    public function paymentForm(Request $request, Response $response, array $args = null)
    {

        $this->authStore($this->getVal($args, 'lg'), true);

        $lojas = new Lojas();

        $lojasVO = new LojasVO();
        $lojasVO->codlojafoca = $lojas->getCodEmpresa();

        $lojas = new Lojas();
        $lojas->listarDadosAMF($lojasVO);

        $contasReceberVO = new ContasReceberVO();
        $contasReceberVO->hash = $this->getVal($args, 'hash');
        //$contasReceberVO->codcliente = $cliente->get("codcadastro");

        $modelContasReceber = new ContasReceber();
        $modelContasReceber->listToBilling($contasReceberVO);

        /* verifica se o email já se encontra ativado entao redireciona para endline */
        if ($modelContasReceber->countResults == 0) {
            //return $response->withHeader('Location', url_redirect("endline"));
            return "Não há títulos à serem exibidos.";
        }

        // // checa se já foi gerado codigo de transação
        // if (!empty($modelContasReceber->get('transactioncode'))) {
        //     return $response->withHeader('Location', get_route("paymentDone", ['lg' => store_encoded(), 'hash' => $modelContasReceber->get('hash')]));
        // }

        /**
         * Busca dados do gateway
         */

        $gatewayPagamentoVO = new GatewayPagamentoVO();
        $gatewayPagamentoVO->codloja = (int) $lojas->get("codloja");

        $gatewayPagamento = new GatewayPagamento();
        $gatewayPagamento->listToServices($gatewayPagamentoVO);

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $modelContasReceber->get("codcliente");

        // Consulta dados do cliente
        $modelCadastros = new Cadastros();
        $modelCadastros->listToServices($cadastrosVO);

        //GET ADRESS
        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $modelCadastros->get('codcadastro');

        $modelEnderecos = new Enderecos();
        $modelEnderecos->listToServices($enderecosVO);

        //dd($modelEnderecos->result);

        /**
         * Checkout transparent pagseguro
         */
        $data_checkout = array();
        $data_checkout['credit_card_number'] = "";
        $data_checkout['credit_card_number_cvv'] = "";
        $data_checkout['credit_card_month'] = "";
        $data_checkout['credit_card_year'] = "";
        $data_checkout['credit_card_holder_name'] = ""; //$modelCadastros->get('nome');
        $data_checkout['credit_card_holder_cpf'] = "";
        $data_checkout['credit_card_holder_birthday'] = "";

        if ($gatewayPagamento->get("api") === "pagseguro") {

            if ($gatewayPagamento->get("ambiente") == 1) {
                $data_checkout['javascript_url'] = "https://stc.sandbox.pagseguro.uol.com.br/pagseguro/api/v2/checkout/pagseguro.directpayment.js";
                $data_checkout['credit_card_number'] = "4111111111111111";
                $data_checkout['credit_card_number_cvv'] = "123";
                $data_checkout['credit_card_month'] = "12";
                $data_checkout['credit_card_year'] = "2030";
                $data_checkout['credit_card_holder_name'] = $modelCadastros->get('nome');
                $data_checkout['credit_card_holder_cpf'] = $modelCadastros->get('cpf');
                $data_checkout['credit_card_holder_birthday'] = "";

            }

            if ($gatewayPagamento->get("ambiente") == 2) {
                $data_checkout['javascript_url'] = "https://stc.pagseguro.uol.com.br/pagseguro/api/v2/checkout/pagseguro.directpayment.js";
            }
        }

        $this->addMeta("title", "Form Payment Bill");
        return view("conta-receber-checkout-form", array("row" => $modelContasReceber->result, "result_loja" => $lojas->result, "result_cliente" => $modelCadastros->result, "result_endereco" => $modelEnderecos->result, "meta" => $this->getMeta(), "data_checkout" => $data_checkout));

    }

    /**
     * Resgata dados da session para inicar uma transação
     */
    public function getCheckoutSession(Request $request, Response $response)
    {

        $this->initApiValidations($request, $response);

        /**
         * Abre conexao mediante autorizacao de loja
         */
        $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'), true);

        $lojas = new Lojas();

        $lojasVO = new LojasVO();
        $lojasVO->codlojafoca = $lojas->getCodEmpresa();

        $lojas = new Lojas();
        $lojas->listarDadosAMF($lojasVO);

        $gatewayPagamentoVO = new GatewayPagamentoVO();
        $gatewayPagamentoVO->codloja = (int) $lojas->get("codloja");

        $gatewayPagamento = new GatewayPagamento();
        $gatewayPagamento->listToServices($gatewayPagamentoVO);

        if ($gatewayPagamento->get("api") === "pagseguro") {

            try {
                \PagSeguro\Library::initialize();
                \PagSeguro\Library::cmsVersion()->setName("Nome")->setRelease("1.0.0");
                \PagSeguro\Library::moduleVersion()->setName("Nome")->setRelease("1.0.0");

                \PagSeguro\Configuration\Configure::setAccountCredentials($gatewayPagamento->get("usuario"), $gatewayPagamento->get("senha"));

                if ($gatewayPagamento->get("ambiente") == 1) {
                    \PagSeguro\Configuration\Configure::setEnvironment("sandbox");
                }

                if ($gatewayPagamento->get("ambiente") == 2) {
                    \PagSeguro\Configuration\Configure::setEnvironment("production");
                }
                try {

                    $sessionCode = \PagSeguro\Services\Session::create(\PagSeguro\Configuration\Configure::getAccountCredentials());
                    return $response->withJson($sessionCode->getResult(), 200);

                } catch (\Exception $e) {
                    return $e->getMessage();
                }
            } catch (\Exception $e) {
                return $e->getMessage();
            }
        }
    }

    public function confirmPayment(Request $request, Response $response)
    {

        $this->initApiValidations($request, $response);

        /**
         * Abre conexao mediante autorizacao de loja
         */
        $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'), true);

        $contasReceberVO = new ContasReceberVO();
        $contasReceberVO->codcontareceber = $this->getObjectElementByProperty($this->json_parsed, 'codcontareceber');

        $modelContasReceber = new ContasReceber();
        $modelContasReceber->listToBilling($contasReceberVO);

        /* verifica se o email já se encontra ativado entao redireciona para endline */
        if ($modelContasReceber->countResults) {
            //return $response->withHeader('Location', url_redirect("endline"));
        }

        /**
         * Busca dados do gateway
         */

        $gatewayPagamentoVO = new GatewayPagamentoVO();
        $gatewayPagamentoVO->codloja = (int) $modelContasReceber->get("codloja");

        $gatewayPagamento = new GatewayPagamento();
        $gatewayPagamento->listToServices($gatewayPagamentoVO);

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $modelContasReceber->get("codcliente");

        // Consulta dados do cliente
        $modelCadastros = new Cadastros();
        $modelCadastros->listToServices($cadastrosVO);

        //GET ADRESS
        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $modelCadastros->get('codcadastro');

        $modelEnderecos = new Enderecos();
        $modelEnderecos->listToServices($enderecosVO);

        $input = (Array) $this->json_parsed;

        if ($gatewayPagamento->get("api") === "pagseguro") {

            $input['gateway'] = $gatewayPagamento->get("api");

            $input['referencia_venda'] = "numero-conta";
            $input['mail_vendedor'] = $gatewayPagamento->get("usuario");
            $input['token_vendedor'] = $gatewayPagamento->get("senha");

            if ($gatewayPagamento->get("ambiente") == 1) {
                $input['environment'] = 'sandbox';
                $input['ip'] = "127.0.0.1";
            }

            if ($gatewayPagamento->get("ambiente") == 2) {
                $input['environment'] = 'production';
                $input['ip'] = $request->getAttribute('ip_address') == "::1" ? "127.0.0.1" : $request->getAttribute('ip_address');
            }

            /**
             *
             * Tratamento de valores de campos
             *
             */

            // c. crédito
            if ($input['paymentMethod'] === 'creditCard') {
                //$this -> validate($request, ['senderHash' => 'required', 'creditCardHolderCPF' => 'required', 'creditCardHolderBirthDate' => 'required', 'creditCardHolderName' => 'required']);

                //'creditCardHolderCPF' => 'required',
                // $validator = Validator::make($request->all(), ['creditCardHolderBirthDate' => 'required', 'creditCardHolderName' => 'required'], $messages);

                // if ($validator->fails()) {

                //     $erros = array();
                //    foreach ($validator->errors()->all() as $message) {
                //
                // $erros[] = ['error' => ['message' => $message]];
                //     }

                //    return response(['errors' => $erros], 401);

                //  }

                //$input['creditCardHolderCPF'] = Util::returnOnlyNumber($input['creditCardHolderCPF']);

            }

            // boleto
            if ($input['paymentMethod'] === 'boleto') {
                //$this -> validate($request, ['senderHash' => 'required', 'creditCardHolderCPF' => 'required', 'creditCardHolderBirthDate' => 'required', 'creditCardHolderName' => 'required']);
            }

            // debito
            if ($input['paymentMethod'] === 'eft') {
                //    $this -> validate($request, ['senderHash' => 'required', 'creditCardHolderCPF' => 'required', 'creditCardHolderBirthDate' => 'required', 'creditCardHolderName' => 'required']);
            }

            // if (isset($input['billingAddressPostalCode'])) {
            // $input['billingAddressPostalCode'] = Util::returnOnlyNumber($input['billingAddressPostalCode']);
            // }

            //Tratamento CPF, implementar
            $input['mail_comprador'] = $modelCadastros->get("email");
            $input['nome_comprador'] = $modelCadastros->get("nome");
            $input['cpf_comprador'] = $this->cleanTexts($modelCadastros->get("cpf"));

            // XX
            $input['prefixo_fone_comprador'] = $this->getPart($this->cleanTexts($modelCadastros->get("telefone")), 2);
            // XXXXXXXX
            $input['fone_comprador'] = $this->getPart($this->cleanTexts($modelCadastros->get("telefone")), 9, 2);
            $input['endereco_comprador'] = $modelEnderecos->get("endereco");
            $input['numero_endereco_comprador'] = $modelEnderecos->get("numero");
            $input['cep_comprador'] = $this->cleanTexts($modelEnderecos->get("cep"));
            $input['bairro_comprador'] = $modelEnderecos->get("descbairro");
            $input['cidade_comprador'] = $modelEnderecos->get("desccidade");
            $input['estado_comprador'] = $modelEnderecos->get("uf");
            $input['complemento_comprador'] = $modelEnderecos->get("complemento");
            $input['pais_comprador'] = 'BRA';
            $input['link_notificacao_api'] = "";

            //dd($pub_custom -> result);

            // talvez não precise por ser checkout transparent
            $input['link_redirect'] = url('');

            for ($i = 0; $i < getCounter($modelContasReceber->result); $i++) {

                $input['produtos'][$i]['item'] = $modelContasReceber->getItemNew("documento", $i) . "-" . $modelContasReceber->getItemNew("parcela", $i);
                $input['produtos'][$i]['descricao'] = $modelContasReceber->getItemNew("observacoes", $i);
                $input['produtos'][$i]['quantidade'] = 1;
                $input['produtos'][$i]['valor'] = $modelContasReceber->getItemNew("valorconta", $i);

            }

            /**
             * START PAGSEGURO API CONNECTION
             */

            \PagSeguro\Library::initialize();
            \PagSeguro\Library::cmsVersion()->setName("Nome")->setRelease("1.0.0");
            \PagSeguro\Library::moduleVersion()->setName("Nome")->setRelease("1.0.0");

            /**
             * BOLETO DEFINITIONS
             */

            if ($input['paymentMethod'] == 'boleto') {

                $payment = new \PagSeguro\Domains\Requests\DirectPayment\Boleto();

            }

            /**
             * CREDCARD DEFINITIONS
             */
            if ($input['paymentMethod'] == 'creditCard') {
                $payment = new \PagSeguro\Domains\Requests\DirectPayment\CreditCard();

                $payment->setReceiverEmail($input['mail_vendedor']);

                //Set billing information for credit card
                $payment->setBilling()->setAddress()->withParameters($input['endereco_comprador'], $input['numero_endereco_comprador'], $input['bairro_comprador'], $input['cep_comprador'], $input['cidade_comprador'], $input['estado_comprador'], $input['pais_comprador'], $input['complemento_comprador']);

                // Set credit card token
                $payment->setToken($input['creditCardToken']);

                // Set the installment quantity and value (could be obtained using the Installments
                // service, that have an example here in \public\getInstallments.php)
                $payment->setInstallment()->withParameters($input['installmentQuantity'], $input['installmentValue']);

                // Set the credit card holder information
                $payment->setHolder()->setBirthdate($input['creditCardHolderBirthDate']);
                $payment->setHolder()->setName($input['creditCardHolderName']);
                // Equals in Credit Card
                $payment->setHolder()->setPhone()->withParameters($input['prefixo_fone_comprador'], $input['fone_comprador']);

                //if ($modelCadastros->get("tipopessoa") == Cadastros::TIPO_PESSOA_FISICA) {
                $payment->setHolder()->setDocument()->withParameters('CPF', $input['creditCardHolderCPF']);
                //}
                // else {
                //   $payment->setHolder()->setDocument()->withParameters('CNPJ', $input['cpf_comprador']);
                //}

            }

            /**
             * DADOS COMUNS DOS METODOS DE PAGAMENTO
             */
            $payment->setCurrency("BRL");

            // Set the Payment Mode for this payment request
            $payment->setMode('DEFAULT');

            // Set a reference code for this payment request. It is useful to identify this payment
            // in future notifications.
            $payment->setReference($input['referencia_venda']);

            for ($i = 0; $i < getCounter($input['produtos']); $i++) {
                $payment->addItems()->withParameters($input['produtos'][$i]['item'], $input['produtos'][$i]['descricao'], $input['produtos'][$i]['quantidade'], $input['produtos'][$i]['valor']);
            }
            //(54)99687-5541
            // fones que vem do banco
            // If you using SANDBOX you must use an email @sandbox.pagseguro.com.br
            $payment->setSender()->setName($input['nome_comprador']);
            $payment->setSender()->setEmail($input['mail_comprador']);
            $payment->setSender()->setPhone()->withParameters($input['prefixo_fone_comprador'], $input['fone_comprador']);

            if ($modelCadastros->get("tipopessoa") == Cadastros::TIPO_PESSOA_FISICA) {
                $payment->setSender()->setDocument()->withParameters('CPF', $input['cpf_comprador']);
            } else {
                $payment->setSender()->setDocument()->withParameters('CNPJ', $input['cpf_comprador']);
            }

            $payment->setSender()->setHash($input['senderHash']);
            $payment->setSender()->setIp($input['ip']);

            //$payment -> set   RedirectUrl("http://www.lojamodelo.com.br");
            $payment->setRedirectUrl($input['link_redirect']);

            //$payment -> setNotificationUrl("http://www.lojamodelo.com.br/nofitication");
            $payment->setNotificationUrl($input['link_notificacao_api']);

            $payment->setShipping()->setAddress()->withParameters($input['endereco_comprador'], $input['numero_endereco_comprador'], $input['bairro_comprador'], $input['cep_comprador'], $input['cidade_comprador'], $input['estado_comprador'], $input['pais_comprador'], $input['complemento_comprador']);
            $payment->setShipping()->setCost()->withParameters(0.00);
            //$payment -> setShipping() -> setType() -> withParameters(\PagSeguro\Enum\Shipping\Type::SEDEX);

            try {
                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                \PagSeguro\Configuration\Configure::setAccountCredentials($input['mail_vendedor'], $input['token_vendedor']);
                \PagSeguro\Configuration\Configure::setEnvironment($input['environment']);

                //Get the crendentials and register the boleto payment
                $result = $payment->register(\PagSeguro\Configuration\Configure::getAccountCredentials());

                if ($input['paymentMethod'] == 'boleto') {
                    if ($this->setData($modelContasReceber->get('codloja'), $modelContasReceber->get('codcontareceber'), $modelContasReceber->get('documento'), $modelContasReceber->get('parcela'), $modelContasReceber->get('codcliente'), $result->getCode(), $input['paymentMethod'], $result->getPaymentLink())) {
                        $result = $response->withJson(['transaction' => ['paymentLink' => $result->getPaymentLink()]], 200);
                    }
                }

                if ($input['paymentMethod'] == 'creditCard') {
                    if ($this->setData($modelContasReceber->get('codloja'), $modelContasReceber->get('codcontareceber'), $modelContasReceber->get('documento'), $modelContasReceber->get('parcela'), $modelContasReceber->get('codcliente'), $result->getCode(), $input['paymentMethod'])) {
                        $result = $response->withJson(['transaction' => ['code' => $result->getCode()]], 200);
                    }
                }

                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

                return $result;

            } catch (\Exception $e) {

                $errors['errors'][] = $e->getMessage(); //simplexml_load_string($e -> getMessage());

                return $response->withJson($errors, 401);

            }

        }

    }

    /**
     * Grava no pedido de vendas os codigo de transação e link de boletos
     */
    private function setData($codloja, $codcontareceber, $documento, $parcela, $codcliente, $transactioncode, $methodpayment, $linkboleto = "")
    {

        if ($codcontareceber <= 0) {
            throw new \Exception("É necessário haver código de pedido de venda");
        }

        if ($codcliente <= 0) {
            throw new \Exception("É necessário haver código de pedido de venda");
        }

        if (strlen($transactioncode) <= 4) {
            throw new \Exception("codigo de transação não existe ou é inválido: " . $transactioncode);
        }

        if (strlen($methodpayment) <= 4) {
            throw new \Exception("é necessário informar o metodo de pagamento");
        }

        if ($methodpayment == 'boleto' && strlen($linkboleto) <= 10) {
            throw new \Exception("link do boleto não cumpre a quantidade certa de caracteres");
        }

        $contasReceberVO = new ContasReceberVO();
        $contasReceberVO->codloja = $codloja;
        $contasReceberVO->codcliente = $codcliente;
        $contasReceberVO->codcontareceber = $codcontareceber;
        $contasReceberVO->documento = $documento;
        $contasReceberVO->parcela = $parcela;
        $contasReceberVO->transactioncode = $transactioncode;
        $contasReceberVO->linkboleto = $linkboleto;
        $contasReceberVO->metodopagamento = $methodpayment;

        $modelContasReceber = new ContasReceber();

        $modelContasReceber->forceFieldsEmpty();
        $modelContasReceber->alterarDadosAMF($contasReceberVO);

        return true;

    }

    // Itens
    public function getListLancamentos(Request $request, Response $response, $args)
    {
        $vo = new LancamentosVO();
        $vo->codmodulo = $this->getVal($args, 'codmodulo');
        $vo->modulo = Lancamentos::MODULO_CONTAS_RECEBER;

        $model = new Lancamentos();
        $model->listToContas($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function saveLancamentos(Request $request, Response $response)
    {

        try {

            $vo = $this->prepareVO($request->getParsedBody(), new LancamentosVO);
            $vo->modulo = Lancamentos::MODULO_CONTAS_RECEBER;
            $vo->lote = Lancamentos::LOTE_AUTOMATICO;

            $model = new Lancamentos();
            $model->insertNewBlock($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.");
            return $response->withJson($data, 200);

        } catch (SequenceException $e) {

            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function duplicate(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $duplicaContaVO = $this->prepareVO($this->body, new DuplicaContaVO);

            $vo = new ContasReceberVO();
            $vo->codcontareceber = $this->getVal($args,'id');

            $model = new ContasReceber();
            $model->getAll($vo);

            $duplicaContaVO->contaVO = $this->prepareVO($model->result[0], new ContasReceberVO);

            $modelDuplicaConta = new DuplicaConta();
            $modelDuplicaConta->inserirDadosAMF($duplicaContaVO);

            $data = array('success' => true, 'msg' => "Conta duplicada com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    /**
     * Lista de produtos para API Angular
     */
    public function exportPlan(Request $request, Response $response, array $args = null)
    {

        try {

            $this->initApiValidations($request, $response, false);

            $vo = $this->prepareVO($this->json_parsed->filter_params, new ContasReceberFilterVO);

            $model = new ContasReceber();
            $model->listToDownloadPlan($vo);

            if ($model->countResults == 0) {
                throw new SequenceException("Não há registros para esta loja.");
            }

            return $this->getExcel($model->result, "contas-receber-sequenceweb-emp-{$this->lojaMain()}-loja-{$vo->codloja}.xls", "Contas Receber Sequence Web", "Contas Receber Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

    public function getBoletos(Request $request, Response $response, $args = null)
    {
        $vo = new RelacaoBoletosContasReceberVO();
        $vo->codcontareceber = $this->getVal($args, 'id');

        $model = new RelacaoBoletosContasReceber();
        $model->listarBoletosContasReceber($vo);

        return $response->withJson($model->result[0], 200);
    }

}

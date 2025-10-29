<?php

use Slim\Http\Request;
use Slim\Http\Response;

class LojasController extends Controller
{

    /* Lista lojas para API */
    public function lista($request, $response)
    {

        //$embaralhar = false;
        //$just_count = false;

        try {
            $this->initApiValidations($request, $response);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $lojasVO = new LojasVO();
            $lojasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $lojasVO->razao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "razao");

            //     inicia tratamento de cache para os servicos

            // havendo filtro, busca uma proxima vez com o fitro
            $lojasVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $lojasVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $lojasVO -> offset;
            $lojasVO->offset = $lojasVO->offset > 0 ? ($lojasVO->offset - 1) * $lojasVO->limite : 0;

            $lojas = new Lojas();
            $lojas->listToServices($lojasVO);

            //***** INSERIR IMAGENS E ARQUIVOS DENTRODE CADA LOJA
            //for ($i = 0; $i < getCounter($lojas->result); $i++) {

            if (!empty($lojasVO->codloja)) {

                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codloja = (int) $lojas->getItem(0, "codloja");
                $fotosCadastrosVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "imglimite");
                // trata valor propriedade de foto capa
                $fotosCadastrosVO->fotocapa = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "fotocapa"), 1);

                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->listToServices($fotosCadastrosVO);

                $lojas->result[0]->countimgs = $fotosCadastros->countResults;
                $lojas->result[0]->imgs = $fotosCadastros->result;
                $lojas->result[0]->schema = $lojas->getSchema();

                // checa gateway somente se for lojavirtual
                if ((int) $lojas->getItem(0, "modalidadelojavirtual") > 1) {

                    $gatewayPagamentoVO = new GatewayPagamentoVO();
                    $gatewayPagamentoVO->codloja = (int) $lojas->getItem(0, "codloja");

                    $gatewayPagamento = new GatewayPagamento();
                    $gatewayPagamento->listToServices($gatewayPagamentoVO);

                    $lojas->result[0]->gatewaypagamento = $gatewayPagamento->result;
                }

                /// SMTP

                $lojas->result[0]->schema = $lojas->getSchema();

                // Check .env SMTP Configuration
                if (empty($lojas->result[0]->host . $lojas->result[0]->port)) {

                    $lojas->result[0]->mecanismoemail = SMTP_MECHANISM;
                    $lojas->result[0]->host = SMTP_HOST;
                    $lojas->result[0]->username = SMTP_USER;
                    $lojas->result[0]->password = SMTP_PASS;
                    $lojas->result[0]->port = SMTP_PORT;
                    $lojas->result[0]->authentication = SMTP_AUTH;
                    $lojas->result[0]->secure = SMTP_SECURE;
                    $lojas->result[0]->emailremetente = SMTP_MAILFROM;

                }

            }

            $this->data = $this->paginations($lojas->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Lista dos registros para responder com json
     */
    public function data($request, $response)
    {

        /**
         * Listagem de dados
         */

        //$this -> getVal($body, 'email');
        $body = $request->getParsedBody();

        $modelVO = new LojasVO();
        $modelVO->codtabelagenerica = $this->getVal($body, 'id');

        $model = new Lojas();
        $model->listarDadosAMF($modelVO);

        //$result["draw"] = 1;
        $result["recordsTotal"] = $model->countResults;
        $result["recordsFiltered"] = $model->countResults;
        $result["success"] = true;
        $result["result"] = $model->result;

        return $response->withJson($result, 200);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new Lojas();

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
        $vo = new LojasVO();
        $vo->codloja = $this->getVal($args, 'id');

        $model = new Lojas();
        $model->listarDadosAMF($vo);

        $model->result[0]->countimgs = 0;

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codloja = (int) $model->getItem(0, "codloja");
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

        $model->result[0]->countfiles = 0;

        $filesVO = new FilesVO();
        $filesVO->codloja = (int) $model->getItem(0, "codloja");

        $files = new Files();
        $files->listToServices($filesVO);

        $model->result[0]->countfiles = $files->countResults;
        $model->result[0]->files = $files->result;

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new Lojas();
            $id = $model->insertNewStores($this->prepareVO($body, new LojasVO));

            $data = array('success' => true, 'msg' => "Loja cadastrada com sucesso.", 'id' => $id);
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
        $vo = new LojasVO();
        $vo->codloja = $id;

        $model = new Lojas();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new LojasVO();
                $vo->codloja = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Lojas();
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

                $vo = new LojasVO();
                $vo->codloja = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Lojas();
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
        $vo = new LojasVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "razao", "fantasia", "cnpj"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("id");
        }

        if (!is_null($request->getParam("typeorder")) && in_array($request->getParam("typeorder"), ["asc", "desc"])) {
            $vo->typeorder = $request->getParam("typeorder");
        } else {
            $vo->typeorder = "asc";
        }

        if (!is_null($request->getParam("razao"))) {
            $vo->razao = $request->getParam("razao");
        }

        if (!is_null($request->getParam("fantasia"))) {
            $vo->fantasia = $request->getParam("fantasia");
        }

        if (!is_null($request->getParam("cnpj"))) {
            $vo->cnpj = $request->getParam("cnpj");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codloja = $request->getParam("id");
        }

        if (!is_null($request->getParam("codloja"))) {
            $vo->codloja = $request->getParam("codloja");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    // Gateways Pagamento
    public function getListGatewayPagamento(Request $request, Response $response, $args = null)
    {
        $pages = 1;

        $vo = new GatewayPagamentoVO();
        $vo->codloja = $this->getVal($args, 'codloja');

        $model = new GatewayPagamento();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOneGatewayPagamento(Request $request, Response $response, $args)
    {
        $vo = new GatewayPagamentoVO();
        $vo->codloja = $this->getVal($args, "codloja");
        $vo->codgatewaypagamento = $this->getVal($args, "codgatewaypagamento");

        $model = new GatewayPagamento();
        $model->listarDadosAMF($vo);

        $model->set("urlwebhook", API_BASE_URL . base64_encode($model->getCodEmpresa()) . "/webhooks/gateways-pagamento/" . $model->get("codgatewaypagamento"));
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

    public function criarWebhooksGatewayPagamento(Request $request, Response $response, $args = null)
    {
        $vo = new GatewayPagamentoVO();
        $vo->codloja = $this->getVal($args, "codloja");
        $vo->codgatewaypagamento = $this->getVal($args, "codgatewaypagamento");

        $model = new GatewayPagamento();
        $model->listarDadosAMF($vo);

        try {

            $enviroment = $model->get("ambiente") == 1;
            $url = API_BASE_URL . base64_encode($model->getCodEmpresa()) . "/webhooks/gateways-pagamento/" . $this->getVal($args, "codgatewaypagamento");

            // Se for Glin cadastra os webhooks
            if ($model->get("codgateway") == GatewayPagamento::API_GLIN) {

                $webhook = new Pagamentos\libs\Glin\Webhook($model->get("usuario"), $model->get("senha"), $enviroment);
                $webhook->create($url);

                $data = array('success' => true, 'msg' => "Webhooks cadastrados com sucesso.");
                return $response->withJson($data, 200);

            } elseif ($model->get("codgateway") == GatewayPagamento::API_IPAG_GATEWAY) {

                $webhook = new Pagamentos\libs\Ipag\Webhook($model->get("usuario"), $model->get("senha"), $enviroment);

                // teste
                //$url = "https://goon.requestcatcher.com/test";

                $webhook->create($url);

                $data = array('success' => true, 'msg' => "Webhooks cadastrados com sucesso.");
                return $response->withJson($data, 200);

            } else {

                $data = ['success' => false, 'msg' => "Este gateway não possui a opção para criação dos webhooks"];
                return $response->withJson($data, 400);
            }

        } catch (GuzzleHttp\Exception\ClientException $e) {
            $data = ['success' => false, 'msg' => "Erro ao enviar os webhooks para a API: " . utf8_encode($e->getResponse()->getBody()->getContents())];
            return $response->withJson($data, 500);
        } catch (SequenceException $e) {
            $data = ['success' => false, 'msg' => "Erro ao conectar com a API para cadastrar os webhooks: " . $e->getMessage()];
            return $response->withJson($data, 500);
        }

    }

    public function excluirWebhooksGatewayPagamento(Request $request, Response $response, $args = null)
    {
        $vo = new GatewayPagamentoVO();
        $vo->codloja = $this->getVal($args, "codloja");
        $vo->codgatewaypagamento = $this->getVal($args, "codgatewaypagamento");

        $model = new GatewayPagamento();
        $model->listarDadosAMF($vo);

        // Se for Glin exclui o webhook

        try {

            $enviroment = $model->get("ambiente") == 1;

            if ($model->get("codgateway") == GatewayPagamento::API_GLIN) {

                $webhook = new Pagamentos\libs\Glin\Webhook($model->get("usuario"), $model->get("senha"), $enviroment);

                $webhook->delete($this->getVal($args, "codwebhook"));

                $data = array('success' => true, 'msg' => "Webhook excluído com sucesso.");
                return $response->withJson($data, 200);

            } elseif ($model->get("codgateway") == GatewayPagamento::API_IPAG_GATEWAY) {

                $webhook = new Pagamentos\libs\Ipag\Webhook($model->get("usuario"), $model->get("senha"), $enviroment);

                $webhook->delete($this->getVal($args, "codwebhook"));

                $data = array('success' => true, 'msg' => "Webhook excluído com sucesso.");
                return $response->withJson($data, 200);

            } else {
                $data = ['success' => false, 'msg' => "Este gateway não possui a opção para exclusão de webhooks"];
                return $response->withJson($data, 400);
            }

        } catch (GuzzleHttp\Exception\ClientException $e) {
            $data = ['success' => false, 'msg' => "Erro ao excluir os webhooks na a API: " . utf8_encode($e->getResponse()->getBody()->getContents())];
            return $response->withJson($data, 500);
        } catch (SequenceException $e) {
            $data = ['success' => false, 'msg' => "Erro ao conectar com a API para excluir o webhook: " . $e->getMessage()];
            return $response->withJson($data, 500);
        }

    }

    public function saveGatewayPagamento(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new GatewayPagamento();
            $id = $model->insertNew($this->prepareVO($body, new GatewayPagamentoVO));

            $data = array('success' => true, 'msg' => "Loja cadastrada com sucesso.", 'codloja' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeGatewayPagamento(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new GatewayPagamentoVO();
            $vo->codgatewaypagamento = $this->getVal($args, 'codgatewaypagamento');

            $model = new GatewayPagamento();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiGatewayPagamento(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new GatewayPagamentoVO();
                $vo->codgatewaypagamento = $this->getVal($item, 'codgatewaypagamento');

                $model = new GatewayPagamento();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function checkGatewayPagamento(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new GatewayPagamentoVO);

            // Define se o gateway trabalha em ambiente de teste ou produção
            $enviroment = ($vo->ambiente == 1);

            // Verifica o gateway
            switch ($vo->codgateway) {

                case GatewayPagamento::API_PARCELADOSUSA:
                    $auth = (new Pagamentos\libs\ParceladosUSA\Auth("", $enviroment))->login($vo->senha, $vo->usuario);
                    break;

                case GatewayPagamento::API_GLIN:
                    $order = (new Pagamentos\libs\Glin\Remittance($vo->usuario, $vo->senha, $enviroment))->paymentTerms(100);
                    break;

                case GatewayPagamento::API_PAGARME:
                    $order = (new Pagamentos\libs\Pagarme\Order($vo->usuario, $vo->senha))->getAll();
                    break;

                case GatewayPagamento::API_IPAG_GATEWAY:
                    $order = (new Pagamentos\libs\Ipag\Order($vo->usuario, $vo->senha, $enviroment))->get(1);
                    break;

                case GatewayPagamento::API_CAMBIO_REAL:
                    $order = (new Pagamentos\libs\Cambioreal\Payment($vo->usuario, $vo->senha, $enviroment))->get(1);
                    break;

                default:
                    throw new SequenceException("O gateway não está habilitado para transações.");
                    break;

            }

            return $response->withJson(['msg' => "As configurações utilizadas são válidas!"], 200);

        } catch (GuzzleHttp\Exception\ClientException $e) {

            $msg = trim(strip_tags($e->getResponse()->getBody()->getContents()));

            if (empty($msg)) {
                return $response->withJson($this->prepareErrorResponseToApi("Ocorreu uma falha na autenticação"), 400);
            } else {
                return $response->withJson($this->prepareErrorResponseToApi($msg), 400);
            }

        } catch (GuzzleHttp\Exception\ServerException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getResponse()->getBody()->getContents()), 500);
        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    // Gateways SMS
    public function getListGatewaySMS(Request $request, Response $response, $args = null)
    {
        $pages = 1;
        $vo = new GatewaySMSVO();
        $vo->codloja = $this->getVal($args, 'codloja');

        $model = new GatewaySMS();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOneGatewaySMS(Request $request, Response $response, $args = null)
    {
        $vo = new GatewaySMSVO();
        $vo->codloja = $this->getVal($args, 'codloja');
        $vo->codgatewaysms = $this->getVal($args, 'codgatewaysms');

        $model = new GatewaySMS();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveGatewaySms(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new GatewaySMS();
            $id = $model->insertNew($this->prepareVO($body, new GatewaySMSVO));

            $data = array('success' => true, 'msg' => "Loja cadastrada com sucesso.", 'codloja' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeGatewaySms(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new GatewaySMSVO();
            $vo->codgatewaysms = $this->getVal($args, 'codgatewaysms');

            $model = new GatewaySMS();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiGatewaySMS(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new GatewaySMSVO();
                $vo->codgatewaysms = $this->getVal($item, 'codgatewaysms');

                $model = new GatewaySMS();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // API Transportadora
    public function getListAPITransportadora(Request $request, Response $response, $args = null)
    {
        $pages = 1;

        $vo = new TransportadorasLojasVO();
        $vo->codloja = $this->getVal($args, 'codloja');

        $model = new TransportadorasLojas();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOneAPITransportadora(Request $request, Response $response, $args = null)
    {
        $vo = new TransportadorasLojasVO();
        $vo->codloja = $this->getVal($args, 'codloja');
        $vo->codtransportadoraloja = $this->getVal($args, 'codtransportadoraloja');

        $model = new TransportadorasLojas();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveAPITransportadora(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new TransportadorasLojas();
            $id = $model->insertNew($this->prepareVO($body, new TransportadorasLojasVO));

            $data = array('success' => true, 'msg' => "Loja cadastrada com sucesso.", 'codloja' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeAPITransportadora(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new TransportadorasLojasVO();
            $vo->codtransportadoraloja = $this->getVal($args, 'codtransportadoraloja');

            $model = new TransportadorasLojas();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiAPITransportadora(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new TransportadorasLojasVO();
                $vo->codtransportadoraloja = $this->getVal($item, 'codtransportadoraloja');

                $model = new TransportadorasLojas();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Marketplaces
    public function getListGatewayMarketplaces(Request $request, Response $response, $args = null)
    {

        $pages = 1;

        $vo = new GatewayMarketplaceVO();
        $vo->codloja = $this->getVal($args, 'codloja');

        // Filtros
        $vo->inativar = $request->getParam("inativar");
        $vo->codpermissaomarketplace = $request->getParam("codpermissaomarketplace");
        $vo->descricao = $request->getParam("descricao");

        $model = new GatewayMarketplace();
        $model->listarDadosAMF($vo);

        $result = [];

        foreach ($model->result as $item) {
            // Concessões
            $concessoesVO = new ConcessoesPermissoesMarketplaceVO();
            $concessoesVO->codgatewaymarketplace = $item->codgatewaymarketplace;

            $concessoesModel = new ConcessoesPermissoesMarketplace();
            $concessoesModel->listarDadosAMF($concessoesVO);

            $item->permissoes = $concessoesModel->result;

            array_push($result, $item);
        }

        return $response->withJson(["result" => $result, "pages" => $pages], 200);
    }

    public function getOneGatewayMarketplaces(Request $request, Response $response, $args = null)
    {
        $vo = new GatewayMarketplaceVO();
        $vo->codloja = $this->getVal($args, 'codloja');
        $vo->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

        $model = new GatewayMarketplace();
        $model->listarDadosAMF($vo);

        $categoriasVO = new CategoriasMarketPlacesVO();
        $categoriasVO->codloja = $this->getVal($args, 'codloja');
        $categoriasVO->codgatewaymarketplace = $model->get("codgatewaymarketplace");

        $categoriasModel = new CategoriasMarketPlaces();
        $categoriasModel->listarDadosAMF($categoriasVO);

        $model->set("categorias", $categoriasModel->result);

        // Concessões
        $concessoesVO = new ConcessoesPermissoesMarketplaceVO();
        $concessoesVO->codgatewaymarketplace = $vo->codgatewaymarketplace;

        $concessoesModel = new ConcessoesPermissoesMarketplace();
        $concessoesModel->listarDadosAMF($concessoesVO);

        $model->set("permissoes", $concessoesModel->result);

        return $response->withJson($model->result[0], 200);
    }

    public function saveGatewayMarketplaces(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $vo = $this->prepareVO($body, new GatewayMarketplaceVO());

            if ($vo->destinourl == GatewayMarketplace::destinourl_local) {
                $vo->urlbase = API_BASE_URL;
            }

            $model = new GatewayMarketplace();
            $codgatewaymarketplace = $model->insertNew($vo);

            // Concessões
            $concessoesVO = new ConcessoesPermissoesMarketplaceVO();
            $concessoesVO->codgatewaymarketplace = $codgatewaymarketplace;

            $concessoesModel = new ConcessoesPermissoesMarketplace();
            $concessoesModel->excluirPorMarketplace($concessoesVO);

            if (getCounter($vo->permissoes) > 0) {

                foreach ($vo->permissoes as $codpermissaomarketplace) {

                    $concessoesVO = new ConcessoesPermissoesMarketplaceVO();
                    $concessoesVO->codgatewaymarketplace = $codgatewaymarketplace;
                    $concessoesVO->codpermissaomarketplace = $codpermissaomarketplace;

                    $concessoesModel = new ConcessoesPermissoesMarketplace();
                    $concessoesModel->insertDados($concessoesVO);

                }
            }

            $data = array('success' => true, 'msg' => "Loja cadastrada com sucesso.", 'codloja' => $codgatewaymarketplace);

            if ($vo->api == GatewayMarketplace::api_blingv3) {
                $data['redirecturl'] = (new Marketplaces\libs\Blingv3\Auth())->getAuthorizeURL($vo->identifier, $vo->secret);
            }

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function removeGatewayMarketplaces(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new GatewayMarketplaceVO();
            $vo->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            $model = new GatewayMarketplace();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiGatewayMarketplaces(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new GatewayMarketplaceVO();
                $vo->codgatewaymarketplace = $this->getVal($item, 'codgatewaymarketplace');

                $model = new GatewayMarketplace();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Categorias Marketplace
    public function getListCategoriaMarketplace(Request $request, Response $response, $args = null)
    {
        $vo = new CategoriasMarketPlacesVO();
        $vo->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

        $model = new CategoriasMarketPlaces();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneCategoriaMarketplace(Request $request, Response $response, $args = null)
    {
        $vo = new CategoriasMarketPlacesVO();
        $vo->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');
        $vo->codcategoriamarketplace = $this->getVal($args, 'codcategoriamarketplace');

        $model = new CategoriasMarketPlaces();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    // Regras Frete
    public function getListRegrasFrete(Request $request, Response $response, $args = null)
    {

        $pages = 1;

        $vo = new RegrasFreteLojasVO();
        $vo->codloja = $this->getVal($args, 'codloja');

        $model = new RegrasFreteLojas();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOneRegrasFrete(Request $request, Response $response, $args = null)
    {
        $vo = new RegrasFreteLojasVO();
        $vo->codloja = $this->getVal($args, 'codloja');
        $vo->codregrafreteloja = $this->getVal($args, 'codregrafreteloja');

        $model = new RegrasFreteLojas();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveRegrasFrete(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new RegrasFreteLojas();
            $id = $model->insertNew($this->prepareVO($body, new RegrasFreteLojasVO));

            $data = array('success' => true, 'msg' => "Loja cadastrada com sucesso.", 'codloja' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeRegrasFrete(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new RegrasFreteLojasVO();
            $vo->codregrafreteloja = $this->getVal($args, 'codregrafreteloja');

            $model = new RegrasFreteLojas();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiRegrasFrete(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new RegrasFreteLojasVO();
                $vo->codregrafreteloja = $this->getVal($item, 'codregrafreteloja');

                $model = new RegrasFreteLojas();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function getPlanRegrasFrete(Request $request, Response $response, array $args = null)
    {
        try {
            $regrasFreteLojasVO = new RegrasFreteLojasVO();
            $regrasFreteLojasVO->codloja = $this->getVal($args, 'codloja');

            $regrasFreteLojas = new RegrasFreteLojas();
            $regrasFreteLojas->listToDownloadPlan($regrasFreteLojasVO);

            if ($regrasFreteLojas->countResults == 0) {
                throw new SequenceException("Não há registros de regra de frete para esta loja.");
            }

            return $this->getExcel($regrasFreteLojas->result, "regras-frete.xls", "Regras de frete", "Regras do frete X");
        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);
    }

    public function setPlanRegrasFrete(Request $request, Response $response, $args = null)
    {
        $file = $request->getUploadedFiles();

        if (in_array($file["xmlFileInput"][0]->getClientMediaType(), ["application/octet-stream", "application/vnd.ms-excel"])) {

            //$file = file_get_contents($file["file"]->file);
            $arrayExcel = (new ExcelImportClass($file["xmlFileInput"][0]->file, 1))->getRows();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            // Excluir resgistros da tranportadora
            $regrasFreteLojasVO = new RegrasFreteLojasVO();
            $regrasFreteLojasVO->codloja = $this->getVal($args, 'codloja');

            $regrasFreteLoja = new RegrasFreteLojas();
            $regrasFreteLoja->limparRegrasTransportadora($regrasFreteLojasVO);

            for ($i = 0; $i < (getCounter($arrayExcel) + 1); $i++) {

                /**
                 * Inicia do indice 1 pois o ZERO é o cabeçalho
                 */
                if ($i > 1) {

                    $regrasFreteLojasVO = new RegrasFreteLojasVO();
                    //$regrasFreteLojasVO->codregrafreteloja = $arrayExcel[$i][1];
                    $regrasFreteLojasVO->codloja = $this->getVal($args, 'codloja');

                    $regrasFreteLoja = new RegrasFreteLojas();
                    $regrasFreteLojasVO->codregrafreteloja = $regrasFreteLoja->inserirDadosAMF($regrasFreteLojasVO)->proximocodigo;

                    $regrasFreteLojasVO->descricao = TrataCaracteres::EncodingUTF8($arrayExcel[$i][1]);

                    // não havendo descrição, concluirá o laço
                    if (empty($regrasFreteLojasVO->descricao)) {
                        break;
                    }

                    $regrasFreteLojasVO->cepinicial = $arrayExcel[$i][2];
                    $regrasFreteLojasVO->cepfinal = $arrayExcel[$i][3];
                    $regrasFreteLojasVO->prazo = $arrayExcel[$i][4];
                    $regrasFreteLojasVO->peso = $arrayExcel[$i][5];
                    $regrasFreteLojasVO->valor = $arrayExcel[$i][6];
                    $regrasFreteLojasVO->ignorarprazoadicional = "false";
                    $regrasFreteLojasVO->opcaounica = "false";
                    $regrasFreteLojasVO->entregasabado = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $arrayExcel[$i][7], "true", "false"));
                    $regrasFreteLojasVO->codtransportadora = $arrayExcel[$i][8];
                    $regrasFreteLojasVO->valorminimo = $arrayExcel[$i][9];
                    $regrasFreteLojasVO->ofertacondicionada = $arrayExcel[$i][10];
                    $regrasFreteLojasVO->mensagem = TrataCaracteres::EncodingUTF8($arrayExcel[$i][11]);

                    //dd($regrasFreteLojasVO);

                    if (!empty($arrayExcel[$i][12])) {
                        $regrasFreteLojasVO->codestado = $regrasFreteLoja->row("estados", "sigla", $arrayExcel[$i][12])->get("codestado");
                    }

                    $regrasFreteLojasVO->inativar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $arrayExcel[$i][13], "true", "false"));

                    if (empty($regrasFreteLojasVO->descricao)) {
                        throw new SequenceException($arrayExcel[1][1] . " não pode estar vazia(o) na linha {$i} coluna 2 ");
                    }

                    if (empty($regrasFreteLojasVO->codestado)) {
                        //throw new SequenceException($arrayExcel[1][12] . " não pode estar vazia(o) na linha {$i} ");
                    }

                    $regrasFreteLoja->forceFieldsEmpty();
                    $regrasFreteLoja->alterarDadosAMF($regrasFreteLojasVO);
                }
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return array();

        } else {
            throw new SequenceException("Arquivo não identificado");
        }

    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {
            $body = $request->getParsedBody();

            $lojasVO = new LojasVO();
            $lojasVO->codloja = $this->getVal($args, 'id');

            $model = new Lojas();
            $model->listarDadosAMF($lojasVO);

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
                $obFotoCadastrosVO->codloja = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codloja, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();
                // dd($obFotoCadastrosVO);
                $obFotosCadastros->cadastraImgLogos($obFotoCadastrosVO);
            }

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function definirCapaImage(Request $request, Response $response, $args = null)
    {
        try {

            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codloja = $this->getVal($args, 'id');
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->definirImagemCapa($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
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

    public function checkDisparos(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $vo = new CheckSmtpVO();
            $vo->mecanismoemail = $this->getVal($body, "mecanismoemail");
            $vo->emaildestinatario = $this->getVal($body, "email");
            $vo->emailremetente = $this->getVal($body, "emailremetente");
            $vo->host = $this->getVal($body, "host");
            $vo->authentication = $this->getVal($body, "authentication");
            $vo->username = $this->getVal($body, "username");
            $vo->password = $this->getVal($body, "password");
            $vo->secure = $this->getVal($body, "secure");
            $vo->port = $this->getVal($body, "port");

            $result = (new CheckSmtp())->check($vo);

            if ($result[0]->status === "ok") {
                return $response->withJson(array('msg' => "Foi enviado um e-mail de confirmação para: {$vo->emaildestinatario}, Mecanismo: {$vo->mecanismoemail}, Método Seguro: {$vo->secure} "), 200);
            } else {
                return $response->withJson(array('msg' => $result[0]->msg), 400);
            }
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }
    }

    // Api Clients
    public function getListApiClients(Request $request, Response $response, $args = null)
    {
        $vo = new ApiClientsVO();
        $vo->codloja = $this->getVal($args, 'codloja');

        $model = new ApiClients();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => 1], 200);
    }

    public function getOneApiClients(Request $request, Response $response, $args = null)
    {
        $vo = new ApiClientsVO();
        $vo->codloja = $this->getVal($args, 'codloja');
        $vo->codapiclient = $this->getVal($args, 'codapiclient');

        $model = new ApiClients();
        $model->listarDadosAMF($vo);

        // Concessões
        $concessoesVO = new ConcessoesPermissoesApiVO();
        $concessoesVO->codapiclient = $vo->codapiclient;

        $concessoesModel = new ConcessoesPermissoesApi();
        $concessoesModel->listarDadosAMF($concessoesVO);

        $model->set("permissoes", $concessoesModel->result);

        return $response->withJson($model->result[0], 200);
    }

    public function saveApiClients(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ApiClients();
            $vo = $this->prepareVO($body, new ApiClientsVO());
            $codapiclient = $model->insertNew($vo);

            // Concessões
            $concessoesVO = new ConcessoesPermissoesApiVO();
            $concessoesVO->codapiclient = $codapiclient;

            $concessoesModel = new ConcessoesPermissoesApi();
            $concessoesModel->excluirPorApiClient($concessoesVO);

            if (getCounter($vo->permissoes) > 0) {
                foreach ($vo->permissoes as $codpermissaoapi) {

                    $concessoesVO = new ConcessoesPermissoesApiVO();
                    $concessoesVO->codapiclient = $codapiclient;
                    $concessoesVO->codpermissaoapi = $codpermissaoapi;

                    $concessoesModel = new ConcessoesPermissoesApi();
                    $concessoesModel->insertDados($concessoesVO);

                }
            }

            $data = array('success' => true, 'msg' => "Client cadastrado com sucesso.", 'codloja' => $codapiclient);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeApiClients(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ApiClientsVO();
            $vo->codapiclient = $this->getVal($args, 'codapiclient');

            $model = new ApiClients();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiApiClients(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ApiClientsVO();
                $vo->codapiclient = $this->getVal($item, 'codapiclient');

                $model = new ApiClients();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        try {
            $model = new Lojas();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, new LojasVO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new LojasVO, $currentPage);

            $model->listarDadosToApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new LojasVO();
            $vo->codloja = (int) $this->getVal($args, 'id');

            $model = new Lojas();
            $model->listarDadosToApi($vo);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            $model->result[0]->countimgs = 0;

            $fotosCadastrosVO = new FotosCadastrosVO();
            $fotosCadastrosVO->codloja = (int) $model->getItem(0, "codloja");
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

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }

    }

    public function getAllRegraFreteToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new RegrasFreteLojasVO();
            $model = new RegrasFreteLojas();

            $vo->codloja = (int) $this->getVal($args, 'id');

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, $vo))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new RegrasFreteLojasVO, $currentPage);
            $vo->codloja = (int) $this->getVal($args, 'id');

            $model->listarDadosToApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneRegraFreteToApi(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new RegrasFreteLojasVO();
            $vo->codloja = (int) $this->getVal($args, 'id');
            $vo->codregrafreteloja = (int) $this->getVal($args, 'codregrafrete');

            $model = new RegrasFreteLojas();
            $model->listarDadosToApi($vo);

            // Imagens
            $fotosCadastrosVO = new FotosCadastrosVO();
            $fotosCadastrosVO->codfornecedor = $model->get("codtransportadora");
            $fotosCadastros = new FotosCadastros();
            $fotosCadastros->listToServices($fotosCadastrosVO);

            $model->set("imgs", $fotosCadastros->result);
            $model->set("countimgs", $fotosCadastros->countResults);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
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

    public function replicarProdutosGatewayMarketplaces(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codloja = $this->getVal($args, 'codloja');
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'codgatewaymarketplace');

            $gatewayMarketplace = new GatewayMarketplace();
            $rows = $gatewayMarketplace->replicarProdutos($gatewayMarketplaceVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('msg' => "Produtos atribuídos para este gateway."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

}

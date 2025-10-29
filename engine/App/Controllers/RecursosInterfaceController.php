<?php

use Slim\Http\Request;
use Slim\Http\Response;

class RecursosInterfaceController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new RecursosInterface();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new RecursosInterfaceVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "nomerota", "descricao"];
        $model->listarDadosAMF($this->setVO($request, new RecursosInterfaceVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new RecursosInterfaceVO();
        $vo->codrecursointerface = $this->getVal($args, 'id');

        $model = new RecursosInterface();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new RecursosInterfaceVO);

            $this->validator->addField($vo->tipoacao, "Tipo de Ação")->required();
            $this->validator->addField($vo->nomerota, "Nome de Rota")->required();
            $this->validator->addField($vo->descricao, "Descrição")->required();
            $this->validator->validateAll();

            $model = new RecursosInterface();
            $vo = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $vo->codrecursointerface);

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

    private function removeItem($id)
    {
        $vo = new RecursosInterfaceVO();
        $vo->codrecursointerface = $id;

        $model = new RecursosInterface();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new RecursosInterfaceVO();
                $vo->codrecursointerface = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new RecursosInterface();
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

                $vo = new RecursosInterfaceVO();
                $vo->codrecursointerface = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new RecursosInterface();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function getActions(Request $request, Response $response, $args)
    {

        try {

            $vo = new RecursosInterfaceVO();
            $vo->nomerota = $this->getVal($args, "nomerota");

            $vo->mandatoryProp(array("nomerota"));

            $model = new RecursosInterface();
            $model->listarDadosAMF($vo);

            return $response->withJson(["result" => $model->result], 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    public function actionExecute(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        $body = $request->getParsedBody();

        try {

            $vo = new RecursosInterfaceVO();
            $vo->codrecursointerface = $this->getVal($args, "id");
            $msg = "Ação executada com sucesso.";

            if ($vo->codrecursointerface == 1) {

                function fastCurl($url, $content, $header = [])
                {

                    try {

                        $options = [];

                        $header = array_merge(["Content-Type" => "application/json"], $header);
                        $options["headers"] = $header;

                        if (!empty($content)) {
                            $options["body"] = json_encode($content);
                        }

                        $client = new GuzzleHttp\Client();
                        $result = $client->request("POST", $url, $options);
                        return json_decode($result->getBody()->getContents());

                    } catch (GuzzleHttp\Exception\ClientException $e) {
                        throw new SequenceException("Client: " . $e->getMessage());
                    } catch (GuzzleHttp\Exception\ServerException $e) {
                        throw new SequenceException("Server: " . $e->getResponse()->getBody()->getContents());
                    }
                }

                function getCredential($content)
                {
                    return fastCurl("https://apihml.eletronseguros.com.br/token/login", ["email" => 'paulogehlenn@gmail.com', "senha" => 'Eletro@solar!']);
                }

                function sendSeguro($context, $content)
                {

                    $lojasVO = new LojasVO();
                    $lojasVO->codloja = $context->getVal($content["body"], "codloja");

                    $loja = new Lojas();
                    $loja->listToServices($lojasVO);

                    $credential = getCredential($content);
                    $header["Authorization"] = "Bearer " . $credential->userCredentials->token;

                    $pedido = (new PedidoVendas())->rows("pedidovendas", "codpedidovenda", $context->getVal($content["body"], "codpedidovenda"));
                    //$cliente = (new Cadastros())->rows("cadastros", "codcadastro", $pedido->get("codcliente"));

                    $content = $pedido->get("observacoes");
                    $data_value = $context->textToArray($content);

                    //dd($data_value);

                    $payload = [];
                    $payload["valorProjeto"] = $data_value["_valor-do-projeto"];
                    $payload["anosContrato"] = $data_value["_ano-de-cobertura"];
                    $payload["codigoParcela"] = $data_value["_codigo-do-parcelamento"];

                    $payload["nomeClienteFinal"] = $data_value["_nome"];
                    $payload["cpfCnpjClienteFinal"] = $data_value["_cpfcnpj"];
                    $payload["emailClienteFinal"] = $data_value["_e-mail"];
                    $payload["telefoneCelularClienteFinal"] = $data_value["_fone"];
                    
                    $payload["dataInicioCobertura"] = "2023-11-16T18:58:03.012Z";
                    $payload["cepLocalInstalacao"] = $data_value["_cep-uc"];
                    $payload["ruaLocalInstalacao"] = $data_value["_endereco-uc"];
                    $payload["numeroLocalInstalacao"] = $data_value["_numero-uc"];
                    $payload["bairroLocalInstalacao"] = $data_value["_bairro-uc"];
                    $payload["cidadeLocalInstalacao"] = $data_value["_cidade-uc"];
                    $payload["estadoLocalInstalacao"] = $data_value["_estado-uc"];
                    $payload["anoInstalacaoSistema"] = 2024;
                    $payload["marcaModulos"] = $data_value["_modelo-painel"];
                    $payload["marcaInversor"] = $data_value["_modelo-inversor"];
                    $payload["tipoSeguro"] = 12;
                    $payload["numeroNotaFiscal"] = "123456";
                    $payload["bancoRazaoSocial"] = null;
                    $payload["cnpjBanco"] = null;
                    $payload["codigoCupom"] = null;
                    // $payload["nomeIntegrador"] = $loja->getItemNew("razao");
                    // $payload["cpfCnpjIntegrador"] = $loja->getItemNew("cnpj");
                    // $payload["emailIntegrador"] = $loja->getItemNew("email");
                    // $payload["telefoneCelularintegrador"] = $loja->getItemNew("fone");
                    // $payload["cepIntegrador"] = $loja->getItemNew("cep");
                    // $payload["ruaIntegrador"] = $loja->getItemNew("endereco");
                    // $payload["numeroIntegrador"] = $loja->getItemNew("numero");
                    // $payload["bairroIntegrador"] = $loja->getItemNew("bairro");
                    // $payload["cidadeIntegrador"] = $loja->getItemNew("cidade");
                    // $payload["estadoIntegrador"] = $loja->getItemNew("sigla");

                    $payload["nomeIntegrador"] = "Isabelly Louise Galvão";
                    $payload["cpfCnpjIntegrador"] = "210.143.286-24";
                    $payload["emailIntegrador"] = "isabelly_louise_galvao@startingfitness.com.br";
                    $payload["telefoneCelularintegrador"] = "(21)99623-3566";
                    $payload["cepIntegrador"] = "25250-593";
                    $payload["ruaIntegrador"] = "Travessa Geraldo Borges";
                    $payload["numeroIntegrador"] = "355";
                    $payload["bairroIntegrador"] = "Lebron";
                    $payload["cidadeIntegrador"] = "Duque de Caxias";
                    $payload["estadoIntegrador"] = "RJ";

                    $payload["localInstalacao"] = $data_value["_local-de-instalacao"];
                    $payload["tipoEstrutura"] = $data_value["_tipo-de-estrutura"];

                    //dd(json_encode($payload));

                    return fastCurl("https://apihml.eletronseguros.com.br/seguro-painel-solar/emitir-parceiro", $payload, $header);

                }

                $result = sendSeguro($this, $body);

                if ($result->success) {
                    $msg = $result->data;
                } else {
                    throw new SequenceException($result->data);
                }

            }

            return $response->withJson(array('msg' => $msg), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

}

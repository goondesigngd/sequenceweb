<?php

use Slim\Http\Request;
use Slim\Http\Response;

class BoletosController extends Controller
{

    /* Lista Boleto para API */
    public function getBoleto(Request $request, Response $response)
    {

        try {

            $this->initApiValidations($request, $response);
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * É necessário gerar um contas a receber antes de emitir um boleto.
             */
            $contasReceberVO = new ContasReceberVO();
            $contasReceberVO->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
            $contasReceberVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $contasReceberVO->documento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "documento");
            $contasReceberVO->valorconta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "valorconta");
            $contasReceberVO->nossonumero = $this->getObjectElementByProperty($this->json_parsed->filter_params, "nossonumero");
            $contasReceberVO->observacoes = $this->getObjectElementByProperty($this->json_parsed->filter_params, "observacoes");
            // API
            $contasReceberVO->origem = 4;

            // Gerar como HTML string
            $contasReceber = new ContasReceber();
            return $response->write($contasReceber->generateBoleto($contasReceberVO));

            // Gerar como PDF. Não está funcinando bem com PDF
            // As margens  ficam fora da área
            // $pdf = new GeradorDePdf("Boleto Bancário");
            // $pdf->escreverPagina($boleto->getOutput(), null, null, null);

            // return $this->printReport($response, $pdf->renderizar());

        } catch (SequenceException $e) {

            return $response->write($e->getMessage());

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new Boletos();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new BoletosFilterVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "loja", "banco", "cadastro", "datageracao"];
        $model->listarDadosAMF($this->setVO($request, new BoletosFilterVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valorboletototal" => $totalData->valorboletototal
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new BoletosFilterVO();
        $vo->codboleto = $this->getVal($args, 'id');
        
        $model = new Boletos();
        $model->listarDadosAMF($vo);

        // Contas
        $relacaoVO = new RelacaoBoletosContasReceberVO();
        $relacaoVO->codboleto = $vo->codboleto;
        $relacaoModel = new RelacaoBoletosContasReceber();
        $relacaoModel->listarDadosAMF($relacaoVO);
        $model->set("contas", $relacaoModel->result);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $this->initControllers($request, $response);
        
        try {
            $vo = $this->prepareVO($this->body, new BoletosVO);

            $this->validator->validateAllByConfig($vo, "boletos", (empty($vo->codboleto) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new Boletos();
            $id = $model->insertNew($vo);

            $data = ['success' => true, 'msg' => "Boleto cadastrado com sucesso.", 'id' => $id];
        } catch (SequenceException $e) {
            $data = ['success' => false, 'msg' => $e->getMessage()];
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args = null) {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(['msg' => "Registro excluído com sucesso."], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null) {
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

    private function removeItem($id) {
        $vo = new BoletosVO();
        $vo->codboleto = $id;

        $model = new Boletos();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new BoletosVO();
                $vo->codboleto = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Boletos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros ativados com sucesso."], 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new BoletosVO();
                $vo->codboleto = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Boletos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros inativados com sucesso."], 200);
    }

    public function enviarParaBanco(Request $request, Response $response, $args = []) {
        $this->initControllers($request, $response);
        
        try {
            $vo = new BoletosFilterVO();
            $vo->codboleto = $this->getVal($args, "id");
            $model = new Boletos();
            $model->listarDadosAMF($vo);

            if(empty($model->get("codgatewaypagamento"))) {
                throw new SequenceException("Não foi possível enviar o boleto, pois não existe gateway de pagamento vinculado ao boleto");
            }

            if(!empty($model->get("nossonumero"))) {
                throw new SequenceException("Não foi possível enviar o boleto, pois já existe número do banco vinculado ao boleto");
            }

            if(strtotime($model->get("datavencimento")) < strtotime(date("Y-m-d")) ) {
                throw new SequenceException("Não foi possível enviar o boleto, pois sua data de vencimento é menor que a data atual");
            }

            // Obter informações do gateway
            $gatewayVO = new GatewayPagamentoVO();
            $gatewayVO->codgatewaypagamento = $model->get("codgatewaypagamento");
            $gatewayModel = new GatewayPagamento();
            $gatewayModel->listarDadosAMF($gatewayVO);

            if(empty($gatewayModel->result)) {
                throw new SequenceException("Não foi possível enviar o boleto, pois o gateway de pagamento não localizado");
            }

            // Obter informações do cliente
            $cadastroVO = new CadastrosVO();
            $cadastroVO->codcadastro = $model->get("codcadastro");
            $cadastroModel = new Cadastros();
            $cadastroModel->listarDadosApi($cadastroVO);

            if(empty($cadastroModel->result)) {
                throw new SequenceException("Não foi possível enviar o boleto, pois o cadastro do cliente não foi localizado");
            }

            // Obtém informações de endereço
            $enderecoVO = new EnderecosVO();
            $enderecoVO->codcadastro = $model->get("codcadastro");
            $enderecoModel = new Enderecos();
            $enderecoModel->listarDadosToApi($enderecoVO);

            if(empty($enderecoModel->result)) {
                throw new SequenceException("Não foi possível enviar o boleto, pois o endereço do cliente não foi localizado");
            }

            // Obtém informações de contato
            $formaContatoVO = new FormasContatosVO();
            $formaContatoVO->codcadastro = $model->get("codcadastro");
            $formaContatoModel = new FormasContatos();
            $formaContatoModel->listarDadosAMF($formaContatoVO);

            // Cria os adapters
            $adapter = new Pagamentos\adapters\BoletoAdapter();
            $retornoAdapter = new Pagamentos\adapters\RetornoBoletoAdapter();

            // Cria as models da integração
            $cliente = new Pagamentos\models\Cliente($cadastroModel->get("codcadastro"), $cadastroModel->get("nome"), $cadastroModel->get("tipopessoa"), (($cadastroModel->get("tipopessoa") == 1) ? $cadastroModel->get("cpf") : $cadastroModel->get("cnpj")), $formaContatoModel->get("telefone"), $formaContatoModel->get("email"));
            $endereco = new Pagamentos\models\Endereco($enderecoModel->get("endereco"), $enderecoModel->get("numero"), $enderecoModel->get("complemento"), $enderecoModel->get("bairro"), $enderecoModel->get("cidade"), $enderecoModel->get("uf"), $enderecoModel->get("pais"), $enderecoModel->get("cep"), null);
            
            $boleto = new Pagamentos\models\Boleto($model->get("id"), $model->get("seunumero"), $model->get("valorboleto"), $model->get("datavencimento"), $model->get("quantidadediascancelamento"), $cliente, $endereco, $model->get("mensagem"), $model->get("tipomulta"), $model->get("percmulta"), $model->get("valormulta"), $model->get("tipomora"), $model->get("percmora"), $model->get("valormora"));

            switch ($gatewayModel->get("codgateway")) {

                case GatewayPagamento::API_BANCO_INTER:

                    $cert = "";
                    $sslKey = "";

                    // Obter arquivos do gateway
                    $filesVO = new FilesVO();
                    $filesVO->codgatewaypagamento = $gatewayVO->codgatewaypagamento;
                    $files = new Files();
                    $files->listToServices($filesVO);
        
                    if(empty($files->result)) {
                        throw new SequenceException("Não foi possível enviar o boleto, pois o gateway de pagamento não possui certificados vinculados");
                    }

                    foreach($files->result as $file) {

                        if($file->tipo == "crt") {
                            $cert = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $file->link;
                        }

                        if($file->tipo == "key") {
                            $sslKey = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $file->link;
                        }

                    }
        
                    if(empty($cert)) {
                        throw new SequenceException("Não foi possível enviar o boleto, pois o gateway de pagamento não possui certificado vinculado");
                    }
        
                    if(empty($sslKey)) {
                        throw new SequenceException("Não foi possível enviar o boleto, pois o gateway de pagamento não possui arquivo de chave SSL vinculado");
                    }

                    $auth = (new Pagamentos\libs\BancoInter\Auth("", $cert, $sslKey))->login($gatewayModel->get("usuario"), $gatewayModel->get("senha"));
                    $bill = (new Pagamentos\libs\BancoInter\Bill($auth->access_token, $cert, $sslKey))->create($adapter->toBancoInter($boleto));
                    $retorno = $retornoAdapter->fromBancoInter($bill);
                    break;
    
                default:

                    throw new SequenceException("Não foi possível enviar o boleto, pois o gateway não está habilitado para envio de boletos.");
                    break;
    
            }

            // Atualiza o boleto com o nosso número, código de barras e linha digitável
            $vo = new BoletosVO();
            $vo->codboleto = (int) $this->getVal($args, "id");

            if ($retorno->getId()) {
                $vo->seunumero = $retorno->getId();
            }

            if ($retorno->getNossoNumero()) {
                $vo->nossonumero = $retorno->getNossoNumero();
            }

            if ($retorno->getCodigoBarras()) {
                $vo->codigobarras = $retorno->getCodigoBarras();
            }

            if ($retorno->getLinhaDigitavel()) {
                $vo->linhadigitavel = $retorno->getLinhaDigitavel();
            }

            $model = new Boletos();
            $model->forceFieldsEmpty(false);
            $newModel = $model->alterarDados($vo);

        } catch (GuzzleHttp\Exception\ClientException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getResponse()->getBody()->getContents()], 400);
        } catch (GuzzleHttp\Exception\ServerException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getResponse()->getBody()->getContents()], 500);
        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 500);
        }

        return $response->withJson(['success' => true, 'msg' => "Boleto enviado para o banco com sucesso."], 200);
    }

    public function download(Request $request, Response $response, $args = []) {
        $this->initControllers($request, $response);
        
        try {
            $vo = new BoletosFilterVO();
            $vo->codboleto = $this->getVal($args, "id");
            $model = new Boletos();
            $model->listarDadosAMF($vo);

            if(empty($model->get("nossonumero"))) {
                throw new SequenceException("Não foi possível gerar o PDF do boleto, pois não existe número do banco vinculado à ele");
            }

            if(empty($model->get("codgatewaypagamento"))) {
                // Impressão manual
                throw new SequenceException("Não foi possível gerar o PDF do boleto, pois o sequence não está habilitado para efetuar a geração manual dos PDFs de boleto");
            } else {
                // Obter informações do gateway
                $gatewayVO = new GatewayPagamentoVO();
                $gatewayVO->codgatewaypagamento = $model->get("codgatewaypagamento");
                $gatewayModel = new GatewayPagamento();
                $gatewayModel->listarDadosAMF($gatewayVO);
    
                if(empty($gatewayModel->result)) {
                    throw new SequenceException("Não foi possível gerar o PDF do boleto, pois gateway de pagamento não foi localizado");
                }

                switch ($gatewayModel->get("codgateway")) {

                    case GatewayPagamento::API_BANCO_INTER:

                        $cert = "";
                        $sslKey = "";
    
                        // Obter arquivos do gateway
                        $filesVO = new FilesVO();
                        $filesVO->codgatewaypagamento = $gatewayVO->codgatewaypagamento;
                        $files = new Files();
                        $files->listToServices($filesVO);
            
                        if(empty($files->result)) {
                            throw new SequenceException("Não foi possível enviar o boleto, pois o gateway de pagamento não possui certificados vinculados");
                        }
    
                        foreach($files->result as $file) {
    
                            if($file->tipo == "crt") {
                                $cert = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $file->link;
                            }
    
                            if($file->tipo == "key") {
                                $sslKey = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $file->link;
                            }
    
                        }
            
                        if(empty($cert)) {
                            throw new SequenceException("Não foi possível enviar o boleto, pois o gateway de pagamento não possui certificado vinculado");
                        }
            
                        if(empty($sslKey)) {
                            throw new SequenceException("Não foi possível enviar o boleto, pois o gateway de pagamento não possui arquivo de chave SSL vinculado");
                        }

                        $auth = (new Pagamentos\libs\BancoInter\Auth("", $cert, $sslKey))->login($gatewayModel->get("usuario"), $gatewayModel->get("senha"));
                        $bill = (new Pagamentos\libs\BancoInter\Bill($auth->access_token, $cert, $sslKey))->get($model->get("nossonumero"));

                        $pdfContent = base64_decode($bill->pdf);
                        break;
        
                    default:
                        throw new SequenceException("Não foi possível gerar o PDF do boleto, pois o gateway não está habilitado para consulta de PDF do boleto.");
                        break;
        
                }
            }
            
            // Escreve o PDF na response e retorna
            $response->write($pdfContent);
            return $response->withHeader('Content-Type', 'application/pdf');

        } catch (GuzzleHttp\Exception\ClientException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getResponse()->getBody()->getContents()], 400);
        } catch (GuzzleHttp\Exception\ServerException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getResponse()->getBody()->getContents()], 500);
        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 500);
        }
    }

}

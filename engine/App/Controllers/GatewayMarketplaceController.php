<?php

use Marketplaces\libs\Mercadolivre\meli\Meli;
use Slim\Http\Request;
use Slim\Http\Response;

class GatewayMarketplaceController extends Controller
{

    public function authMP(Request $request, Response $response, array $args)
    {

        $this->initApiValidations($request, $response);
        $this->authStore($this->getVal($args, 'lg'), true);

        $gatewayMarketplaceVO = new GatewayMarketplaceVO();
        $gatewayMarketplaceVO->codloja = $this->getVal($args, 'codloja');
        $gatewayMarketplaceVO->api = GatewayMarketplace::api_mercadolivre;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listToServices($gatewayMarketplaceVO);

        $return = "Gateway não disponível";
        $redirectURI = Helpers::getRoute("authMP", array("lg" => Helpers::storeEncoded(), "codloja" => $gatewayMarketplaceVO->codloja));
        //"http://localhost/ProjetosZend/sequenceweb/mp-auth/134/1000";

        if (getCounter($gatewayMarketplace->result)) {

            // Havendo token solicita autorixação
            // if (empty($gatewayMarketplace->get("token"))) {

            //     $return = "Token {$gatewayMarketplace->get("token")} já autorizado.";

            // } else {

            /**
             * 1º Autenticação
             */
            $meli = new Meli($gatewayMarketplace->get("identifier"), $gatewayMarketplace->get("secret"));

            /**
             * 2º Havendo código de autorização do APP do ML.
             */
            if (!is_null($request->getParam("code"))) {

                $user = $meli->authorize($request->getParam("code"), $redirectURI);

                $gatewayMarketplaceVO = new GatewayMarketplaceVO();
                $gatewayMarketplaceVO->codgatewaymarketplace = $gatewayMarketplace->get("codgatewaymarketplace");
                $gatewayMarketplaceVO->token = $this->getVal((array) $user['body'], 'access_token');
                $gatewayMarketplaceVO->refreshtoken = serialize($user['body']);

                $gatewayMarketplaceToken = new GatewayMarketplace();
                $gatewayMarketplaceToken->setTokenML($gatewayMarketplaceVO);

                $return = "Token Cadastrado: {$gatewayMarketplaceVO->token} <br/>";
                $return .= "Refresh Token Cadastrado: {$gatewayMarketplaceVO->refreshtoken} <br/>";
                $return .= "Expira em: " . date("d-m-Y", $user['body']->expires_in + time() + 1) . "<br/>";

                $return .= "App autorizado";

            } else {

                /**
                 * 3º Redirect para liberação do APP do MP
                 */

                $return = '<a href="' . $meli->getAuthUrl($redirectURI, Meli::$AUTH_URL['MLB']) . '">Login using MercadoLibre oAuth 2.0</a>';

            }
        }
        //}

        return $return;

    }

    public function webhookStatusPedidoVendas(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            // Se o webhook não for situacao_pedido, ignora
            if ($this->body["tipo"] != "situacao_pedido") {
                // Retorna um 200 para o webhook parar de notificar
                return $response->withJson([
                    'success' => false,
                    'msg' => "Importação não realizada pois o webhook enviado não é oo correspondente à esta ação",
                ], 200);
            }

            // Se o status não é o definido para importação, interrompe o processo
            if ($this->getValParamForceFalse("statuspadraoimportacaopedido", false) != $this->body["dados"]["situacao"]) {
                // Retorna um 200 para o webhook parar de notificar
                return $response->withJson([
                    'success' => false,
                    'msg' => "Importação não realizada pois o pedido notificado não pertence ao status para importação",
                ], 200);
            }

            // Verifica se o pedido já foi importado
            $pedidoVendasVO = new PedidoVendasFilterVO();
            $pedidoVendasVO->idexterno = $this->body["dados"]["idVendaTiny"];
            $pedidoVendasModel = new PedidoVendas();
            $pedidoVendasModel->listarDadosAMF($pedidoVendasVO);

            if (!empty($pedidoVendasModel->result)) {
                // Retorna um 200 para o webhook parar de notificar
                return $response->withJson([
                    'success' => false,
                    'msg' => "Importação não realizada pois o pedido notificado já foi importado",
                ], 200);
            }

            $gatewayMarketplaceVO = new GatewayMarketplaceVO();
            $gatewayMarketplaceVO->codgatewaymarketplace = $this->getVal($args, 'id');

            $pedidoVendasVO = new PedidoVendasVO();
            $pedidoVendasVO->idexterno = $this->body["dados"]["idVendaTiny"];

            (new GatewayMarketplace())->importFromWebhook($gatewayMarketplaceVO, $pedidoVendasVO);

            return $response->withJson(['success' => true, 'msg' => "Importação realizada com sucesso"], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => "Não foi possível executar a ação. " . $e->getMessage()], 400);
        }
    }

    public function webhookEstoque(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {
            $data = json_decode($this->body["data"]);

            foreach ($data->retorno->estoques as $movimentacao) {
                $vo = new ProdutosVO();
                $vo->referencia = $movimentacao->estoque->codigo;
                $model = new Produtos();
                $model->listarDadosAMF($vo);

                if (!empty($model->result)) {

                    $saldoEstoque = (float) $movimentacao->estoque->estoqueAtual;

                    if ($saldoEstoque != (float) (empty($model->get("saldoestoquevirtual")) ? 0 : $model->get("saldoestoquevirtual"))) {

                        $estoqueModel = new Estoques();

                        $estoqueModel->movimentarEstoqueVirtualBalanco(
                            $model->get("codproduto"),
                            $saldoEstoque,
                            Estoques::ORIGEM_ACERTO_ESTOQUE,
                            "Movimento de balanço de produto por webhook de estoque",
                            $model->get("codloja"),
                            $model->get("codfornecedor")
                        );

                    }

                }
            }

            return $response->withJson(['success' => true, 'msg' => "Atualização realizada com sucesso"], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => "Não foi possível executar a ação. " . $e->getMessage()], 400);
        }

    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {

        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $vo = new GatewayMarketplaceVO();
        $vo->codloja = (int) $this->getVal($args, 'id');

        if (empty($vo->codloja)) {
            return $response->withJson($this->prepareErrorResponseToApi("Informe o código da loja."), 400);
        }

        $model = new GatewayMarketplace();
        $total = $model->countDataToApi($this->setVOForCountToApi($request, $vo))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, $vo, $currentPage);

        $model->listToApi($vo);

        if (getCounter($model->result) == 0) {
            return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
        }

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {

        $vo = new GatewayMarketplaceVO();
        $vo->codloja = (int) $this->getVal($args, 'id');
        $vo->codgatewaymarketplace = (int) $this->getVal($args, 'codgatewaymarketplace');

        if (empty($vo->codloja)) {
            return $response->withJson($this->prepareErrorResponseToApi("Informe o código da loja"), 400);
        }

        if (empty($vo->codgatewaymarketplace)) {
            return $response->withJson($this->prepareErrorResponseToApi("Informe o código do gateway"), 400);
        }

        $model = new GatewayMarketplace();
        $model->listToApi($vo);

        if (getCounter($model->result) == 0) {
            return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
        }

        return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

    }

    public function webhookBlingAuth(Request $request, Response $response, $args)
    {

        $vo = new GatewayMarketplaceVO();
        $vo->codgatewaymarketplace = $this->getVal($args, 'id');

        $vo->mandatoryProp(array("codgatewaymarketplace"));

        $gatewayMarketplace = (new GatewayMarketplace())->rows("gatewaymarketplace", "codgatewaymarketplace", $vo->codgatewaymarketplace);

        $auth = new Marketplaces\libs\Blingv3\Auth();
        $token = $auth->getToken($gatewayMarketplace->get("identifier"), $gatewayMarketplace->get("secret"), $request->getParam("code"));

        $gatewayMarketplaceVO = new GatewayMarketplaceVO();
        $gatewayMarketplaceVO->codloja = $gatewayMarketplace->get("codloja");
        $gatewayMarketplaceVO->codgatewaymarketplace = $vo->codgatewaymarketplace;
        $gatewayMarketplaceVO->token = base64_encode($token);

        $model = new GatewayMarketplace();
        $model->forceFieldsEmpty();
        $model->insertNew($gatewayMarketplaceVO);

        echo "<script>window.close();</script>";
    }

}

<?php

use Slim\Http\Request;
use Slim\Http\Response;

class RelacaoEtapasPedidosController extends Controller
{

    /**
     * Add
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
             * Atribuindo valores ao aobjeto VO
             */

            for ($i = 0; $i < getCounter($this->json_parsed->stages); $i++) {

                $relacaoEtapasPedidosVO = new RelacaoEtapasPedidosVO();
                $relacaoEtapasPedidosVO->codpedidovenda = $this->getObjectElementByProperty($this->json_parsed->stages[$i], "codpedidovenda");
                $relacaoEtapasPedidosVO->codetapapedido = $this->getObjectElementByProperty($this->json_parsed->stages[$i], "codetapapedido");

                $statusexterno = $this->getObjectElementByProperty($this->json_parsed->stages[$i], "statusexterno");

                $referenciapedido = $this->getObjectElementByProperty($this->json_parsed->stages[$i], "referenciapedido");

                if (!empty($statusexterno)) {

                    /**
                     * Resgata a etapa apartir do status externo vindo da notificação do Gateway
                     */
                    $etapasPedidosVO = new EtapasPedidosVO();
                    $etapasPedidosVO->statusexterno = $statusexterno;

                    $modelEtapasPedidos = new EtapasPedidos();
                    $modelEtapasPedidos->listToServices($etapasPedidosVO);

                    if (getCounter($modelEtapasPedidos->result) == 0) {
                        throw new SequenceException("Não existe Etapa de Pedido para o status externo: {$statusexterno} ");
                    }

                    $relacaoEtapasPedidosVO->codetapapedido = $modelEtapasPedidos->get('codetapapedido');
                }

                // refernecia do pedido oriundo da API
                if (!empty($referenciapedido)) {
                    $pedidovendas = $this->row("pedidovendas", "referencia", trim($referenciapedido));
                    $relacaoEtapasPedidosVO->codpedidovenda = $pedidovendas->get("codpedidovenda");
                }

                $relacaoEtapasPedidosVO->mandatoryProp(array('codetapapedido'));

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                if ($this->getSearchedOptions("e-false-f", $this->getObjectElementByProperty($this->json_parsed->stages[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho
                    $modelRelacaoEtapasPedidos = new RelacaoEtapasPedidos();
                    $modelRelacaoEtapasPedidos->deletarDadosAMF($relacaoEtapasPedidosVO);

                    if (!isset($arrInf[$modelRelacaoEtapasPedidos->lastOperation])) {
                        $arrInf[$modelRelacaoEtapasPedidos->lastOperation] = 0;
                    }
                    $arrInf[$modelRelacaoEtapasPedidos->lastOperation]++;

                } else {

                    $obQuery = new QueryManager();
                    $obQuery->strartTransaction(__METHOD__);

                    $etapapedido = $this->row("etapaspedidos", "codetapapedido", $relacaoEtapasPedidosVO->codetapapedido);

                    $relacaoEtapasPedidosVO->enviaemailcliped = $etapapedido->get("enviaemailcliped");
                    $relacaoEtapasPedidosVO->enviaemaillojped = $etapapedido->get("enviaemaillojped");
                    $relacaoEtapasPedidosVO->listarprodutos = $etapapedido->get("listarprodutos");

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelRelacaoEtapasPedidos = new RelacaoEtapasPedidos();
                    $modelRelacaoEtapasPedidos->insertNewBlock($relacaoEtapasPedidosVO);
                    $arr_returns[] = $modelRelacaoEtapasPedidos->result;

                    if (!isset($arrInf[$modelRelacaoEtapasPedidos->lastOperation])) {
                        $arrInf[$modelRelacaoEtapasPedidos->lastOperation] = 0;
                    }
                    $arrInf[$modelRelacaoEtapasPedidos->lastOperation]++;

                    $obQuery = new QueryManager();
                    $obQuery->commitTransaction(__METHOD__);

                }

            }

            $this->data = $this->paginations($arr_returns);
            $this->data = $this->getDataResponseClient($this->data, $arrInf[$modelRelacaoEtapasPedidos->lastOperation] . " register " . $modelRelacaoEtapasPedidos->lastOperation);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

}

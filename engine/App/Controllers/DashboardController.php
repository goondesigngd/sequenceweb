<?php

use Slim\Http\Request;
use Slim\Http\Response;

class DashboardController extends Controller
{

    public function getList(Request $request, Response $response, $args = null)
    {
        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $this->getVal($args, "codusuario");
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);

        $usuario = $usuarios->result[0];

        if (!$usuario) {
            return $response->withJson(["success" => false, "msg" => "Usuário não localizado"], 404);
        }

        $vo = new DashboardsVO();
        $vo->coddashboard = $usuario->coddashboard;

        if (!$usuario->coddashboard) {
            return $response->withJson(["success" => false, "msg" => "Usuário sem Dashboard definido"], 400);
        }

        $dashboard = [];

        $modelDash = new Dashboards();
        $modelDash->listarDadosAMF($vo);

        $modelDadosDash = new Dashboards();
        $modelDadosDash->getDadosDashboard($vo);

        $dashboardMetodos = new DashboardMetodos();

        foreach ($modelDadosDash->result as $dado) {
            $nomemetodo = $dado->nomemetodo;

            if (method_exists($dashboardMetodos, $nomemetodo)) {
                $dado->valor = $dashboardMetodos->$nomemetodo($this->getVal($args, "codusuario"));
                array_push($dashboard, $dado);
            }
        }

        $modelDash->result[0]->dadosdashboard = $dashboard;

        return $response->withJson($modelDash->result[0], 200);
    }

    public function getAllToApi(Request $request, Response $response, $args = null) {
        $this->initControllers($request);

        $dados = explode(",", $this->getVal($this->body, "dados"));
        $valores = [];

        try {
            // Crédito do cliente
            if(in_array("credito_cliente", $dados)) {
                $valores["creditoCliente"] = 0;
                
                $voCadastros = new CadastrosVO();
                $voCadastros->codcadastro = (int) $this->getVal($args, "codcliente");
                $modelCadastros = new Cadastros();
                $modelCadastros->listarDadosApi($voCadastros);
                
                $valores["creditoCliente"] = (!is_null($modelCadastros->get("creditofinanceiro"))) ? $modelCadastros->get("creditofinanceiro") : 0;
            }

            // Total de pedidos do cliente
            if(in_array("total_pedidos", $dados)) {
                $valores["totalPedidos"] = 0;
                
                $voPedidoVendas = new PedidoVendasVO();
                $voPedidoVendas->codcliente = (int) $this->getVal($args, "codcliente");
                $modelPedidoVendas = new PedidoVendas();
                $modelPedidoVendas->countDataToApi($voPedidoVendas);

                $valores["totalPedidos"] = $modelPedidoVendas->get("count");
            }

            // Pedidos por etapas do cliente
            if(in_array("total_pedidos_etapas", $dados)) {
                $valores["totalPedidosEtapas"] = [];
                
                $voPedidoVendas = new PedidoVendasVO();
                $voPedidoVendas->codcliente = (int) $this->getVal($args, "codcliente");
                $modelPedidoVendas = new PedidoVendas();
                $modelPedidoVendas->countDataPorEtapaApi($voPedidoVendas);

                $valores["totalPedidosEtapas"] = $modelPedidoVendas->result;
            }
            
            // Produtos em estoque (check-in) do cliente
            if(in_array("total_itens_checkin", $dados)) {
                $valores["totalCheckin"] = 0;
                
                $voCheckinMercadorias = new CheckinMercadoriasVO();
                $voCheckinMercadorias->codcadastro = (int) $this->getVal($args, "codcliente");
                $modelCheckinMercadorias = new CheckinMercadorias();
                $modelCheckinMercadorias->listarDadosDashboardApi($voCheckinMercadorias);
                
                $valores["totalCheckin"] = (!is_null($modelCheckinMercadorias->get("estoque"))) ? $modelCheckinMercadorias->get("estoque") : 0;
            }

            return $response->withJson($valores, 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

}

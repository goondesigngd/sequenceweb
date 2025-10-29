<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AtualizadorPrecoProdutosController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $atualizadorPrecoProdutosFilterVO = $this->setVOForCount($request, new AtualizadorPrecoProdutosFilterVO);

        $model = new AtualizadorPrecoProdutos();
        $total = $model->countData($atualizadorPrecoProdutosFilterVO)[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->getAll($this->setVO($request, new AtualizadorPrecoProdutosFilterVO, $order, $this->total_rows));

        // $produtosVO = new ProdutosVO();
        // $produtosVO->codloja = $monitorGatewaysMarketplacesVO->codloja;

        // $produtos = new Produtos();
        // $produtos->totalProdutosAtivosDashboard($produtosVO);

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function atualizar(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            $atualizadorPrecoProdutosVO = $this->prepareVO($this->body, new AtualizadorPrecoProdutosVO);

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            if (!isset($atualizadorPrecoProdutosVO->selecteds)) {
                $atualizadorPrecoProdutos = new AtualizadorPrecoProdutos();
                $atualizadorPrecoProdutos->atualizarFiltrados($atualizadorPrecoProdutosVO);
            }

            if (isset($atualizadorPrecoProdutosVO->selecteds)) {
                $atualizadorPrecoProdutos = new AtualizadorPrecoProdutos();
                $atualizadorPrecoProdutos->atualizarSelecionados($atualizadorPrecoProdutosVO);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

        return $response->withJson(array('msg' => "Registros atualizados com sucesso."), 200);
    }

}

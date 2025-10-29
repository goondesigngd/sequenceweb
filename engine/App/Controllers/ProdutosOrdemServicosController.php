<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ProdutosOrdemServicosController extends Controller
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

            $model = new ProdutosOrdemServicos();

            $dados = $model->insertNewBlock($this->prepareVO($this->body, new ProdutosOrdemServicosVO));

            $this->arrMsgSuccess['id'] = $dados->codordemservico;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new ProdutosOrdemServicos();

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosOrdemServicosVO();
        $vo->codprodutoordemservico = $this->getVal($args, 'id');

        $model = new ProdutosOrdemServicos();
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

    public function createVO($request, $limit = null)
    {
        $vo = new ProdutosOrdemServicosVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("id"))) {
                $vo->offset = ($request->getParam("id") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "descricao"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "codprodutoordemservico"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("codprodutoordemservico");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codprodutoordemservico = $request->getParam("id");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new ProdutosOrdemServicosVO();
        $vo->codprodutoordemservico = $id;

        $modal = new ProdutosOrdemServicos();
        $modal->excluir($vo);
    }

}

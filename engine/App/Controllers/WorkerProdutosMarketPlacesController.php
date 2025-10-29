<?php

use Slim\Http\Request;
use Slim\Http\Response;

class WorkerProdutosMarketPlacesController extends Controller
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

            $model = new WorkerProdutosMarketPlaces();

            $dados = $model->insertNew($this->prepareVO($this->body, new WorkerProdutosMarketPlacesVO));

            $this->arrMsgSuccess['id'] = $dados->codprodutomarketplace;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    /**
     * Recepciona dados do formulário para delete
     */
    public function delete(Request $request, Response $response)
    {

        $body = $request->getParsedBody();

        try {
            /**
             * Listagem de emails
             */
            $vo = new WorkerProdutosMarketPlacesVO();
            $vo->codprodutomarketplace = $this->getVal($body, 'id', true);

            $model = new WorkerProdutosMarketPlaces();
            $model->excluir($vo);

            $data = array('success' => true, 'msg' => "Registo excluído com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
        }

        return $response->withJson($data, 200);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new WorkerProdutosMarketPlaces();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new WorkerProdutosMarketPlacesVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["codprodutomarketplace", "codproduto", "descricao", "api"];

        $model->getAll($this->setVO($request, new WorkerProdutosMarketPlacesVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {

        $vo = new WorkerProdutosMarketPlacesVO();
        $vo->codprodutomarketplace = $this->getVal($args, 'id');

        $model = new WorkerProdutosMarketPlaces();
        $model->getAll($vo);

        $model->result[0]->countimgs = 0;

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codproduto = (int) $model->getItem(0, "codproduto");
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

        $vo = new WorkerProdutosMarketPlacesVO();
        $vo->codprodutomarketplace = $id;

        $model = new WorkerProdutosMarketPlaces();
        $model->excluir($vo);
    }

    public function receberLoteApi(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $workerProdutosMarketPlaces = new WorkerProdutosMarketPlaces();
            $workerProdutosMarketPlaces->listarDadosAMF();

            if (getCounter($workerProdutosMarketPlaces->result) > 0) {
                return $response->withJson(['msg' => "Worker em processamento"], 423);
            }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            foreach ($body["items"] as $item) {

                $workerProdutosMarketPlaces = new WorkerProdutosMarketPlaces();
                $workerProdutosMarketPlaces->insertNew($this->prepareVO($item, new WorkerProdutosMarketPlacesVO));

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);
    
            return $response->withJson(['msg' => "Lote recebido com sucesso", 'data' => $this->getCurrentDate(), 'hora' => $this->getCurrentTime()], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }

    }

    public function testeRecebimentoWorker(Request $request, Response $response, $args = null) {
        (new WorkerProdutosMarketPlaces())->sendToPrincipalInstance(new WorkerProdutosMarketPlacesVO());
    }

}

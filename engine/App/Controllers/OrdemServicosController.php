<?php

use Slim\Http\Request;
use Slim\Http\Response;

class OrdemServicosController extends Controller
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

            $model = new OrdemServicos();
            $dados = $model->insertNewBlock($this->prepareVO($this->body, new OrdemServicosVO));

            $this->arrMsgSuccess['id'] = $dados->codordemservico;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        

        $model = new OrdemServicos();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new OrdemServicosVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->getAll($this->setVO($request, new OrdemServicosVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);



    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new OrdemServicosVO();
        $vo->codordemservico = $this->getVal($args, 'id');

        $model = new OrdemServicos();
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

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new OrdemServicosVO();
                $vo->codordemservico = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new OrdemServicos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new OrdemServicosVO();
                $vo->codordemservico = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new OrdemServicos();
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

        $this->initControllers($request);

        $vo = $this->prepareVO($this->body,new OrdemServicosVO);
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "descricao"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("id","DESC");
        }

        if (!is_null($request->getParam("tagsordemservicos"))) {
            $vo->tagsordemservicos = $request->getParam("tagsordemservicos");
        }


        if (!is_null($request->getParam("codfornecedor"))) {
            $vo->codfornecedor = $request->getParam("codfornecedor");
        }
            
            


        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new OrdemServicosVO();
        $vo->codordemservico = $id;

        $modal = new OrdemServicos();
        $modal->excluir($vo);
    }

    // Endereços
    public function getListProdutosOrdemServicos(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosOrdemServicosVO();
        $vo->codordemservico = $this->getVal($args, 'codordemservico');

        $model = new ProdutosOrdemServicos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneProdutosOrdemServicos(Request $request, Response $response, $args = null)
    {

        $vo = new ProdutosOrdemServicosVO();
        $vo->codordemservico = $this->getVal($args, 'codordemservico');
        $vo->codprodutoordemservico = $this->getVal($args, 'id');

        $model = new ProdutosOrdemServicos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveProdutosOrdemServicos(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ProdutosOrdemServicos();
            $id = $model->insertNew($this->prepareVO($body, new ProdutosOrdemServicosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
        }

        return $response->withJson($data, 200);
    }

    public function removeProdutosOrdemServicos(Request $request, Response $response, $args)
    {
        try {
            $vo = new ProdutosOrdemServicosVO();
            $vo->codprodutoordemservico = (int) $this->getVal($args, 'id');

            $model = new ProdutosOrdemServicos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo {$vo->codprodutoordemservico} excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiProdutosOrdemServicos(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosOrdemServicosVO();
                $vo->codprodutoordemservico = $this->getVal($item, 'id');

                $model = new ProdutosOrdemServicos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }
    


    public function print(Request $request, Response $response, $args = null) {
        $vo = new OrdemServicosVO();
        $vo->codordemservico = $this->getVal($args, 'id');
        $model = new OrdemServicos();
        $model->listarDadosImpressao($vo);

        $prodVO = new ProdutosOrdemServicosVO();
        $prodVO->codordemservico = $vo->codordemservico;
        $prodModel = new ProdutosOrdemServicos();
        $prodModel->listarDadosAMF($prodVO);

         //dd($model->result[0]);
        
        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
            "prod_result" => $prodModel->result,
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $gerador = new GeradorDePdf("Ordem de Serviço");
        $gerador->escreverPagina(view("reports.view-serviceorder", $arr_dados), null, null, $conf);

        return $this->printReport($response, $gerador->renderizar());
    }
}

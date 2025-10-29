<?php

use Slim\Http\Request;
use Slim\Http\Response;

class LancamentosController extends Controller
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

            $model = new Lancamentos();

            $vo = $this->prepareVO($this->body, new LancamentosVO);
            $vo->lote = Lancamentos::LOTE_MANUAL;

            $model->insertNewBlock($vo);

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new Lancamentos();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->createVO($request))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valortotal" => $totalData->valortotal
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new LancamentosVO();
        $vo->codlancamento = $this->getVal($args, 'id');

        $model = new Lancamentos();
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

                $vo = new LancamentosVO();
                $vo->codlancamento = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Lancamentos();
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

                $vo = new LancamentosVO();
                $vo->codlancamento = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Lancamentos();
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
        $vo = new LancamentosVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "historico"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
           $vo->addOrder("datalancamento","DESC");
           $vo->addOrder("codlancamento","DESC");
        }

        if (!is_null($request->getParam("historico"))) {
            $vo->historico = $request->getParam("historico");
        }

        if (!is_null($request->getParam("codplanocontadebito"))) {
            $vo->codplanocontadebito = $request->getParam("codplanocontadebito");
        }

        if (!is_null($request->getParam("codplanocontacredito"))) {
            $vo->codplanocontacredito = $request->getParam("codplanocontacredito");
        }

        if (!is_null($request->getParam("dataLancamentoInicial"))) {
            $vo->datalancamentoinicial = $request->getParam("dataLancamentoInicial");
        }

        if (!is_null($request->getParam("dataLancamentoFinal"))) {
            $vo->datalancamentofinal = $request->getParam("dataLancamentoFinal");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->id = $request->getParam("id");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codlancamento = $request->getParam("id");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new LancamentosVO();
        $vo->codlancamento = $id;

        $modal = new Lancamentos();
        $modal->excluir($vo);
    }

}

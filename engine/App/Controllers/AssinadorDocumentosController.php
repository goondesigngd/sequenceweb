<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AssinadorDocumentosController extends Controller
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

            $model = new AssinadorDocumentos();

            $model->insertNewBlock($this->prepareVO($this->body, new AssinadorDocumentosVO));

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

        $model = new AssinadorDocumentos();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new AssinadorDocumentosVO();
        $vo->id = $this->getVal($args, 'id');

        $model = new AssinadorDocumentos();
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

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new AssinadorDocumentosVO();
                $vo->id = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new AssinadorDocumentos();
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

                $vo = new AssinadorDocumentosVO();
                $vo->id = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new AssinadorDocumentos();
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
        $vo = new AssinadorDocumentosVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "datacriacao", "horacriacao"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("datacriacao", "DESC");
            $vo->addOrder("horacriacao", "DESC");
        }

        // if (!is_null($request->getParam("descricao"))) {
        //     $vo->descricao = $request->getParam("descricao");
        // }

        // if (!is_null($request->getParam("inativar"))) {
        //     $vo->inativar = $request->getParam("inativar");
        // }

        if (!is_null($request->getParam("id"))) {
            $vo->id = $request->getParam("id");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new AssinadorDocumentosVO();
        $vo->id = $id;

        $modal = new AssinadorDocumentos();
        $modal->excluir($vo);
    }

    public function webhookProcessamento(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            $uuid = $this->getVal($this->body, 'uuid');
            $type_post = $this->getVal($this->body, 'type_post');
            $message = $this->getVal($this->body, 'message');

            if (!empty($uuid) && $type_post == 1) {

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                $assinadorDocumentosVO = new AssinadorDocumentosVO();
                $assinadorDocumentosVO->protocolo = $uuid;

                (new AssinadorDocumentos())->registrarDocumentoAssinado($assinadorDocumentosVO);

                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

                return $response->withJson(['success' => true, 'msg' => "Recebimento ocorreu com sucesso"], 200);
            }

            throw new SequenceException("uuid não recebido");

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => "Não foi possível executar a ação. " . $e->getMessage()], 400);
        }

    }

}

<?php

use Slim\Http\Request;
use Slim\Http\Response;

class TiposAtividadesController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new TiposAtividades();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new TiposAtividadesVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->getAll($this->setVO($request, new TiposAtividadesVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new TiposAtividadesVO();
        $vo->codtipoatividade = $this->getVal($args, 'id');

        $model = new TiposAtividades();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new TiposAtividadesVO);

            $this->validator->addField($vo->descricao, "descricao")->required();
            $this->validator->validateAll();

            $this->validator->validateAllByConfig($vo, "tiposatividades", (empty($vo->codtipoatividade) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new TiposAtividades();
            $vo = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $vo->id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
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

    private function removeItem($id)
    {
        $vo = new TiposAtividadesVO();
        $vo->codtipoatividade = $id;

        $model = new TiposAtividades();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new TiposAtividadesVO();
                $vo->codtipoatividade = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new TiposAtividades();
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

                $vo = new TiposAtividadesVO();
                $vo->codtipoatividade = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new TiposAtividades();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

}

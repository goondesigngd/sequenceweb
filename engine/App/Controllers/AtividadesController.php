<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AtividadesController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new Atividades();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new AtividadesFilterVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "assunto"];
        $model->getAll($this->setVO($request, new AtividadesFilterVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new AtividadesFilterVO();
        $vo->codatividade = $this->getVal($args, 'id');

        $model = new Atividades();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new AtividadesVO);

            $this->validator->addField($vo->assunto, "Assunto")->required();
            $this->validator->addField($vo->codtipoatividade, "Tipo de Atividade")->required();
            //$this->validator->addField($vo->codmodulo, "Código do Módulo")->required();
            //$this->validator->addField($vo->modulo, "Módulo")->required();
            $this->validator->addField($vo->codusuario, "Usuário")->required();
            $this->validator->validateAll();

            $this->validator->validateAllByConfig($vo, "atividades", (empty($vo->codatividade) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new Atividades();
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
        $vo = new AtividadesVO();
        $vo->codatividade = $id;

        $model = new Atividades();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new AtividadesVO();
                $vo->codatividade = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Atividades();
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

                $vo = new AtividadesVO();
                $vo->codatividade = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Atividades();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function getListFromModule(Request $request, Response $response, $args = null)
    {
        $model = new Atividades();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new AtividadesFilterVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "assunto"];
        $vo = $this->setVO($request, new AtividadesFilterVO, $order, $this->total_rows);
        $vo->modulo = $this->getVal($args, 'modulo');
        $vo->codmodulo = $this->getVal($args, 'codmodulo');

        $model->getAll($vo);

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
        ]], 200);
    }

    public function getOneFromModule(Request $request, Response $response, $args = null)
    {
        $vo = new AtividadesFilterVO();
        $vo->codatividade = $this->getVal($args, 'id');
        $vo->modulo = $this->getVal($args, 'modulo');
        $vo->codmodulo = $this->getVal($args, 'codmodulo');

        $model = new Atividades();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveFromModule(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new AtividadesVO);

            $this->validator->addField($vo->assunto, "Assunto")->required();
            $this->validator->addField($vo->codtipoatividade, "Tipo de Atividade")->required();
            $this->validator->addField($vo->codmodulo, "Código do Módulo")->required();
            $this->validator->addField($vo->modulo, "Módulo")->required();
            $this->validator->addField($vo->codusuario, "Usuário")->required();
            $this->validator->validateAll();

            $this->validator->validateAllByConfig($vo, "atividades", (empty($vo->codatividade) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new Atividades();
            $vo = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $vo->id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function turnActDone(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {

            //dd($this->body);

            $vo = $this->prepareVO($this->body, new AtividadesVO);

            $atividadesVO = new AtividadesVO();
            $atividadesVO->codatividade = $vo->codatividade;
            $atividadesVO->status = 2;
            $atividadesVO->dataconclusao = $this->getCurrentDate();
            $atividadesVO->horaconclusao = $this->getCurrentTime();

            $model = new Atividades();
            $vo = $model->insertNew($atividadesVO);
            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $vo->id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function turnActOpen(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {

            //dd($this->body);

            $vo = $this->prepareVO($this->body, new AtividadesVO);

            $atividadesVO = new AtividadesVO();
            $atividadesVO->codatividade = $vo->codatividade;
            $atividadesVO->status = 1;
            $atividadesVO->dataconclusao = "null";
            $atividadesVO->horaconclusao = '00:00:00';

            $model = new Atividades();
            $vo = $model->insertNew($atividadesVO);
            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $vo->id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeMultiFromModule(Request $request, Response $response, $args = null)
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

}

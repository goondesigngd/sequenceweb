<?php

use Slim\Http\Request;
use Slim\Http\Response;

class InteracoesController extends Controller
{

    public function getListFromModule(Request $request, Response $response, $args)
    {
        $model = new Interacoes();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $vo = $this->setVOForCount($request, new InteracoesVO);
        $vo->modulo = $this->getVal($args, 'modulo');
        $vo->codmodulo = $this->getVal($args, 'codmodulo');

        $totalData = $model->countData($vo)[0];
        $pages = ceil($totalData->count / $this->total_rows);

        $vo = $this->setVO($request, new InteracoesVO, [], $this->total_rows);
        $vo->modulo = $this->getVal($args, 'modulo');
        $vo->codmodulo = $this->getVal($args, 'codmodulo');

        $model->getAll($vo);

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $totalData->count,
        ]], 200);
    }

    public function getOneFromModule(Request $request, Response $response, $args = null)
    {
        $vo = new InteracoesVO();
        $vo->codinteracao = $this->getVal($args, 'id');
        $vo->modulo = $this->getVal($args, 'modulo');
        $vo->codmodulo = $this->getVal($args, 'codmodulo');

        $model = new Interacoes();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveFromModule(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new InteracoesVO);

            $this->validator->addField($vo->texto, "Texto")->required();
            $this->validator->validateAll();

            $this->validator->validateAllByConfig($vo, "atividades", (empty($vo->codinteracao) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new Interacoes();
            $vo = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $vo->id);
            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function turnRead(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {

            $vo = $this->prepareVO($this->body, new InteracoesVO);

            $interacoesVO = new InteracoesVO();
            $interacoesVO->codinteracao = $vo->id;
            $interacoesVO->lido = $vo->lido;

            $model = new Interacoes();
            $vo = $model->lido($interacoesVO);

            $data = array('success' => true, 'msg' => "Registro atualizado com sucesso.", "id" => $vo->codinteracao);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }

    }

    public function removeMultiFromModule(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {

            try {

                $this->removeItem($item['id']);
                return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

    }

    public function removeFromModule(Request $request, Response $response, $args)
    {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    private function removeItem($id)
    {
        $vo = new InteracoesVO();
        $vo->codinteracao = $id;

        $model = new Interacoes();
        $model->excluir($vo);
    }

}

<?php

use Slim\Http\Request;
use Slim\Http\Response; 

class AditivoSimuladorRentabilidadeController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new AditivoSimuladorRentabilidade();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new AditivoSimuladorRentabilidadeVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->listarDadosAMF($this->setVO($request, new AditivoSimuladorRentabilidadeVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new AditivoSimuladorRentabilidadeVO();
        $vo->codaditivosimuladorrentabilidade = $this->getVal($args, 'id');

        $model = new AditivoSimuladorRentabilidade();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new AditivoSimuladorRentabilidadeVO);

            $this->validator->addField($vo->descricao, "Descrição")->required();
            //$this->validator->addField($vo->codpesquisa, "Pesquisa")->required();
            $this->validator->validateAll();

            $model = new AditivoSimuladorRentabilidade();
            $id = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Registro realizado com sucesso.", 'id' => $id);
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
        $vo = new AditivoSimuladorRentabilidadeVO();
        $vo->codaditivosimuladorrentabilidade = $id;

        $model = new AditivoSimuladorRentabilidade();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new AditivoSimuladorRentabilidadeVO();
                $vo->codaditivosimuladorrentabilidade = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new AditivoSimuladorRentabilidade();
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

                $vo = new AditivoSimuladorRentabilidadeVO();
                $vo->codaditivosimuladorrentabilidade = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new AditivoSimuladorRentabilidade();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

}

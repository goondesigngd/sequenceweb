<?php

use Slim\Http\Request;
use Slim\Http\Response;

class OrcamentosPaineisEnergiaController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new OrcamentosPaineisEnergia();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new OrcamentosPaineisEnergiaVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "datacriacao", "prospecto", "cidadeprospecto", "telhado", "kit", "vendedor"];
        $model->listarDadosAMF($this->setVO($request, new OrcamentosPaineisEnergiaVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new OrcamentosPaineisEnergiaVO();
        $vo->codorcamentopainelenergia = $this->getVal($args, 'id');

        $model = new OrcamentosPaineisEnergia();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new OrcamentosPaineisEnergiaVO);

            $this->validator->addField($vo->datacriacao, "Data Criação")->required();
            $this->validator->addField($vo->horacriacao, "Hora Criação")->required();
            $this->validator->addField($vo->codvendedor, "Vendedor")->required();
            $this->validator->addField($vo->prospecto, "Prospecto")->required();
            $this->validator->addField($vo->codcidade, "Cidade")->required();
            $this->validator->addField($vo->consumomedio, "Consumo Médio")->required();
            $this->validator->addField($vo->tipopadrao, "Tipo Padrão")->required();
            $this->validator->addField($vo->potencianecessaria, "Potência")->required();
            $this->validator->addField($vo->codtelhado, "Telhado")->required();
            $this->validator->addField($vo->codkit, "Kit")->required();
            $this->validator->addField($vo->valortotal, "Total")->required();
            $this->validator->validateAll();

            $model = new OrcamentosPaineisEnergia();
            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Orçamento cadastrado com sucesso.", 'id' => $id);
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
        $vo = new OrcamentosPaineisEnergiaVO();
        $vo->codorcamentopainelenergia = $id;

        $model = new OrcamentosPaineisEnergia();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new OrcamentosPaineisEnergiaVO();
                $vo->codorcamentopainelenergia = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new OrcamentosPaineisEnergia();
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

                $vo = new OrcamentosPaineisEnergiaVO();
                $vo->codorcamentopainelenergia = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new OrcamentosPaineisEnergia();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function getKit(Request $request, Response $response, $args = null)
    {
        $vo = new DadosPaineisEnergiaVO();
        $vo->potencia = $this->getVal($args, 'potencianecessaria');
        $vo->tipopadrao = $this->getVal($args, 'tipopadrao');
        $model = new DadosPaineisEnergia();
        $model->obterKit($vo);

        if (empty($model->result)) {
            return $response->withJson(null, 404);
        }

        return $response->withJson($model->result[0], 200);
    }

    function print(Request $request, Response $response, $args = null) {
        $vo = new OrcamentosPaineisEnergiaVO();
        $vo->codorcamentopainelenergia = $this->getVal($args, 'id');

        $model = new OrcamentosPaineisEnergia();
        $model->listarDadosAMF($vo);

        $vo->codloja = $model->get("codloja");

        $print = (new OrcamentosPaineisEnergia())->print($vo);

        return $this->printReport($response, $print->renderizar(), $print->getTitulo());
    }

}

<?php

use Slim\Http\Request;
use Slim\Http\Response;

class DiretoriosGedController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new DiretoriosGed();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new DiretoriosGedVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $diretoriosGedVO = new DiretoriosGedVO();
        $diretoriosGedVO->addOrder('coddiretoriopai');
        $diretoriosGedVO->addOrder('coddiretorioged');

        $order = ["id", "nome"];
        $model->listarDadosAMF($this->setVO($request, $diretoriosGedVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new DiretoriosGedVO();
        $vo->coddiretorioged = $this->getVal($args, 'id');

        $model = new DiretoriosGed();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new DiretoriosGedVO);

            $this->validator->validateAllByConfig($vo, "diretoriosged", (empty($vo->coddiretorioged) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new DiretoriosGed();
            $vo = $model->insertNew($vo);
            $data = ['success' => true, 'msg' => "Categoria cadastrada com sucesso.", 'id' => $vo->coddiretorioged];
        } catch (SequenceException $e) {
            $data = ['success' => false, 'msg' => $e->getMessage()];
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args = null)
    {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(['msg' => "Registo excluído com sucesso."], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros excluídos com sucesso."], 200);
    }

    private function removeItem($id)
    {
        $vo = new DiretoriosGedVO();
        $vo->coddiretorioged = $id;

        $model = new DiretoriosGed();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new DiretoriosGedVO();
                $vo->coddiretorioged = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new DiretoriosGed();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros ativados com sucesso."], 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new DiretoriosGedVO();
                $vo->coddiretorioged = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new DiretoriosGed();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros inativados com sucesso."], 200);
    }

    public function getArvore(Request $request, Response $response, $args = null)
    {
        $model = new DiretoriosGed();
        $model->listarDadosArvore($this->setVO($request, new DiretoriosGedFilterVO));

        $queryResult = $model->result;

        $arvore = [];

        foreach ($queryResult as $item) {
            if (is_null($item->coddiretoriopai)) {
                $item->diretorios = $this->getDiretoriosFilhosParaArvore($item->coddiretorioged, $queryResult);
                array_push($arvore, $item);
            }
        }

        return $response->withJson(["result" => $arvore], 200);
    }

    private function getDiretoriosFilhosParaArvore($id, $diretorios)
    {
        $diretoriosFilhos = [];

        foreach ($diretorios as $item) {
            if ($item->coddiretoriopai == $id) {
                $item->diretorios = $this->getDiretoriosFilhosParaArvore($item->coddiretorioged, $diretorios);
                array_push($diretoriosFilhos, $item);
            }
        }

        return $diretoriosFilhos;
    }

    public function getArvoreToApi(Request $request, Response $response, $args = null)
    {
        try {
            $model = new DiretoriosGed();

            //dd($this->setVO($request, new DiretoriosGedFilterVO));

            $model->listarDadosArvore($this->setVO($request, new DiretoriosGedFilterVO));

            $queryResult = $model->result;

            $arvore = [];

            foreach ($queryResult as $item) {
                if (is_null($item->coddiretoriopai)) {
                    $directory = new \stdClass();
                    $directory->id = $item->id;
                    $directory->nome = $item->nome;
                    $directory->countfiles = $item->countfiles;
                    $directory->diretorios = $this->getDiretoriosFilhosParaArvoreApi($item->coddiretorioged, $queryResult);

                    array_push($arvore, $directory);
                }
            }

            return $response->withJson(["result" => $arvore], 200);
        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    private function getDiretoriosFilhosParaArvoreApi($id, $diretorios)
    {
        $diretoriosFilhos = [];

        foreach ($diretorios as $item) {
            if ($item->coddiretoriopai == $id) {
                $directory = new \stdClass();
                $directory->id = $item->id;
                $directory->nome = $item->nome;
                $directory->countfiles = $item->countfiles;
                $directory->diretorios = $this->getDiretoriosFilhosParaArvoreApi($item->coddiretorioged, $diretorios);

                array_push($diretoriosFilhos, $directory);
            }
        }

        return $diretoriosFilhos;
    }

}

<?php

use Slim\Http\Request;
use Slim\Http\Response;

class OrdensProducaoController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new OrdensProducao();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new OrdensProducaoFilterVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "dataemissao", "referencia"];
        $model->listarDadosAMF($this->setVO($request, new OrdensProducaoFilterVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new OrdensProducaoFilterVO();
        $vo->codordemproducao = $this->getVal($args, 'id');

        $model = new OrdensProducao();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new OrdensProducaoVO);

            $this->validator->addField($vo->codloja, "Loja")->required();
            $this->validator->addField($vo->codcadastro, "Cliente")->required();
            $this->validator->addField($vo->dataemissao, "Data")->required();
            $this->validator->addField($vo->referencia, "Referência")->required();
            $this->validator->addField($vo->codetapaordemproducao, "Etapa")->required();
            $this->validator->validateAll();

            $model = new OrdensProducao();
            $vo = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Cadastrado com sucesso.", 'id' => $vo->id);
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
        $vo = new OrdensProducaoVO();
        $vo->codordemproducao = $id;

        $model = new OrdensProducao();
        $model->excluir($vo);
    }

    // Itens
    public function getListItens(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosOrdemProducaoVO();
        $vo->codordemproducao = $this->getVal($args, 'codordemproducao');

        $model = new ProdutosOrdemProducao();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneItens(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosOrdemProducaoVO();
        $vo->codordemproducao = $this->getVal($args, 'codordemproducao');
        $vo->codprodutoordemproducao = $this->getVal($args, 'codprodutoordemproducao');

        $model = new ProdutosOrdemProducao();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveItens(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ProdutosOrdemProducao();
            $vo = $this->prepareVO($body, new ProdutosOrdemProducaoVO);
            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeItens(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ProdutosOrdemProducaoVO();
            $vo->codprodutoordemproducao = $this->getVal($args, 'codprodutoordemproducao');

            $model = new ProdutosOrdemProducao();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiItens(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosOrdemProducaoVO();
                $vo->codprodutoordemproducao = $this->getVal($item, 'codprodutoordemproducao');

                $model = new ProdutosOrdemProducao();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Etapas
    public function getListEtapas(Request $request, Response $response, $args = null)
    {
        $vo = new RelacaoEtapasOrdemProducaoVO();
        $vo->codordemproducao = $this->getVal($args, 'codordemproducao');

        $model = new RelacaoEtapasOrdemProducao();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneEtapas(Request $request, Response $response, $args = null)
    {
        $vo = new RelacaoEtapasOrdemProducaoVO();
        $vo->codordemproducao = $this->getVal($args, 'codordemproducao');
        $vo->codrelacaoetapaordemproducao = $this->getVal($args, 'codrelacaoetapa');

        $model = new RelacaoEtapasOrdemProducao();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveEtapas(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new RelacaoEtapasOrdemProducao();
            $id = $model->insertNew($this->prepareVO($body, new RelacaoEtapasOrdemProducaoVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeEtapas(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new RelacaoEtapasOrdemProducaoVO();
            $vo->codrelacaoetapaordemproducao = $this->getVal($args, 'codrelacaoetapa');

            $model = new RelacaoEtapasOrdemProducao();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiEtapas(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new RelacaoEtapasOrdemProducaoVO();
                $vo->codrelacaoetapaordemproducao = $this->getVal($item, 'codrelacaoetapa');

                $model = new RelacaoEtapasOrdemProducao();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function addMultiEtapas(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            foreach ($this->body as $item) {

                $RelacaoEtapasOrdemProducaoVO = new RelacaoEtapasOrdemProducaoVO();
                $RelacaoEtapasOrdemProducaoVO->codordemproducao = $this->getVal($item, 'codordemproducao');
                $RelacaoEtapasOrdemProducaoVO->codetapaordemproducao = $this->getVal($args, 'codetapa');

                if (empty($RelacaoEtapasOrdemProducaoVO->codetapaordemproducao)) {
                    throw new SequenceException("Informe o código da etapa.");
                }

                (new RelacaoEtapasOrdemProducao())->insertNewBlock($RelacaoEtapasOrdemProducaoVO);

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

        return $response->withJson(array('msg' => "Etapas incluídas com sucesso."), 200);
    }

    public function insertFile(Request $request, Response $response, $args = null)
    {
        try {
            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];
            for ($i = 0; $i < getCounter($_FILES['filesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['filesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['filesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['filesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['filesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['filesInput'] = $file;

                $vo = new FilesVO();
                $vo->codordemproducao = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codordemproducao, DIRFILES, ConexaoPadrao::getSchema());

                $vo->link = $obImag->getNovoNome();
                $vo->nome = $obImag->getName();
                $vo->tamanho = $obImag->getTamanho();
                $vo->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($vo);
            }

            return $response->withJson(array('success' => true, 'msg' => "Comprovante anexado com sucesso"), 200);

        } catch (Exception $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function deleteFile(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');

            $model = new Files();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('success' => true, 'msg' => "Comrpovante removido com sucesso"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function print(Request $request, Response $response, $args = null)
    {
        $vo = new OrdensProducaoFilterVO();
        $vo->codordemproducao = $this->getVal($args, 'id');

        $model = new OrdensProducao();
        $model->listarDadosAMF($vo);

        $vo->codloja = $model->result[0]->codloja;

        return $this->printReport($response, (new OrdensProducao())->printProductionOrder($vo)->renderizar());
    }

}

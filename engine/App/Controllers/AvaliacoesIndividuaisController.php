<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AvaliacoesIndividuaisController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        // dd($this->setVOForCount($request, new AvaliacoesIndividuaisVO));

        $model = new AvaliacoesIndividuais();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new AvaliacoesIndividuaisVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "fornecedor", "objetivo", "atleta", "dataabertura"];
        $model->listarDadosAMF($this->setVO($request, new AvaliacoesIndividuaisVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new AvaliacoesIndividuaisVO();
        $vo->codavaliacaoindividual = $this->getVal($args, 'id');

        $model = new AvaliacoesIndividuais();
        $model->listarDadosAMF($vo);

        $model->set("countfiles", 0);

        $filesVO = new FilesVO();
        $filesVO->codavaliacaoindividual = $model->get("codavaliacaoindividual");

        $files = new Files();
        $files->listToServices($filesVO);

        $model->set("countfiles", $files->countResults);
        $model->set("files", $files->result);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new AvaliacoesIndividuaisVO);

            // Busca o label do fornecedor
            // $permissoesVO = new PermissoesSistemaVO();
            // $permissoesVO->codpermissaosistema = 18;
            // $permissoes = new PermissoesSistema;
            // $permissoes->listarDadosAMF($permissoesVO);
            // $labelFornecedor = $permissoes->get("labelmenu");

            // Busca o label do cadastro
            $permissoesVO = new PermissoesSistemaVO();
            $permissoesVO->codpermissaosistema = 1;
            $permissoes = new PermissoesSistema;
            $permissoes->listarDadosAMF($permissoesVO);
            $labelCadastro = $permissoes->get("labelmenu");

            $this->validator->addField($vo->codloja, "Loja")->required();
            $this->validator->addField($vo->codatleta, $labelCadastro)->required();
            $this->validator->addField($vo->codfornecedor, "Profissional")->required();
            $this->validator->addField($vo->codobjetivoavaliacaoindividual, "Objetivo")->required();
            $this->validator->addField($vo->dataabertura, "Data de Abertura")->required();
            $this->validator->addField($vo->horaabertura, "Hora de Abertura")->required();
            $this->validator->validateAll();

            $model = new AvaliacoesIndividuais();
            $vo->codavaliacaoindividual = $model->insertNew($vo);

            $this->salvarRespostas($vo);

            $data = array('success' => true, 'msg' => "Avaliação cadastrada com sucesso.", 'id' => $vo->codavaliacaoindividual);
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
        $vo = new AvaliacoesIndividuaisVO();
        $vo->codavaliacaoindividual = $id;

        $model = new AvaliacoesIndividuais();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new AvaliacoesIndividuaisVO();
                $vo->codavaliacaoindividual = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new AvaliacoesIndividuais();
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

                $vo = new AvaliacoesIndividuaisVO();
                $vo->codavaliacaoindividual = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new AvaliacoesIndividuais();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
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

            $vo = new AvaliacoesIndividuaisVO();
            $vo->codavaliacaoindividual = $this->getVal($args, 'id');
            $model = new AvaliacoesIndividuais();
            $model->listarDadosAMF($vo);

            if (getCounter($model->result) <= 0) {
                return $response->withJson(array('success' => false, 'msg' => 'Avaliação não localizada'), 404);
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['filesInput'] = $file;

                $vo = new FilesVO();
                $vo->codavaliacaoindividual = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codavaliacaoindividual, DIRFILES, ConexaoPadrao::getSchema());

                $vo->link = $obImag->getNovoNome();
                $vo->nome = $obImag->getName();
                $vo->tamanho = $obImag->getTamanho();
                $vo->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($vo);
            }

            return $response->withJson(array('success' => true, 'msg' => "Arquivo anexado com sucesso"), 200);

        } catch (SequenceException $e) {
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

            return $response->withJson(array('success' => true, 'msg' => "Arquivo removido com sucesso"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    private function salvarRespostas(AvaliacoesIndividuaisVO $dados)
    {
        $respostasVO = new RespostasPerguntaPesquisaVO();
        $respostasVO->codavaliacaoindividual = $dados->codavaliacaoindividual;

        $respostasModel = new RespostaPerguntaPesquisa();
        $respostasModel->deleteByCodAvalicaoIndividual($respostasVO);

        if (isset($dados->respostas)) {
            foreach ($dados->respostas as $resposta) {
                $respostasVO = new RespostasPerguntaPesquisaVO();

                $respostasVO->codperguntapesquisa = $resposta["codperguntapesquisa"];
                $respostasVO->codpesquisa = $resposta["codpesquisa"];
                $respostasVO->resposta = $resposta["resposta"];

                $respostasVO->dataresposta = $this->getCurrentDate();
                $respostasVO->horaresposta = $this->getCurrentTime();

                $respostasVO->codavaliacaoindividual = $dados->codavaliacaoindividual;
                $respostasVO->participante = $dados->atleta;

                $respostasModel = new RespostaPerguntaPesquisa();
                $respostasModel->inserirRespostasAvalicaoIndividual($respostasVO);
            }
        }

    }

}

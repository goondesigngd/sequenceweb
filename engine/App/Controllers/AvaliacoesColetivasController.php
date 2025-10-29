<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AvaliacoesColetivasController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new AvaliacoesColetivas();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new AvaliacoesColetivasVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "fornecedor", "finalidade", "categoria", "turma", "local", "dataabertura"];
        $model->listarDadosAMF($this->setVO($request, new AvaliacoesColetivasVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new AvaliacoesColetivasVO();
        $vo->codavaliacaocoletiva = $this->getVal($args, 'id');

        $model = new AvaliacoesColetivas();
        $model->listarDadosAMF($vo);

        $model->set("countfiles", 0);

        $filesVO = new FilesVO();
        $filesVO->codavaliacaocoletiva = $model->get("codavaliacaocoletiva");

        $files = new Files();
        $files->listToServices($filesVO);

        $model->set("countfiles", $files->countResults);
        $model->set("files", $files->result);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        $bootAtletas = false;

        try {
            $model = new AvaliacoesColetivas();
            $vo = $this->prepareVO($this->body, new AvaliacoesColetivasVO);

            // Busca o label do fornecedor
            // $permissoesVO = new PermissoesSistemaVO();
            // $permissoesVO->codpermissaosistema = 18;
            // $permissoes = new PermissoesSistema;
            // $permissoes->listarDadosAMF($permissoesVO);

            $this->validator->addField($vo->codloja, "Loja")->required();
            $this->validator->addField($vo->codfornecedor, "Profissional")->required();
            $this->validator->addField($vo->codfinalidadeavaliacaocoletiva, "Finalidade")->required();
            $this->validator->addField($vo->codcategoriaatleta, "Categoria")->required();
            $this->validator->addField($vo->codturmaatleta, "Turma")->required();
            $this->validator->addField($vo->codlocalavaliacao, "Local")->required();
            $this->validator->addField($vo->dataabertura, "Data de Abertura")->required();
            $this->validator->addField($vo->horaabertura, "Hora de Abertura")->required();
            $this->validator->validateAll();

            if (empty($vo->codavaliacaocoletiva)) {
                $bootAtletas = true;
            }

            $id = $model->insertNew($vo);

            $vo->codavaliacaocoletiva = $id;

            if ($bootAtletas) {
                $this->bootAtletas($vo);
            }

            $this->salvarRespostas($vo);

            $data = array('success' => true, 'msg' => "Avaliação cadastrada com sucesso.", 'id' => $id);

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
        $vo = new AvaliacoesColetivasVO();
        $vo->codavaliacaocoletiva = $id;

        $model = new AvaliacoesColetivas();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new AvaliacoesColetivasVO();
                $vo->codavaliacaocoletiva = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new AvaliacoesColetivas();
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

                $vo = new AvaliacoesColetivasVO();
                $vo->codavaliacaocoletiva = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new AvaliacoesColetivas();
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

            $vo = new AvaliacoesColetivasVO();
            $vo->codavaliacaocoletiva = $this->getVal($args, 'id');
            $model = new AvaliacoesColetivas();
            $model->listarDadosAMF($vo);

            if (getCounter($model->result) <= 0) {
                return $response->withJson(array('success' => false, 'msg' => 'Avaliação não localizada'), 404);
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['filesInput'] = $file;

                $vo = new FilesVO();
                $vo->codavaliacaocoletiva = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codavaliacaocoletiva, DIRFILES, ConexaoPadrao::getSchema());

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

    public function getAvaliacaoAtletas(Request $request, Response $response, $args = null)
    {
        $vo = new RelacaoAtletasAvaliacoesColetivasVO();
        $vo->codavaliacaocoletiva = $this->getVal($args, 'id');

        $model = new RelacaoAtletasAvaliacoesColetivas();
        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result], 200);
    }

    public function gerarAvaliacaoIndividual(Request $request, Response $response, $args = null)
    {
        try {
            $this->initControllers($request, $response);

            $model = new AvaliacoesColetivas();
            $model->listarDadosAMF($this->prepareVO($this->body, new AvaliacoesColetivasVO));

            $avaliacaoIndividualVO = new AvaliacoesIndividuaisVO();
            $avaliacaoIndividualVO->codatleta = $this->getVal($args, 'id');
            $avaliacaoIndividualVO->codobjetivoavaliacaoindividual = $this->getVal($args, 'codobjetivoavaliacaoindividual');
            $avaliacaoIndividualVO->codloja = $model->get("codloja");
            $avaliacaoIndividualVO->codfornecedor = $model->get("codfornecedor");
            $avaliacaoIndividualVO->codavaliacaocoletiva = $model->get("codavaliacaocoletiva");
            $avaliacaoIndividualVO->dataabertura = $this->getCurrentDate();
            $avaliacaoIndividualVO->horaabertura = $this->getCurrentTime();
            $avaliacaoIndividualVO->notadescritiva = $model->get("notadescritiva");

            $avaliacaoIndividualModel = new AvaliacoesIndividuais();
            $id = $avaliacaoIndividualModel->insertNew($avaliacaoIndividualVO);

            $data = array('success' => true, 'msg' => "Avaliação individual gerada com sucesso.", 'id' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 201);
    }

    private function bootAtletas(AvaliacoesColetivasVO $dados)
    {

        $vo = new DadosAtletaVO();
        $vo->codturmaatleta = $dados->codturmaatleta;
        $vo->codcategoriaatleta = $dados->codcategoriaatleta;

        $model = new DadosAtleta();
        $model->listarAtletasParaAvaliacaoColetiva($vo);

        $arrAtletas = [];

        if (getCounter($model->result) > 0) {
            foreach ($model->result as $atleta) {
                array_push($arrAtletas, $atleta->codcadastro);
            }
        }

        $dados->atletas = $arrAtletas;

        $relacao = new RelacaoAtletasAvaliacoesColetivas();
        $relacao->inserirDadosAMF($dados);

    }

    private function salvarRespostas(AvaliacoesColetivasVO $dados)
    {

        $respostasVO = new RespostasPerguntaPesquisaVO();
        $respostasVO->codavaliacaocoletiva = $dados->codavaliacaocoletiva;

        $respostasModel = new RespostaPerguntaPesquisa();
        $respostasModel->deleteByCodAvalicaoColetiva($respostasVO);

        if (isset($dados->respostas)) {
            foreach ($dados->respostas as $resposta) {
                $respostasVO = new RespostasPerguntaPesquisaVO();

                $respostasVO->codperguntapesquisa = $resposta["codperguntapesquisa"];
                $respostasVO->codpesquisa = $resposta["codpesquisa"];
                $respostasVO->resposta = $resposta["resposta"];

                $respostasVO->dataresposta = $this->getCurrentDate();
                $respostasVO->horaresposta = $this->getCurrentTime();

                $respostasVO->codavaliacaocoletiva = $dados->codavaliacaocoletiva;
                $respostasVO->participante = $dados->finalidade . " - " . $dados->turma . ' ' . $dados->categoria;

                $respostasModel = new RespostaPerguntaPesquisa();
                $respostasModel->inserirRespostasAvalicaoColetiva($respostasVO);
            }
        }

    }

    public function printScout(Request $request, Response $response, $args = null)
    {
        $vo = new AvaliacoesColetivasVO();
        $vo->codavaliacaocoletiva = $this->getVal($args, 'id');

        $model = new AvaliacoesColetivas();
        $model->listarDadosAMF($vo);

        $vo->codloja = $model->result[0]->codloja;

        return $this->printReport($response, (new AvaliacoesColetivas())->printScout($vo)->renderizar());
    }

}

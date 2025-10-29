<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AtendimentosClinicosController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new AtendimentosClinicos();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new AtendimentosClinicosFilterVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "fornecedor", "finalidade", "paciente", "dataabertura"];
        $model->listarDadosAMF($this->setVO($request, new AtendimentosClinicosFilterVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new AtendimentosClinicosFilterVO();
        $vo->codatendimentoclinico = $this->getVal($args, 'id');

        $model = new AtendimentosClinicos();
        $model->listarDadosAMF($vo);

        $model->set("countfiles", 0);

        $filesVO = new FilesVO();
        $filesVO->codatendimentoclinico = $model->get("codatendimentoclinico");

        $files = new Files();
        $files->listToServices($filesVO);

        $model->set("countfiles", $files->countResults);
        $model->set("files", $files->result);

        return $response->withJson($model->result[0], 200);
    }

    public function getAnamnese(Request $request, Response $response, $args)
    {

        try {
            $vo = new AtendimentosClinicosFilterVO();
            $vo->codpaciente = $this->getVal($args, 'codpaciente');
            $vo->codfinalidadeatendimentoclinico = $this->getVal($args, 'codfinalidade');

            $vo->mandatoryProp(["codpaciente", "codfinalidadeatendimentoclinico"]);

            $model = new AtendimentosClinicos();
            $model->listarDadosAMF($vo);

            if (getCounter($model->result) == 0) {
                $paciente = (new AtendimentosClinicos())->row("cadastros", "codcadastro", $vo->codpaciente);
                throw new SequenceException("Anamnese não encontrada para " . $paciente->get("nome"));
            }

            $model->set("countfiles", 0);

            $filesVO = new FilesVO();
            $filesVO->codatendimentoclinico = $model->get("codatendimentoclinico");

            $files = new Files();
            $files->listToServices($filesVO);

            $model->set("countfiles", $files->countResults);
            $model->set("files", $files->result);

            return $response->withJson($model->result[0], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = $this->prepareVO($this->body, new AtendimentosClinicosVO);

            // Busca o label do cadastro
            $permissoesVO = new PermissoesSistemaVO();
            $permissoesVO->codpermissaosistema = 20;
            $permissoes = new PermissoesSistema();
            $permissoes->listarDadosAMF($permissoesVO);

            $this->validator->addField($vo->codloja, $permissoes->get("labelmenu"))->required();
            $this->validator->addField($vo->codpaciente, "Paciente")->required();
            $this->validator->addField($vo->codprofissional, "Profissional")->required();
            $this->validator->addField($vo->codfinalidadeatendimentoclinico, "Finalidade do atendimento")->required();
            $this->validator->addField($vo->dataabertura, "Data de Abertura")->required();
            $this->validator->addField($vo->horaabertura, "Hora de Abertura")->required();
            $this->validator->validateAll();

            if (empty($vo->codatendimentoclinico)) {
                $vo->anotacoes = $this->salvarRespostas($vo);
            }

            $model = new AtendimentosClinicos();
            $vo = $model->insertNew($vo);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Atendimento cadastrada com sucesso.", 'id' => $vo->codatendimentoclinico);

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
        $vo = new AtendimentosClinicosVO();
        $vo->codatendimentoclinico = $id;

        $model = new AtendimentosClinicos();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new AtendimentosClinicosVO();
                $vo->codatendimentoclinico = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new AtendimentosClinicos();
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

                $vo = new AtendimentosClinicosVO();
                $vo->codatendimentoclinico = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new AtendimentosClinicos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function insertFile(Request $request, Response $response, $args)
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

            $vo = new AtendimentosClinicosFilterVO();
            $vo->codatendimentoclinico = $this->getVal($args, 'id');
            $model = new AtendimentosClinicos();
            $model->listarDadosAMF($vo);

            if (getCounter($model->result) <= 0) {
                return $response->withJson(array('success' => false, 'msg' => 'Atendimento não localizada'), 404);
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {

                $_FILES['filesInput'] = $file;

                $vo = new FilesVO();
                $vo->codatendimentoclinico = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codatendimentoclinico, DIRFILES, ConexaoPadrao::getSchema());

                $vo->link = $obImag->getNovoNome();
                $vo->nome = $obImag->getName();
                $vo->tamanho = $obImag->getTamanho();
                $vo->tipo = $obImag->getMime();

                $vo->mandatoryProp(array("codatendimentoclinico"));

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

    public function startCare(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $vo = $this->prepareVO($this->body, new AtendimentosClinicosVO);

            $this->validator->addField($vo->codpaciente, "Paciente")->required();
            $this->validator->addField($vo->codprofissional, "Profissional")->required();
            $this->validator->addField($vo->codfinalidadeatendimentoclinico, "Finalidade do atendimento")->required();
            $this->validator->validateAll();

            (new AtendimentosClinicos())->iniciarTratamento($vo);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Tratamento iniciado!", 'id' => $vo->codatendimentoclinico);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function print(Request $request, Response $response, $args)
    {

        $vo = new AtendimentosClinicosFilterVO();
        $vo->codatendimentoclinico = $this->getVal($args, 'id');

        return $this->printReport($response, (new AtendimentosClinicos())->printAtendimento($vo)->renderizar());
    }

    private function salvarRespostas(AtendimentosClinicosVO $dados)
    {

        $str = "";

        if (isset($dados->respostas)) {

            foreach ($dados->respostas as $resposta) {

                $perguntasPesquisasVO = new PerguntasPesquisasVO();
                $perguntasPesquisasVO->codpesquisa = $resposta["codpesquisa"];
                $perguntasPesquisasVO->codperguntapesquisa = $resposta["codperguntapesquisa"];

                $perguntasPesquisa = new PerguntasPesquisa();
                $perguntasPesquisa->listarDadosAMF($perguntasPesquisasVO);

                $str .= "- " . $perguntasPesquisa->get("pergunta") . ":";
                $str .= "\n";
                $str .= "  " . (empty($resposta["resposta"]) ? "(não informado)" : $resposta["resposta"]);
                $str .= "\n";
                $str .= "\n";

            }
        }

        return $str;

    }

}

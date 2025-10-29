<?php

use Slim\Http\Request;
use Slim\Http\Response;

class TicketsAtendimentoController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new TicketsAtendimento();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new TicketsAtendimentoFilterVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "dataabertura", "dataconclusao", "assunto", "departamento", "cliente", "status", "atendente", "prioridade"];
        $model->listarDadosAMF($this->setVO($request, new TicketsAtendimentoFilterVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new TicketsAtendimentoFilterVO();
        $vo->codticketatendimento = $this->getVal($args, 'id');

        $model = new TicketsAtendimento();
        $model->listarDadosAMF($vo);

        $model->set("countfiles", 0);

        $filesVO = new FilesVO();
        $filesVO->codticketatendimento = $model->get("codticketatendimento");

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
            $vo = $this->prepareVO($this->body, new TicketsAtendimentoVO);

            $this->validator->addField($vo->codcliente, "Cliente")->required();
            $this->validator->addField($vo->assunto, "Assunto")->required();
            $this->validator->addField($vo->mensagem, "Mensagem")->required();
            $this->validator->addField($vo->dataabertura, "Data Abertura")->required();
            $this->validator->addField($vo->horaabertura, "Hora Abertura")->required();
            $this->validator->validateAll();

            $model = new TicketsAtendimento();
            $vo = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Ticket cadastrado com sucesso.", 'id' => $vo->codticketatendimento);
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
        $vo = new TicketsAtendimentoVO();
        $vo->codticketatendimento = $id;

        $model = new TicketsAtendimento();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new TicketsAtendimentoVO();
                $vo->codticketatendimento = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new TicketsAtendimento();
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

                $vo = new TicketsAtendimentoVO();
                $vo->codticketatendimento = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new TicketsAtendimento();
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

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['filesInput'] = $file;

                $vo = new FilesVO();
                $vo->codticketatendimento = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codticketatendimento, DIRFILES, ConexaoPadrao::getSchema());

                $vo->link = $obImag->getNovoNome();
                $vo->nome = $obImag->getName();
                $vo->tamanho = $obImag->getTamanho();
                $vo->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($vo);
            }

            return $response->withJson(array('success' => true, 'msg' => "Anexo salvo com sucesso"), 200);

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

            return $response->withJson(array('success' => true, 'msg' => "Anexo removido com sucesso"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    // Interações
    public function getListInteracoes(Request $request, Response $response, $args = null)
    {
        $vo = new InteracoesTicketAtendimentoVO();
        $vo->codticketatendimento = $this->getVal($args, 'codticketatendimento');

        $model = new InteracoesTicketAtendimento();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneInteracoes(Request $request, Response $response, $args = null)
    {
        $vo = new InteracoesTicketAtendimentoVO();
        $vo->codticketatendimento = $this->getVal($args, 'codticketatendimento');
        $vo->codinteracaoticketsatendimento = $this->getVal($args, 'codinteracaoticketsatendimento');

        $model = new InteracoesTicketAtendimento();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveInteracoes(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new InteracoesTicketAtendimentoVO);

            $model = new InteracoesTicketAtendimento();
            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'id' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeInteracoes(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new InteracoesTicketAtendimentoVO();
            $vo->codinteracaoticketsatendimento = $this->getVal($args, 'codinteracaoticketsatendimento');

            $model = new InteracoesTicketAtendimento();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiInteracoes(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new InteracoesTicketAtendimentoVO();
                $vo->codinteracaoticketsatendimento = $this->getVal($item, 'codinteracaoticketsatendimento');

                $model = new InteracoesTicketAtendimento();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        $model = new TicketsAtendimento();

        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $total = $model->countDataToApi($this->setVOForCountToApi($request, new TicketsAtendimentoVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, new TicketsAtendimentoVO, $currentPage);

        $model->listarDadosToApi($vo);

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);
    }

    public function getOneToApi(Request $request, Response $response, $args)
    {
        $vo = new TicketsAtendimentoVO();
        $vo->codticketatendimento = $this->getVal($args, 'id');

        $model = new TicketsAtendimento();
        $model->listarDadosToApi($vo);

        $interacoesVO = new InteracoesTicketAtendimentoVO();
        $interacoesVO->codticketatendimento = $model->get("id");
        $interacoesModel = new InteracoesTicketAtendimento();
        $interacoesModel->listarDadosApi($interacoesVO);

        $model->set("interacoes", $interacoesModel->result);

        $filesVO = new FilesVO();
        $filesVO->codticketatendimento = $model->get("id");
        $files = new Files();
        $files->listToApi($filesVO);

        $model->set("files", $files->result);

        return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);
    }

    public function saveToApi(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        try {
            $vo = $this->prepareVO($this->body, new TicketsAtendimentoApiVO);

            $this->validator->addField($vo->codcliente, "Cliente")->required();
            $this->validator->addField($vo->assunto, "Assunto")->required();
            $this->validator->addField($vo->mensagem, "Mensagem")->required();
            $this->validator->addField($vo->dataabertura, "Data Abertura")->required();
            $this->validator->addField($vo->horaabertura, "Hora Abertura")->required();
            $this->validator->addField($vo->codloja, "Loja")->required();
            $this->validator->validateAll();

            $model = new TicketsAtendimento();
            $vo = $model->insertNewApi($vo);

            // Faz o upload de arquivos
            $this->uploadApiFiles($vo);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(['success' => true, 'msg' => "Ticket cadastrado com sucesso.", 'id' => $vo->codticketatendimento], 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function saveInteracoesToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        try {
            $vo = $this->prepareVO($this->body, new InteracoesTicketAtendimentoVO);

            $model = new InteracoesTicketAtendimento();
            $id = $model->insertNewApi($vo);

            $vo = $this->prepareVO($this->body, new InteracoesTicketAtendimentoApiVO);
            // Faz o upload de arquivos
            $this->uploadApiFiles($vo);

            // Obtem o ticket para fazer atualizações nele
            $ticketVO = new TicketsAtendimentoVO();
            $ticketVO->codticketatendimento = $vo->codticketatendimento;
            $ticketModel = new TicketsAtendimento();
            $ticketModel->listarDadosAMF($ticketVO);

            if (getCounter($ticketModel->result) > 0) {
                $ticketVO = $this->prepareVO($ticketModel->result[0], new TicketsAtendimentoVO);

                // Verifica se é conclusão e define a data de conclusão do ticket
                if ($vo->codstatusticketatendimento == $this->getValParamForceFalse("codstatusticketatendimentopadraofinalizacao")) {
                    $ticketVO->dataconclusao = $this->getCurrentDate();
                    $ticketVO->horaconclusao = $this->getCurrentTime();
                    $ticketModel->insertNew($ticketVO);
                }

                // Atribui ticket para outro atendente
                if (!empty($vo->codatendenteatribuicao)) {
                    $ticketVO->codatendente = $vo->codatendenteatribuicao;
                    $ticketModel->insertNew($ticketVO);
                }
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(['success' => true, 'msg' => "Interação cadastrada com sucesso.", 'id' => $id], 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);

        }

    }

    private function uploadApiFiles($vo)
    {
        $arrFiles = [];

        //dd($vo);
        //dd($_FILES['files']);

        if (isset($_FILES['files'])) {
            for ($i = 0; $i < getCounter($_FILES['files']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['files']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['files']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['files']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['files']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['files'] = $file;

                $filesVO = new FilesVO();
                $filesVO->codticketatendimento = $vo->codticketatendimento;

                $obImag = new Imagens('files');
                $obImag->carregaFiles('_fl_' . $filesVO->codticketatendimento, DIRFILES, ConexaoPadrao::getSchema());

                $filesVO->link = $obImag->getNovoNome();
                $filesVO->nome = $obImag->getName();
                $filesVO->tamanho = $obImag->getTamanho();
                $filesVO->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($filesVO);
            }
        }

        //dd($vo);

        $file_size = '5M';
        //Recupera, anexos do pedidos em BASE64
        if (isset($vo->filesBase64)) {

            foreach ($vo->filesBase64 as $key => $item) {

                if (isset($item['base64'])) {

                    $imageInfo = explode(";base64,", $item['base64']);
                    $data_base = explode("/", $imageInfo[0]);
                    $imgExt = str_replace($data_base[0] . '/', '', $imageInfo[0]);
                    $image = str_replace(' ', '+', $imageInfo[1]);

                    $file = $this->saveBase64AsFile($image);
                    $file->setExtension($imgExt);

                    copy($file->getPath(), $file->getPath() . "." . $file->getExtension());

                    $obImag = new Imagens("", $file->getPath() . "." . $file->getExtension());
                    $obImag->justCopyFiles('_fl_' . $vo->codticketatendimento, DIRFILES, ConexaoPadrao::getSchema());

                    $filesVO = new FilesVO();

                    // verifica tamanho do arquivo
                    if ($this->checkFileSize($file->getSize(), $file_size) == false) {
                        throw new SequenceException("O arquivo enviado deve ser menor que {$file_size} para o campo: " . $key);
                    }

                    $filesVO->codticketatendimento = $vo->codticketatendimento;
                    $filesVO->nome = $item['name'];
                    $filesVO->link = $obImag->getNovoNome();
                    $filesVO->tamanho = $obImag->getTamanho();
                    $filesVO->tipo = $obImag->getMime();

                    $model = new Files();
                    $model->inserirDadosAMF($filesVO);

                }

            }
        }

    }

    public function signDocument(Request $request, Response $response, $args = null)
    {
        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $this->throwLine($this->getVal($args, "codfile"), ADAO::MODULO_TICKETS_ATENDIMENTO, $this->getVal($args, "id"), "codticketatendimento");

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('success' => true, 'msg' => "Documento elegido para processo de assinatura."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

}

<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ArquivosGedController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new ArquivosGed();

        if (! is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new ArquivosGedVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "titulo", "datacadastro"];
        $model->listarDadosAMF($this->setVO($request, new ArquivosGedVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo                = new ArquivosGedVO();
        $vo->codarquivoged = $this->getVal($args, 'id');

        $model = new ArquivosGed();
        $model->listarDadosAMF($vo);

        $model->set("countfiles", 0);

        $filesVO                = new FilesVO();
        $filesVO->codarquivoged = $model->get("codarquivoged");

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
            $vo = $this->prepareVO($this->body, new ArquivosGedVO);

            $this->validator->validateAllByConfig($vo, "arquivosged", (empty($vo->codarquivoged) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new ArquivosGed();
            $vo    = $model->insertNew($vo);
            $data  = ['success' => true, 'msg' => "Categoria cadastrada com sucesso.", 'id' => $vo->codarquivoged];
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
        $vo                = new ArquivosGedVO();
        $vo->codarquivoged = $id;

        $model = new ArquivosGed();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo                = new ArquivosGedVO();
                $vo->codarquivoged = $this->getVal($item, "id");
                $vo->inativar      = "f";

                $model = new ArquivosGed();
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

                $vo                = new ArquivosGedVO();
                $vo->codarquivoged = $this->getVal($item, "id");
                $vo->inativar      = "t";

                $model = new ArquivosGed();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        return $response->withJson(['msg' => "Registros inativados com sucesso."], 200);
    }

    public function insertFile(Request $request, Response $response, $args = null)
    {
        try {
            // Verifica se existem arquivos já inseridos
            $filesVO                = new FilesVO();
            $filesVO->codarquivoged = $this->getVal($args, 'id');

            // $files = new Files();
            // $files->listToServices($filesVO);

            // if ($files->countResults > 0) {
            //     return $response->withJson(['success' => false, 'msg' => 'Não foi possível fazer o upload do arquivo pois já existe um arquivo inserido para este item'], 400);
            // }

            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];
            for ($i = 0; $i < getCounter($_FILES['filesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['filesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"]     = $_FILES['filesInput']["name"][$i];
                $arrFiles[$i]["size"]     = $_FILES['filesInput']["size"][$i];
                $arrFiles[$i]["error"]    = $_FILES['filesInput']["error"][$i];
            }

            $arquivosGedVO                = new ArquivosGedVO();
            $arquivosGedVO->codarquivoged = $this->getVal($args, 'id');

            $model = new ArquivosGed();
            $model->listarDadosAMF($arquivosGedVO);

            $arquivosGedVO->codloja       = $model->get("codloja");
            $arquivosGedVO->codcadastro   = $model->get("codcadastro");
            $arquivosGedVO->codarquivoged = $model->get("codarquivoged");

            if (getCounter($model->result) <= 0) {
                return $response->withJson(['success' => false, 'msg' => 'Arquivo GED não localizado'], 404);
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['filesInput'] = $file;

                $vo                = new FilesVO();
                $vo->codarquivoged = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codarquivoged, DIRFILES, ConexaoPadrao::getSchema());

                $vo->link    = $obImag->getNovoNome();
                $vo->nome    = $obImag->getName();
                $vo->tamanho = $obImag->getTamanho();
                $vo->tipo    = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($vo);
            }

            (new ArquivosGed())->prepareNotification($arquivosGedVO);

            return $response->withJson(['success' => true, 'msg' => "Arquivo anexado com sucesso"], 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function deleteFile(Request $request, Response $response, $args = null)
    {
        try {

            $vo          = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');

            $model = new Files();
            $model->deletarDadosAMF($vo);

            return $response->withJson(['success' => true, 'msg' => "Arquivo removido com sucesso"], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function getAllToApi(Request $request, Response $response)
    {
        try {
            $model = new ArquivosGed();

            $currentPage      = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, new ArquivosGedVO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new ArquivosGedVO, $currentPage);
            $model->listarDadosApi($vo);

            foreach ($model->result as $i => $item) {
                $filesVO                = new FilesVO();
                $filesVO->codarquivoged = $item->id;

                $files = new Files();
                $files->listToServices($filesVO);

                $model->result[$i]->arquivos = $files->result;
            }

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getAllFromDirectoryToApi(Request $request, Response $response, $args = null)
    {
        try {
            $model = new ArquivosGed();

            $currentPage      = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $vo                  = $this->setVOForCountToApi($request, new ArquivosGedVO);
            $vo->coddiretorioged = (int) $this->getVal($args, 'id');

            $total = $model->countDataToApi($vo)[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo                  = $this->setVOToApi($request, new ArquivosGedVO, $currentPage);
            $vo->coddiretorioged = (int) $this->getVal($args, 'id');

            $model->listarDadosApi($vo);

            foreach ($model->result as $i => $item) {
                $filesVO                = new FilesVO();
                $filesVO->codarquivoged = $item->id;

                $files = new Files();
                $files->listToServices($filesVO);

                $model->result[$i]->arquivos = $files->result;
            }

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args)
    {
        $vo                = new ArquivosGedVO();
        $vo->codarquivoged = (int) $this->getVal($args, 'id');
        $vo->codcadastro   = (int) $request->getParam("codcadastro");

        if (empty($vo->codarquivoged)) {
            return $response->withJson($this->prepareErrorResponseToApi("Código do diretório não fornecido"), 400);
        }

        $model = new ArquivosGed();
        $model->listarDadosApi($vo);

        if (empty($model->result)) {
            return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
        }

        $filesVO                = new FilesVO();
        $filesVO->codarquivoged = $model->get("id");

        $files = new Files();
        $files->listToServices($filesVO);

        $model->set("arquivos", $files->result);

        return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

    }

    public function downloadComapctedFilesToApi(Request $request, Response $response, $args)
    {

        try {

            $arquivosGedVO                = new ArquivosGedVO();
            $arquivosGedVO->codarquivoged = (int) $this->getVal($args, 'id');
            $arquivosGedVO->codcadastro   = (int) $request->getParam("codcadastro");

            $arquivosGedVO->mandatoryProp(["codarquivoged", "codcadastro"]);

            $arr_arquivos_ged = (new ArquivosGed())->listarDadosAMF($arquivosGedVO);

            if (count($arr_arquivos_ged) == 0) {
                throw new SequenceException("Não existem arquivos para este proprietário");
            }

            $filesVO                = new FilesVO();
            $filesVO->codarquivoged = $arquivosGedVO->codarquivoged;

            $model = new Files();
            $model->listarDadosAMF($filesVO);

            if (count($model->result) == 0) {
                throw new SequenceException("Não existem arquivos para este titulo");
            }

            $arr_files = [];

            foreach ($model->result as $key => $value) {
                # code...

                $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $model->getItemNew('link', $key);

                if (! file_exists($link)) {
                    throw new SequenceException("Arquivo {$link} - {$model->getItemNew('link', $key)} não existe no diretório");
                }

                $arr_files[] = ['path' => $link, 'name' => $model->getItemNew('nome', $key)];
            }

            $stdFile = $this->compressFiles($arr_files);

            $mime_type = $this->filenameToType($stdFile->path);

            $response->write(file_get_contents($stdFile->path));
            return $response->withHeader('Content-Type', $mime_type)
                ->withHeader('Content-Length', filesize($stdFile->path))
                ->withHeader('Content-Description', 'File Transfer')
                ->withHeader('Content-Transfer-Encoding', 'binary')
                ->withHeader('Content-Disposition', 'attachment; filename="' . $stdFile->filename . '"')
                ->withHeader('Expires', '0')
                ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                ->withHeader('Pragma', 'public');

        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }

    }

}

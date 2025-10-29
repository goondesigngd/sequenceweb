<?php

use Slim\Http\Request;
use Slim\Http\Response;

class CheckinMercadoriasController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new CheckinMercadorias();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new CheckinMercadoriasVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "referencia", "datacadastro", "cliente", "observacao", "produto"];
        $model->listarDadosAMF($this->setVO($request, new CheckinMercadoriasVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new CheckinMercadoriasVO();
        $vo->codcheckinmercadoria = $this->getVal($args, 'id');

        $model = new CheckinMercadorias();
        $model->listarDadosAMF($vo);

        // Imagens
        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codcheckinmercadoria = $vo->codcheckinmercadoria;
        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->listToServices($fotosCadastrosVO);

        $model->set("imgs", $fotosCadastros->result);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {

            $vo = $this->prepareVO($this->body, new CheckinMercadoriasVO);

            $this->validator->validateAllByConfig($vo, "checkinmercadorias", (empty($vo->codcheckinmercadoria) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new CheckinMercadorias();
            $vo = $model->insertNew($vo);

            (new CheckinMercadorias())->prepareNotification($vo);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = ['success' => true, 'msg' => "Check-In efetuado com sucesso.", 'id' => $vo->codcheckinmercadoria];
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
        $vo = new CheckinMercadoriasVO();
        $vo->codcheckinmercadoria = $id;

        $model = new CheckinMercadorias();
        $model->excluir($vo);
    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {
            $body = $request->getParsedBody();

            $vo = new CheckinMercadoriasVO();
            $vo->codcheckinmercadoria = $this->getVal($args, 'id');

            $model = new CheckinMercadorias();
            $model->listarDadosAMF($vo);

            $paginasVO = new PaginasVO();
            $paginasVO->codpagina = $this->getVal($body, 'codpagina');

            $paginas = new Paginas();
            $paginas->listarDadosAMF($paginasVO);

            $paginasVO->tipodimensaopq = $paginas->result[0]->tipodimensaopq;
            $paginasVO->tipodimensaogd = $paginas->result[0]->tipodimensaogd;
            $paginasVO->dimensaofixapq = $paginas->result[0]->dimensaofixapq;
            $paginasVO->dimensaofixagd = $paginas->result[0]->dimensaofixagd;
            $paginasVO->alturafixapq = $paginas->result[0]->alturafixapq;
            $paginasVO->largurafixapq = $paginas->result[0]->largurafixapq;
            $paginasVO->alturafixagd = $paginas->result[0]->alturafixagd;
            $paginasVO->largurafixagd = $paginas->result[0]->largurafixagd;
            $paginasVO->qualidadeimg = (int) $paginas->result[0]->qualidadeimg;
            $paginasVO->qualidadeimg = ($paginasVO->qualidadeimg == 0 ? null : $paginasVO->qualidadeimg);

            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];
            for ($i = 0; $i < getCounter($_FILES['imagesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['imagesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['imagesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['imagesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['imagesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['imagesInput'] = $file;

                $obFotoCadastrosVO = new FotosCadastrosVO();
                $obFotoCadastrosVO->codcheckinmercadoria = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codcheckinmercadoria, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codcheckinmercadoria, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codcheckinmercadoria, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codcheckinmercadoria, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codcheckinmercadoria, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codcheckinmercadoria, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codcheckinmercadoria, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codcheckinmercadoria, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();
                $obFotosCadastros->cadastraImgCheckin($obFotoCadastrosVO);
            }

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function updateImage(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        try {
            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');
            $fotosCadastroVO->title = $this->getVal($body, 'title');

            $model = new FotosCadastros();
            $model->alterarDescricao($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function definirCapaImage(Request $request, Response $response, $args = null)
    {
        try {
            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codcheckinmercadoria = $this->getVal($args, 'id');
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->definirImagemCapa($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteImage(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new FotosCadastrosVO();
            $vo->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteMultiImage(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new FotosCadastrosVO();
                $vo->codfotocadastro = $this->getVal($item, 'codfotocadastro');

                $model = new FotosCadastros();
                $model->deletarDadosAMF($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function getAllToApi(Request $request, Response $response)
    {
        try {
            $model = new CheckinMercadorias();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $total = $model->countDataToApi($this->setVOForCountToApi($request, new CheckinMercadoriasVO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new CheckinMercadoriasVO, $currentPage);
            $model->listarDadosApi($vo);

            foreach ($model->result as $i => $item) {
                $filesVO = new FotosCadastrosVO();
                $filesVO->codcheckinmercadoria = $item->id;

                $files = new FotosCadastros();
                $files->listToServices($filesVO);

                $model->result[$i]->arquivos = $files->result;
            }

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {
        $vo = new CheckinMercadoriasVO();
        $vo->codcheckinmercadoria = (int) $this->getVal($args, 'id');

        if (empty($vo->codcheckinmercadoria)) {
            return $response->withJson($this->prepareErrorResponseToApi("Código do diretório não fornecido"), 400);
        }

        $model = new CheckinMercadorias();
        $model->listarDadosApi($vo);

        if (empty($model->result)) {
            return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
        }

        $filesVO = new FilesVO();
        $filesVO->codcheckinmercadoria = $model->get("id");

        $files = new Files();
        $files->listToServices($filesVO);

        $model->set("arquivos", $files->result);

        return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

    }

    public function orderImages(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            foreach($body as $i => $item) {
                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codfotocadastro = $this->getVal($this->getVal($item, 'item'), 'codfotocadastro');
                $fotosCadastrosVO->ordem = $i + 1;

                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->orderItem($fotosCadastrosVO);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Ordenação realizada com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

}

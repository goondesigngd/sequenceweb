<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AtletasController extends Controller
{

    /* Lista lojas para API */
    public function lista($request, $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao objeto VO
             */
            $cadastrosVO = new AtletasVO();

            $cadastrosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $cadastrosVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
            $cadastrosVO->nome = $this->getObjectElementByProperty($this->json_parsed->filter_params, "nome");
            $cadastrosVO->usuario = $this->getObjectElementByProperty($this->json_parsed->filter_params, "usuario");
            $cadastrosVO->senha = $this->getObjectElementByProperty($this->json_parsed->filter_params, "senha");
            $cadastrosVO->hash = $this->getObjectElementByProperty($this->json_parsed->filter_params, "hash");

            $cadastrosVO->usuario = trim($cadastrosVO->usuario);
            $cadastrosVO->senha = trim($cadastrosVO->senha);

            // filtrar um endereço especifico
            $codendereco = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codendereco");

            // havendo filtro, busca uma proxima vez com o fitro
            $cadastrosVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $cadastrosVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $cadastrosVO -> offset;
            $cadastrosVO->offset = $cadastrosVO->offset > 0 ? ($cadastrosVO->offset - 1) * $cadastrosVO->limite : 0;

            $modelCadastros = new Atletas();
            $modelCadastros->listToServices($cadastrosVO);

            for ($i = 0; $i < $modelCadastros->countResults; $i++) {

                //GET ADRESS
                $enderecosVO = new EnderecosVO();
                $enderecosVO->codcadastro = $modelCadastros->get('codcadastro');
                $enderecosVO->codendereco = $codendereco;

                $modelEnderecos = new Enderecos();
                $modelEnderecos->listToServices($enderecosVO);

                $modelCadastros->result[$i]->address = $modelEnderecos->result;

                //GET AWAY CONTACTS
                $formasContatosVO = new FormasContatosVO();
                $formasContatosVO->codcadastro = $modelCadastros->get('codcadastro');

                $modelFormasContatos = new FormasContatos();
                $modelFormasContatos->listToServices($formasContatosVO);

                $modelCadastros->result[$i]->away_contacts = $modelFormasContatos->result;

                //GET DOCUMENTS
                $documentosVO = new DocumentosVO();
                $documentosVO->codcadastro = $modelCadastros->get('codcadastro');

                $modelDocumentos = new Documentos();
                $modelDocumentos->listToServices($documentosVO);

                $modelCadastros->result[$i]->documents = $modelDocumentos->result;

            }

            $this->data = $this->paginations($modelCadastros->result);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function save(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $model = new Atletas();
            $vo = $this->prepareVO($this->body, new AtletasVO);

            $this->validator->addField($vo->nome, "Nome")->required();
            $this->validator->validateAll();

            $vo = $model->insertNewBlock($vo);

            $this->arrMsgSuccess["id"] = $vo->codcadastro;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new Atletas();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new AtletasVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "nome", "datanascimento", "datacadastro", "codcategoriaatleta", "codposicaoatleta", "codnucleoesportivo", "codturmaatleta"];

        //dd($this->setVO($request, new AtletasVO, $order, $this->total_rows));

        $model->getAll($this->setVO($request, new AtletasVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
        ]], 200);

    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new AtletasVO();
        $vo->codcadastro = $this->getVal($args, 'id');

        $model = new Atletas();
        $model->getAll($vo);

        // Obtem o endereço simplificado
        if ($this->getValParamForceFalse("cadastroenderecoindividual")) {
            $voEnderecos = new EnderecosVO();
            $voEnderecos->codcadastro = $model->get("codcadastro");

            $modelEnderecos = new Enderecos();
            $modelEnderecos->listarDadosAMF($voEnderecos);

            if (getCounter($modelEnderecos->result) > 0) {
                $model->result[0]->endereco = $modelEnderecos->result[0];
            }
        }

        // Obtem a forma de contato simplificada
        if ($this->getValParamForceFalse("cadastrocontatoindividual")) {
            $voFormaContato = new FormasContatosVO();
            $voFormaContato->codcadastro = $model->get("codcadastro");

            $modelFormaContato = new FormasContatos();
            $modelFormaContato->listarDadosAMF($voFormaContato);

            if (getCounter($modelFormaContato->result) > 0) {
                $model->result[0]->formacontato = $modelFormaContato->result[0];
            }
        }

        // Obtem o documento simplificado
        if ($this->getValParamForceFalse("cadastrodocumentoindividual")) {
            $voDocumentos = new DocumentosVO();
            $voDocumentos->codcadastro = $model->get("codcadastro");

            $modelDocumentos = new Documentos();
            $modelDocumentos->listarDadosAMF($voDocumentos);

            if (getCounter($modelDocumentos->result) > 0) {
                $model->result[0]->documentos = $modelDocumentos->result;
            }
        }

        // Obtem o dado do atleta
        //if($this->getValParamForceFalse("cadastrodadosatleta")) {
        $voDadoAtleta = new DadosAtletaVO();
        $voDadoAtleta->codcadastro = $model->get("codcadastro");

        $modelDadoAtleta = new DadosAtleta();
        $modelDadoAtleta->listarDadosAMF($voDadoAtleta);

        if (getCounter($modelDadoAtleta->result) > 0) {
            $model->result[0]->dadoatleta = $modelDadoAtleta->result[0];
        }
        //}

        // Obtem as fotos
        $model->result[0]->countimgs = 0;

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codcadastro = (int) $model->getItem(0, "codcadastro");
        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->listToServices($fotosCadastrosVO);

        $model->result[0]->countimgs = $fotosCadastros->countResults;

        for ($i = 0; $i < getCounter($fotosCadastros->result); $i++) {
            if (!empty($fotosCadastros->result[$i]->fotogd)) {
                $arr = explode(".", $fotosCadastros->result[$i]->fotogd);
                $fotosCadastros->result[$i]->extension = $arr[getCounter($arr) - 1];
            }
        }

        $model->result[0]->imgs = $fotosCadastros->result;

        return $response->withJson($model->result[0], 200);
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
        $vo = new AtletasVO();
        $vo->codcadastro = $id;

        $modal = new Atletas();
        $modal->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new AtletasVO();
                $vo->codcadastro = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Atletas();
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

                $vo = new AtletasVO();
                $vo->codcadastro = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Atletas();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    // Documentos
    public function getListDocumentos(Request $request, Response $response, $args = null)
    {
        $vo = new DocumentosVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');

        $model = new Documentos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneDocumentos(Request $request, Response $response, $args = null)
    {
        $vo = new DocumentosVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');
        $vo->coddocumento = $this->getVal($args, 'coddocumento');

        $model = new Documentos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveDocumentos(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new Documentos();
            $id = $model->insertNew($this->prepareVO($body, new DocumentosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeDocumentos(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new DocumentosVO();
            $vo->coddocumento = $this->getVal($args, 'coddocumento');

            $model = new Documentos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiDocumentos(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new DocumentosVO();
                $vo->coddocumento = $this->getVal($item, 'coddocumento');

                $model = new Documentos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Formas Contatos
    public function getListFormasContatos(Request $request, Response $response, $args = null)
    {
        $vo = new FormasContatosVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');

        $model = new FormasContatos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneFormasContatos(Request $request, Response $response, $args = null)
    {
        $vo = new FormasContatosVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');
        $vo->codformacontato = $this->getVal($args, 'codformacontato');

        $model = new FormasContatos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveFormasContatos(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new FormasContatos();
            $id = $model->insertNew($this->prepareVO($body, new FormasContatosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeFormasContatos(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new FormasContatosVO();
            $vo->codformacontato = $this->getVal($args, 'codformacontato');

            $model = new FormasContatos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiFormasContatos(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new FormasContatosVO();
                $vo->codformacontato = $this->getVal($item, 'codformacontato');

                $model = new FormasContatos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Endereços
    public function getListEnderecos(Request $request, Response $response, $args = null)
    {
        $vo = new EnderecosVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');

        $model = new Enderecos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneEnderecos(Request $request, Response $response, $args = null)
    {
        $vo = new EnderecosVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');
        $vo->codendereco = $this->getVal($args, 'codendereco');

        $model = new Enderecos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveEnderecos(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new Enderecos();
            $id = $model->insertNew($this->prepareVO($body, new EnderecosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeEnderecos(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new EnderecosVO();
            $vo->codendereco = $this->getVal($args, 'codendereco');

            $model = new Enderecos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiEnderecos(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new EnderecosVO();
                $vo->codendereco = $this->getVal($item, 'codendereco');

                $model = new Enderecos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Dados Bancários
    public function getListDadosBancariosAtletas(Request $request, Response $response, $args = null)
    {
        $vo = new DadosBancariosAtletasVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');

        $model = new DadosBancariosAtletas();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneDadosBancariosAtletas(Request $request, Response $response, $args = null)
    {
        $vo = new DadosBancariosAtletasVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');
        $vo->coddadobancariocadastro = $this->getVal($args, 'coddadobancariocadastro');

        $model = new DadosBancariosAtletas();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveDadosBancariosAtletas(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new DadosBancariosAtletas();
            $id = $model->insertNew($this->prepareVO($body, new DadosBancariosAtletasVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeDadosBancariosAtletas(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new DadosBancariosAtletasVO();
            $vo->coddadobancariocadastro = $this->getVal($args, 'coddadobancariocadastro');

            $model = new DadosBancariosAtletas();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiDadosBancariosAtletas(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new DadosBancariosAtletasVO();
                $vo->coddadobancariocadastro = $this->getVal($item, 'coddadobancariocadastro');

                $model = new DadosBancariosAtletas();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {
            $body = $request->getParsedBody();

            $cadastrosVO = new AtletasVO();
            $cadastrosVO->codcadastro = $this->getVal($args, 'id');

            $model = new Atletas();
            $model->listarDadosAMF($cadastrosVO);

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

                $obFotoAtletasVO = new FotosCadastrosVO();
                $obFotoAtletasVO->codcadastro = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoAtletasVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoAtletasVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoAtletasVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoAtletasVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoAtletasVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoAtletasVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoAtletasVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoAtletasVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoAtletasVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoAtletasVO->fotogd = $obImag->getNovoNome();

                $obFotoAtletasVO->nome = $obImag->getName();
                $obFotoAtletasVO->title = $obImag->getTitle();
                // dd($obFotoAtletasVO);
                $obFotosCadastros->cadastraImgCadastros($obFotoAtletasVO);
            }

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function definirCapaImage(Request $request, Response $response, $args = null)
    {
        try {

            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codcadastro = $this->getVal($args, 'id');
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->definirImagemCapa($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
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

    public function getListAll(Request $request, Response $response, $args = null)
    {
        $model = new Atletas();
        $model->getAll();
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getFichaAtleta(Request $request, Response $response, $args = null)
    {

        $vo = new DadosAtletaVO();
        $vo->codcadastro = $this->getVal($args, 'id');
        $model = new DadosAtleta();
        $model->listarDadosFichaAtleta($vo);

        if (getCounter($model->result) <= 0) {
            return $response->withJson(array('success' => false, 'msg' => 'Movimento não encontrado no sistema'), 404);
        }

        switch ($model->result[0]->turnoescola) {
            case DadosAtleta::TURNO_ESCOLA_MANHA:
                $model->result[0]->turnoescola = "Manhã";
                break;
            case DadosAtleta::TURNO_ESCOLA_TARDE:
                $model->result[0]->turnoescola = "Tarde";
                break;
            case DadosAtleta::TURNO_ESCOLA_NOITE:
                $model->result[0]->turnoescola = "Noite";
                break;
            default:
                break;
        }

        // Endereço
        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $vo->codcadastro;
        $enderecosModel = new Enderecos();
        $enderecosModel->listarDadosAMF($enderecosVO);
        $model->result[0]->endereco = $enderecosModel->result[0];

        // Forma Contato
        $formasContatosVO = new FormasContatosVO();
        $formasContatosVO->codcadastro = $vo->codcadastro;
        $formasContatosModel = new FormasContatos();
        $formasContatosModel->listarDadosAMF($formasContatosVO);
        $model->result[0]->formacontato = $formasContatosModel->result[0];

        // Imagem
        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codcadastro = $vo->codcadastro;
        $fotosCadastrosModel = new FotosCadastros();
        $fotosCadastrosModel->listarDadosAMF($fotosCadastrosVO);
        //$model->result[0]->imgs = $fotosCadastrosModel->result[0];

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $pdf = new GeradorDePdf("Ficha do Atleta");

        $foto = asset("img/img-person-perfil.png");
        //dd($foto);

        if (!empty($fotosCadastrosModel->get('codfotocadastro'))) {
            $foto = get_logo($fotosCadastrosModel->get('codfotocadastro'), 'codfotocadastro', 300);
        }

        //dd($foto);

        $pdf->escreverPagina(view("reports.athlete", [
            "logo" => get_logo($model->get("codloja")),
            "foto" => $foto,
            "ob_result" => $model->result[0],
        ]), null, null, $conf);

        $pdf->renderizar();

        return $this->printReport($response, $pdf->renderizar());

    }

    public function orderImages(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            foreach ($body as $i => $item) {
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

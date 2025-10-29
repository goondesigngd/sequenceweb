<?php

use Slim\Http\Request;
use Slim\Http\Response;

class PacientesController extends Controller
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
            $cadastrosVO = new PacientesVO();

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

            $modelCadastros = new Pacientes();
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

            $vo = $this->prepareVO($this->body, new PacientesVO);

            $this->validator->addField($vo->nome, "Nome")->required();
            $this->validator->validateAll();

            $model = new Pacientes();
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

        $model = new Pacientes();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new PacientesVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "nome", "datanascimento", "datacadastro", "codcategoriapaciente", "codposicaopaciente", "codnucleoesportivo", "codturmapaciente"];

        //dd($this->setVO($request, new PacientesVO, $order, $this->total_rows));

        $model->getAll($this->setVO($request, new PacientesFilterVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
        ]], 200);

    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new PacientesFilterVO();
        $vo->codcadastro = $this->getVal($args, 'id');

        $model = new Pacientes();
        $model->getAll($vo);

        //dd($this->getValParamForceFalse("cadastroenderecoindividual"));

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

        // Obtem o dado do paciente
        //if ($this->getValParamForceFalse("cadastrodadospaciente")) {
        $voDadoPaciente = new DadosPacienteVO();
        $voDadoPaciente->codcadastro = $model->get("codcadastro");

        $modelDadoPaciente = new DadosPaciente();
        $modelDadoPaciente->listarDadosAMF($voDadoPaciente);

        if (getCounter($modelDadoPaciente->result) > 0) {
            $model->result[0]->dadopaciente = $modelDadoPaciente->result[0];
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
        $vo = new PacientesVO();
        $vo->codcadastro = $id;

        $modal = new Pacientes();
        $modal->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new PacientesVO();
                $vo->codcadastro = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Pacientes();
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

                $vo = new PacientesVO();
                $vo->codcadastro = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Pacientes();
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
    public function getListDadosBancariosPacientes(Request $request, Response $response, $args = null)
    {
        $vo = new DadosBancariosPacientesVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');

        $model = new DadosBancariosPacientes();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneDadosBancariosPacientes(Request $request, Response $response, $args = null)
    {
        $vo = new DadosBancariosPacientesVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');
        $vo->coddadobancariocadastro = $this->getVal($args, 'coddadobancariocadastro');

        $model = new DadosBancariosPacientes();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveDadosBancariosPacientes(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new DadosBancariosPacientes();
            $id = $model->insertNew($this->prepareVO($body, new DadosBancariosPacientesVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeDadosBancariosPacientes(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new DadosBancariosPacientesVO();
            $vo->coddadobancariocadastro = $this->getVal($args, 'coddadobancariocadastro');

            $model = new DadosBancariosPacientes();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiDadosBancariosPacientes(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new DadosBancariosPacientesVO();
                $vo->coddadobancariocadastro = $this->getVal($item, 'coddadobancariocadastro');

                $model = new DadosBancariosPacientes();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function getListTratamento(Request $request, Response $response, $args = null)
    {
        $vo = new TratamentosPacientesVO();
        $vo->codpaciente = $this->getVal($args, 'id');

        $model = new TratamentosPacientes();
        $model->getAll($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function saveTratamento(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new TratamentosPacientesVO);

            $tratamentosPacientesVO = new TratamentosPacientesVO();
            $tratamentosPacientesVO->codpaciente = $vo->codpaciente;
            $tratamentosPacientesVO->codfinalidadeatendimentoclinico = $vo->codfinalidadeatendimentoclinico;
            $tratamentosPacientesVO->status = TratamentosPacientes::STATUS_TRATAMENTO_EM_TRATAMENTO;

            $tratamentosPacientes = new TratamentosPacientes();
            $tratamentosPacientes->getAll($tratamentosPacientesVO);

            if (count($tratamentosPacientes->result) == 0) {
                throw new SequenceException("Tratamento não encontrado.");
            }

            $vo->codtratamentopaciente = $tratamentosPacientes->getItemNew('codtratamentopaciente');
            $vo->status = TratamentosPacientes::STATUS_TRATAMENTO_ALTA;
            $vo->dataalta = $this->getCurrentDate();
            $vo->horaalta = $this->getCurrentTime();

            $model = new TratamentosPacientes();
            $model->forceFieldsEmpty(false);
            $vo = $model->insertNewBlock($vo);

            $data = array('success' => true, 'msg' => "Alta de paciente realizada.");
            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {
            $body = $request->getParsedBody();

            $cadastrosVO = new PacientesVO();
            $cadastrosVO->codcadastro = $this->getVal($args, 'id');

            $model = new Pacientes();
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

                $obFotoPacientesVO = new FotosCadastrosVO();
                $obFotoPacientesVO->codcadastro = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoPacientesVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoPacientesVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoPacientesVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoPacientesVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoPacientesVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoPacientesVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoPacientesVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoPacientesVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoPacientesVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoPacientesVO->fotogd = $obImag->getNovoNome();

                $obFotoPacientesVO->nome = $obImag->getName();
                $obFotoPacientesVO->title = $obImag->getTitle();
                // dd($obFotoPacientesVO);
                $obFotosCadastros->cadastraImgCadastros($obFotoPacientesVO);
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
        $model = new Pacientes();
        $model->getAll();
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getFichaPaciente(Request $request, Response $response, $args)
    {

        $vo = new DadosPacienteVO();
        $vo->codcadastro = $this->getVal($args, 'id');

        $model = new DadosPaciente();
        $model->listarDadosFichaPaciente($vo);

        if (getCounter($model->result) < 1) {
            return $response->withJson(array('success' => false, 'msg' => 'Não houve registro para impressão'), 404);
        }

        // Endereço
        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $vo->codcadastro;
        $enderecosModel = new Enderecos();
        $enderecosModel->listarDadosAMF($enderecosVO);
        $model->result[0]->endereco = $enderecosModel->result[0];

        //dd($model->result);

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

        //dd($model);

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $pdf = new GeradorDePdf("Ficha do Paciente");

        $foto = asset("img/img-person-perfil.png");
        //dd($foto);

        if (!empty($fotosCadastrosModel->get('codfotocadastro'))) {
            $foto = get_logo($fotosCadastrosModel->get('codfotocadastro'), 'codfotocadastro', 300);
        }

        //dd($foto);

        $pdf->escreverPagina(view("reports.patient", [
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

<?php

use Slim\Http\Request;
use Slim\Http\Response;

class CadastrosController extends Controller
{

    /* Lista lojas para API */
    public function lista($request, $response)
    {

        //$embaralhar = false;
        //$just_count = false;

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao objeto VO
             */
            $cadastrosVO = new CadastrosVO();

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

            $modelCadastros = new Cadastros();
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
     * Adição de registros
     */
    public function add(Request $request, Response $response)
    {

        $arrInf = array();

        $arr_returns = array();

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao aobjeto VO
             */

            for ($i = 0; $i < getCounter($this->json_parsed->customers); $i++) {

                $cadastrosVO = new CadastrosVO();

                $cadastrosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "codloja");
                $cadastrosVO->codlojacadastro = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "codloja");
                $cadastrosVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "codcadastro");
                $cadastrosVO->nome = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "nome");
                $cadastrosVO->fantasia = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "fantasia");
                $cadastrosVO->tipopessoa = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "tipopessoa");
                $cadastrosVO->tipocadastro = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "tipocadastro");
                $cadastrosVO->datanascimento = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "datanascimento");
                $cadastrosVO->sexo = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "sexo");
                $cadastrosVO->usuario = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "usuario");
                $cadastrosVO->senha = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "senha");
                $cadastrosVO->observacoes = $this->getObjectElementByProperty($this->json_parsed->customers[$i], "observacoes");

                $acceptnews = false;
                if ($this->getObjectElementByProperty($this->json_parsed->customers[$i], "acceptnews")) {
                    $acceptnews = $this->getSearchedOptions("yes-1-s-t-true-sim-on", $this->getObjectElementByProperty($this->json_parsed->customers[$i], "acceptnews"), true, false);
                }

                //***** ANALIZER ACCESS
                // if (!isset($this->json_parsed->analizer) || getCounter($this->json_parsed->analizer) == 0) {
                //     throw new SequenceException("sorry, but analizer has been sent empty");
                // }

                $cadastrosVO->ip = $this->getObjectElementByProperty($this->json_parsed->analizer, "ip");

                if (empty($cadastrosVO->datacadastro)) {
                    $cadastrosVO->datacadastro = $this->setQuotationMarkToDb($this->getCurrentDate());
                }

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                if ($this->getSearchedOptions("e-false-f", $this->getObjectElementByProperty($this->json_parsed->customers[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho
                    $modelCadastros = new Cadastros();
                    $modelCadastros->deletarDadosAMF($cadastrosVO);

                    if (!isset($arrInf[$modelCadastros->lastOperation])) {
                        $arrInf[$modelCadastros->lastOperation] = 0;
                    }
                    $arrInf[$modelCadastros->lastOperation]++;

                } else {

                    $obQuery = new QueryManager();
                    $obQuery->strartTransaction(__METHOD__);

                    $cadastrosVO->origem = Cadastros::ORIGEM_API;

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelCadastros = new Cadastros();
                    $cadastrosVO = $modelCadastros->insertNewBlock($cadastrosVO);

                    $arr_returns[] = $cadastrosVO;

                    // remove os tokens de recuperação do cadastro ao ser inserido nova senha
                    if (!empty($cadastrosVO->senha) && !empty($cadastrosVO->codcadastro)) {

                        $tokenSenhasVO = new TokenSenhasVO();
                        $tokenSenhasVO->codcadastro = $cadastrosVO->codcadastro;

                        $tokenSenhas = new TokenSenhas();
                        $tokenSenhas->inativeCustomersToken($tokenSenhasVO);
                    }

                    // Aceita receber informações por e-mail.
                    // Cadastro na tabela de emails.
                    if ($acceptnews) {

                        $emailsVO = new EmailsVO();
                        $emailsVO->codloja = $cadastrosVO->codloja;
                        $emailsVO->email = $cadastrosVO->usuario;
                        $emailsVO->descricao = $cadastrosVO->nome;
                        $emailsVO->codgrupoemail = (int) $this->getObjectElementByProperty($this->json_parsed->customers[$i], "codgrupoemail");

                        // operacao de inclusao
                        $modelEmails = new Emails();
                        $modelEmails->insertNewItens($emailsVO);
                    }

                    //***** ADD ADDRESSES
                    if (isset($this->json_parsed->customers[$i]->address)) {

                        for ($i2 = 0; $i2 < getCounter($this->json_parsed->customers[$i]->address); $i2++) {

                            $enderecosVO = new EnderecosVO();

                            $enderecosVO->codcadastro = $cadastrosVO->codcadastro;
                            $enderecosVO->tipoimovel = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "tipoimovel");
                            $enderecosVO->descricaoimovel = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "descricaoimovel");
                            $enderecosVO->endereco = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "endereco");
                            $enderecosVO->numero = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "numero");
                            $enderecosVO->complemento = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "complemento");
                            $enderecosVO->cep = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "cep");
                            $enderecosVO->codpais = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "codpais");
                            $enderecosVO->codestado = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "codestado");
                            $enderecosVO->codcidade = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "codcidade");
                            $enderecosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "codloja");
                            $enderecosVO->adicional1 = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "adicional1");
                            $enderecosVO->adicional2 = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "adicional2");
                            $enderecosVO->principal = $this->getSearchedOptions("on", $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "principal"));

                            if (empty($enderecosVO->adicional1)) {
                                $enderecosVO->adicional1 = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "cidade");
                            }

                            if (empty($enderecosVO->adicional2)) {
                                $enderecosVO->adicional2 = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "bairro");
                            }

                            if (empty($enderecosVO->codpais)) {
                                $enderecosVO->codpais = (new Enderecos())->row("paises", "descricao", $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "pais"))->get("codpais");
                            }

                            if (empty($enderecosVO->codestado)) {
                                $enderecosVO->codestado = (new Enderecos())->row("estados", "sigla", $this->getObjectElementByProperty($this->json_parsed->customers[$i]->address[$i2], "uf"))->get("codestado");
                            }

                            // valida cidade,
                            if (empty($enderecosVO->codcidade) && !empty($enderecosVO->adicional1) && !empty($enderecosVO->codestado)) {

                                $cidadeVO = new CidadesVO();
                                $cidadeVO->descricao = $enderecosVO->adicional1;
                                $cidadeVO->descricao = TrataCaracteres::scapes($cidadeVO->descricao);
                                $cidadeVO->siglaestado = (new Enderecos())->row("estados", "codestado", $enderecosVO->codestado, false)->get("sigla");

                                $cidadesModel = new Cidades();
                                $cidadesModel->consultaPorNome($cidadeVO);

                                if (empty($cidadesModel->result)) {

                                    $VO = new CidadesVO();
                                    $VO->descricao = $cidadeVO->descricao;
                                    $VO->siglaestado = $cidadeVO->siglaestado;

                                    $cidadesModel = new Cidades();
                                    $VO = $cidadesModel->insertNewBlock($VO);
                                    $enderecosVO->codcidade = $VO->codcidade;

                                } else {
                                    $enderecosVO->codcidade = $cidadesModel->get("codcidade");
                                }

                            }

                            // operacao de inclusao ou update, se houver codigo do iten
                            $modelEnderecos = new Enderecos();
                            $modelEnderecos->insertNewEndereco($enderecosVO);
                        }
                    }

                    //***** ADD DOCUMENTS
                    if (isset($this->json_parsed->customers[$i]->documents)) {

                        for ($i2 = 0; $i2 < getCounter($this->json_parsed->customers[$i]->documents); $i2++) {

                            $documentosVO = new DocumentosVO();

                            $documentosVO->codcadastro = $cadastrosVO->codcadastro;
                            $documentosVO->coddocumento = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->documents[$i2], "coddocumento");
                            $documentosVO->tipodocumento = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->documents[$i2], "tipodocumento");
                            $documentosVO->numerodocumento = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->documents[$i2], "numerodocumento");
                            $documentosVO->orgaoemissor = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->documents[$i2], "orgaoemissor");
                            $documentosVO->dataemissao = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->documents[$i2], "dataemissao");
                            $documentosVO->datavalidade = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->documents[$i2], "datavalidade");

                            // operacao de inclusao ou update, se houver codigo do iten
                            $modelDocumentos = new Documentos();
                            $modelDocumentos->insertNewDocumento($documentosVO);
                        }
                    }

                    //***** ADD AWAY CONTACTS
                    if (isset($this->json_parsed->customers[$i]->away_contacts)) {

                        for ($i2 = 0; $i2 < getCounter($this->json_parsed->customers[$i]->away_contacts); $i2++) {

                            $formasContatosVO = new FormasContatosVO();

                            $formasContatosVO->codcadastro = $cadastrosVO->codcadastro;
                            $formasContatosVO->codformacontato = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->away_contacts[$i2], "codformacontato");
                            $formasContatosVO->tipocontato = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->away_contacts[$i2], "tipocontato");
                            $formasContatosVO->telefone = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->away_contacts[$i2], "telefone");
                            $formasContatosVO->celular = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->away_contacts[$i2], "celular");
                            $formasContatosVO->fax = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->away_contacts[$i2], "fax");
                            $formasContatosVO->email = $this->getObjectElementByProperty($this->json_parsed->customers[$i]->away_contacts[$i2], "email");

                            // operacao de inclusao ou update, se houver codigo do iten
                            $modelFormasContatos = new FormasContatos();
                            $modelFormasContatos->insertNewFormaContato($formasContatosVO);

                        }
                    }

                    //$arr_returns[] = $modelCadastros->result[$i_c];
                    //}

                    // Envia notificacoes
                    if ($modelCadastros->lastOperation == QueryManager::$insert_op) {
                        $modelCadastros->prepareNotification($cadastrosVO);
                    }

                    if (getCounter($arr_returns) == 0) {
                        throw new SequenceException("Não houver dados para retorno");
                    }

                    if (!isset($arrInf[$modelCadastros->lastOperation])) {
                        $arrInf[$modelCadastros->lastOperation] = 0;
                    }
                    $arrInf[$modelCadastros->lastOperation]++;

                    $obQuery = new QueryManager();
                    $obQuery->commitTransaction(__METHOD__);

                }

            }

            $this->data = $this->paginations($arr_returns);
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

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new Cadastros();
            $vo = $this->prepareVO($this->body, new CadastrosVO);

            $this->validator->validateAllByConfig($vo, "cadastros", (empty($vo->codcadastro) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            // Validação de endereço para cadastro simplificado
            if (isset($vo->endereco) && getCounter($vo->endereco) > 0) {
                //&& $this->getValParamForceFalse("cadastroenderecoindividual"))
                $enderecoVO = $this->prepareVO($vo->endereco, new EnderecosVO);
                $this->validator->validateAllByConfig($enderecoVO, "enderecos", (empty($enderecoVO->codendereco) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

                $vo->enderecos[] = $vo->endereco;
            }

            // Validação de formas de contato para cadastro simplificado
            if (isset($vo->formacontato) && getCounter($vo->formacontato) > 0) {
                $formaContatoVO = $this->prepareVO($vo->formacontato, new FormasContatosVO);
                $this->validator->validateAllByConfig($formaContatoVO, "formascontatos", (empty($formaContatoVO->codformacontato) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));
            }

            //dd($vo->documentos);

            // Validação de documentos para cadastro simplificado
            if (isset($vo->documentos) && getCounter($vo->documentos) > 0) {

                foreach ($vo->documentos as $doc) {

                    $voDocumentos = $this->prepareVO($doc, new DocumentosVO);

                    // CPF
                    if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_FISICA && $voDocumentos->tipodocumento == Documentos::TIPO_DOCUMENTO_CPF) {
                        $this->validator->validateAllByConfig($voDocumentos, "documentos_pf", (empty($voDocumentos->codformacontato) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));
                    }

                    // CNPJ
                    if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA && $voDocumentos->tipodocumento == Documentos::TIPO_DOCUMENTO_CNPJ) {
                        $this->validator->validateAllByConfig($voDocumentos, "documentos_pj", (empty($voDocumentos->codformacontato) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));
                    }

                    // RG
                    if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_FISICA && $voDocumentos->tipodocumento == Documentos::TIPO_DOCUMENTO_RG) {
                        $this->validator->validateAllByConfig($voDocumentos, "documentos_pf_rg", (empty($voDocumentos->codformacontato) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));
                    }

                    // IE
                    if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA && $voDocumentos->tipodocumento == Documentos::TIPO_DOCUMENTO_IE) {
                        $this->validator->validateAllByConfig($voDocumentos, "documentos_pj_ie", (empty($voDocumentos->codformacontato) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));
                    }

                    // CNH
                    if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_FISICA && $voDocumentos->tipodocumento == Documentos::TIPO_DOCUMENTO_CNH) {
                        $this->validator->validateAllByConfig($voDocumentos, "documentos_pf_cnh", (empty($voDocumentos->codformacontato) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));
                    }

                }

            }

            $vo->origem = Cadastros::ORIGEM_SEQUENCE;
            $vo = $model->insertNewBlock($vo);

            // Envia notificacoes
            if ($model->lastOperation == QueryManager::$insert_op) {
                (new Cadastros())->prepareNotification($vo);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $this->arrMsgSuccess["id"] = $vo->codcadastro;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getListAniversariantes(Request $request, Response $response, $args = null)
    {

        $vo = $this->createVO($request);

        if (empty($vo->mes)) {
            $vo->mes = $this->getCurrentMonth();
        }

        $model = new Cadastros();
        $model->getListAniversariantes($vo);

        return $response->withJson(["result" => $model->result, "pages" => 1], 200);
    }

    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new Cadastros();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {

        try {

            $vo = new CadastrosFilterVO();
            $vo->codcadastro = $this->getVal($args, 'id');
            $vo->codvendedor = $request->getParam("codvendedor");

            $model = new Cadastros();
            $model->getAll($vo);

            if (getCounter($model->result) > 0) {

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
                // movido para AtletasController
                // if($this->getValParamForceFalse("cadastrodadosatleta")) {
                //     $voDadoAtleta = new DadosAtletaVO();
                //     $voDadoAtleta->codcadastro = $model->get("codcadastro");

                //     $modelDadoAtleta = new DadosAtleta();
                //     $modelDadoAtleta->listarDadosAMF($voDadoAtleta);

                //     if(getCounter($modelDadoAtleta->result) > 0){
                //         $model->result[0]->dadoatleta = $modelDadoAtleta->result[0];
                //     }
                // }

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

            throw new SequenceException("Registro não encontrado");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }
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

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new CadastrosVO();
                $vo->codcadastro = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Cadastros();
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

                $vo = new CadastrosVO();
                $vo->codcadastro = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Cadastros();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null)
    {
        $vo = new CadastrosFilterVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "nome", "vendedor", "fornecedor", "datanascimento", "datacadastro"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "codcadastro"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("nome");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codcadastro = $request->getParam("id");
        }

        if (!is_null($request->getParam("tagscadastros"))) {
            $vo->tagscadastros = $request->getParam("tagscadastros");
        }

        if (!is_null($request->getParam("codlojacadastro"))) {
            $vo->codloja = $request->getParam("codlojacadastro");
        }

        if (!is_null($request->getParam("nome"))) {
            $vo->nome = $request->getParam("nome");
        }

        if (!is_null($request->getParam("seek"))) {
            $vo->seek = $request->getParam("seek");
        }

        if (!is_null($request->getParam("cpfcnpj"))) {
            $vo->cpfcnpj = $request->getParam("cpfcnpj");
        }

        if (!is_null($request->getParam("shortid"))) {
            $vo->shortid = $request->getParam("shortid");
        }

        if (!is_null($request->getParam("codcadastro"))) {
            $vo->codcadastro = $request->getParam("codcadastro");
        }

        if (!is_null($request->getParam("fantasia"))) {
            $vo->fantasia = $request->getParam("fantasia");
        }

        if (!is_null($request->getParam("codfornecedor"))) {
            $vo->codfornecedor = $request->getParam("codfornecedor");
        }

        if (!is_null($request->getParam("codvendedor"))) {
            $vo->codvendedor = $request->getParam("codvendedor");
        }

        if (!is_null($request->getParam("datanascimentoinicial"))) {
            $vo->datanascimentoinicial = $request->getParam("datanascimentoinicial");
        }

        if (!is_null($request->getParam("datanascimentofinal"))) {
            $vo->datanascimentofinal = $request->getParam("datanascimentofinal");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        if (!is_null($request->getParam("usuario"))) {
            $vo->usuario = $request->getParam("usuario");
        }

        if (!is_null($request->getParam("shortid"))) {
            $vo->shortid = $request->getParam("shortid");
        }

        if (!is_null($request->getParam("mes"))) {
            $vo->mes = $request->getParam("mes");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new CadastrosVO();
        $vo->codcadastro = $id;

        $modal = new Cadastros();
        $modal->excluir($vo);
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

            $vo = $this->prepareVO($body, new EnderecosVO);

            $this->validator->validateAllByConfig($vo, "enderecos", (empty($vo->codendereco) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new Enderecos();
            $id = $model->insertNew($vo);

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

// Endereços
    public function getListRelacionados(Request $request, Response $response, $args = null)
    {
        $vo = new CadastrosRelacionadosVO();
        $vo->codrelacionado = $this->getVal($args, 'codrelacionado');

        $model = new CadastrosRelacionados();
        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneRelacionados(Request $request, Response $response, $args = null)
    {
        $vo = new CadastrosRelacionadosVO();
        $vo->codcadastrorelacionado = $this->getVal($args, 'codcadastrorelacionado');

        $model = new CadastrosRelacionados();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveRelacionados(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new CadastrosRelacionadosVO);
            $vo = (new CadastrosRelacionados())->insertNew($vo);

            return $response->withJson(array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $vo->id), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }

    }

    public function removeRelacionados(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new CadastrosRelacionadosVO();
            $vo->codcadastrorelacionado = $this->getVal($args, 'codcadastrorelacionado');

            $model = new CadastrosRelacionados();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiRelacionados(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {

            try {
                $vo = new CadastrosRelacionadosVO();
                $vo->codcadastrorelacionado = $this->getVal($item, 'codcadastrorelacionado');

                $model = new CadastrosRelacionados();
                $model->excluir($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }

        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Dados Bancários
    public function getListDadosBancariosCadastros(Request $request, Response $response, $args = null)
    {
        $vo = new DadosBancariosCadastrosVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');

        $model = new DadosBancariosCadastros();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneDadosBancariosCadastros(Request $request, Response $response, $args = null)
    {
        $vo = new DadosBancariosCadastrosVO();
        $vo->codcadastro = $this->getVal($args, 'codcadastro');
        $vo->coddadobancariocadastro = $this->getVal($args, 'coddadobancariocadastro');

        $model = new DadosBancariosCadastros();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveDadosBancariosCadastros(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new DadosBancariosCadastros();
            $id = $model->insertNew($this->prepareVO($body, new DadosBancariosCadastrosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeDadosBancariosCadastros(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new DadosBancariosCadastrosVO();
            $vo->coddadobancariocadastro = $this->getVal($args, 'coddadobancariocadastro');

            $model = new DadosBancariosCadastros();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiDadosBancariosCadastros(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new DadosBancariosCadastrosVO();
                $vo->coddadobancariocadastro = $this->getVal($item, 'coddadobancariocadastro');

                $model = new DadosBancariosCadastros();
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

            $cadastrosVO = new CadastrosVO();
            $cadastrosVO->codcadastro = $this->getVal($args, 'id');

            $model = new Cadastros();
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

                $obFotoCadastrosVO = new FotosCadastrosVO();
                $obFotoCadastrosVO->codcadastro = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codcadastro, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();
                // dd($obFotoCadastrosVO);
                $obFotosCadastros->cadastraImgCadastros($obFotoCadastrosVO);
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
        $model = new Cadastros();
        $model->listarDadosApi();
        return $response->withJson(["result" => $model->result], 200);
    }

    // Upload de emails separados por ponto e vírgula
    public function importPlan(Request $request, Response $response)
    {

        try {

            $file = $request->getUploadedFiles();

            if (in_array($file["filesInput"][0]->getClientMediaType(), ["application/octet-stream", "application/vnd.ms-excel"])) {

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                $arrayExcel = (new ExcelImportClass($file["filesInput"][0]->file, 1))->getRows();

                for ($i = 0; $i < (getCounter($arrayExcel) + 1); $i++) {

                    /**
                     * Inicia do indice 1 pois o ZERO é o cabeçalho
                     */
                    if ($i > 1) {

                        // Preenchimento do Objeto
                        $vo = new CadastrosImportacaoVO();

                        foreach ($arrayExcel[1] as $key => $value) {

                            if (!empty($value)) {
                                $vo->$value = $arrayExcel[$i][$key];
                            }

                        }

                        if (empty($vo->id . $vo->nome . $vo->fantasia)) {
                            break;
                        }

                        if (!empty($vo->id)) {
                            $vo->codcadastro = $vo->id;
                        }

                        // Na primeira carga, alguns registro serão adicionados.
                        if (empty($vo->codcadastro)) {
                            $vo->tipocadastro = Cadastros::TIPO_CADASTRO_CLIENTE;
                            $vo->origem = Cadastros::ORIGEM_SEQUENCE;
                        }

                        if (!empty($vo->sexo)) {
                            $vo->sexo = $this->getSearchedOptions("M", $vo->sexo, 1, 2);
                        }

                        if (!empty($vo->sexo)) {
                            if (!in_array($vo->sexo, [1, 2])) {
                                throw new SequenceException("Para sexo, informe 1 ou 2.");
                            }
                        }

                        if (!empty($vo->tipopessoa)) {
                            $vo->tipopessoa = $this->getSearchedOptions("F", $vo->tipopessoa, 1, 2);
                        } else {

                            if (!empty($vo->cpfcnpj)) {

                                // Checa CPF ou CNPJ se e valido
                                $validaCpfCnpj = new \App\Tools\ValidaCpfCnpj($vo->cpfcnpj);

                                if ($validaCpfCnpj->valida() != true) {
                                    throw new SequenceException("Número de documento inválido {$vo->numerodocumento}, verifique os dados informados.");
                                }

                                if ($validaCpfCnpj->getTipo() == 'CPF') {
                                    $vo->tipopessoa = Cadastros::TIPO_PESSOA_FISICA;
                                }

                                if ($validaCpfCnpj->getTipo() == 'CNPJ') {
                                    $vo->tipopessoa = Cadastros::TIPO_PESSOA_JURIDICA;
                                }

                                $vo->cpfcnpj = $validaCpfCnpj->formata();

                            }
                        }

                        if (empty($vo->tipopessoa)) {
                            throw new SequenceException("Tipo pessoa não definido para documento {$vo->nome}, informe o documento ou tipo F ou J.");
                        }

                        // check cpf/cnpj
                        if (isset($vo->cpfcnpj) && strlen($vo->cpfcnpj) > 0) {

                            $documentosVO = new DocumentosVO();

                            if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_FISICA) {
                                $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CPF;
                            }

                            if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA) {
                                $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CNPJ;
                            }

                            $documentosVO->numerodocumento = $vo->cpfcnpj;

                            $vo->documentos[] = $documentosVO;

                        }

                        // check cpf/cnpj
                        if (isset($vo->rgie) && strlen($vo->rgie) > 0) {

                            $documentosVO = new DocumentosVO();

                            if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_FISICA) {
                                $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_RG;
                            }

                            if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA) {
                                $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_IE;
                            }

                            $documentosVO->numerodocumento = $vo->rgie;

                            $vo->documentos[] = $documentosVO;
                        }

                        // check endereço
                        if (isset($vo->endereco) && strlen($vo->endereco) > 0) {

                            $enderecosVO = new EnderecosVO();

                            if (!empty($vo->cidade) && !empty($vo->uf)) {

                                $cidadesVO = new CidadesVO();
                                $cidadesVO->descricao = TrataCaracteres::scapes($vo->cidade);
                                $cidadesVO->siglaestado = $vo->uf;

                                $cidadesModel = new Cidades();
                                $cidadesModel->consultaPorNome($cidadesVO);

                                if (empty($cidadesModel->result)) {

                                    //$cidadesVO = new CidadesVO();
                                    $cidadesVO->descricao = $vo->cidade;
                                    $cidadesVO->siglaestado = $vo->uf;

                                    $cidadesModel = new Cidades();
                                    $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

                                } else {
                                    $cidadesVO->codcidade = $cidadesModel->get("codcidade");
                                }

                                $enderecosVO->codcidade = $cidadesVO->codcidade;
                                $enderecosVO->adicional1 = $cidadesVO->descricao;

                            }

                            if (!empty($vo->bairro)) {

                                $bairrosVO = new BairrosVO();
                                $bairrosVO->descricao = TrataCaracteres::scapes($vo->bairro);

                                $bairros = new Bairros();
                                $bairros->getAll($bairrosVO);

                                if (empty($bairros->result)) {
                                    //$bairrosVO = new BairrosVO();
                                    $bairrosVO->descricao = $vo->bairro;
                                    $bairrosModel = new Bairros();
                                    $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);
                                } else {
                                    $bairrosVO->codbairro = $bairros->get("codbairro");
                                }
                                $enderecosVO->codbairro = $bairrosVO->codbairro;
                                $enderecosVO->adicional2 = $bairrosVO->descricao;
                            }

                            $enderecosVO->endereco = $vo->endereco;
                            $enderecosVO->numero = $vo->numero;
                            $enderecosVO->complemento = $vo->complemento;
                            $enderecosVO->cep = $vo->cep;

                            $enderecosVO->codestado = (new Enderecos())->row("estados", "sigla", $vo->uf)->get("codestado");

                            if (isset($vo->pais) && empty($vo->pais)) {
                                throw new SequenceException("Informe o pais.");
                            }

                            $enderecosVO->codpais = (new Enderecos())->row("paises", "descricao", $vo->pais)->get("codpais");

                            if (!empty($vo->id)) {
                                $enderecosVO->codendereco = $this->row("enderecos", "codcadastro", $vo->id, false)->get("codendereco");
                            }

                            $vo->enderecos[] = $enderecosVO;
                        }

                        // check cpf/cnpj
                        if (isset($vo->email) || isset($vo->telefone)) {

                            $formasContatosVO = new FormasContatosVO();
                            $formasContatosVO->tipocontato = FormasContatos::TIPO_CONTATO_COMERCIAL;

                            if (isset($vo->email) && strlen($vo->email) > 0) {
                                $formasContatosVO->email = $vo->email;
                            }

                            if (isset($vo->emailnfe) && strlen($vo->emailnfe) > 0) {
                                $formasContatosVO->emailnfe = $vo->emailnfe;
                            }

                            if (isset($vo->telefone) && strlen($vo->telefone) > 0) {
                                $formasContatosVO->telefone = $vo->telefone;
                                $formasContatosVO->celular = (!empty($vo->celular) ? $vo->celular : $vo->telefone);
                                $formasContatosVO->fax = (!empty($vo->fax) ? $vo->celular : $vo->fax);
                            }

                            $formasContatosVO->nome = $vo->pessoacontato;

                            // operacao de inclusao ou update, se houver codigo do iten
                            $vo->formacontato = $formasContatosVO;

                        }

                        if (!empty($vo->datanascimento)) {

                            if (!$this->validateAmericanData($vo->datanascimento)) {
                                throw new SequenceException("Utilize a data de nascimento no formato americano ano-mes-dia.");
                            }

                            if (!$this->checkAmericanData($vo->datanascimento)) {
                                throw new SequenceException("A data {$vo->datanascimento} não existe no calendário.");
                            }

                        }

                        $vo->inativar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $vo->inativar, "true", "false"));

                        $vo->confirmacao = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $vo->confirmacao, "false", "true"));

                        $model = new Cadastros();
                        $model->insertNewBlock($vo);

                    }
                }

                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

                return $response->withJson(array('msg' => "OK"), 200);

            }

            throw new SequenceException("Arquivo incompativel.");

        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    /**
     * Lista de produtos para API Angular
     */
    public function exportPlan(Request $request, Response $response, array $args = null)
    {

        try {

            $this->initApiValidations($request, $response, false);

            $vo = $this->prepareVO($this->json_parsed->filter_params, new CadastrosVO);
            //$vo->codloja = (int) $this->getVal($args, 'codloja');

            $model = new Cadastros();
            $model->listToDownloadPlan($vo);

            if ($model->countResults == 0) {
                throw new SequenceException("Não há registros de produtos para esta loja.");
            }

            return $this->getExcel($model->result, "cadastros-sequenceweb-emp-{$this->lojaMain()}-loja-{$vo->codloja}.xls", "Cadastros Sequence Web", "Cadastros Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

    public function getAllToApi(Request $request, Response $response)
    {
        try {
            $model = new Cadastros();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $codcadastro = null;

            if ($request->getParam("id")) {

                // Injeta o filtro pelo ID
                $codcadastro = $request->getParam("id");

            } elseif ($request->getParam("cpf")) {

                // Injeta o filtro pelo CPF
                $voDocumentos = new DocumentosVO();
                $voDocumentos->numerodocumento = $request->getParam("cpf");

                $modelDocumentos = new Documentos();
                $modelDocumentos->listarPorNumerDocumento($voDocumentos);

                if (getCounter($modelDocumentos->result) > 0) {
                    $codcadastro = $modelDocumentos->get("codcadastro");
                }

            } elseif ($request->getParam("cnpj")) {

                // Injeta o filtro pelo CNPJ
                $voDocumentos = new DocumentosVO();
                $voDocumentos->numerodocumento = $request->getParam("cnpj");

                $modelDocumentos = new Documentos();
                $modelDocumentos->listarPorNumerDocumento($voDocumentos);

                if (getCounter($modelDocumentos->result) > 0) {
                    $codcadastro = $modelDocumentos->get("codcadastro");
                }

            }

            $vo = $this->setVOForCountToApi($request, new CadastrosVO);
            $vo->codcadastro = $codcadastro;

            $total = $model->countDataToApi($vo)[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new CadastrosVO, $currentPage);
            $vo->codcadastro = $codcadastro;

            $model->listarDadosApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {

        $vo = new CadastrosVO();
        $vo->codcadastro = (int) $this->getVal($args, 'id');

        if (empty($vo->codcadastro)) {
            return $response->withJson($this->prepareErrorResponseToApi("Código do cadastro não fornecido"), 400);
        }

        $model = new Cadastros();
        $model->listarDadosApi($vo);

        if (empty($model->result)) {
            return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
        }

        // Endereços
        $voEnderecos = new EnderecosVO();
        $voEnderecos->codcadastro = $model->get("id");

        $modelEnderecos = new Enderecos();
        $modelEnderecos->listarDadosApi($voEnderecos);

        $model->result[0]->enderecos = $modelEnderecos->result;

        // if (getCounter($modelEnderecos->result) > 0) {
        //     $model->result[0]->enderecos = $modelEnderecos->result[0];
        // }

        // Formas de contato
        $voFormaContato = new FormasContatosVO();
        $voFormaContato->codcadastro = $model->get("id");

        $modelFormaContato = new FormasContatos();
        $modelFormaContato->listarDadosApi($voFormaContato);

        $model->result[0]->formacontato = [];

        if (getCounter($modelFormaContato->result) > 0) {
            $model->result[0]->formacontato = $modelFormaContato->result[0];
        }

        // Documentos
        // $voDocumentos = new DocumentosVO();
        // $voDocumentos->codcadastro = $model->get("id");

        // $modelDocumentos = new Documentos();
        // $modelDocumentos->listarDadosApi($voDocumentos);

        // $model->result[0]->documentos = [];

        // if (getCounter($modelDocumentos->result) > 0) {
        //     $model->result[0]->documentos = $modelDocumentos->result;
        // }

        return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

    }

    public function saveToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            // Preenchimento do Objeto
            $vo = $this->prepareVO($this->body, new CadastrosVO);

            $vo->codcadastro = (int) $this->getVal($args, 'id');
            //$vo->confirmacao = true;

            if (!empty($vo->id)) {
                $vo->codcadastro = $vo->id;
            }

            // Dados Fixos
            $vo->tipocadastro = Cadastros::TIPO_CADASTRO_PROSPEC;
            $vo->origem = Cadastros::ORIGEM_SEQUENCE;

            $vo->enderecos = [];

            // check endereço
            if (isset($this->body['enderecos']) && getCounter($this->body['enderecos']) > 0) {

                $arr_enderecos = $this->body['enderecos'];

                for ($i = 0; $i < getCounter($arr_enderecos); $i++) {

                    // traforma em objeto
                    $arr_enderecos[$i] = (object) $arr_enderecos[$i];

                    // Permite entrada de endereço somente na inclusão de novo cliente
                    // ou será necessário informar o código ID do endereco.
                    if ($vo->codcadastro > 0 && !isset($arr_enderecos[$i]->codendereco)) {
                        throw new SequenceException("Codigo do endereço não informado para edição de registro.");
                    }

                    $enderecosVO = new EnderecosVO();
                    $enderecosVO->codendereco = $arr_enderecos[$i]->codendereco;

                    if (!empty($arr_enderecos[$i]->cidade) && !empty($arr_enderecos[$i]->uf)) {

                        $cidadesVO = new CidadesVO();
                        $cidadesVO->descricao = TrataCaracteres::scapes($arr_enderecos[$i]->cidade);
                        $cidadesVO->siglaestado = $arr_enderecos[$i]->uf;

                        $cidadesModel = new Cidades();
                        $cidadesModel->consultaPorNome($cidadesVO);

                        if (empty($cidadesModel->result)) {

                            $cidadesVO->descricao = $arr_enderecos[$i]->cidade;
                            $cidadesVO->siglaestado = $arr_enderecos[$i]->uf;

                            $cidadesModel = new Cidades();
                            $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

                        } else {
                            $cidadesVO->codcidade = $cidadesModel->get("codcidade");
                        }

                        $enderecosVO->codcidade = $cidadesVO->codcidade;
                        $enderecosVO->adicional1 = $cidadesVO->descricao;

                        $enderecosVO->codestado = (new Enderecos())->row("estados", "sigla", $arr_enderecos[$i]->uf)->get("codestado");

                        $enderecosVO->codpais = (new Enderecos())->row("paises", "descricao", $arr_enderecos[$i]->pais)->get("codpais");

                    }

                    if (!empty($arr_enderecos[$i]->bairro)) {

                        $bairrosVO = new BairrosVO();
                        $bairrosVO->descricao = TrataCaracteres::scapes($arr_enderecos[$i]->bairro);

                        $bairros = new Bairros();
                        $bairros->getAll($bairrosVO);

                        if (empty($bairros->result)) {

                            $bairrosVO->descricao = $arr_enderecos[$i]->bairro;
                            $bairrosModel = new Bairros();
                            $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);
                        } else {
                            $bairrosVO->codbairro = $bairros->get("codbairro");
                        }

                        $enderecosVO->codbairro = $bairrosVO->codbairro;
                        $enderecosVO->adicional2 = $bairrosVO->descricao;
                    }

                    $enderecosVO->endereco = $arr_enderecos[$i]->endereco;
                    $enderecosVO->numero = $arr_enderecos[$i]->numero;
                    $enderecosVO->complemento = $arr_enderecos[$i]->complemento;
                    $enderecosVO->cep = $arr_enderecos[$i]->cep;

                    // if (!empty($vo->id)) {
                    //     $enderecosVO->codendereco = $this->row("enderecos", "codcadastro", $vo->id, false)->get("codendereco");
                    // }

                    $vo->enderecos[] = $enderecosVO;
                }

            }

            // check cpf/cnpj
            if (isset($this->body['cpfcnpj']) && strlen($this->getVal($this->body, 'cpfcnpj')) > 0) {

                $documentosVO = new DocumentosVO();

                if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_FISICA) {
                    $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CPF;
                }

                if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA) {
                    $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CNPJ;
                }

                $documentosVO->numerodocumento = $this->getVal($this->body, 'cpfcnpj');

                $vo->documentos[] = $documentosVO;

            }

            // check cpf/cnpj
            if (isset($this->body['rgie']) && strlen($this->getVal($this->body, 'rgie')) > 0) {

                $documentosVO = new DocumentosVO();

                if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_FISICA) {
                    $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_RG;
                }

                if ($vo->tipopessoa == Cadastros::TIPO_PESSOA_JURIDICA) {
                    $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_IE;
                }

                $documentosVO->numerodocumento = $this->getVal($this->body, 'rgie');

                $vo->documentos[] = $documentosVO;
            }

            // check cpf/cnpj
            if (isset($this->body['formacontatos']) && getCounter($this->body['formacontatos']) > 0) {

                for ($i = 0; $i < getCounter($this->body['formacontatos']); $i++) {

                    //$formasContatosVO = new FormasContatosVO();
                    $formasContatosVO = $this->prepareVO($this->body['formacontatos'][$i], new FormasContatosVO);
                    $formasContatosVO->tipocontato = FormasContatos::TIPO_CONTATO_COMERCIAL;
                    // operacao de inclusao ou update, se houver codigo do iten
                    $vo->formacontatos[] = $formasContatosVO;
                }

            }

            //$vo->inativar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $vo->inativar, "true", "false"));

            $model = new Cadastros();
            $vo = $model->insertNewBlock($vo);

            // Envia notificacoes
            if ($model->lastOperation == QueryManager::$insert_op) {
                (new Cadastros())->prepareNotification($vo);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            // recuperar o hash
            $vo->hash = (new Cadastros())->row("cadastros", "codcadastro", $vo->codcadastro)->get("hash");

            $this->arrMsgSuccess["id"] = $vo->codcadastro;
            $this->arrMsgSuccess["hash"] = $vo->hash;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }
    }

    public function loginApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $model = new Cadastros();

            $vo = $this->prepareVO($this->body, new CadastrosVO);

            if (is_null($vo->hash)) {
                $model->listarDadosApiLogin($vo);
            } else {
                $model->listarDadosApiHash($vo);
            }

            if (empty($model->result)) {
                $data = array('success' => false, 'msg' => 'login e/ou senha incorretos');
                return $response->withJson($data, 403);
            }

            $data = array('success' => true, 'data' => $model->result);
            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function sendNotificationAccess(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {

            $vo = $this->prepareVO($this->body, new CadastrosVO);

            $vo = (new Cadastros())->prepareNotification($vo);

            $this->arrMsgSuccess['msg'] = "Notificação criada com sucesso para {$vo->usuario}";

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);

        }

    }

    public function changePasswordApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            $model = new Cadastros();
            $model->forceFieldsEmpty(false);

            $vo = $this->prepareVO($this->body, new CadastrosVO);
            $vo->codcadastro = (int) $this->getVal($args, 'id');

            $vo = $model->insertNewBlockChangePassword($vo);

            // Após a troca de senha, inativa os tokens abertos.
            $tokenSenhasVO = new TokenSenhasVO();
            $tokenSenhasVO->codcadastro = $vo->codcadastro;
            (new TokenSenhas())->inativeCustomersToken($tokenSenhasVO);

            $this->arrMsgSuccess["id"] = $vo->codcadastro;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }
    }

    public function activateToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $vo = new CadastrosVO();
            $vo->hash = $this->getVal($args, 'hash');

            $model = new Cadastros();
            $model->listarDadosApiHash($vo);

            $vo = new CadastrosVO();
            $vo->codcadastro = $model->get('codcadastro');
            $vo->confirmacao = true;

            $model = new Cadastros();
            $model->forceFieldsEmpty(false);
            $vo = $model->insertNewBlock($vo);

            $this->arrMsgSuccess["id"] = $vo->codcadastro;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {
            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();
            return $response->withJson($this->arrMsgSuccess, 400);
        }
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

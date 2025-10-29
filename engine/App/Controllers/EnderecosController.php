<?php

use EscapeWork\Frete\Correios\ConsultaCEP;
use EscapeWork\Frete\Correios\Data;
use EscapeWork\Frete\FreteException;
use Slim\Http\Request;
use Slim\Http\Response;

class EnderecosController extends Controller
{

    /* Lista enderecos para API */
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
            $enderecosVO = new EnderecosVO();

            $enderecosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $enderecosVO->codendereco = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codendereco");
            $enderecosVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
            $enderecosVO->cep = $this->getObjectElementByProperty($this->json_parsed->filter_params, "cep");
            $enderecosVO->principal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "principal");
            //$enderecosVO -> usuario = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "usuario");
            // /$enderecosVO -> senha = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "senha");

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $enderecosVO->addOrder($key, strip_tags($value));
                }

            }

            // havendo filtro, busca uma proxima vez com o fitro
            $enderecosVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $enderecosVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $enderecosVO -> offset;
            $enderecosVO->offset = $enderecosVO->offset > 0 ? ($enderecosVO->offset - 1) * $enderecosVO->limite : 0;

            $modelEnderecos = new Enderecos();
            $modelEnderecos->listToServices($enderecosVO);

            $this->data = $this->paginations($modelEnderecos->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Lista de grupos de produtos para API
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

            for ($i = 0; $i < getCounter($this->json_parsed->address); $i++) {

                $enderecosVO = new EnderecosVO();
                $enderecosVO->codendereco = $this->getObjectElementByProperty($this->json_parsed->address[$i], "codendereco");
                $enderecosVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->address[$i], "codcadastro");
                $enderecosVO->tipoimovel = $this->getObjectElementByProperty($this->json_parsed->address[$i], "tipoimovel");
                $enderecosVO->descricaoimovel = $this->getObjectElementByProperty($this->json_parsed->address[$i], "descricaoimovel");
                $enderecosVO->endereco = $this->getObjectElementByProperty($this->json_parsed->address[$i], "endereco");
                $enderecosVO->numero = $this->getObjectElementByProperty($this->json_parsed->address[$i], "numero");
                $enderecosVO->complemento = $this->getObjectElementByProperty($this->json_parsed->address[$i], "complemento");
                $enderecosVO->cep = $this->getObjectElementByProperty($this->json_parsed->address[$i], "cep");
                $enderecosVO->codpais = $this->getObjectElementByProperty($this->json_parsed->address[$i], "codpais");
                $enderecosVO->codestado = $this->getObjectElementByProperty($this->json_parsed->address[$i], "codestado");
                $enderecosVO->codcidade = $this->getObjectElementByProperty($this->json_parsed->address[$i], "codcidade");
                $enderecosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->address[$i], "codloja");
                $enderecosVO->adicional1 = $this->getObjectElementByProperty($this->json_parsed->address[$i], "adicional1");
                $enderecosVO->adicional2 = $this->getObjectElementByProperty($this->json_parsed->address[$i], "adicional2");
                $enderecosVO->principal = $this->getSearchedOptions("on", $this->getObjectElementByProperty($this->json_parsed->address[$i], "principal"));

                //***** ANALIZER ACCESS
                // if (!isset($this->json_parsed->analizer) || getCounter($this->json_parsed->analizer) == 0) {
                //     throw new SequenceException("sorry, but analizer has been sent empty");
                // }

                $enderecosVO->ip = $this->getObjectElementByProperty($this->json_parsed->analizer, "ip");

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                if ($this->getSearchedOptions("e-false-f", $this->getObjectElementByProperty($this->json_parsed->address[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho
                    $modelEnderecos = new Enderecos();
                    $modelEnderecos->deletarDadosAMF($enderecosVO);

                    if (!isset($arrInf[$modelEnderecos->lastOperation])) {
                        $arrInf[$modelEnderecos->lastOperation] = 0;
                    }
                    $arrInf[$modelEnderecos->lastOperation]++;

                } else {

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelEnderecos = new Enderecos();
                    $modelEnderecos->insertNewEndereco($enderecosVO);

                    $arr_returns[] = $modelEnderecos->result[0];

                    if (!isset($arrInf[$modelEnderecos->lastOperation])) {
                        $arrInf[$modelEnderecos->lastOperation] = 0;
                    }
                    $arrInf[$modelEnderecos->lastOperation]++;
                }

            }

            $this->data = $this->paginations($arr_returns);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    //Retorna o Endereço completo baseado no CEP
    public function getAddressByCep($request, $response)
    {
        try {
            $this->initApiValidations($request, $response);
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            //Consulta o CEP na API dos Correios
            $arrRetorno = ConsultaCEP::search($this->getObjectElementByProperty($this->json_parsed->filter_params, "cep"))->toArray();

            //dd($arrRetorno);

            $obj = new \stdClass();
            $obj->bairro = $arrRetorno["bairro"];
            $obj->cep = $arrRetorno["cep"];
            $obj->cidade = $arrRetorno["cidade"];
            $obj->complemento = (isset($arrRetorno["complemento"]) ? $arrRetorno["complemento"] : "") . (isset($arrRetorno["complemento2"]) ? $arrRetorno["complemento2"] : "");
            $obj->endereco = $arrRetorno["end"];
            $obj->uf = $arrRetorno["uf"];
        } catch (SequenceException $e) {
            return $response->withJson(new \stdClass(), 400);
        } catch (EscapeWork\Frete\FreteException $e) {
            return $response->withJson(new \stdClass(), 400);
        }

        return $response->withJson(array("result" => $obj), 200);
    }

    // Retorna o Endereço pelo CEP, e cadastra bairros, cidades e estados se necessário (para rotas do Sequence)
    public function getCEPAddress($request, $response, $args)
    {

        try {

            $arrRetorno = ConsultaCEP::search($this->getVal($args, 'cep'))->toArray();

            if (empty($arrRetorno)) {
                throw new SequenceException("Não houve retorno de consulta de CEP.");

            }

            $obj = new \stdClass();
            $obj->bairro = $arrRetorno["bairro"];
            $obj->cep = $arrRetorno["cep"];
            $obj->cidade = $arrRetorno["cidade"];
            $obj->endereco = $arrRetorno["end"];
            $obj->complemento = (isset($arrRetorno["complemento"]) ? $arrRetorno["complemento"] : "") . (isset($arrRetorno["complemento2"]) ? $arrRetorno["complemento2"] : "");
            $obj->uf = $arrRetorno["uf"];

            // Busca País
            $paisesVO = new PaisesVO();
            $paisesVO->descricao = "Brasil";
            $paises = new Paises();
            $pais = $paises->getAll($paisesVO);
            if (!empty($pais)) {
                $obj->codpais = $pais[0]->codpais;
            }

            // Busca UF
            $estadosVO = new EstadosVO();
            $estadosVO->sigla = $obj->uf;
            $estados = new Estados();
            $estado = $estados->getAll($estadosVO);

            if (!empty($estado)) {
                // Se encontra, seta o código
                $obj->codestado = $estado[0]->codestado;
            } else {
                // Senão cadastra e depois seta o código
                $estadosVO = new EstadosVO();
                $estadosVO->descricao = $obj->uf;
                $estadosVO->siglaestado = $obj->uf;
                $estadosModel = new Estados();
                $estadosVO = $estadosModel->insertNewBlock($estadosVO);

                $obj->codestado = $estadosVO->codestado;
            }

            // Busca Cidade
            $cidadesVO = new CidadesVO();
            $cidades = new Cidades();

            //if (isset($obj->codestado)) {
            //$cidadesVO->siglaestado = $estado[0]->sigla;
            //}

            $cidadesVO->siglaestado = $obj->uf;
            $cidadesVO->descricao = $obj->cidade;
            $cidade = $cidades->getAll($cidadesVO);

            if (!empty($cidade)) {
                // Se encontra, seta o código
                $obj->codcidade = $cidade[0]->codcidade;
            } else {
                // Senão cadastra e depois seta o código
                $cidadesVO = new CidadesVO();
                $cidadesVO->descricao = $obj->cidade;
                $cidadesVO->siglaestado = $obj->uf;
                $cidadesModel = new Cidades();
                $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

                $obj->codcidade = $cidadesVO->codcidade;
            }

            // Busca Bairro
            $bairrosVO = new BairrosVO();
            $bairros = new Bairros();

            $bairrosVO->descricao = $obj->bairro;
            $bairro = $bairros->getAll($bairrosVO);

            if (!empty($bairro)) {
                // Se encontra, seta o código
                $obj->codbairro = $bairro[0]->codbairro;
            } else {
                // Senão cadastra e depois seta o código
                $bairrosVO = new BairrosVO();
                $bairrosVO->descricao = $obj->bairro;
                $bairrosModel = new Bairros();
                $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);

                $obj->codbairro = $bairrosVO->codbairro;
            }

            return $response->withJson($obj, 200);

        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        } catch (EscapeWork\Frete\FreteException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }

    }

    // Retorna o endereço completo baseado no CEP para a API
    public function getByCepToApi($request, $response, $args = [])
    {
        try {
            //Consulta o CEP na API dos Correios
            $arrRetorno = ConsultaCEP::search($this->getVal($args, 'cep'))->toArray();

            $obj = new \stdClass();
            $obj->bairro = $arrRetorno["bairro"];
            $obj->cep = $arrRetorno["cep"];
            $obj->cidade = $arrRetorno["cidade"];
            $obj->complemento = (isset($arrRetorno["complemento"]) ? $arrRetorno["complemento"] : "") . (isset($arrRetorno["complemento2"]) ? $arrRetorno["complemento2"] : "");
            $obj->endereco = $arrRetorno["end"];
            $obj->uf = $arrRetorno["uf"];

        } catch (SequenceException $e) {
            return $response->withJson(new \stdClass(), 400);
        } catch (EscapeWork\Frete\FreteException $e) {
            return $response->withJson(new \stdClass(), 400);
        }

        return $response->withJson(["result" => $obj], 200);
    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        $model = new Enderecos();

        $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
        $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

        $vo = new EnderecosVO();
        $vo->codcadastro = (int) $this->getVal($args, 'id');

        if (empty($vo->codcadastro)) {
            return $response->withJson($this->prepareErrorResponseToApi("Informe o código do cadastro"), 400);
        }

        $total = $model->countDataToApi($this->setVOForCountToApi($request, $vo))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVOToApi($request, $vo, $currentPage);

        $model->listarDadosToApi($vo);

        if (getCounter($model->result) == 0) {
            return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
        }

        return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

    }

    public function getOneToApi(Request $request, Response $response, $args = null)
    {

        $vo = new EnderecosVO();
        $vo->codcadastro = (int) $this->getVal($args, 'id');
        $vo->codendereco = (int) $this->getVal($args, 'idendereco');

        if (empty($vo->codcadastro)) {
            return $response->withJson($this->prepareErrorResponseToApi("Informe o código do cadastro"), 400);
        }

        if (empty($vo->codendereco)) {
            return $response->withJson($this->prepareErrorResponseToApi("Informe o código do endereço"), 400);
        }

        $model = new Enderecos();
        $model->listarDadosToApi($vo);

        if (getCounter($model->result) == 0) {
            return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
        }

        return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

    }

    public function saveToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            $vo = $this->prepareVO($this->body, new EnderecosVO);
            $vo->codcadastro = (int) $this->getVal($args, 'id');
            $vo->codendereco = (int) $this->getVal($args, 'idendereco');

            if (empty($vo->codendereco)) {

                $this->validator->addField($vo->codcadastro, "Cadastro")->required();
                $this->validator->addField($vo->endereco, "Endereco")->required();
                $this->validator->addField($vo->tipoimovel, "Tipo Imovel")->required();
                $this->validator->addField($vo->tipoendereco, "Tipo Endereco")->required();

                $this->validator->validateAll();

            }

            if (isset($this->body['uf']) && !empty($this->body['uf'])) {

                $vo->codestado = (new Fornecedores())->row("estados", "sigla", $this->body['uf'])->get("codestado");

                $cidadesVO = new CidadesVO();
                $cidadesVO->descricao = $this->body['cidade'];
                $cidadesVO->siglaestado = $this->body['uf'];

                $cidadesModel = new Cidades();
                $cidadesModel->consultaPorNome($cidadesVO);

                if (empty($cidadesModel->result)) {

                    $cidadesVO = new CidadesVO();
                    $cidadesVO->descricao = $this->body['cidade'];
                    $cidadesVO->siglaestado = $this->body['uf'];

                    $cidadesModel = new Cidades();
                    $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

                    $vo->codcidade = $cidadesVO->codcidade;

                } else {
                    $vo->codcidade = $cidadesModel->get('codcidade');
                }

            }

            if (isset($this->body['pais']) && !empty($this->body['pais'])) {
                $vo->codpais = (new Fornecedores())->row("paises", "descricao", $this->body['pais'])->get("codpais");
            }

            $bairrosVO = new BairrosVO();
            $bairrosVO->descricao = $this->body['bairro'];

            $bairros = new Bairros();
            $bairros->getAll($bairrosVO);

            if (empty($bairros->result)) {
                $bairrosVO = new BairrosVO();
                $bairrosVO->descricao = $this->body['bairro'];
                $bairrosModel = new Bairros();
                $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);
                $vo->codbairro = $bairrosVO->codbairro;
            } else {
                $vo->codbairro = $bairros->get("codbairro");
            }

            $model = new Enderecos();
            $model->forceFieldsEmpty();

            $dados = $model->insertNewApi($vo);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codendereco), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }

    }

    public function removeToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $vo = new EnderecosVO();
            $vo->codcadastro = (int) $this->getVal($args, 'id');
            $vo->codendereco = (int) $this->getVal($args, 'idendereco');

            $model = new Enderecos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

}

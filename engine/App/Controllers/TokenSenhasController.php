<?php

use Slim\Http\Request;
use Slim\Http\Response;

class TokenSenhasController extends Controller
{

    /**
     * Lista de sets favoritos para API
     */
    public function lista(Request $request, Response $response)
    {

        $just_count = false;

        try {
            $this->initApiValidations($request, $response);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $TokenSenhasVO = new TokenSenhasVO();

            $TokenSenhasVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
            $TokenSenhasVO->token = $this->getObjectElementByProperty($this->json_parsed->filter_params, "token");
            // $TokenSenhasVO -> datacriacao = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "datacriacao");
            // $TokenSenhasVO -> horacriacao = $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "horacriacao");

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $TokenSenhasVO->addOrder($key, strip_tags($value));
                }
            }

            $modelTokenSenhas = new TokenSenhas();
            $modelTokenSenhas->listToServices($TokenSenhasVO);

            // carrega quantidade de registros sem limites,
            // será usado para tratar paginacao
            $countWithOutLimit = $modelTokenSenhas->countResults;

            // havendo filtro, busca uma proxima vez com o fitro
            $currentpage = $TokenSenhasVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            $TokenSenhasVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            $modelTokenSenhas = new TokenSenhas();
            $modelTokenSenhas->listToServices($TokenSenhasVO);

            // dados dos cadastros
            $modelTokenSenhas = $this->getRelations($modelTokenSenhas);

            $this->data = $this->paginations($modelTokenSenhas->result, $currentpage, $modelTokenSenhas->countResults, $TokenSenhasVO->limite, $TokenSenhasVO->offset);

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

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao aobjeto VO
             */

            for ($i = 0; $i < getCounter($this->json_parsed->sets); $i++) {

                $TokenSenhasVO = new TokenSenhasVO();
                $TokenSenhasVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->sets[$i], "codcadastro");
                $TokenSenhasVO->token = $this->getObjectElementByProperty($this->json_parsed->sets[$i], "token");
                $TokenSenhasVO->datacriacao = $this->getObjectElementByProperty($this->json_parsed->sets[$i], "datacriacao");
                $TokenSenhasVO->horacriacao = $this->getObjectElementByProperty($this->json_parsed->sets[$i], "horacriacao");

                //***** ANALIZER ACCESS
                // if (!isset($this->json_parsed->analizer) || getCounter($this->json_parsed->analizer) == 0) {
                //     throw new SequenceException("sorry, but analizer has been sent empty");
                // }

                $TokenSenhasVO->ip = $this->getObjectElementByProperty($this->json_parsed->analizer, "ip");

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                $modelTokenSenhas = new TokenSenhas();

                if ($this->getSearchedOptions("e-false-f", $this->getObjectElementByProperty($this->json_parsed->sets[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho

                    $modelTokenSenhas->deletarDadosAMF($TokenSenhasVO);

                    if (!isset($arrInf[$modelTokenSenhas->lastOperation])) {
                        $arrInf[$modelTokenSenhas->lastOperation] = 0;
                    }
                    $arrInf[$modelTokenSenhas->lastOperation]++;

                } else {

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelTokenSenhas->newRegister($TokenSenhasVO);
                    $modelTokenSenhas->listToServices($TokenSenhasVO);

                    // dados dos cadastros
                    $modelTokenSenhas = $this->getRelations($modelTokenSenhas);

                    if (!isset($arrInf[$modelTokenSenhas->lastOperation])) {
                        $arrInf[$modelTokenSenhas->lastOperation] = 0;
                    }
                    $arrInf[$modelTokenSenhas->lastOperation]++;

                }

            }

            $this->data = $this->paginations($modelTokenSenhas->result);
            $this->data = $this->getDataResponseClient($this->data, $arrInf[$modelTokenSenhas->lastOperation] . " register " . $modelTokenSenhas->lastOperation);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    // create relationship wit tokens
    public function getRelations(ADAO $model)
    {

        // dados dos cadastros
        for ($i = 0; $i < getCounter($model->result); $i++) {
            $cadastrosVO = new CadastrosVO();
            $cadastrosVO->codcadastro = $model->get('codcadastro');

            $modelCadastros = new Cadastros();
            $modelCadastros->listToServices($cadastrosVO);

            $model->result[$i]->customers = $modelCadastros->result;
        }

        return $model;
    }

/**
 * Lista de grupos de produtos para API
 */
    public function generateToApi(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            // Preenchimento do Objeto
            $vo = $this->prepareVO($this->body, new TokenSenhasVO);

            $modelTokenSenhas = new TokenSenhas();

            // operacao de inclusao ou update, se houver codigo do iten
            $vo = $modelTokenSenhas->newRegister($vo);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $this->arrMsgSuccess["id"] = $vo->codcadastro;
            $this->arrMsgSuccess['result'] = $vo;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

/**
 * Lista de grupos de produtos para API
 */
    public function checkTokenToApi(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            // Preenchimento do Objeto
            $vo = $this->prepareVO($this->body, new TokenSenhasVO);
            $vo->token = $this->getVal($args, 'token');

            $modelTokenSenhas = new TokenSenhas();
            $modelTokenSenhas->checkToken($vo);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(['result' => $modelTokenSenhas->result]);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

}

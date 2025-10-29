<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ItensOpenCartController extends Controller
{

    /**
     * Lista de itens open cart para API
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

            $itensOpenCartVO = new ItensOpenCartVO();
            $itensOpenCartVO->opencartnumber = $this->getObjectElementByProperty($this->json_parsed->filter_params, "opencartnumber");
            $itensOpenCartVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
            $itensOpenCartVO->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
            $itensOpenCartVO->quantidade = $this->getObjectElementByProperty($this->json_parsed->filter_params, "quantidade");
            $itensOpenCartVO->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
            $itensOpenCartVO->datainclusao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datainclusao");
            $itensOpenCartVO->horainclusao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "horainclusao");
            $itensOpenCartVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $itensOpenCartVO->cep = $this->getObjectElementByProperty($this->json_parsed->filter_params, "cep");

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount")) {
                $just_count = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount"), true, false);
            }

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $itensOpenCartVO->addOrder($key, strip_tags($value));
                }

            }

            $itensOpenCart = new ItensOpenCart();
            $itensOpenCart->listToServices($itensOpenCartVO);

            // carrega quantidade de registros sem limites,
            // será usado para tratar paginacao
            $countWithOutLimit = $itensOpenCart->countResults;

            // havendo filtro, busca uma proxima vez com o fitro
            $currentpage = $itensOpenCartVO->offset = $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            $itensOpenCartVO->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            /**
             * Lista Itens
             */
            $itensOpenCart = new ItensOpenCart();
            $itensOpenCart->listToServices($itensOpenCartVO);

            $has_fisical_prod = false;

            for ($i = 0; $i < getCounter($itensOpenCart->result); $i++) {

                // verifica se existe ao menos 1 produto fisico que dependa de frete
                if ($this->getBoolean($itensOpenCart->result[$i]->infoproduto) == false) {
                    $has_fisical_prod = true;
                    break;
                }
            }

            for ($i = 0; $i < getCounter($itensOpenCart->result); $i++) {

                $itensOpenCart->result[$i]->has_fisical_prod = $has_fisical_prod;

                $itensOpenCart->result[$i]->descricao = $itensOpenCart->result[$i]->descricao;

                //***** INSERIR IMAGENS E ARQUIVOS DENTRODE CADA PRODUTO
                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codproduto = (int) $itensOpenCart->result[$i]->codproduto;

                // trata valor propriedade de foto capa
                $fotosCadastrosVO->fotocapa = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "fotocapa"), 1);

                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->listToServices($fotosCadastrosVO);

                $itensOpenCart->result[$i]->countimgs = $fotosCadastros->countResults;
                $itensOpenCart->result[$i]->imgs = $fotosCadastros->result;

                //***** LISTAGEM DAS ESPECIFICACOES DOS PRODUTOS DOS ITENS DO OPEN CART
                $itensOpenCart->result[$i]->countespecificacoes = 0;
                $itensOpenCart->result[$i]->especificacoes = array();

                if ($itensOpenCart->result[$i]->tipo == 4) {

                    $especProdItensOpencartVO = new EspecProdItensOpencartVO();
                    $especProdItensOpencartVO->coditenopencart = (int) $itensOpenCart->result[$i]->coditenopencart;
                    $especProdItensOpencartVO->codproduto = (int) $itensOpenCart->result[$i]->codproduto;

                    $especProdItensOpencart = new EspecProdItensOpencart();
                    $especProdItensOpencart->listToServices($especProdItensOpencartVO);

                    $itensOpenCart->result[$i]->countespecificacoes = $especProdItensOpencart->countResults;
                    $itensOpenCart->result[$i]->especificacoes = $especProdItensOpencart->result;
                }

                /// Resultados
                $itensOpenCart->result[$i]->countwithoutlimit = $countWithOutLimit;
                $itensOpenCart->result[$i]->limit = $itensOpenCartVO->limite;
                $itensOpenCart->result[$i]->offset = $itensOpenCartVO->offset;

            }

            $this->data = $this->paginations($itensOpenCart->result, $currentpage, $itensOpenCart->countResults, $itensOpenCartVO->limite, $itensOpenCartVO->offset);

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

            for ($i = 0; $i < getCounter($this->json_parsed->itens); $i++) {

                $itensOpenCartVO = new ItensOpenCartVO();
                $itensOpenCartVO->codloja = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "codloja");
                $itensOpenCartVO->coditenopencart = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "coditenopencart");
                $itensOpenCartVO->opencartnumber = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "opencartnumber");
                $itensOpenCartVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "codproduto");
                $itensOpenCartVO->codcliente = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "codcliente");
                $itensOpenCartVO->descricao = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "descricao");
                $itensOpenCartVO->quantidade = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "quantidade");
                $itensOpenCartVO->referencia = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "referencia");
                $itensOpenCartVO->datainclusao = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "datainclusao");
                $itensOpenCartVO->horainclusao = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "horainclusao");
                $itensOpenCartVO->cep = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "cep");

                //***** ANALIZER ACCESS
                // if (!isset($this->json_parsed->analizer) || getCounter($this->json_parsed->analizer) == 0) {
                //     throw new SequenceException("sorry, but analizer has been sent empty");
                // }

                $itensOpenCartVO->ip = $this->getObjectElementByProperty($this->json_parsed->analizer, "ip");

                if (empty($itensOpenCartVO->datainclusao)) {
                    $itensOpenCartVO->datainclusao = $this->setQuotationMarkToDb($this->getCurrentDate());
                }

                if (empty($itensOpenCartVO->horainclusao)) {
                    $itensOpenCartVO->horainclusao = $this->setQuotationMarkToDb($this->getCurrentTime());
                }

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                $itensOpenCart = new ItensOpenCart();

                if ($this->getSearchedOptions("e-false-f", $this->getObjectElementByProperty($this->json_parsed->itens[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho

                    $itensOpenCart->deletarDadosAMF($itensOpenCartVO);

                    if (!isset($arrInf[$itensOpenCart->lastOperation])) {
                        $arrInf[$itensOpenCart->lastOperation] = 0;
                    }
                    $arrInf[$itensOpenCart->lastOperation]++;

                } else {

                    $obQuery = new QueryManager();
                    $obQuery->strartTransaction(__METHOD__);

                    /****************************************************
                     * Checa se existe produto com SKU
                     *****************************************************/
                    if (isset($this->json_parsed->itens[$i]->especificacoes)) {

                        // Se houver SKU, não precisará inserir especificações na tabela, 
                        // somente o código do produto filho.
                        $sKUProdutos = new SKUProdutos();

                        $codproduto = $sKUProdutos->checkSKUByEspecificacoes($itensOpenCartVO->codproduto, $this->json_parsed->itens[$i]->especificacoes);

                        if ($codproduto === false) {
                            throw new SequenceException("SKU não localizado");
                        }

                            $itensOpenCartVO->codproduto = $codproduto;

                        

                    }

                    // operacao de inclusao ou update, se houver codigo do iten
                    $itensOpenCartVO = $itensOpenCart->insertNewItens($itensOpenCartVO);

                    //***** ADD Especificações de produtos
                    if (isset($this->json_parsed->itens[$i]->especificacoes)) {

                        for ($i2 = 0; $i2 < getCounter($this->json_parsed->itens[$i]->especificacoes); $i2++) {

                            $especProdItensOpencartVO = new EspecProdItensOpencartVO();
                            $especProdItensOpencartVO->coditenopencart = $itensOpenCartVO->coditenopencart;
                            $especProdItensOpencartVO->codproduto = $itensOpenCartVO->codproduto;
                            $especProdItensOpencartVO->codespecificacaoproduto = $this->json_parsed->itens[$i]->especificacoes[$i2]->codespecificacaoproduto;

                            $especProdItensOpencart = new EspecProdItensOpencart();
                            $especProdItensOpencart->insertNewBlock($especProdItensOpencartVO);

                        }

                    }

                    if (!isset($arrInf[$itensOpenCart->lastOperation])) {
                        $arrInf[$itensOpenCart->lastOperation] = 0;
                    }

                    $arrInf[$itensOpenCart->lastOperation]++;

                    $obQuery = new QueryManager();
                    $obQuery->commitTransaction(__METHOD__);

                }

            }

            $this->data = $this->paginations(array());

            $this->data = $this->getDataResponseClient($this->data, $arrInf[$itensOpenCart->lastOperation] . " register " . $itensOpenCart->lastOperation);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Change itens open cart status by API
     */
    public function checkItens(Request $request, Response $response)
    {

        $arrInf = array();

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            if (!isset($this->json_parsed->itens) || getCounter($this->json_parsed->itens) == 0) {
                throw new SequenceException("sorry, but products has been sent empty");
            }

            $arrInf[QueryManager::$insert_op] = 0;

            $itensOpenCartVO = new ItensOpenCartVO();
            $itensOpenCartVO->opencartnumber = $this->getObjectElementByProperty($this->json_parsed->itens, "opencartnumber");

            //if ($utils -> getSearchedOptions("1-true-s", $utils -> getObjectElementByProperty($this -> json_parsed -> itens, "op"), "s") == "s") {

            $itensOpenCartVO->estagio = 2;

            $itensOpenCart = new ItensOpenCart();
            $itensOpenCart->changeStatusItensOpenCart($itensOpenCartVO);

            if (!isset($arrInf[$itensOpenCart->lastOperation])) {
                $arrInf[$itensOpenCart->lastOperation] = 0;
            }

            $arrInf[$itensOpenCart->lastOperation]++;
            //}

            $this->data = $this->paginations(array());
            $this->data = $this->getDataResponseClient($this->data, $arrInf[$itensOpenCart->lastOperation] . " register " . $itensOpenCart->lastOperation);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Change itens open cart status by API
     */
    public function duplicateOpenCart(Request $request, Response $response)
    {
        
        try {
            
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            if (!isset($this->json_parsed->itens) || getCounter($this->json_parsed->itens) == 0) {
                throw new SequenceException("sorry, but products has been sent empty");
            }

            $opencartnumber_from = $this->getObjectElementByProperty($this->json_parsed->itens, "opencartnumberfrom");
            $opencartnumber_to = $this->getObjectElementByProperty($this->json_parsed->itens, "opencartnumberto");

            $itensOpenCartVO = new ItensOpenCartVO();
            $itensOpenCartVO->opencartnumber = $opencartnumber_from;
            
            $itensOpenCart = new ItensOpenCart();
            $itensOpenCart->listToServices($itensOpenCartVO);

            for ($i=0; $i < getCounter($itensOpenCart->result) ; $i++) { 

                $vo = $this->prepareVO($itensOpenCart->result[$i], new ItensOpenCartVO());
                
                $modelItensOpenCart = new ItensOpenCart();

                //$vo->coditenopencart =  $modelItensOpenCart->inserirDadosAMF()->proximocodigo;
                $vo->coditenopencart =  null;
                $vo->opencartnumber = $opencartnumber_to;

                $modelItensOpenCart->insertNewItens($vo);

            }

            $this->data = $this->paginations(array());
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new ItensOpenCart();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new ItensOpenCartVO))[0]->count;
        $pages = ceil($total /  $this->total_rows);

        $order = ["id", "descproduto", "cliente", "opencartnumber", "datainclusao"];
        $model->listarDadosAMF($this->setVO($request, new ItensOpenCartVO, $order,  $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new ItensOpenCartVO();
        $vo->coditenopencart = $this->getVal($args, 'id');
        
        $model = new ItensOpenCart();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function remove(Request $request, Response $response, $args = null) {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null) {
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

    private function removeItem($id) {
        $vo = new ItensOpenCartVO();
        $vo->coditenopencart = $id;

        $model = new ItensOpenCart();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ItensOpenCartVO();
                $vo->coditenopencart = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new ItensOpenCart();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ItensOpenCartVO();
                $vo->coditenopencart = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new ItensOpenCart();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

}

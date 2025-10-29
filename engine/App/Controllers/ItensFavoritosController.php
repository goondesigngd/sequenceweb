<?php

use Slim\Http\Request;
use Slim\Http\Response;

/*
 * Mudanças listToServices para listToServices
 */

class ItensFavoritosController extends Controller
{

    /**
     * Lista de itens favoritos para API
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

            $itensFavoritosVO = new ItensFavoritosVO();

            $itensFavoritosVO->identifiernumber = $this->getObjectElementByProperty($this->json_parsed->filter_params, "identifiernumber", true);
            $itensFavoritosVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
            $itensFavoritosVO->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
            $itensFavoritosVO->quantidade = $this->getObjectElementByProperty($this->json_parsed->filter_params, "quantidade");
            $itensFavoritosVO->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
            $itensFavoritosVO->datainclusao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datainclusao");
            $itensFavoritosVO->horainclusao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "horainclusao");
            $itensFavoritosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount")) {
                $just_count = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount"), true, false);
            }

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $itensFavoritosVO->addOrder($key, strip_tags($value));
                }

            }

            $modelItensFavoritos = new ItensFavoritos();
            $modelItensFavoritos->listToServices($itensFavoritosVO);

            // carrega quantidade de registros sem limites,
            // será usado para tratar paginacao
            $countWithOutLimit = $modelItensFavoritos->countResults;

            // havendo filtro, busca uma proxima vez com o fitro
            $currentpage = $itensFavoritosVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            $itensFavoritosVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            $modelItensFavoritos = new ItensFavoritos();
            $modelItensFavoritos->listToServices($itensFavoritosVO);

            //***** INSERIR IMAGENS E ARQUIVOS DENTRODE CADA PRODUTO
            for ($i = 0; $i < getCounter($modelItensFavoritos->result); $i++) {

                ///$modelItensFavoritos -> result[$i] -> descricao = utf8_encode($modelItensFavoritos -> result[$i] -> descricao);

                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codproduto = (int) $modelItensFavoritos->result[$i]->codproduto;
                // trata valor propriedade de foto capa
                $fotosCadastrosVO->fotocapa = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "fotocapa"), 1);

                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->listToServices($fotosCadastrosVO);

                $modelItensFavoritos->result[$i]->countimgs = $fotosCadastros->countResults;
                // $modelItensFavoritos -> result[$i] -> countwithoutlimit = $countWithOutLimit;
                // $modelItensFavoritos -> result[$i] -> limit = $itensFavoritosVO -> limite;
                // $modelItensFavoritos -> result[$i] -> offset = $itensFavoritosVO -> offset;

                for ($i2 = 0; $i2 < getCounter($fotosCadastros->result); $i2++) {

                    $modelItensFavoritos->result[$i]->imgs[] = $fotosCadastros->result[$i2];

                }
            }

            $this->data = $this->paginations($modelItensFavoritos->result, $currentpage, $modelItensFavoritos->countResults, $itensFavoritosVO->limite, $itensFavoritosVO->offset);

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

                $itensFavoritosVO = new ItensFavoritosVO();
                $itensFavoritosVO->coditenfavorito = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "coditenfavorito");
                $itensFavoritosVO->identifiernumber = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "identifiernumber");
                $itensFavoritosVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "codproduto");
                $itensFavoritosVO->descricao = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "descricao");
                $itensFavoritosVO->quantidade = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "quantidade");
                $itensFavoritosVO->referencia = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "referencia");
                $itensFavoritosVO->datainclusao = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "datainclusao");
                $itensFavoritosVO->horainclusao = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "horainclusao");

                //***** ANALIZER ACCESS
                // if (!isset($this->json_parsed->analizer) || getCounter($this->json_parsed->analizer) == 0) {
                //     throw new SequenceException("sorry, but analizer has been sent empty");
                // }

                $itensFavoritosVO->ip = $this->getObjectElementByProperty($this->json_parsed->analizer, "ip");

                if (empty($itensFavoritosVO->datainclusao)) {
                    $itensFavoritosVO->datainclusao = $this->setQuotationMarkToDb($this->getCurrentDate());
                }

                if (empty($itensFavoritosVO->horainclusao)) {
                    $itensFavoritosVO->horainclusao = $this->setQuotationMarkToDb($this->getCurrentTime());
                }

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                $modelItensFavoritos = new ItensFavoritos();

                if ($this->getSearchedOptions("e-false-f", $this->getObjectElementByProperty($this->json_parsed->itens[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho

                    $modelItensFavoritos->deletarDadosAMF($itensFavoritosVO);

                    if (!isset($arrInf[$modelItensFavoritos->lastOperation])) {
                        $arrInf[$modelItensFavoritos->lastOperation] = 0;
                    }
                    $arrInf[$modelItensFavoritos->lastOperation]++;

                } else {

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelItensFavoritos->insertNewItens($itensFavoritosVO);

                    if (!isset($arrInf[$modelItensFavoritos->lastOperation])) {
                        $arrInf[$modelItensFavoritos->lastOperation] = 0;
                    }
                    $arrInf[$modelItensFavoritos->lastOperation]++;

                }

            }

            $this->data = $this->paginations($modelItensFavoritos->result);

            $this->data = $this->getDataResponseClient($this->data, $arrInf[$modelItensFavoritos->lastOperation] . " register " . $modelItensFavoritos->lastOperation);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

}

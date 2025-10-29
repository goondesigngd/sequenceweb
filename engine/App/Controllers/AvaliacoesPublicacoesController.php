<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AvaliacoesPublicacoesController extends Controller
{

    /* Lista AvaliacoesPublicacoes para API */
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
            $avaliacoesPublicacoesVO = new AvaliacoesPublicacoesVO();
            $avaliacoesPublicacoesVO->avaliador = $this->getObjectElementByProperty($this->json_parsed->filter_params, "avaliador");
            $avaliacoesPublicacoesVO->codpublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpublicacao");

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $avaliacoesPublicacoesVO->addOrder($key, strip_tags($value));
                }

            }

            // havendo filtro, busca uma proxima vez com o fitro
            $avaliacoesPublicacoesVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $avaliacoesPublicacoesVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $avaliacoesPublicacoesVO -> offset;
            $avaliacoesPublicacoesVO->offset = $avaliacoesPublicacoesVO->offset > 0 ? ($avaliacoesPublicacoesVO->offset - 1) * $avaliacoesPublicacoesVO->limite : 0;

            $modelAvaliacoesPublicacoes = new AvaliacoesPublicacoes();
            $modelAvaliacoesPublicacoes->listToServices($avaliacoesPublicacoesVO);

            $this->data = $this->paginations($modelAvaliacoesPublicacoes->result);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Adiciona nova avaliação de publicações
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

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            for ($i = 0; $i < getCounter($this->json_parsed->evaluation); $i++) {

                $avaliacoesPublicacoesVO = new AvaliacoesPublicacoesVO();
                $avaliacoesPublicacoesVO->codavaliacaopublicacao = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "codavaliacaopublicacao");
                $avaliacoesPublicacoesVO->codpublicacao = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "codpublicacao", true);
                $avaliacoesPublicacoesVO->avaliacao = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "avaliacao", true);
                $avaliacoesPublicacoesVO->avaliador = $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "avaliador", true);

                //***** ANALIZER ACCESS
                // if (!isset($this->json_parsed->analizer) || getCounter($this->json_parsed->analizer) == 0) {
                //     throw new SequenceException("sorry, but analizer has been sent empty");
                // }

                //$avaliacoesPublicacoesVO->ip = $this->getObjectElementByProperty($this->json_parsed->analizer, "ip");

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                if ($this->getSearchedOptions("e-false-f", $this->getObjectElementByProperty($this->json_parsed->evaluation[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho
                    $modelAvaliacoesPublicacoes = new AvaliacoesPublicacoes();
                    $modelAvaliacoesPublicacoes->deletarDadosAMF($avaliacoesPublicacoesVO);

                    if (!isset($arrInf[$modelAvaliacoesPublicacoes->lastOperation])) {
                        $arrInf[$modelAvaliacoesPublicacoes->lastOperation] = 0;
                    }

                    $arrInf[$modelAvaliacoesPublicacoes->lastOperation]++;

                } else {

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelAvaliacoesPublicacoes = new AvaliacoesPublicacoes();
                    $modelAvaliacoesPublicacoes->insertNewBlock($avaliacoesPublicacoesVO);

                    $arr_returns[] = $modelAvaliacoesPublicacoes->result[0];

                    if (!isset($arrInf[$modelAvaliacoesPublicacoes->lastOperation])) {
                        $arrInf[$modelAvaliacoesPublicacoes->lastOperation] = 0;
                    }

                    $arrInf[$modelAvaliacoesPublicacoes->lastOperation]++;

                }

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $this->data = $this->paginations($arr_returns);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

}

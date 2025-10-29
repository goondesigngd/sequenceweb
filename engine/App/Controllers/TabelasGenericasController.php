<?php

use Slim\Http\Request;
use Slim\Http\Response;

class TabelasGenericasController extends Controller
{

    public function browser(Request $request, Response $response, $args = null)
    {

        /**
         * Listagem de dados
         */
        $modelVO = new TabelasGenericasVO();

        $model = new TabelasGenericas();
        $model->listarDadosAMF($modelVO);

        //dd($publicacoes -> result);

        return view("tabelasgenericas", array("result" => $model->result, "meta" => $this->getMeta()));

    }

    /**
     * Lista dos registros para responder com json
     */
    public function data(Request $request, Response $response)
    {

        /**
         * Listagem de dados
         */

        //$this -> getVal($body, 'email');
        $body = $request->getParsedBody();

        $modelVO = new TabelasGenericasVO();
        $modelVO->codtabelagenerica = $this->getVal($body, 'id');

        $model = new TabelasGenericas();
        $model->listarDadosAMF($modelVO);

        //$result["draw"] = 1;
        $result["recordsTotal"] = $model->countResults;
        $result["recordsFiltered"] = $model->countResults;
        $result["success"] = true;
        $result["result"] = $model->result;

        return $response->withJson($result, 200);

    }

    /* descadastra o email da lista de mailing*/
    public function form(Request $request = null, Response $response = null, $args = null)
    {

        /**
         * Listagem de publicacoes
         */
        $modelVO = new TabelasGenericasVO();
        $modelVO->codtabelagenerica = $this->getVal($args, 'id');

        $model = new TabelasGenericas();
        $model->listarDadosAMF($modelVO);

        return view("tabelasgenericas-form", array("result" => $model->result, "meta" => $this->getMeta()));

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function save(Request $request, Response $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $vo = $this->prepareVO($body, new PublicacoesVO);

            $this->validator->addField($vo->titulo, "Título")->required();
            $this->validator->validateAll();

            $publicacoes = new Publicacoes();
            $publicacoes->insertNewPublishes($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());

        }

        return $response->withJson($data, 200);

    }

    /**
     * Recepciona dados do formulário para delete
     */
    public function delete(Request $request, Response $response)
    {

        $body = $request->getParsedBody();
        try {
            /**
             * Listagem de emails
             */
            $publicacoesVO = new PublicacoesVO();
            $publicacoesVO->codpublicacao = $this->getVal($body, 'id', true);

            $publicacoes = new Publicacoes();
            $publicacoes->excluir($publicacoesVO);

            $data = array('success' => true, 'msg' => "Registo excluído com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
        }

        return $response->withJson($data, 200);

    }

    /* to API */
    public function lista(Request $request, Response $response)
    {

        $just_count = false;

        try {
            $this->initApiValidations($request, $response);

            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $tabelasGenericasVO = new TabelasGenericasVO();

            $tabelasGenericasVO->codtabelagenerica = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codtabelagenerica");
            $tabelasGenericasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $tabelasGenericasVO->nome = $this->getObjectElementByProperty($this->json_parsed->filter_params, "nome");

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "justcountdt")) {
                $just_count = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "justcountdt"), true, false);
            }

            // se informado apenas código do evento, então consultará na tabela de eventos o codigo da tabela genérica
            $codevento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codevento");

            if ($codevento != '') {

                $eventosVO = new EventosVO();
                $eventosVO->codevento = $codevento;
                $eventos = new Eventos($eventosVO);
                $eventos->listToServices($eventosVO);

                $tabelasGenericasVO->codtabelagenerica = $eventos->get('codtabelagenerica');

            }

            // Busc tabela pelo nome
            if (!empty($tabelasGenericasVO->nome)) {

                $nomeTabelasGenericasVO = new TabelasGenericasVO();
                $nomeTabelasGenericasVO->nome = $tabelasGenericasVO->nome;

                $nomeTabelasGenericas = new TabelasGenericas();
                $nomeTabelasGenericas->listToServices($nomeTabelasGenericasVO);

                $tabelasGenericasVO->codtabelagenerica = $nomeTabelasGenericas->getSimpleProp('codtabelagenerica');

            }

            //dd($tabelasGenericasVO -> codtabelagenerica);

            // obrigatório codigo da tabela generica
            $tabelasGenericasVO->mandatoryProp(array('codtabelagenerica'));

            $filter_dt = array();
            if (isset($this->json_parsed->filter_params->filterdata)) {
                //array( array('column' => 'codevento', 'operation' => '=', 'value' => 1))
                $filter_dt = $this->json_parsed->filter_params->filterdata;
            }

            $filter_col = array();
            if (isset($this->json_parsed->filter_params->filtercol)) {
                //array('codevento','descevento','valor');
                $filter_col = $this->json_parsed->filter_params->filtercol;

            }

            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $tabelasGenericasVO->addOrder($key, strip_tags($value));
                }
            }

            // havendo filtro, busca uma proxima vez com o fitro
            $tabelasGenericasVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            $currentpage = $tabelasGenericasVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            $tabelasGenericasVO->offset = $tabelasGenericasVO->offset > 0 ? ($tabelasGenericasVO->offset - 1) * $tabelasGenericasVO->limite : 0;

            $tabelasGenericas = new TabelasGenericas();
            $tabelasGenericas->listToServices($tabelasGenericasVO);

            //dd($tabelasGenericas -> result);

            //***** LISTA DE CAMPOS DA TABELA GENERICA
            for ($i = 0; $i < getCounter($tabelasGenericas->result); $i++) {

                $camposTabelasGenericasVO = new CamposTabelasGenericasVO();
                $camposTabelasGenericasVO->codtabelagenerica = (int) $tabelasGenericasVO->codtabelagenerica;

                foreach ($filter_col as $key => $value) {
                    $camposTabelasGenericasVO->addIn($value);
                }

                $camposTabelasGenericas = new CamposTabelasGenericas();
                $camposTabelasGenericas->listToServices($camposTabelasGenericasVO);

                $tabelasGenericas->result[$i]->columns = $camposTabelasGenericas->result;

                // }
                //
                // //***** LISTA DE DADOS DA TABELA GENERICA
                // for ($i = 0; $i < getCounter($tabelasGenericas -> result); $i++) {

                $dtTabelasGenericas = new TabelasGenericas();
                $dtTabelasGenericas->getData($tabelasGenericasVO, $filter_dt, $filter_col);

                $tabelasGenericas->result[$i]->data = $dtTabelasGenericas->result;

            }

            // apenas contagem de registros
            if ($just_count) {

                $tabelasGenericas->result[0]->countreg = getCounter($tabelasGenericas->result[0]->data);
                //$this -> data = $this -> paginations($tabelasGenericas -> result);
            }

            $this->data = $this->paginations($tabelasGenericas->result);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    public function getAllToApi(Request $request, Response $response)
    {

        $just_count = false;

        try {

            $this->initApiValidations($request, $response);

            $tabelasGenericasVO = $this->setVOForCountToApi($request, new TabelasGenericasApiVO);

            if ($request->getParam("justcountdt")) {
                $just_count = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($request->getParam("justcountdt")), true, false);
            }

            $funcaoacao = (int) $request->getParam("funcaoacao");

            // se informado apenas código do evento, então consultará na tabela de eventos o codigo da tabela genérica
            $codevento = $request->getParam("codevento");

            if (!empty($codevento)) {

                $eventosVO = new EventosVO();
                $eventosVO->codevento = $codevento;
                $eventos = new Eventos($eventosVO);
                $eventos->listToServices($eventosVO);

                $tabelasGenericasVO->codtabelagenerica = $eventos->get('codtabelagenerica');

            }

            // Busc tabela pelo nome
            if (!empty($tabelasGenericasVO->nome)) {

                $nomeTabelasGenericasVO = new TabelasGenericasVO();
                $nomeTabelasGenericasVO->nome = $tabelasGenericasVO->nome;

                $nomeTabelasGenericas = new TabelasGenericas();
                $nomeTabelasGenericas->listToServices($nomeTabelasGenericasVO);

                $tabelasGenericasVO->codtabelagenerica = $nomeTabelasGenericas->getSimpleProp('codtabelagenerica');

            }

            // obrigatório codigo da tabela generica
            $tabelasGenericasVO->mandatoryProp(array('codtabelagenerica'));

            $filter_dt = array();
            if ($request->getParam("filterdata")) {
                //array( array('column' => 'codevento', 'operation' => '=', 'value' => 1))
                $filter_dt = $request->getParam("filterdata");
            }

            $filter_col = array();
            if ($request->getParam("filtercol")) {
                //array('codevento','descevento','valor');
                $filter_col = $request->getParam("filtercol");

            }

            if ($request->getParam("ordem")) {
                foreach ($request->getParam("ordem") as $key => $value) {
                    $tabelasGenericasVO->addOrder($key, strip_tags($value));
                }
            }

            // havendo filtro, busca uma proxima vez com o fitro
            $tabelasGenericasVO->limite = (int) $request->getParam("limite");

            $currentpage = $tabelasGenericasVO->offset = (int) $request->getParam("offset");
            $tabelasGenericasVO->offset = $tabelasGenericasVO->offset > 0 ? ($tabelasGenericasVO->offset - 1) * $tabelasGenericasVO->limite : 0;

            $tabelasGenericas = new TabelasGenericas();
            $tabelasGenericas->listToServices($tabelasGenericasVO);

            //dd($tabelasGenericas -> result);

            //***** LISTA DE CAMPOS DA TABELA GENERICA
            for ($i = 0; $i < getCounter($tabelasGenericas->result); $i++) {

                $camposTabelasGenericasVO = new CamposTabelasGenericasVO();
                $camposTabelasGenericasVO->codtabelagenerica = (int) $tabelasGenericasVO->codtabelagenerica;

                foreach ($filter_col as $key => $value) {
                    $camposTabelasGenericasVO->addIn($value);
                }

                $camposTabelasGenericas = new CamposTabelasGenericas();
                $camposTabelasGenericas->listToServices($camposTabelasGenericasVO);

                $tabelasGenericas->result[$i]->columns = $camposTabelasGenericas->result;

                // }
                //
                // //***** LISTA DE DADOS DA TABELA GENERICA
                // for ($i = 0; $i < getCounter($tabelasGenericas -> result); $i++) {

                $dtTabelasGenericas = new TabelasGenericas();
                $dtTabelasGenericas->getData($tabelasGenericasVO, $filter_dt, $filter_col);

                $tabelasGenericas->result[$i]->data = $dtTabelasGenericas->result;

                
                // acoes da tabela
                $acoesTabelasGenericasVO = new AcoesTabelasGenericasVO();
                $acoesTabelasGenericasVO->codtabelagenerica = (int) $tabelasGenericasVO->codtabelagenerica;
                $acoesTabelasGenericasVO->localacao = AcoesTabelasGenericas::LOCALACAO_API;
                $acoesTabelasGenericasVO->funcaoacao = ($funcaoacao == 0 ? AcoesTabelasGenericas::FUNCAOACAO_COMANDO : $funcaoacao);
                

                $acoesTabelasGenericas = new AcoesTabelasGenericas();
                $acoesTabelasGenericas->listToServices($acoesTabelasGenericasVO);

                $tabelasGenericas->result[$i]->actions = $acoesTabelasGenericas->result;

            }

            // apenas contagem de registros
            if ($just_count) {

                $tabelasGenericas->result[0]->countreg = getCounter($tabelasGenericas->result[0]->data);
                //$this -> data = $this -> paginations($tabelasGenericas -> result);
            }

            $this->data = $this->paginations($tabelasGenericas->result);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Add genérica data
     */
    public function addGenericData(Request $request, Response $response)
    {

        $arrInf = array();
        $arr_returns = array();

        try {

            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            if (!isset($this->json_parsed->table) || getCounter($this->json_parsed->table) == 0) {
                throw new SequenceException("Não foi informado tabela para este processo");
            }

            if (!isset($this->json_parsed->data) || getCounter($this->json_parsed->data) == 0) {
                throw new SequenceException("Não foi informado dados para esta tabela");
            }

            for ($i = 0; $i < getCounter($this->json_parsed->data); $i++) {

                /**
                 * Atribuindo valores ao aobjeto VO
                 */
                $tabelasGenericasVO = new TabelasGenericasVO();
                $tabelasGenericasVO->codtabelagenerica = $this->getObjectElementByProperty($this->json_parsed->table, "codtabelagenerica");
                $tabelasGenericasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->table, "codloja");
                $tabelasGenericasVO->nome = $this->getObjectElementByProperty($this->json_parsed->table, "nome");

                if (!empty($tabelasGenericasVO->nome)) {
                    $modelTabelasGenericas = new TabelasGenericas();
                    $tabelasGenericas = $modelTabelasGenericas->queryManager->getRowByKey("tabelasgenericas", "nome", $tabelasGenericasVO->nome);
                    $tabelasGenericasVO->codtabelagenerica = $tabelasGenericas->get('codtabelagenerica');

                }

                // //***** ANALIZER ACCESS
                // if (!isset($this -> json_parsed -> analizer) || getCounter($this -> json_parsed -> analizer) == 0) {
                // throw new SequenceException("sorry, but analizer has been sent empty");
                // }

                //$tabelasGenericasVO -> ip = $this -> getObjectElementByProperty($this -> json_parsed -> analizer, "ip");

                // if (empty($cadastrosVO -> datacadastro)) {
                // $cadastrosVO -> datacadastro = $this -> setQuotationMarkToDb($this -> getCurrentDate());
                // }

                $arrInf[QueryManager::$insert_op] = 0;
                $arrInf[QueryManager::$update_op] = 0;

                if ($this->getSearchedOptions("e-false-f-delete", $this->getObjectElementByProperty($this->json_parsed->data[$i], "op"), "delete") == "delete") {

                    // Opreação de exclusão do item do carrinho
                    $modelTabelasGenericas = new TabelasGenericas();
                    $modelTabelasGenericas->deleteData($tabelasGenericasVO, null, (array) $this->json_parsed->data[$i]);

                    if (!isset($arrInf[$modelTabelasGenericas->lastOperation])) {
                        $arrInf[$modelTabelasGenericas->lastOperation] = 0;
                    }
                    $arrInf[$modelTabelasGenericas->lastOperation]++;

                } else {

                    $obQuery = new QueryManager();
                    $obQuery->strartTransaction(__METHOD__);

                    // diferencia entrada de dados através dos formulario de evento
                    // ou post através de API
                    $this->json_parsed->data[$i]->dt_origem = 'api';

                    // Operacao de inclusão ou update, se houver codigo do iten
                    $modelTabelasGenericas = new TabelasGenericas();
                    $modelTabelasGenericas->insertData($tabelasGenericasVO, (array) $this->json_parsed->data[$i]);

                    $arr_returns[] = $modelTabelasGenericas->result;

                    if (getCounter($arr_returns) == 0) {
                        throw new SequenceException("Não houver dados para retorno.");
                    }

                    if (!isset($arrInf[$modelTabelasGenericas->lastOperation])) {
                        $arrInf[$modelTabelasGenericas->lastOperation] = 0;
                    }

                    $arrInf[$modelTabelasGenericas->lastOperation]++;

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

    public function tabelabrowser(Request $request, Response $response, $args)
    {

        /**
         * Listagem de dados
         */
        $modelVO = new TabelasGenericasVO();
        $modelVO->codtabelagenerica = $this->getVal($args, 'id');

        $model = new TabelasGenericas();
        $model->listarDadosAMF($modelVO);

        $tabelasGenericasVO = new TabelasGenericasVO();
        ///$tabelasGenericasVO -> nome = $model -> get('nome');
        $tabelasGenericasVO->codtabelagenerica = $modelVO->codtabelagenerica;
        $tabelasGenericasVO->limite = 10;
        // lista os campos da tabela de dados

        $camposTabelaGenericasVO = new CamposTabelasGenericasVO();
        $camposTabelaGenericasVO->codtabelagenerica = $modelVO->codtabelagenerica;
        $camposTabelaGenericasVO->addOrder("ordem");

        $camposTabelasGenericas = new CamposTabelasGenericas();
        $camposTabelasGenericas->listToServices($camposTabelaGenericasVO);

        $acoesTabelaGenericasVO = new AcoesTabelasGenericasVO();
        $acoesTabelaGenericasVO->codtabelagenerica = $modelVO->codtabelagenerica;
        $acoesTabelaGenericasVO->localacao = AcoesTabelasGenericas::LOCALACAO_LISTAGEM;
        $acoesTabelaGenericasVO->addOrder("ordem");

        $acoesTabelasGenericas = new AcoesTabelasGenericas();
        $acoesTabelasGenericas->listToServices($acoesTabelaGenericasVO);

        // Lista dados da tabela generica especifica
        $modelData = new TabelasGenericas();

        $filter_dt = array();

        if (!empty(Helpers::getSession("filters{$modelVO->codtabelagenerica}"))) {
            $filter_dt = Helpers::getSession("filters{$modelVO->codtabelagenerica}");
        }

        // Aplicação de filtro
        if (!is_null($this->getVariableByGet('field', false))) {

            $field_filter = $this->getVariableByGet('field', false);

            if ($field_filter == '*') {
                $filter_dt = array();
                Helpers::killSession("filters{$modelVO->codtabelagenerica}", $filter_dt);
            } else {
                $filter_dt = array();
                $filter_dt[] = array('column' => $field_filter, 'operation' => 'ilike', 'value' => $this->getVariableByGet('value', false));
            }

            $field_filter = $this->getVariableByGet('field2', false);

            if ($field_filter != '*') {
                $filter_dt[] = array('column' => $field_filter, 'operation' => 'ilike', 'value' => $this->getVariableByGet('value2', false));
            }

            Helpers::setSession("filters{$modelVO->codtabelagenerica}", $filter_dt);

        }

        if ($this->getVal($args, 'id_evento')) {

            $filter_dt = array();

            $eventosVO = new EventosVO();
            $eventosVO->codevento = $this->getVal($args, 'id_evento');

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);

            $filter_dt[] = array('column' => 'codevento', 'operation' => '=', 'value' => $eventos->get("codevento"));

            Helpers::setSession("filters{$modelVO->codtabelagenerica}", $filter_dt);
        }

        if (!empty($this->getVariableByGet('rows', false))) {
            $filter_dt[] = array('operation' => 'limit', 'value' => $this->getVariableByGet('rows', false));
        } else {
            $filter_dt[] = array('operation' => 'limit', 'value' => 150);
        }

        $modelData->getData($tabelasGenericasVO, $filter_dt);

        $obFilter = new stdClass();

        $obFilter->filter_field = null;
        $obFilter->filter_value = null;
        $obFilter->filter_field2 = null;
        $obFilter->filter_value2 = null;

        if (isset($filter_dt[0]['column'])) {
            $obFilter->filter_field = $filter_dt[0]['column'];
            $obFilter->filter_value = $filter_dt[0]['value'];
        }

        if (isset($filter_dt[1]['column'])) {
            $obFilter->filter_field2 = $filter_dt[1]['column'];
            $obFilter->filter_value2 = $filter_dt[1]['value'];
        }

        return view("tabelasgenericas-tabela", array("result_tabela" => $model->result, "result_campos" => $camposTabelasGenericas->result, 'result_acoes' => $acoesTabelasGenericas->result, "result" => $modelData->result, "meta" => $this->getMeta(), "filter" => $obFilter));

    }

    public function tabelaform(Request $request, Response $response, $args)
    {

        /**
         * Listagem de publicacoes
         */

        $modelVO = new TabelasGenericasVO();
        $modelVO->codtabelagenerica = $this->getVal($args, 'tab_id', true);

        $id = $this->getVal($args, 'id');

        $model = new TabelasGenericas();
        $model->listarDadosAMF($modelVO);

        /**
         * BUSCA AS TABELAS RELACIONADAS
         */
        $relacoesTabelasGenericasVO = new RelacoesTabelasGenericasVO();
        $relacoesTabelasGenericasVO->codtabelarelacional = $modelVO->codtabelagenerica;

        $relacoesTabelasGenericas = new RelacoesTabelasGenericas();
        $relacoesTabelasGenericas->listRelations($relacoesTabelasGenericasVO);

        for ($i = 0; $i < getCounter($relacoesTabelasGenericas->result); $i++) {
            # code...

            $dtTabelasGenericasVO = new TabelasGenericasVO();
            $dtTabelasGenericasVO->codtabelagenerica = $relacoesTabelasGenericas->getItemNew('codtabelagenerica', $i);

            $dtTabelasGenericas = new TabelasGenericas();
            $dtTabelasGenericas->getData($dtTabelasGenericasVO, array(array('column' => $relacoesTabelasGenericas->getItemNew('descricao', $i), 'operation' => '=', 'value' => $id)));

            $dtCamposTabelaGenericasVO = new CamposTabelasGenericasVO();
            $dtCamposTabelaGenericasVO->codtabelagenerica = $relacoesTabelasGenericas->getItemNew('codtabelagenerica', $i);
            $dtCamposTabelaGenericasVO->addOrder("ordem");

            $dtCamposTabelasGenericas = new CamposTabelasGenericas();
            $dtCamposTabelasGenericas->listToServices($dtCamposTabelaGenericasVO);

            $tabelasGenericas = new TabelasGenericas();
            $tabelasGenericas->listarDadosAMF($dtTabelasGenericasVO);

            $relacoesTabelasGenericas->result[$i]->table = $tabelasGenericas->result[0];
            $relacoesTabelasGenericas->result[$i]->data = $dtTabelasGenericas->result;
            $relacoesTabelasGenericas->result[$i]->columns = $dtCamposTabelasGenericas->result;
        }

        /**
         * Validaçao do campos chave de pesquisa
         */
        // check dos campos da tabela generica
        $camposTabelaGenericasVO = new CamposTabelasGenericasVO();
        $camposTabelaGenericasVO->codtabelagenerica = $modelVO->codtabelagenerica;
        $camposTabelaGenericasVO->addOrder("ordem");

        $camposTabelasGenericas = new CamposTabelasGenericas();
        $camposTabelasGenericas->listToServices($camposTabelaGenericasVO);

        $acoesTabelaGenericasVO = new AcoesTabelasGenericasVO();
        $acoesTabelaGenericasVO->codtabelagenerica = $modelVO->codtabelagenerica;
        $acoesTabelaGenericasVO->localacao = AcoesTabelasGenericas::LOCALACAO_FORMULARIO;
        $acoesTabelaGenericasVO->addOrder("ordem");

        $acoesTabelasGenericas = new AcoesTabelasGenericas();
        $acoesTabelasGenericas->listToServices($acoesTabelaGenericasVO);

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->codtabelagenerica = $modelVO->codtabelagenerica;

        $eventosVO = new EventosVO();
        $arr_values = array();
        $arr_data = array();

        if (!empty($id)) {

            // // verifica se ja possui cadastro
            $modelDataTabelasGenericas = new TabelasGenericas();
            $modelDataTabelasGenericas->getGenericDataById($tabelasGenericasVO, $id);

            // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
            for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                $field = $camposTabelasGenericas->getItemNew('nome', $i);

                $arr_values[$field] = $modelDataTabelasGenericas->getItemNew($field);

            }

            $eventosVO->codevento = $modelDataTabelasGenericas->getSimpleProp('codevento');

            $arr_data = $modelDataTabelasGenericas->result;

        } else {

            // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
            for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                $field = $camposTabelasGenericas->getItemNew('nome', $i);

                $arr_values[$field] = null;

            }

        }

        $eventos = new Eventos();
        $eventos->listToServices($eventosVO);
        //dd($eventos -> result);

        // lista todos os eventos que possuem esta tabela generica
        $eventosVO = new EventosVO();
        //$eventosVO->codtabelagenerica = $modelVO->codtabelagenerica;

        $eventosList = new Eventos();
        $eventosList->listToServices($eventosVO);
        //dd($eventosList -> result);

        //dd($relacoesTabelasGenericas->result);

        return view("tabelasgenericas-tabela-form", array('result_eventos_list' => $eventosList->result, "result_evento" => $eventos->result, "result_tabela" => $model->result, "result" => $arr_data, "result_campos" => $camposTabelasGenericas->result, 'arr_values' => $arr_values, 'arr_relations' => $relacoesTabelasGenericas->result, 'result_acoes' => $acoesTabelasGenericas->result, "meta" => $this->getMeta()));

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function tabelasave(Request $request, Response $response)
    {

        $body = $request->getParsedBody();

        /**
         * Insert or update
         */
        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $this->getVal($body, 'codtabelagenerica', true);

            $arr_data_update = $body;

            // Ponto de entrada para função do usuário
            $func = $this->getUserFunction("tbg003");

            if (!empty($func)) {
                eval("{$func};");
            }

            $modal = new TabelasGenericas();
            $modal->insertData($tabelasGenericasVO, $arr_data_update);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
        }

        return $response->withJson($data, 200);

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function tabeladelete(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        /**
         * Insert or update
         */
        try {

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $this->getVal($args, 'tab_id', true);

            $modal = new TabelasGenericas();
            $modal->deleteData($tabelasGenericasVO, $this->getVal($body, 'id', true));

            $data = array('success' => true, 'msg' => "Registro excluído com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());

        }

        return $response->withJson($data, 200);

    }

    /**
     * Envia link de checkout para participante
     * */
    public function sendCheckout($tab_id, $tbg_id)
    {

        try {

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $tab_id;

            // lista o ultimo evento ao qual o CPF ou o EMAIL participou
            $tabelasGenericasLastEvents = new TabelasGenericas();
            $tabelasGenericasLastEvents->getGenericDataById($tabelasGenericasVO, $tbg_id);
            //dd($tabelasGenericasLastEvents -> result);

            $eventosVO = new EventosVO();
            $eventosVO->codevento = $tabelasGenericasLastEvents->get('codevento');

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);
            //dd($eventos -> result);
            $eventosVO->codtabelagenerica = $eventos->get("codtabelagenerica");

            // check dos campos da tabela generica
            $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
            $CamposTabelasGenericasVO->codtabelagenerica = $eventosVO->codtabelagenerica;
            $CamposTabelasGenericasVO->addOrder("ordem");

            $camposTabelasGenericas = new CamposTabelasGenericas();
            $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

            $lojasVO = new LojasVO();
            $lojasVO->codloja = $eventos->get("codloja");

            $lojas = new Lojas();
            $lojas->listToServices($lojasVO);

            $arr_values = array();

            // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
            for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                $field = $camposTabelasGenericas->result[$i]->nome;

                $arr_values[$field] = isset($tabelasGenericasLastEvents->result[0]->$field) ? $tabelasGenericasLastEvents->result[0]->$field : "";

            }

            // Envio de email para os participantes
            if ($eventos->get('camposemails')) {

                // Monta tamplate do conteúdo do email
                $content = view("workflows.workFlowNewCheckout", array("result_evento" => $eventos->result, 'result' => $tabelasGenericasLastEvents->result, 'arr_values' => $arr_values, 'result_lojas' => $lojas->result, 'nome_participante' => $eventos->get('campogenericonome')));

                $str_campos_emails = $eventos->get('camposemails');
                $arr_campos_emails = $this->explodeNoEmptyValue($str_campos_emails);

                $arr_email_send = array();

                // Seleciona os emails da tabela genérica a serem enviados
                foreach ($arr_campos_emails as $key => $value) {
                    $arr_email_send[] = $arr_values[$value];
                }

                // Seleciona os emails do cadastro evento para envio também, assim o admin tambem recebe o checkout
                $arr_emails_notif = $this->explodeNoEmptyValue($eventos->get('emailnotificacao'), ";");

                foreach ($arr_emails_notif as $key => $value) {
                    $arr_email_send[] = $value;
                }

                foreach ($arr_email_send as $key => $value) {

                    // send mail to event admin
                    $mailManager = new MailManager();
                    $mailManager->sendFastMail($value, "Checkout do evento " . $eventos->get('titulo'), $content, $lojasVO->codloja);

                }

            } else {
                throw new SequenceException("Campo de email não foram informados no evento para esta tabela genérica.");
            }

            $data = array('success' => true, 'msg' => 'Checkout foi enviado ao participante "' . $arr_values[$eventos->get('campogenericonome')] . '"');

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
        }

        //return $response->withJson($data, 200);
        return $data;

    }

    public function downloadExcel(Request $request, Response $response, $args)
    {

        //$this -> getVal($body, 'email');
        $body = $request->getParsedBody();

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->codtabelagenerica = $this->getVal($args, 'tab_id', true);

        $model = new TabelasGenericas();
        $model->listarDadosAMF($tabelasGenericasVO);

        if ($model->countResults == 0) {
            throw new SequenceException("Nao foi encontrado tabela");
        }

        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Sequence web")->setTitle($model->get('nome'))->setSubject($model->get('descricao'))->setDescription($model->get('descricao'))->setKeywords($model->get('descricao'))->setCategory($model->get('descricao'));

        // check dos campos da tabela generica
        $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
        $CamposTabelasGenericasVO->codtabelagenerica = $tabelasGenericasVO->codtabelagenerica;
        $CamposTabelasGenericasVO->addOrder("ordem");

        $camposTabelasGenericas = new CamposTabelasGenericas();
        $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

        // lista o ultimo evento ao qual o CPF ou o EMAIL participou
        $tabelasGenericasLastEvents = new TabelasGenericas();
        $tabelasGenericasLastEvents->getGenericDataById($tabelasGenericasVO);
        //dd($tabelasGenericasLastEvents -> result);

        $row = 0;
        // loop linha titulo
        for ($iRow = 0; $iRow < 1; $iRow++) {

            $row += 1;

            // loop colunas
            for ($iCol = 0; $iCol < getCounter($camposTabelasGenericas->result); $iCol++) {

                $field = $camposTabelasGenericas->getItemNew('titulo', $iCol, false);

                if ($this->getBoolean($camposTabelasGenericas->getItemNew('obrigatorio', $iCol, false))) {
                    $field .= '*';
                }

                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($this->getLetter($iCol) . $row, $field);
            }
        }

        // loop linhas conteudo
        for ($iRow = 0; $iRow < getCounter($tabelasGenericasLastEvents->result); $iRow++) {

            $row += 1;

            // loop colunas
            for ($iCol = 0; $iCol < getCounter($camposTabelasGenericas->result); $iCol++) {

                $field = $camposTabelasGenericas->getItemNew('nome', $iCol, false);

                $value = $tabelasGenericasLastEvents->getItemNew($field, $iRow, false);

                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($this->getLetter($iCol) . $row, $value);
            }
        }
        // Add some data

        // Miscellaneous glyphs, UTF-8
        //$objPHPExcel -> setActiveSheetIndex(0) -> setCellValue('A4', 'Miscellaneous glyphs') -> setCellValue('A5', 'éàèùâêîôûëïüÿäöüç');
        // Rename worksheet
        $objPHPExcel->getActiveSheet()->setTitle($model->get('nome'));
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a clients web browser (Excel5)
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $model->get('nome') . '.xls"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        // always modified
        header('Cache-Control: cache, must-revalidate');
        // HTTP/1.1
        header('Pragma: public');
        // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        return $objWriter->save('php://output');

    }

    public function action(Request $request, Response $response, $args)
    {

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->codtabelagenerica = $tab_id = (int) $this->getVal($args, 'tab_id', true);

        $tabelasGenericas = new TabelasGenericas();
        $tabelasGenericas->listarDadosAMF($tabelasGenericasVO);

        if ($tabelasGenericas->countResults == 0) {
            throw new SequenceException("Nao foi encontrado tabela.");
        }

        $acoesTabelasGenericasVO = new AcoesTabelasGenericasVO();
        $acoesTabelasGenericasVO->codtabelagenerica = $tabelasGenericasVO->codtabelagenerica;
        $acoesTabelasGenericasVO->codacaotabelagenerica = $act_id = (int) $this->getVal($args, 'act_id', true);

        $acoesTabelasGenericas = new AcoesTabelasGenericas();
        $acoesTabelasGenericas->listToServices($acoesTabelasGenericasVO);

        if ($acoesTabelasGenericas->countResults == 0) {
            throw new SequenceException("Nao foi encontrado acoes da tabela.");
        }

        // check dos campos da tabela generica
        $camposTabelaGenericasVO = new CamposTabelasGenericasVO();
        $camposTabelaGenericasVO->codtabelagenerica = (int) $this->getVal($args, 'tab_id', true);
        $camposTabelaGenericasVO->addOrder("ordem");

        $camposTabelasGenericas = new CamposTabelasGenericas();
        $camposTabelasGenericas->listToServices($camposTabelaGenericasVO);

        if ($acoesTabelasGenericas->countResults == 0) {
            throw new SequenceException("Nao foi encontrado campos da tabela.");
        }

        /**
         * AÇÕES DE FORMULÁRIO
         */
        if ($acoesTabelasGenericas->get("localacao") == AcoesTabelasGenericas::LOCALACAO_FORMULARIO) {

            $tbg_form_id = (int) $this->getVal($args, 'form_id', true);
            $msg_return = "Comando executado com sucesso";
            $status_return = true;

            // APENAS COMANDO
            if ($acoesTabelasGenericas->get("funcaoacao") == AcoesTabelasGenericas::FUNCAOACAO_COMANDO) {

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);
                eval($acoesTabelasGenericas->get("comando"));
                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

                return $response->withJson(['success' => $status_return, 'msg' => $msg_return], 200);
            }

            // COMANDO SEGUIDO DE IMPRESSÃO
            if ($acoesTabelasGenericas->get("funcaoacao") == AcoesTabelasGenericas::FUNCAOACAO_IMPRESSAO) {

                $view = "";
                $arr_data = [];
                $view_type = 'pdf';
                $view_orientation = 'L';

                if (!empty($acoesTabelasGenericas->get("comando"))) {
                    $obQuery = new QueryManager();
                    $obQuery->strartTransaction(__METHOD__);
                    eval($acoesTabelasGenericas->get("comando"));
                    $obQuery = new QueryManager();
                    $obQuery->commitTransaction(__METHOD__);
                }

                if (empty($view)) {
                    throw new SequenceException("View nao definida");
                }

                if ($view_type == 'html') {

                    return view($view, $arr_data, (new TabelasGenericas())->getUserPath("resources"));

                }

                if ($view_type == 'pdf') {
                    $conf = new ConfiguracaoPagina();
                    $conf->setOrientacao($view_orientation);
                    $conf->setMargemEsquerda(10);
                    $conf->setMargemDireita(10);
                    $conf->setMargemSuperior(10);
                    $conf->setMargemInferior(10);

                    $gerador = new GeradorDePdf($acoesTabelasGenericas->get("descricao"));
                    $gerador->escreverPagina(view($view, $arr_data, (new TabelasGenericas())->getUserPath("resources")), null, null, $conf);

                    return $this->printReport($response, $gerador->renderizar());
                }
            }

        }

        /**
         * AÇOES DE LISTAGEM
         */
        if ($acoesTabelasGenericas->get("localacao") == AcoesTabelasGenericas::LOCALACAO_LISTAGEM) {
            // sem codigo
        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new TabelasGenericas();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));
        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new TabelasGenericasVO();
        $vo->codtabelagenerica = $this->getVal($args, 'id');

        $model = new TabelasGenericas();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveTabela(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new TabelasGenericas();
            $id = $model->insertNew($this->prepareVO($body, new TabelasGenericasVO));
            return $response->withJson(array('success' => true, 'msg' => "Registro salvo com sucesso.", 'id' => $id), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }

        return $response->withJson($data, 200);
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

                $vo = new TabelasGenericasVO();
                $vo->codtabelagenerica = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new TabelasGenericas();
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

                $vo = new TabelasGenericasVO();
                $vo->codtabelagenerica = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new TabelasGenericas();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function execute(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {

            $vo = $this->prepareVO($this->body, new TabelasGenericasVO);
            $vo->codtabelagenerica = $this->getVal($this->body, 'id');

            $model = new GeraTabelasGenericas();
            $model->execute($vo);

            return $response->withJson(array('success' => true, 'msg' => "Execução de tabela realizada com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }

        return $response->withJson($data, 200);
    }

    public function createVO($request, $limit = null)
    {
        $vo = new TabelasGenericasVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "codtabelagenerica", "nome", "descricao", "titulo", "datacriacao", "dataalteracao", "pertence"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("descricao");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codtabelagenerica = $request->getParam("id");
        }

        if (!is_null($request->getParam("nome"))) {
            $vo->nome = $request->getParam("nome");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("titulo"))) {
            $vo->titulo = $request->getParam("titulo");
        }

        if (!is_null($request->getParam("datacriacao"))) {
            $vo->datacriacao = $request->getParam("datacriacao");
        }

        if (!is_null($request->getParam("dataalteracao"))) {
            $vo->dataalteracao = $request->getParam("dataalteracao");
        }

        if (!is_null($request->getParam("pertence"))) {
            $vo->pertence = $request->getParam("pertence");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new TabelasGenericasVO();
        $vo->codtabelagenerica = $id;

        $modal = new TabelasGenericas();
        $modal->excluir($vo);
    }

    // Campos
    public function getListCampos(Request $request, Response $response, $args = null)
    {
        $vo = new CamposTabelasGenericasVO();
        $vo->codtabelagenerica = $this->getVal($args, 'codtabelagenerica');

        $model = new CamposTabelasGenericas();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneCampos(Request $request, Response $response, $args = null)
    {
        $vo = new CamposTabelasGenericasVO();
        $vo->codtabelagenerica = $this->getVal($args, 'codtabelagenerica');
        $vo->codcampotabelagenerica = $this->getVal($args, 'codcampotabelagenerica');

        $model = new CamposTabelasGenericas();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveCampos(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new CamposTabelasGenericasVO);

            $this->validator->addField($vo->tipo, "Tipo")->required();
            $this->validator->addField($vo->nome, "Nome")->required();
            $this->validator->addField($vo->titulo, "Título")->required();
            $this->validator->validateAll();

            $model = new CamposTabelasGenericas();
            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codtabelagenerica' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeCampos(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new CamposTabelasGenericasVO();
            $vo->codcampotabelagenerica = $this->getVal($args, 'codcampotabelagenerica');

            $model = new CamposTabelasGenericas();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiCampos(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new CamposTabelasGenericasVO();
                $vo->codcampotabelagenerica = $this->getVal($item, 'codcampotabelagenerica');

                $model = new CamposTabelasGenericas();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Campos
    public function getListAcoes(Request $request, Response $response, $args = null)
    {
        $vo = new AcoesTabelasGenericasVO();
        $vo->codtabelagenerica = $this->getVal($args, 'codtabelagenerica');

        $model = new AcoesTabelasGenericas();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneAcoes(Request $request, Response $response, $args = null)
    {
        $vo = new AcoesTabelasGenericasVO();
        $vo->codtabelagenerica = $this->getVal($args, 'codtabelagenerica');
        $vo->codacaotabelagenerica = $this->getVal($args, 'codacaotabelagenerica');

        $model = new AcoesTabelasGenericas();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveAcoes(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new AcoesTabelasGenericasVO);

            $this->validator->addField($vo->localacao, "Local")->required();
            $this->validator->addField($vo->funcaoacao, "Função")->required();
            $this->validator->addField($vo->descricao, "Descrição")->required();
            $this->validator->validateAll();

            $model = new AcoesTabelasGenericas();
            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codtabelagenerica' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeAcoes(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new AcoesTabelasGenericasVO();
            $vo->codacaotabelagenerica = $this->getVal($args, 'codacaotabelagenerica');

            $model = new AcoesTabelasGenericas();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiAcoes(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new AcoesTabelasGenericasVO();
                $vo->codacaotabelagenerica = $this->getVal($item, 'codacaotabelagenerica');

                $model = new AcoesTabelasGenericas();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

}

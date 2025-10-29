<?php

/**************************************************
 * ************************************************
 * ************************************************
 *     CONTROLES DE INSCRIÇOES PARA EVENTOS ETC..
 * ************************************************
 * ************************************************
 */

use Slim\Http\Request;
use Slim\Http\Response;

class SubscribeFormsController extends Controller
{

    /**
     * Validação de variávies da url com store e código do evento.
     * Apresenta formulário antes da entrada da inscrição
     * cmapos chave podendo ser CPF, ou email
     */
    public function verify($request, $response, $args)
    {

        try {

            //clean seassion

            //if (Helpers::getSession("tables")) {
            Helpers::killSession("tables");
            //}

            $this->authStore($this->getVariableByGet('lg'));

            $eventosVO = new EventosVO();
            $eventosVO->hash = $this->getVariableByGet('e', false);

            $eventosVO->datainiciocredenciamento = $this->getCurrentDate();
            $eventosVO->dataterminocredenciamento = $this->getCurrentDate();

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);

            $lojasVO = new LojasVO();
            $lojasVO->codloja = $eventos->queryManager->getRowByKey("lojas", "codlojafoca", $eventos->getCodEmpresa())->get("codloja");

            $lojas = new Lojas();
            $lojas->listToServices($lojasVO);

            try {

                if ($eventos->countResults == 0) {
                    throw new SequenceException("Desculpe, evento não localizado");
                } else {

                    $eventosVO->codevento = $eventos->get("codevento");

                    $fotosCadastrosVO = new FotosCadastrosVO();
                    $fotosCadastrosVO->codevento = $eventosVO->codevento;
                    $fotosCadastrosVO->ordem = array("fotocapa" => "ASC", "codfotocadastro" => "DESC");

                    $fotosCadastros = new FotosCadastros();
                    $fotosCadastros->listToServices($fotosCadastrosVO);

                    //**** Lista campo chave para consulta
                    // check dos campos da tabela generica
                    $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
                    $CamposTabelasGenericasVO->codtabelagenerica = $eventos->get("codtabelagenerica");
                    $CamposTabelasGenericasVO->codcampotabelagenerica = $eventos->get("campochave");

                    $camposTabelasGenericas = new CamposTabelasGenericas();
                    $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

                    $arr_values = array();
                    $arr_values['codevento'] = $eventosVO->codevento;
                    //$arr_values['datacadast'] = Utils::formataDatas($this -> getCurrentDate());
                    //$arr_values['descevento'] = $eventosVO -> titulo;
                    $arr_values[$camposTabelasGenericas->get("nome")] = "";
                    $this->addMeta("title", "Inscreva-se para o evento {$eventos->get('titulo')}");

                    for ($i = 0; $i < getCounter($fotosCadastros->result); $i++) {
                        $this->addImgsMeta(get_img(get_from_array($fotosCadastros->result, 'codfotocadastro', $i), 800, store_encoded()));
                    }

                    return view("event-checkin", array("result" => $eventos->result, 'result_imgs' => $fotosCadastros->result, "result_campos" => $camposTabelasGenericas->result, 'arr_values' => $arr_values, "lg" => $this->setBase64Encode(ConexaoPadrao::getCodigoLojaUso()), "flash" => $this->flash->getMessages(), 'result_lojas' => $lojas->result, "meta" => $this->getMeta()));

                }

            } catch (SequenceException $e) {

                $this->addMeta("title", "Checkin Eventos");
                return view("event-checkin", array("result" => array(), 'result_campos' => array(), 'result_lojas' => $lojas->result, 'msg' => $e->getMessage(), "meta" => $this->getMeta()));

            }

        } catch (SequenceException $e) {

            return $e->getMessage();
        }

    }

    /**
     * Validação dos campos do formulários que vem por ajax
     * Apresenta formulário de inscrição para cliente externo
     */
    public function form($request, $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */
        $lg = $this->getVal($body, 'lg');
        $hash_event = $this->getVal($body, 'event', true);

        try {
            // abre conexao e autentica
            $this->authStore($lg, true);

            // check do evento
            $eventosVO = new EventosVO();
            $eventosVO->hash = $hash_event;

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);

            $eventosVO->codevento = $eventos->get('codevento');
            $eventosVO->codtabelagenerica = $eventos->get('codtabelagenerica');
            $eventosVO->titulo = $eventos->get('titulo');
            $eventosVO->aceitartermo = $eventos->get('aceitartermo');
            $eventosVO->campochave = $eventos->get('campochave');

            // Lista fluxo de eventos
            $fluxosEventosVO = new FluxosEventosVO();
            $fluxosEventosVO->codevento = $eventos->get('codevento');

            $fluxosEventos = new FluxosEventos();
            $fluxosEventos->listarDadosAMF($fluxosEventosVO);

            $eventos->result[0]->redirect = url("forms/subscribe/end?lg=" . Helpers::storeEncoded() . "&e={$eventos->get('hash')}");

            // se huover fluxo
            if (getCounter($fluxosEventos->result) > 0) {
                //$eventos->result[0]->redirect = url(("forms/subscribe/flow?lg={$lg}&e={$hash_event}&fl={$fluxosEventos->get('codfluxoevento')}"));
            }

            /**
             * Validaçao do campos chave de pesquisa
             */
            $temp_CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
            $temp_CamposTabelasGenericasVO->codcampotabelagenerica = $eventosVO->campochave;
            $temp_CamposTabelasGenericasVO->codtabelagenerica = $eventosVO->codtabelagenerica;

            $camposTabelasGenericas = new CamposTabelasGenericas();
            $camposTabelasGenericas->listToServices($temp_CamposTabelasGenericasVO);

            $temp_CamposTabelasGenericasVO->formatacao = $camposTabelasGenericas->get("formatacao");
            $temp_CamposTabelasGenericasVO->nome = $camposTabelasGenericas->get("nome");
            //dd($temp_CamposTabelasGenericasVO);

            //echo $body[$temp_CamposTabelasGenericasVO -> nome];
            //exit ;

            $val_chave = $this->getVal($body, $temp_CamposTabelasGenericasVO->nome);

            if (empty($val_chave)) {
                throw new SequenceException("Favor, preencha os campos corretamente");
            }

            // Se for do tipo CPF ou CNPJ
            if ($temp_CamposTabelasGenericasVO->formatacao == 2 || $temp_CamposTabelasGenericasVO->formatacao == 3) {
                // Checka CPF ou CNPJ se e valido
                $validaCpfCnpj = new \App\Tools\ValidaCpfCnpj($val_chave);

                $test_chave = $validaCpfCnpj->valida();

                if ($test_chave === false) {
                    throw new SequenceException("Dados informados inválidos para prosseguir, verifique o número deste documento");
                }
            }

            // Se for do tipo E-mail
            if ($temp_CamposTabelasGenericasVO->formatacao == 4) {
                // Checka CPF ou CNPJ se e valido
                if (!$this->validaMailPadrao($val_chave)) {
                    throw new SequenceException("Favor, informe um e-mail válido");
                }

            }

            // check dos campos da tabela generica
            $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
            $CamposTabelasGenericasVO->codtabelagenerica = $eventosVO->codtabelagenerica;
            //$CamposTabelasGenericasVO->ocultar = 'f';
            $CamposTabelasGenericasVO->addOrder("ordem");

            $camposTabelasGenericas = new CamposTabelasGenericas();
            $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $eventosVO->codtabelagenerica;

            // // verifica se ja possui cadastro no evento corrente
            $tabelasGenericasLastEvents = new TabelasGenericas();
            $tabelasGenericasLastEvents->checkReadyExists($tabelasGenericasVO, $eventosVO->codevento, $temp_CamposTabelasGenericasVO->nome, $val_chave);

            $arr_last_events = array();

            if ($tabelasGenericasLastEvents->countResults == 0) {
                //throw new SequenceException("Seu cadastro já foi realizado para este evento");

                // lista o ultimo evento ao qual o CPF ou o EMAIL participou
                $tabelasGenericasLastEvents = new TabelasGenericas();
                $tabelasGenericasLastEvents->getLastEvents($tabelasGenericasVO, $temp_CamposTabelasGenericasVO->nome, $val_chave);

                $arr_last_events = $tabelasGenericasLastEvents->result;

            }

            $arr_values = array();

            // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
            for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                $field = $camposTabelasGenericas->getItemNew('nome', $i, false);

                $arr_values[$field] = $tabelasGenericasLastEvents->getItemNew($field, 0, false);

                // havendo registros do ultimo evento, limpar o campos de status.
                if (!empty($arr_last_events)) {

                    if (!empty($camposTabelasGenericas->getItemNew('valorpadrao', $i, false))) {
                        $arr_values[$field] = $camposTabelasGenericas->getItemNew('valorpadrao', $i, false);
                    }

                }

            }

            $func = $this->getUserFunction("tbg004");

            if (!empty($func)) {
                eval("{$func};");
            }

            // controle de fluxo completo
            if (isset($arr_values['status']) && strtoupper($arr_values['status']) == "COMPLETO") {
                throw new SequenceException("Este cadastro já foi concluído.");
            }

            //Campos ocultos, importantes para eventos
            if (empty($arr_last_events)) {
                $arr_values[get_tbg_index_name()] = $tabelasGenericasLastEvents->getItemNew(get_tbg_index_name(), 0, false);
            }
            $arr_values['codevento'] = $eventosVO->codevento;
            $arr_values['descevento'] = $eventosVO->titulo;
            $arr_values['datacadast'] = Utils::formataDatas($this->getCurrentDate());
            $arr_values['horacadast'] = $this->getCurrentTime();
            $arr_values['autotoken'] = $this->compositeToken();

            // campos chave nao é oculto
            $arr_values[$temp_CamposTabelasGenericasVO->nome] = $val_chave;

            $this->addMeta("title", $eventos->get('titulo'));

            return view("event-subscribe", array("result" => $eventos->result, "result_campos" => $camposTabelasGenericas->result, 'arr_values' => $arr_values, "arr_fluxo" => $fluxosEventos->result, "meta" => $this->getMeta()));

        } catch (SequenceException $e) {

            $this->flash->addMessage("warning", $e->getMessage());

            //dd(Helpers::getMessageSlim($this -> flash -> getMessages(), "warning"));

            return $response->withHeader('Location', url("forms/checkin?lg={$lg}&e={$hash_event}"));
        }
    }

    /**
     * Recepciona dados do formulário para insert ou update
     * */
    public function saveSubscribe($request, $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */

        $this->authStore($this->getVal($body, 'lg'), true);

        try {

            // campos fundamentais  para eventos
            $this->mandatoryProp($body, array('codevento'));
            $this->mandatoryProp($body, array('descevento'));
            $this->mandatoryProp($body, array('datacadast'));
            $this->mandatoryProp($body, array('horacadast'));

            $eventosVO = new EventosVO();
            $eventosVO->codevento = $this->getVal($body, 'codevento', true);

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);

            $eventosVO->codtabelagenerica = $eventos->get('codtabelagenerica');
            $eventosVO->campochave = $eventos->get('campochave');
            $eventosVO->titulo = $eventos->get('titulo');

            // Lista fluxo de eventos
            $fluxosEventosVO = new FluxosEventosVO();
            $fluxosEventosVO->codevento = $eventosVO->codevento;

            $fluxosEventos = new FluxosEventos();
            $fluxosEventos->listarDadosAMF($fluxosEventosVO);

            if ($this->getBoolean($eventos->get('marcarecaptcha'))) {
                // tratamento de reCapctha
                if (!$this->getVal($body, 'g-recaptcha-response', true)) {
                    throw new SequenceException("Marque a caixa 'Nao sou um robô' como medida de segurança.");
                }
            }

            /**
             * Valida aceitacao dos termos
             */
            if ($this->getBoolean($eventos->get('aceitartermo'))) {

                if (!$this->getBoolean($this->getVal($body, 'aceitartermo'))) {
                    throw new SequenceException("É necessário aceitar os termos do evento.");
                }
                //throw new SequenceException("nao pediu");
            }

            //throw new SequenceException($this -> getBoolean($eventos -> get('aceitartermo')));

            /**
             * Validaçao do campos chave de pesquisa
             */
            $temp_CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
            $temp_CamposTabelasGenericasVO->codcampotabelagenerica = $eventosVO->campochave;
            $temp_CamposTabelasGenericasVO->codtabelagenerica = $eventosVO->codtabelagenerica;

            $camposTabelasGenericas = new CamposTabelasGenericas();
            $camposTabelasGenericas->listToServices($temp_CamposTabelasGenericasVO);

            $temp_CamposTabelasGenericasVO->nome = $camposTabelasGenericas->get("nome");
            $temp_CamposTabelasGenericasVO->titulo = $camposTabelasGenericas->get("titulo");

            $val_chave = $this->getVal($body, $temp_CamposTabelasGenericasVO->nome, true);

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $eventosVO->codtabelagenerica;

            // // verifica se já existe cadastro para este chave neste evento
            // $checkGenericasLastEvents = new TabelasGenericas();
            // $checkGenericasLastEvents->checkReadyExists($tabelasGenericasVO, $eventosVO->codevento, $temp_CamposTabelasGenericasVO->nome, $val_chave);

            // if ($checkGenericasLastEvents->countResults > 0) {
            //     throw new SequenceException("Este {$temp_CamposTabelasGenericasVO->titulo} já se encontra cadastrado");
            // }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $tabelasGenericas = new TabelasGenericas();
            $arr_return = $tabelasGenericas->insertData($tabelasGenericasVO, $body);

            Helpers::setSession("tables", [
                'table' . $tabelasGenericasVO->codtabelagenerica =>
                ['id' => $tabelasGenericas->getItemNew(get_tbg_index_name()),
                    'body' => $body,
                ],
                'table_main' =>
                ['id' => $tabelasGenericas->getItemNew(get_tbg_index_name()),
                    'body' => $body,
                ],
            ]
            );

            $eventos->result[0]->redirect = url("forms/subscribe/end?lg=" . Helpers::storeEncoded() . "&e={$eventos->get('hash')}");

            $data = array('success' => true,
                'msg' => "Cadastro realizado com sucesso!!!",
                'data' => ['redirect' => $eventos->result[0]->redirect]);

            // SE HOUVER FLUXO
            if (getCounter($fluxosEventos->result) > 0) {

                $eventos->result[0]->redirect = url("forms/subscribe/flow?lg=" . Helpers::storeEncoded() . "&e={$eventos->get('hash')}&fl={$fluxosEventos->get('codfluxoevento')}");

                $data = array('success' => true,
                    'msg' => "Primeira etapa realizada com sucesso!!!",
                    'data' => ['redirect' => $eventos->result[0]->redirect]);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 200);
        }

    }

    /**
     * Validação dos campos do formulários que vem por ajax
     * Apresenta formulário de inscrição para cliente externo
     */
    public function formFlow($request, $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */
        $lg = $this->getVariableByGet('lg', false);
        $hash_event = $this->getVariableByGet('e', false);
        $flow = (int) $this->getVariableByGet('fl', false);

        try {

            // abre conexao e autentica
            $this->authStore($lg, true);

            $id_main = Helpers::getSession('tables')['table_main']['id'];

            // se huover fluxo
            if (empty($id_main)) {
                return $response->withHeader('Location', url("forms/checkin?lg={$lg}&e={$hash_event}"));
            }

            // check do evento
            $eventosVO = new EventosVO();
            $eventosVO->hash = $hash_event;

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);

            // se huover fluxo
            if (getCounter($eventos->result) == 0) {
                dd('evento não econtrado');
            }

            // Lista fluxo de eventos
            $fluxoevento = (new FluxosEventos())->row('fluxoseventos', 'codfluxoevento', $flow);

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $fluxoevento->get('codtabelagenerica');

            // verifica se já existe cadastro para este chave neste evento
            $tabelasGenericas = new TabelasGenericas();
            $tabelasGenericas->listToServices($tabelasGenericasVO);

            if ($tabelasGenericas->countResults == 0) {
                dd('tabela nao contrada');
            }

            // Lista fluxo de eventos para pegar o próximo
            $fluxosEventosVO = new FluxosEventosVO();
            $fluxosEventosVO->codevento = $eventos->get('codevento');

            $fluxosEventos = new FluxosEventos();
            $fluxosEventos->listarDadosAMF($fluxosEventosVO);

            // se huover fluxo
            if (getCounter($fluxosEventos->result) == 0) {
                dd('fluxo não encontrado');
            }

            $fluxo_corrente = new stdClass;

            foreach ($fluxosEventos->result as $key => $value) {

                if ($value->codfluxoevento == $flow) {
                    $fluxo_corrente = $value;
                }
            }

            // check dos campos da tabela generica
            $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
            $CamposTabelasGenericasVO->codtabelagenerica = $fluxoevento->get('codtabelagenerica');
            //$CamposTabelasGenericasVO->ocultar = 'f';
            $CamposTabelasGenericasVO->addOrder("ordem");

            $camposTabelasGenericas = new CamposTabelasGenericas();
            $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

            $arr_values = array();
            $relational_field = '';

            // // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
            for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                // Busca do ID na tabela estrsangeira
                if ($camposTabelasGenericas->getItemNew('formatacao', $i) == CamposTabelasGenericas::FORMAT_FIELD_RELACIONAL) {

                    if (empty($camposTabelasGenericas->getItemNew('codtabelarelacional', $i))) {
                        throw new SequenceException("Campo relacional {$camposTabelasGenericas->getItemNew('titulo', $i)} sem tabela relacionada.");
                    }

                    $relational_field = $camposTabelasGenericas->getItemNew('nome', $i);

                    $arr_values[$relational_field] =
                    Helpers::getSession('tables')['table' . $camposTabelasGenericas->getItemNew('codtabelarelacional', $i)]['id'];
                }

                if ($camposTabelasGenericas->getItemNew('formatacao', $i) == CamposTabelasGenericas::FORMAT_FIELD_MAPEAMENTO) {

                    if (empty($camposTabelasGenericas->getItemNew('codtabelarelacional', $i))) {
                        throw new SequenceException("Campo relacional {$camposTabelasGenericas->getItemNew('titulo', $i)} sem tabela relacional.");
                    }

                    if (empty($camposTabelasGenericas->getItemNew('codcamporelacional', $i))) {
                        throw new SequenceException("Campo relacional {$camposTabelasGenericas->getItemNew('titulo', $i)} sem campo relacional.");
                    }

                    $mapped_field = (new CamposTabelasGenericas)->row("campostabelasgenericas", "codcampotabelagenerica", $camposTabelasGenericas->getItemNew('codcamporelacional', $i));

                    $arr_values[$camposTabelasGenericas->getItemNew('nome', $i)] =
                    Helpers::getSession('tables')['table' . $camposTabelasGenericas->getItemNew('codtabelarelacional', $i)]['body'][$mapped_field->get("nome")];

                }

            }

            //Campos ocultos, importantes para eventos
            //$arr_values['codevento'] = $eventos->get('codevento');
            $arr_values['codfluxoevento'] = $flow;
            $arr_values['codmain'] = $id_main;
            //$arr_values['descevento'] = $eventos->get('titulo');
            $arr_values['datacadast'] = Utils::formataDatas($this->getCurrentDate());
            $arr_values['horacadast'] = $this->getCurrentTime();
            $arr_values['autotoken'] = $this->compositeToken();

            // campos chave nao é oculto
            //$arr_values[$temp_CamposTabelasGenericasVO->nome] = $val_chave;

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $fluxoevento->get('codtabelagenerica');

            $filter_dt = [
                ['column' => 'codevento', 'operation' => '=', 'value' => $eventos->get('codevento')],
                ['column' => $relational_field, 'operation' => '=', 'value' => $id_main],
            ];

            $tabelasGenericasRelations = new TabelasGenericas();
            $tabelasGenericasRelations->getData($tabelasGenericasVO, $filter_dt);

            // redirecionará para próxima tabela de fluxo
            //$eventos->result[0]->redirect = url("forms/subscribe/flow?lg=" . Helpers::storeEncoded() . "&e={$eventos->get('hash')}&fl=" . ($fluxosEventos->get('codfluxoevento') + 1));
            $eventos->result[0]->redirect = url("forms/subscribe/end?lg=" . Helpers::storeEncoded() . "&e={$eventos->get('hash')}");

            $this->addMeta("title", $tabelasGenericas->get('descricao') . "-" . $eventos->get('titulo'));

            return view("event-subscribe-flow", array(
                "result" => $eventos->result,
                "result_campos" => $camposTabelasGenericas->result, 'arr_values' => $arr_values,
                "arr_fluxos" => $fluxosEventos->result,
                "arr_tabela" => $tabelasGenericas->result,
                "arr_relations" => $tabelasGenericasRelations->result,
                "fluxo_corrente" => $fluxo_corrente,
                "meta" => $this->getMeta()));

        } catch (SequenceException $e) {

            dd($e->getMessage());

            $this->flash->addMessage("warning", $e->getMessage());

            //dd(Helpers::getMessageSlim($this -> flash -> getMessages(), "warning"));

            //return $response->withHeader('Location', url("forms/checkin?lg={$lg}&e={$hash_event}"));
        }
    }

    /**
     * Recepciona dados do formulário para insert ou update
     * */
    public function saveSubscribeFlow($request, $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */

        $this->authStore($this->getVal($body, 'lg'), true);

        try {

            // campos fundamentais  para eventos
            $this->mandatoryProp($body, array('codevento'));
            $this->mandatoryProp($body, array('codfluxoevento'));
            $this->mandatoryProp($body, array('descevento'));
            $this->mandatoryProp($body, array('datacadast'));
            $this->mandatoryProp($body, array('horacadast'));

            $id_main = Helpers::getSession('tables')['table_main']['id'];

            // se huover fluxo
            if (empty($id_main)) {
                return 'id não identificado';
            }

            $eventosVO = new EventosVO();
            $eventosVO->codevento = $this->getVal($body, 'codevento', true);

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);

            // Lista fluxo de eventos
            $fluxosEventosVO = new FluxosEventosVO();
            $fluxosEventosVO->codevento = $eventos->get('codevento');

            $fluxosEventos = new FluxosEventos();
            $fluxosEventos->listarDadosAMF($fluxosEventosVO);

            $fluxoevento = (new FluxosEventos())->row('fluxoseventos', 'codfluxoevento', $this->getVal($body, 'codfluxoevento', true));

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $fluxoevento->get('codtabelagenerica');

            $tabelaGenerica = (new TabelasGenericas())->row('tabelasgenericas', 'codtabelagenerica', $tabelasGenericasVO->codtabelagenerica);

            // check dos campos da tabela generica
            $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
            $CamposTabelasGenericasVO->codtabelagenerica = $fluxoevento->get('codtabelagenerica');
            $CamposTabelasGenericasVO->ocultar = 'f';
            $CamposTabelasGenericasVO->addOrder("ordem");

            $camposTabelasGenericas = new CamposTabelasGenericas();
            $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

            $arr_values = array();
            $relational_field = '';
            $unique_fields = array();

            // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
            for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                // Busca do ID na tabela estrsangeira
                if ($camposTabelasGenericas->getItemNew('formatacao', $i) == CamposTabelasGenericas::FORMAT_FIELD_RELACIONAL) {

                    if (empty($camposTabelasGenericas->getItemNew('codtabelarelacional', $i))) {
                        throw new SequenceException("Campo relacional {$camposTabelasGenericas->getItemNew('titulo', $i)} sem tabela relacionada.");
                    }

                    $relational_field = $camposTabelasGenericas->getItemNew('nome', $i);

                    $arr_values[$relational_field] =
                    Helpers::getSession('tables')['table' . $camposTabelasGenericas->getItemNew('codtabelarelacional', $i)]['id'];
                }

            }

            if (getCounter($unique_fields) > 0) {
                $filter_dt = [
                    ['column' => 'codevento', 'operation' => '=', 'value' => $eventos->get('codevento')],
                    ['column' => $relational_field, 'operation' => '=', 'value' => $id_main],
                    //['column' => 'placaveiculo', 'operation' => 'ilike', 'value' => $this->getVal($body, 'placaveiculo', true)],
                ];

                $tabelasGenericasRelations = new TabelasGenericas();
                $tabelasGenericasRelations->getData($tabelasGenericasVO, $filter_dt);

                if ($tabelasGenericasRelations->countResults > 0) {
                    throw new SequenceException("Esta placa ja existe");
                }
            }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $tabelasGenericas = new TabelasGenericas();
            $tabelasGenericas->insertData($tabelasGenericasVO, $body);

            $data = array('success' => true, 'msg' => "Novo registro de {$tabelaGenerica->get('descricao')} incluído.");

            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 200);
        }

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function removeRelationedRow(Request $request, Response $response, $args)
    {

        $body = $request->getParsedBody();

        /**
         * Insert or update
         */
        try {

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $this->getVal($args, 'codtab', true);

            $modal = new TabelasGenericas();
            $modal->deleteData($tabelasGenericasVO, $this->getVal($body, 'id', true));

            $data = array('success' => true, 'msg' => "Registro excluído com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());

        }

        return $response->withJson($data, 200);

    }

    /**
     * Validação dos campos do formulários que vem por ajax
     * Apresenta formulário de inscrição para cliente externo
     */
    public function subscribeEnd($request, $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */
        $lg = $this->getVariableByGet('lg', false);
        $hash_event = $this->getVariableByGet('e', false);

        try {

            // abre conexao e autentica
            $this->authStore($lg, true);

            $id_main = Helpers::getSession('tables')['table_main']['id'];

            // se huover fluxo
            if (empty($id_main)) {
                return $response->withHeader('Location', url("forms/checkin?lg={$lg}&e={$hash_event}"));
            }

            // check do evento
            $eventosVO = new EventosVO();
            $eventosVO->hash = $hash_event;

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);

            // se huover fluxo
            if (getCounter($eventos->result) == 0) {
                dd('evento não econtrado');
            }

            $eventosVO->codevento = $eventos->get('codevento');
            $eventosVO->codtabelagenerica = $eventos->get('codtabelagenerica');
            $eventosVO->titulo = $eventos->get('titulo');
            $eventosVO->aceitartermo = $eventos->get('aceitartermo');
            $eventosVO->campochave = $eventos->get('campochave');

            $eventos->result[0]->redirect_begin = url("forms/?lg=" . Helpers::storeEncoded() . "&e={$eventos->get('hash')}");

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $eventos->get('codtabelagenerica');

            // verifica se já existe cadastro para este chave neste evento
            $tabelasGenericas = new TabelasGenericas();
            $tabelasGenericas->listToServices($tabelasGenericasVO);

            if ($tabelasGenericas->countResults == 0) {
                dd('tabela nao contrada');
            }

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $eventos->get('codtabelagenerica');

            $filter_dt = [
                ['column' => 'codevento', 'operation' => '=', 'value' => $eventos->get('codevento')],
                ['column' => get_tbg_index_name(), 'operation' => '=', 'value' => $id_main],
            ];

            $tabelasGenericas = new TabelasGenericas();
            $tabelasGenericas->getData($tabelasGenericasVO, $filter_dt);

            // $obQuery = new QueryManager();
            // $obQuery->strartTransaction(__METHOD__);

            /**
             *  Alteração do status do registro
             */
            if (isset($tabelasGenericas->result[0]->status)) {

                $arr_data_main = (array) $tabelasGenericas->result[0];

                $arr_data_update = [];
                $arr_data_update['status'] = "Completo";
                $arr_data_update[get_tbg_index_name()] = $tabelasGenericas->get(get_tbg_index_name() . "");

                // Ponto de entrada para função do usuário
                $func = $this->getUserFunction("tbg002");

                if (!empty($func)) {
                    eval("{$func};");
                }

                $tabelasGenericasInsert = new TabelasGenericas();
                $tabelasGenericasInsert->internalInsertData($tabelasGenericasVO, $arr_data_update);
            }

            // check dos campos da tabela generica
            $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
            $CamposTabelasGenericasVO->codtabelagenerica = $eventos->get('codtabelagenerica');
            //$CamposTabelasGenericasVO->ocultar = 'f';
            $CamposTabelasGenericasVO->addOrder("ordem");

            $camposTabelasGenericas = new CamposTabelasGenericas();
            $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

            $arr_values = array();

            // // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
            for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                $field = $camposTabelasGenericas->getItemNew('nome', $i, false);

                $arr_values[$field] = $tabelasGenericas->getItemNew($field, 0, false);

                // Busca do ID na tabela estrsangeira
                if ($camposTabelasGenericas->getItemNew('formatacao', $i) == CamposTabelasGenericas::FORMAT_FIELD_RELACIONAL) {

                    if (empty($camposTabelasGenericas->getItemNew('codtabelarelacional', $i))) {
                        throw new SequenceException("Campo relacional {$camposTabelasGenericas->getItemNew('titulo', $i)} sem tabela relacionada.");
                    }

                }

            }

            $arr_values['id'] = $tabelasGenericas->getItemNew(get_tbg_index_name(), 0, false);

            $arr_values['emailsnotificacoes'] = '';
            if (!empty($eventos->get('camposemails'))) {

                // Preparação voucher
                $str_emails = $eventos->get('camposemails');
                $arr_emails = $this->explodeNoEmptyValue($str_emails);

                foreach ($arr_emails as $key => $value) {
                    $arr_values['emailsnotificacoes'] .= $arr_values[$value] . ", ";
                }

            }

            //#### Send Notificacoes
            $notificacoes = new Notificacoes();
            $notificacoes->newNotification("Nova inscrição para o evento " . $eventos->get('titulo') . " às " . $this->getCurrentTime(), "Nova inscrição para o evento");

            //#### Send Emails
            $this->sendNewEventSubscriptionMail($eventosVO, $tabelasGenericas->getItemNew(get_tbg_index_name()));

            //#### Cadastra Newsletters
            $this->subscribeEmail($eventosVO, $tabelasGenericas->getItemNew(get_tbg_index_name()));

            //Campos ocultos, importantes para eventos
            $this->addMeta("title", $tabelasGenericas->get('descricao') . "-" . $eventos->get('titulo'));

            Helpers::killSession('tables');

            // $obQuery = new QueryManager();
            // $obQuery->commitTransaction(__METHOD__);

            return view("event-subscribe-end", array("result" => $eventos->result,
                "result_campos" => $camposTabelasGenericas->result, 'arr_values' => $arr_values,
                "arr_tabela" => $tabelasGenericas->result,
                "meta" => $this->getMeta()));

        } catch (SequenceException $e) {

            dd($e->getMessage());

            $this->flash->addMessage("warning", $e->getMessage());

            //dd(Helpers::getMessageSlim($this -> flash -> getMessages(), "warning"));

            //return $response->withHeader('Location', url("forms/checkin?lg={$lg}&e={$hash_event}"));
        }

    }

    /**
     * Apresenta tela para confirmaçao de pagamento
     */
    public function checkout($request, $response, $args)
    {

        try {
            $this->authStore($this->getVariableByGet('lg'));

            $eventosVO = new EventosVO();
            $eventosVO->hash = $this->getVariableByGet('e', false);

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);

            if ($eventos->countResults == 0) {
                throw new SequenceException("Evento não localizado");
            }

            $this->addMeta("title", "Checkout Evento " . $eventos->get('titulo'));

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $eventos->get('codtabelagenerica');

            $tabelasGenericasLastEvents = new TabelasGenericas();
            $tabelasGenericasLastEvents->getGenericDataFromEvent($tabelasGenericasVO, $eventos->get('codevento'), $this->getVariableByGet('r', false));

            if ($tabelasGenericasLastEvents->countResults == 0) {
                throw new SequenceException("Incrição nao encontrada");
            }

            $lojasVO = new LojasVO();
            $lojasVO->codloja = $eventos->queryManager->getRowByKey("lojas", "codlojafoca", $eventos->getCodEmpresa())->get("codloja");

            $lojas = new Lojas();
            $lojas->listToServices($lojasVO);

            try {

                if ($eventos->countResults == 0) {
                    throw new SequenceException("Evento não localizado");
                } else {

                    $eventosVO->codevento = $eventos->get("codevento");

                    // pagamento pagseguro
                    $publicacoesVO = new PublicacoesVO();
                    $publicacoesVO->codpublicacao = 619;
                    $publicacoesVO->inativar = 'f';

                    $publicacoesPagSeguro = new Publicacoes();
                    $publicacoesPagSeguro->listarDadosAMF($publicacoesVO);

                    // pagamento pix
                    $publicacoesVO = new PublicacoesVO();
                    $publicacoesVO->codpublicacao = 634;
                    $publicacoesVO->inativar = 'f';

                    $publicacoesPix = new Publicacoes();
                    $publicacoesPix->listarDadosAMF($publicacoesVO);

                    $fotosCadastrosVO = new FotosCadastrosVO();
                    $fotosCadastrosVO->codpublicacao = $publicacoesVO->codpublicacao;
                    $fotosCadastrosVO->ordem = array("fotocapa" => "ASC", "codfotocadastro" => "DESC");

                    $fotosCadastros = new FotosCadastros();
                    $fotosCadastros->listToServices($fotosCadastrosVO);

                    //**** Lista campo chave para consulta
                    // check dos campos da tabela generica
                    $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
                    $CamposTabelasGenericasVO->codtabelagenerica = $eventos->get("codtabelagenerica");
                    //$CamposTabelasGenericasVO -> ocultar = 'f';
                    $CamposTabelasGenericasVO->addOrder("ordem");

                    $camposTabelasGenericas = new CamposTabelasGenericas();
                    $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

                    $arr_values = array();

                    // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
                    for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                        $field = $camposTabelasGenericas->result[$i]->nome;

                        $arr_values[$field] = isset($tabelasGenericasLastEvents->result[0]->$field) ? $tabelasGenericasLastEvents->result[0]->$field : "";

                    }

                    $arr_payment_fields = array();
                    $str_payment_fields = $eventos->getItemNew("camposgenericosvalores");
                    $arr_sum_fields = $this->explodeNoEmptyValue($str_payment_fields);

                    for ($iField = 0; $iField < getCounter($camposTabelasGenericas->result); $iField++) {

                        // verifica os campos de valores
                        foreach ($arr_sum_fields as $key => $value) {

                            if ($camposTabelasGenericas->result[$iField]->nome == $value) {

                                // Verifica se o valor do campos e obrigatorio
                                if ($this->getBoolean($camposTabelasGenericas->result[$iField]->obrigatorio) && $arr_values[$value] == '') {

                                    throw new SequenceException("Não foi informado valor para {$camposTabelasGenericas->result[$iField]->titulo}, entre em contato com o administrador");
                                }

                                // somente os campos que possuem valores
                                if ($arr_values[$value] != '') {
                                    if ($camposTabelasGenericas->result[$iField]->titulo == $camposTabelasGenericas->result[$iField]->descricao) {
                                        $camposTabelasGenericas->result[$iField]->descricao = '';
                                    } else {
                                        $camposTabelasGenericas->result[$iField]->descricao = ' - ' . $camposTabelasGenericas->result[$iField]->descricao;
                                    }

                                    /**
                                     * Carrega somente os itens com valores maior que zero
                                     */
                                    if ((float) $arr_values[$value] != 0) {
                                        $arr_payment_fields[] = array("titulo" => $camposTabelasGenericas->result[$iField]->titulo . " (" . $eventos->get('titulo') . ")", "descricao" => $camposTabelasGenericas->result[$iField]->descricao, "valor" => $arr_values[$value]);
                                    }
                                }
                            }

                        }

                    }

                    
                    $this->mandatoryProp($eventos->result[0], array("campogenericoemailcomp", "mailvendedor", "campogenericonomecomp", "campogenericodoccomp"));

                    $code_api = "";

                    if(!empty($eventos->getItemNew("gateway"))){
                        
                        $this->mandatoryProp($eventos->result[0], array("tokenvendedor"));

                        /** Parametros de integração */
                        $arr_pars = array();

                        /* pagseguro */
                        $arr_pars['gateway'] = $eventos->getItemNew("gateway");
                        $arr_pars['referencia_venda'] = 'EV' . $eventosVO->codevento;

                        $arr_pars['mail_vendedor'] = $eventos->getItemNew("mailvendedor");
                        $arr_pars['token_vendedor'] = $eventos->getItemNew("tokenvendedor");

                        $arr_pars['link_notificacao_api'] = "";
                        //"https://requestb.in/1lpnpmf1";
                        //criar rota;
                        $arr_pars['link_redirect'] = $eventos->getItemNew("redirecionapospagamento");

                        $arr_pars['mail_comprador'] = $arr_values[$eventos->getItemNew("campogenericoemailcomp")];
                        //'emailvendedor@gmail.com';
                        $arr_pars['nome_comprador'] = $arr_values[$eventos->getItemNew("campogenericonomecomp")];
                        $arr_pars['cpf_comprador'] = $arr_values[$eventos->getItemNew("campogenericodoccomp")];
                        $arr_pars['prefixo_fone_comprador'] = '';
                        //$arr_values[$eventos -> getItemNew("")];
                        $arr_pars['fone_comprador'] = '';
                        //$arr_values[$eventos -> getItemNew("")];
                        $arr_pars['endereco_comprador'] = '';
                        //$arr_values[$eventos -> getItemNew("campogenericoendcomp")];
                        $arr_pars['numero_endereco_comprador'] = '';
                        // $arr_values[$eventos -> getItemNew("campogenericonumendcomp")];
                        $arr_pars['cep_comprador'] = '';
                        //$arr_values[$eventos -> getItemNew("campogenericocepcomp")];
                        $arr_pars['bairro_comprador'] = '';
                        //$arr_values[$eventos -> getItemNew("campogenericobairrocomp")];
                        $arr_pars['cidade_comprador'] = '';
                        //$arr_values[$eventos -> getItemNew("camposgenericoscidadecomp")];
                        $arr_pars['estado_comprador'] = '';
                        //$arr_values[$eventos -> getItemNew("campogenericoestadocomp")];
                        $arr_pars['pais_comprador'] = '';
                        //$arr_values[$eventos -> getItemNew("campogenericopaiscomp")];

                        $valor_sum = 0;
                        for ($i = 0; $i < getCounter($arr_payment_fields); $i++) {

                            $arr_pars['produtos'][$i]['item'] = '000' . ($i + 1);
                            $arr_pars['produtos'][$i]['descricao'] = $this->getPropFromArray($arr_payment_fields, $i, 'titulo');
                            $arr_pars['produtos'][$i]['quantidade'] = 1;
                            $arr_pars['produtos'][$i]['valor'] = $this->getPropFromArray($arr_payment_fields, $i, 'valor');
                            $valor_sum += $this->getPropFromArray($arr_payment_fields, $i, 'valor');
                        }

                        // verifica existencia de algum valor para a API

                        if ($valor_sum == 0) {
                            throw new SequenceException("Não existe valores para fazer pagamentos");
                        }

                        // Resgata numero de transação do paypal
                        $code_api = $this->checkoutAPI($arr_pars);

                        if (!$code_api) {
                            throw new SequenceException("Não pode ser gerado codigo de transação, verifique com o administrador do evento");
                        }

                    }

                    //**** Lista campos para informação dos campos no checkout
                    // check dos campos da tabela generica
                    $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
                    $CamposTabelasGenericasVO->codtabelagenerica = $eventos->get("codtabelagenerica");
                    $CamposTabelasGenericasVO->ocultar = 'f';
                    $CamposTabelasGenericasVO->addOrder("ordem");

                    $camposTabelasGenericas = new CamposTabelasGenericas();
                    $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

                    // Exibição das tabelas relaciondas do fluxo do evento
                    $fluxosEventosVO = new FluxosEventosVO();
                    $fluxosEventosVO->codevento = $eventos->get('codevento');

                    $fluxosEventos = new FluxosEventos();
                    $fluxosEventos->listarDadosAMF($fluxosEventosVO);

                    // se huover fluxo
                    if (getCounter($fluxosEventos->result) == 0) {
                        //throw new SequenceException("Fluxo não encontrado!");
                    }

                    $arr_relations = array();

                    foreach ($fluxosEventos->result as $key => $value) {
                        # code...

                        // check dos campos da tabela generica
                        $camposTabelasGenericasRelationalVO = new CamposTabelasGenericasVO();
                        $camposTabelasGenericasRelationalVO->codtabelagenerica = $fluxosEventos->getItemNew('codtabelagenerica', $key);
                        $camposTabelasGenericasRelationalVO->addOrder("ordem");

                        $camposTabelasGenericasRelational = new CamposTabelasGenericas();
                        $camposTabelasGenericasRelational->listToServices($camposTabelasGenericasRelationalVO);

                        $relational_field = '';

                        //dd($camposTabelasGenericasRelational->result);

                        // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
                        for ($i = 0; $i < getCounter($camposTabelasGenericasRelational->result); $i++) {

                            // Busca do ID na tabela estrsangeira
                            if ($camposTabelasGenericasRelational->getItemNew('formatacao', $i) == CamposTabelasGenericas::FORMAT_FIELD_RELACIONAL) {

                                if (empty($camposTabelasGenericasRelational->getItemNew('codtabelarelacional', $i))) {
                                    throw new SequenceException("Campo relacional {$camposTabelasGenericasRelational->getItemNew('titulo', $i)} sem tabela relacionada.");
                                }

                                $relational_field = $camposTabelasGenericasRelational->getItemNew('nome', $i);

                            }
                        }

                        $tabelasGenericasRelationsDataVO = new TabelasGenericasVO();
                        $tabelasGenericasRelationsDataVO->codtabelagenerica = $fluxosEventos->getItemNew('codtabelagenerica', $key);

                        $tabelasGenericasRelationsData = new TabelasGenericas();
                        $tabelasGenericasRelationsData->getData($tabelasGenericasRelationsDataVO, [
                            ['column' => 'codevento', 'operation' => '=', 'value' => $eventos->get('codevento')],
                            ['column' => $relational_field, 'operation' => '=', 'value' => $tabelasGenericasLastEvents->get(COMP_TAB_GEN . ID_NAME_TAB_GEN)],
                        ]);

                        $tabelasGenericasRelation = new TabelasGenericas();
                        $tabelasGenericasRelation->listToServices($tabelasGenericasRelationsDataVO);

                        $arr_relations[] = array("table" => $tabelasGenericasRelation->result, "fields" => $camposTabelasGenericasRelational->result, "values" => $tabelasGenericasRelationsData->result);

                    }

                    return view("event-checkout", array('result_payment' => $arr_payment_fields, 'result_imgs' => $fotosCadastros->result, 'result_pix' => $publicacoesPix->result, 'result_pagseguro' => $publicacoesPagSeguro->result, "result" => $eventos->result, "result_campos" => $camposTabelasGenericas->result, 'arr_values' => $arr_values, "arr_relations" => $arr_relations, "lg" => $this->setBase64Encode(ConexaoPadrao::getCodigoLojaUso()), 'result_api' => $code_api, "flash" => $this->flash->getMessages(), 'result_lojas' => $lojas->result, "meta" => $this->getMeta()));

                }

            } catch (SequenceException $e) {

                return view("event-checkout", array("result" => array(), 'result_campos' => array(), 'result_lojas' => $lojas->result, 'msg' => $e->getMessage(), "meta" => $this->getMeta()));

            }

        } catch (SequenceException $e) {

            return $e->getMessage();
        }

    }

    /**
     * Apresenta tela para confirmaçao de pagamento
     */
    public function printVoucher($request, $response, $args)
    {

        try {
            $this->authStore($this->getVariableByGet('lg'));

            $eventosVO = new EventosVO();
            $eventosVO->hash = $this->getVariableByGet('e', false);

            $eventos = new Eventos();
            $eventos->listToServices($eventosVO);

            if ($eventos->countResults == 0) {
                throw new SequenceException("Evento não localizado");
            }

            $eventosVO->codevento = $eventos->get("codevento");

            //return (new Eventos())->voucherGenerate($eventosVO);

            return $this->printReport($response, (new Eventos())->voucherGenerate($eventosVO)->renderizar());

        } catch (SequenceException $e) {

            return $e->getMessage();
        }

    }

    /**
     * Envia emails para o administrador do evento sobre novas inscriçoes
     */
    public function sendNewEventSubscriptionMail(EventosVO $_eventosVO, $id)
    {

        $_eventosVO->mandatoryProp(array("codevento"));

        $eventosVO = new EventosVO();
        $eventosVO->codevento = $_eventosVO->codevento;

        $eventos = new Eventos();
        $eventos->listToServices($eventosVO);

        $eventosVO->codtabelagenerica = $eventos->get("codtabelagenerica");

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->codtabelagenerica = $eventosVO->codtabelagenerica;

        $tabelasGenericasLastEvents = new TabelasGenericas();
        $tabelasGenericasLastEvents->getGenericDataById($tabelasGenericasVO, $id);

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
        $arr_files = array();
        // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
        for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

            $field = $camposTabelasGenericas->result[$i]->nome;

            $arr_values[$field] = isset($tabelasGenericasLastEvents->result[0]->$field) ? $tabelasGenericasLastEvents->result[0]->$field : "";

            // separação de arquivos
            if ($camposTabelasGenericas->result[$i]->formatacao == 7) {
                $arr_files[] = array('path' => DIRFOTOS . ConexaoPadrao::getSchema() . '/' . $arr_values[$field], 'name' => $arr_values[$field]);
                /*$field . $i*/
                // descrição que vai no conteúdo do campos no email.
                $arr_values[$field] = 'verifique os anexos do email.';
            }

        }

        $content = view("workflows.workFlowNewSubscriptionEvents", array('result_lojas' => $lojas->result, "result" => $eventos->result, "result_campos" => $camposTabelasGenericas->result, 'result_tgb' => $tabelasGenericasLastEvents->result, 'arr_values' => $arr_values));

        //throw new SequenceException($eventos -> get('emailnotificacao'));
        // send mail to event admin
        $mailManager = new MailManager();
        $mailManager->sendFastMail($eventos->get('emailnotificacao'), "Nova inscrição para o evento " . $eventos->get('titulo'), $content, $lojasVO->codloja, $arr_files);

        // Envio de email para os participantes
        if ($eventos->get('camposemails')) {

            // Preparação voucher

            $content = view("workflows.workFlowNewSubscriptionEventsCustomers", array("result_evento" => $eventos->result, 'arr_values' => $arr_values, 'result_lojas' => $lojas->result, 'nome_participante' => $eventos->get('campogenericonome')));

            $str_emails = $eventos->get('camposemails');
            $arr_emails = $this->explodeNoEmptyValue($str_emails);

            foreach ($arr_emails as $key => $value) {

                // send mail to event admin
                $mailManager = new MailManager();
                $mailManager->sendFastMail($arr_values[$value], "Inscrição " . $eventos->get('titulo'), $content, $lojasVO->codloja);

            }

        }
        return $content;
    }

    /**
     * Cadastra emails para newsletters
     */
    public function subscribeEmail(EventosVO $_eventosVO, $id)
    {

        $_eventosVO->mandatoryProp(array("codevento"));

        $eventosVO = new EventosVO();
        $eventosVO->codevento = $_eventosVO->codevento;

        $eventos = new Eventos();
        $eventos->listToServices($eventosVO);

        $eventosVO->codtabelagenerica = $eventos->get("codtabelagenerica");

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->codtabelagenerica = $eventosVO->codtabelagenerica;

        $tabelasGenericasLastEvents = new TabelasGenericas();
        $tabelasGenericasLastEvents->getGenericDataById($tabelasGenericasVO, $id);

        // check dos campos da tabela generica
        $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
        $CamposTabelasGenericasVO->codtabelagenerica = $eventosVO->codtabelagenerica;
        $CamposTabelasGenericasVO->addOrder("ordem");

        $camposTabelasGenericas = new CamposTabelasGenericas();
        $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

        $arr_values = array();

        // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
        for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

            $field = $camposTabelasGenericas->result[$i]->nome;

            $arr_values[$field] = isset($tabelasGenericasLastEvents->result[0]->$field) ? $tabelasGenericasLastEvents->result[0]->$field : "";

        }

        if (strtolower($this->getVal($arr_values, 'aceitanews')) == 'sim') {

            // Cadatramento dos emails para newsletters
            if ($eventos->get('camposgenericosemailsnews')) {

                $str_emails = $eventos->get('camposgenericosemailsnews');
                $arr_emails = $this->explodeNoEmptyValue($str_emails);

                foreach ($arr_emails as $key => $value) {
                    try {
                        $emailsVO = new EmailsVO();
                        $emailsVO->email = $arr_values[$value];
                        //$emailsVO -> descadastro = 'false';

                        $emails = new Emails();
                        $emails->insertNewItens($emailsVO);
                    } catch (SequenceException $e) {
                        // resgata qualquer erro dos emails
                    }

                }

            }
        }

    }

    /**
     * @todo Tratamento de dados de notificacoes de API
     *
     */
    public function checkoutAPI(array $arr_pars)
    {

        /** Parametros de integração
         * $arr_pars['gateway']='pagseguro';
         * $arr_pars['referencia_venda']='numero de algum pedido de vendas';
         * $arr_pars['mail_vendedor']='emailvendedor@gmail.com';
         * $arr_pars['token_vendedor']='FBC3DA1FF787451193D9E9B42804360D';
         *
         * $arr_pars['mail_comprador']='test@teste.com';
         * $arr_pars['nome_comprador']='Teste Vendedor';
         * $arr_pars['cpf_comprador']='75463610282';
         * $arr_pars['prefixo_fone_comprador']='';
         * $arr_pars['fone_comprador']='';
         * $arr_pars['endereco_comprador']='';
         * $arr_pars['numero_endereco_comprador']='';
         * $arr_pars['cep_comprador']='';
         * $arr_pars['bairro_comprador'] ='';
         * $arr_pars['cidade_comprador'] ='';
         * $arr_pars['estado_comprador'] ='';
         * $arr_pars['pais_comprador'] ='BRA';
         *
         * $arr_pars['link_notificacao_api'] = '';
         * $arr_pars['link_redirect'] = '';
         *
         * $arr_pars['produtos'][]['item'] = '0001';
         * $arr_pars['produtos'][]['descricao'] = '0001';
         * $arr_pars['produtos'][]['quantidade'] = '0001';
         * $arr_pars['produtos'][]['valor'] = '0001';
         */

        try {

            /**
             * PAGSEGURO
             */
            if ($arr_pars['gateway'] == 'pagseguro') {

                \PagSeguro\Library::initialize();
                \PagSeguro\Library::cmsVersion()->setName("Nome")->setRelease("1.0.0");
                \PagSeguro\Library::moduleVersion()->setName("Nome")->setRelease("1.0.0");

                $payment = new \PagSeguro\Domains\Requests\Payment();

                for ($i = 0; $i < getCounter($arr_pars['produtos']); $i++) {
                    $payment->addItems()->withParameters($arr_pars['produtos'][$i]['item'], $arr_pars['produtos'][$i]['descricao'], $arr_pars['produtos'][$i]['quantidade'], $arr_pars['produtos'][$i]['valor']);
                }

                $payment->setCurrency("BRL");

                //$payment -> setExtraAmount(11.5);

                $payment->setReference($arr_pars['referencia_venda']);

                //$payment -> setRedirectUrl("http://www.lojamodelo.com.br");
                $payment->setRedirectUrl($arr_pars['link_redirect']);
                //$payment -> setNotificationUrl("http://www.lojamodelo.com.br/nofitication");
                $payment->setNotificationUrl($arr_pars['link_notificacao_api']);

                // Set your customer information.
                $payment->setSender()->setName($arr_pars['nome_comprador']);
                $payment->setSender()->setEmail($arr_pars['mail_comprador']);
                $payment->setSender()->setPhone()->withParameters($arr_pars['prefixo_fone_comprador'], $arr_pars['fone_comprador']);
                $payment->setSender()->setDocument()->withParameters('CPF', $arr_pars['cpf_comprador']);

                $payment->setShipping()->setAddress()->withParameters($arr_pars['endereco_comprador'], $arr_pars['numero_endereco_comprador'], $arr_pars['bairro_comprador'], $arr_pars['cep_comprador'], $arr_pars['cep_comprador'], $arr_pars['estado_comprador'], $arr_pars['numero_endereco_comprador'], $arr_pars['pais_comprador']);
                //$payment -> setShipping() -> setCost() -> withParameters(20.00);
                $payment->setShipping()->setType()->withParameters(\PagSeguro\Enum\Shipping\Type::SEDEX);

                //Add metadata items
                $payment->addMetadata()->withParameters('PASSENGER_CPF', $arr_pars['cpf_comprador']);
                //$payment -> addMetadata() -> withParameters('GAME_NAME', 'DOTA');
                //$payment -> addMetadata() -> withParameters('PASSENGER_PASSPORT', '23456', 1);

                //Add items by parameter
                //On index, you have to pass in parameter: total items plus one.
                //    $payment -> addParameter() -> withParameters('itemId', '0003') -> index(3);
                //    $payment -> addParameter() -> withParameters('itemDescription', 'Notebook Amarelo') -> index(3);
                //    $payment -> addParameter() -> withParameters('itemQuantity', '1') -> index(3);
                //    $payment -> addParameter() -> withParameters('itemAmount', '200.00') -> index(3);

                //Add items by parameter using an array
                //$payment -> addParameter() -> withArray(['notificationURL', 'http://www.lojamodelo.com.br/nofitication']);
                $payment->addParameter()->withArray(['redirectURL', $arr_pars['link_redirect']]);

                //$payment -> setRedirectUrl("http://www.lojamodelo.com.br");

                //Add discount
                //$payment -> addPaymentMethod() -> withParameters(PagSeguro\Enum\PaymentMethod\Group::CREDIT_CARD, PagSeguro\Enum\PaymentMethod\Config\Keys::DISCOUNT_PERCENT, 10.00 // (float) Percent
                //);

                //Add installments with no interest
                //$payment -> addPaymentMethod() -> withParameters(PagSeguro\Enum\PaymentMethod\Group::CREDIT_CARD, PagSeguro\Enum\PaymentMethod\Config\Keys::MAX_INSTALLMENTS_NO_INTEREST, 2 // (int) qty of installment
                //);

                //Add a limit for installment
                //$payment -> addPaymentMethod() -> withParameters(PagSeguro\Enum\PaymentMethod\Group::CREDIT_CARD, PagSeguro\Enum\PaymentMethod\Config\Keys::MAX_INSTALLMENTS_LIMIT, 6 // (int) qty of installment
                //);

                // Add a group and/or payment methods name
                $payment->acceptPaymentMethod()->groups(\PagSeguro\Enum\PaymentMethod\Group::CREDIT_CARD, \PagSeguro\Enum\PaymentMethod\Group::BALANCE, \PagSeguro\Enum\PaymentMethod\Group::BOLETO);
                $payment->acceptPaymentMethod()->name(\PagSeguro\Enum\PaymentMethod\Name::DEBITO_ITAU);
                // Remove a group and/or payment methods name
                //$payment -> excludePaymentMethod() -> group(\PagSeguro\Enum\PaymentMethod\Group::BOLETO);

                try {

                    /**
                     * @todo For checkout with application use:
                     * \PagSeguro\Configuration\Configure::getApplicationCredentials()
                     *  ->setAuthorizationCode("FD3AF1B214EC40F0B0A6745D041BF50D")
                     */

                    //\PagSeguro\Configuration\Configure::setAccountCredentials('emailvendedor@gmail.com', 'FBC3DA1FF787451193D9E9B42804360D');
                    \PagSeguro\Configuration\Configure::setAccountCredentials($arr_pars['mail_vendedor'], $arr_pars['token_vendedor']);

                    return $result = $payment->register(\PagSeguro\Configuration\Configure::getAccountCredentials());

                    //$arr_code = explode('code=', $result, 2);

                    //return $arr_code[1];

                    echo "<h2>Criando requisi&ccedil;&atilde;o de pagamento</h2>" . "<p>URL do pagamento: <strong>$result</strong></p>" . "<p><a title=\"URL do pagamento\" href=\"$result\" target=\_blank\">Ir para URL do pagamento.</a></p>";
                } catch (Exception $e) {

                    throw new SequenceException(strip_tags($e->getMessage()));

                    //die($e -> getMessage());
                }
            }

        } catch (SequenceException $e) {

            //$this -> flash -> addMessage("warning", $e -> getMessage());

            //dd(Helpers::getMessageSlim($this -> flash -> getMessages(), "warning"));

            //echo "exception: " . $e -> getMessage();
            throw new SequenceException(strip_tags($e->getMessage()));
            //return false;
        }

        return false;

    }

    /**
     * @todo Tratamento de dados de notificacoes de API
     *
     */
    public function eventNotifications($request, $response, $args)
    {
        $this->authStore($this->getVariableByGet('lg'));

        $eventosVO = new EventosVO();
        $eventosVO->hash = $this->getVariableByGet('e', false);

        //            $this -> authStore($this -> getVal($args, 'lg'), true);

        //$eventosVO = new EventosVO();
        //$eventosVO -> hash = $this -> getVal($args, 'event');

        $eventos = new Eventos();
        $eventos->listToServices($eventosVO);

        $lojasVO = new LojasVO();
        $lojasVO->codloja = $eventos->queryManager->getRowByKey("lojas", "codlojafoca", $eventos->getCodEmpresa())->get("codloja");

        $lojas = new Lojas();
        $lojas->listToServices($lojasVO);

        try {

            if ($eventos->countResults == 0) {
                throw new SequenceException("Evento nao localizado");
            }

            $eventosVO->codevento = $eventos->get("codevento");

            /**
             * PAGSEGURO
             */
            if (1) {

            }

        } catch (SequenceException $e) {

            //$this -> flash -> addMessage("warning", $e -> getMessage());

            //dd(Helpers::getMessageSlim($this -> flash -> getMessages(), "warning"));

            return "exception: " . $e->getMessage();
        }
    }

}

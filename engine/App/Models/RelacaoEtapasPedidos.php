<?php

class RelacaoEtapasPedidos extends ADAO
{

    public function listarDadosAMF(RelacaoEtapasPedidosVO $dados = null)
    {

        $this->sql = " SELECT
		rep.*,
		ep.*,
		ep.descricao as descetapa,
        ep.descricao as etapa
		FROM {$this->getSchema('relacaoetapaspedidos')} rep
		INNER JOIN {$this->getSchema('etapaspedidos')} ep ON rep.codetapapedido = ep.codetapapedido ";

        $this->sql .= " AND rep.codpedidovenda = {$dados->codpedidovenda} ";

        if (!empty($dados->codetapapedido)) {
            $this->sql .= " AND rep.codetapapedido = {$dados->codetapapedido} ";
        }

        if (!empty($dados->codrelacaoetapapedido)) {
            $this->sql .= " AND rep.codrelacaoetapapedido = {$dados->codrelacaoetapapedido} ";
        }

        //$sql .= " ORDER BY ep.sequencia ASC ";

        $this->sql .= " ORDER BY rep.codrelacaoetapapedido ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosApi(RelacaoEtapasPedidosVO $dados = null)
    {
        $dados->mandatoryProp(array("codpedidovenda"));

        $this->sql = " SELECT
                        re.codrelacaoetapapedido,
                        re.datainclusao,
                        re.horainclusao,
                        re.codigopostagem,
                        re.mensagemcomprador,
                        e.descricao AS etapapedido,
                        e.titulo AS etapapedidotitulo,
                        e.sequencia
                        FROM {$this->getSchema('relacaoetapaspedidos')} re
                        INNER JOIN {$this->getSchema('etapaspedidos')} e ON e.codetapapedido = re.codetapapedido
						WHERE re.codpedidovenda = {$dados->codpedidovenda}
                        AND e.tipocontrole IN (2,3)
						AND re.reciclar = false ";

        if (!empty($dados->codrelacaoetapapedido)) {
            $this->sql .= " AND re.codrelacaoetapapedido = {$dados->codrelacaoetapapedido} ";
            $this->lock = false;
        }

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND re.codpedidovenda = {$dados->codpedidovenda} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND re.codrelacaoetapapedido = 0 ";
        }

        $this->sql .= " ORDER BY re.codrelacaoetapapedido ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToServices(RelacaoEtapasPedidosVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda"));

        $this->sql = " SELECT
                        re.*,
                        e.titulo AS etapapedido,
                        e.color
                        FROM {$this->getSchema('relacaoetapaspedidos')} re
                        INNER JOIN {$this->getSchema('etapaspedidos')} e ON e.codetapapedido = re.codetapapedido
						WHERE re.codpedidovenda = {$dados->codpedidovenda}
                        AND e.tipocontrole IN (2,3)
						AND re.reciclar = false ";

        if (!empty($dados->codrelacaoetapapedido)) {
            $this->sql .= " AND re.codrelacaoetapapedido = {$dados->codrelacaoetapapedido} ";
            $this->lock = false;
        }

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND re.codpedidovenda = {$dados->codpedidovenda} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND re.codrelacaoetapapedido = 0 ";
        }

        $this->sql .= " ORDER BY e.sequencia DESC ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(RelacaoEtapasPedidosVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda"));

        $this->setTable($this->getSchema("relacaoetapaspedidos"));
        $this->setFieldAndValue("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number);
        $this->setReturningFields(array("codrelacaoetapapedido"), array("proximocodigo"));

        //    throw new SequenceException($this -> getPreparedInsertStatement());

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(RelacaoEtapasPedidosVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda"));

        //*********************************************
        //INICIA A TRANSAÇÃO
        //*********************************************
        // Comentado porque já existe bloco de transação no pedidvendas controller
        // $obQuery = new QueryManager();
        // $obQuery->strartTransaction(__METHOD__);

        //** VERIFICA SE JÁ EXISTE UMA RELACAO PRA O PEDIDO COM A MESMA SEQUENCIA
        // if ($this->checkExist($dados)) {
        //     throw new SequenceException("Já existe esta etapa no pedido.");
        // }

        $pedidovendas = $this->row("pedidovendas", "codpedidovenda", $dados->codpedidovenda);
        $etapaspedidos = $this->row("etapaspedidos", "codetapapedido", $dados->codetapapedido);

        //throw new SequenceException($etapaspedidos->get("descricao"));

        //** VERIFICA SE ETAPA OBRIGA O USO DO CÓDIGO POSTAGEM    */
        if (empty($dados->codigopostagem)) {

            if ($this->getBoolean($etapaspedidos->get('informapostagem'))) {
                throw new SequenceException("É necessário informar o código de postagem (rastreio)");
            }

        } else {

            //** VALIDAR A EXISTÊNCIA DESTE MESMO CÓDIGO DE POSTAGEM, PARA NÃO PERMITIR QUE O USUÁRIO UTILIZE O MESMO CÓDIGO DUAS VEZES */
            $arr_postal_code_rows = $this->checkExistentPostalCode($dados);
            // if (getCounter($arr_postal_code_rows) > 0) {
            //     throw new SequenceException("Este código de rastreio já foi utilizado antes no pedido " . $arr_postal_code_rows[0]->codpedidovenda . ", favor, verifique o código informado.");
            // }

        }

        $this->setTable($this->getSchema("relacaoetapaspedidos"));
        $this->setFieldAndValue("codetapapedido", $dados->codetapapedido, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datainclusao", $dados->datainclusao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horainclusao", $dados->horainclusao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("enviaemailcliped", $dados->enviaemailcliped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemaillojped", $dados->enviaemaillojped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaanexopedido", $dados->enviaanexopedido, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemailvendped", $dados->enviaemailvendped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("listarprodutos", $dados->listarprodutos, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("mensagemcomprador", $dados->mensagemcomprador, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codigopostagem", $dados->codigopostagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("diasprazo", $dados->diasprazo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datalimite", $dados->datalimite, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horalimite", $dados->horalimite, QueryManager::$tipo_time, $this->emptyRec);

        //$this->setFieldAndValue("fluxoestoque", $dados->fluxoestoque, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codrelacaoetapapedido", $dados->codrelacaoetapapedido, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        $this->atualizaEtapaPedidoVendas($dados, $etapaspedidos);

        $this->atualizaSaldoCheckin($dados, $etapaspedidos);

        $this->movimentarEstoque($dados, $etapaspedidos, $pedidovendas);

        $this->atualizarSituacaoOrcamento($dados, $etapaspedidos, $pedidovendas);

        $this->prepareNotification($dados, $etapaspedidos, $pedidovendas);
        $this->prepareSequenceNotification($dados, $etapaspedidos, $pedidovendas);

        //*********************************************
        //FINALIZA A TRANSAÇÃO
        //*********************************************
        // Comentado porque já existe bloco de transação no pedidvendas controller
        // $obQuery = new QueryManager();
        // $obQuery->commitTransaction(__METHOD__);

        //return $this->getObjetoDados();
    }

    /**
     * Prepare notification content
     */
    public function prepareNotification(RelacaoEtapasPedidosVO $dados, RowObj $etapa, RowObj $pedidovendas)
    {

        $dados->mandatoryProp(array("codetapapedido", "codpedidovenda"));

        $label_etapa = $etapa->get('titulo');

        $loja = $this->row("lojas", "codloja", $pedidovendas->get('codloja'));

        $clientes = $this->row("cadastros", "codcadastro", $pedidovendas->get('codcliente'));

        // Relação dos produtos para exibição nas notificacoes
        $str_produtos = "";

        if ($this->getBoolean($dados->listarprodutos)) {

            $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
            $produtosPedidoVendasVO->codpedidovenda = $pedidovendas->get('codpedidovenda');

            $produtosPedidoVendas = new ProdutosPedidoVendas();
            $produtosPedidoVendas->listToServices($produtosPedidoVendasVO);

            if (getCounter($produtosPedidoVendas->result) > 0) {
                $str_produtos = view("partials.produtos-pedido-vendas-notificacoes", array('result' => $produtosPedidoVendas->result));
            }

        }

        // Envio do link do boleto nas notificações
        $str_boleto = "";

        if ($this->getBoolean($etapa->get('envialinkboleto')) && !empty($pedidovendas->get('linkboleto'))) {

            $str_boleto .= "<br/>";
            $str_boleto .= "<br/>";
            $str_boleto .= "Acesse o link para imprimir seu boleto: ";
            $str_boleto .= '<a href="' . $pedidovendas->get('linkboleto') . '" >' . $pedidovendas->get('linkboleto') . '<a/>';
            $str_boleto .= "<br/>";

        }

        // Tratamento de número de rastreio da transportadora
        $desc_rastreio = "";
        if (!empty($dados->codigopostagem)) {
            $desc_rastreio .= " <br/> O código de rastreio é <strong>{$dados->codigopostagem}</strong> <br/>";
        }

        $title = "";
        if (empty($title)) {
            $title = "Nova etapa do Pedido de Venda Nº {$pedidovendas->get('referencia')} - {$etapa->get('titulo')}";
        }

        $msg = "";
        if (empty($msg)) {
            $msg .= "O Pedido Nº <strong>{$pedidovendas->get('referencia')}</strong> de <strong>{$clientes->get('nome')}</strong> recebeu uma nova etapa. <br/><br/>";
            $msg .= "Etapa atual: <strong>{$etapa->get('titulo')}</strong><br/>";

            if (!empty($pedidovendas->get('titular'))) {
                $msg .= "Titular: <strong>{$pedidovendas->get('titular')}</strong><br/>";
            }

            $msg .= $desc_rastreio . "<br/>";
            $msg .= $str_produtos;
            $msg .= $str_boleto;

            if (!empty($dados->mensagemcomprador)) {
                $msg .= $dados->mensagemcomprador."<br/><br/>";
            }

            $msg .= nl2br($etapa->get('instrucao'));
        }

        //$this->createPushNotification($msg, $title, $loja->get('codloja'));

        $attachments = array();

        if ($this->getBoolean($dados->enviaanexopedido)) {

            $vo = new PedidoVendasVO();
            $vo->codpedidovenda = $pedidovendas->get('codpedidovenda');
            $vo->codloja = $pedidovendas->get('codloja');

            $attachments[] = (new PedidoVendas())->printSalesOrder($vo)->salvar("pedido-vendas-" . $vo->codpedidovenda);

        }

        // Envia para Loja do pedido também
        if ($this->getBoolean($dados->enviaemaillojped)) {

            $msg = $this->replaceVariablesEtapas($msg, $pedidovendas);

            if (empty($loja->get('email'))) {
                throw new SequenceException("Não foi informado e-mail na loja, para envio de notificação.");
            }

            $this->createMailNotification($msg, $title, $loja->get('email'), $pedidovendas->get('codloja'), $attachments);
        }

        // Envia para Cliente do pedido também se for loja virtual

        if ($this->getBoolean($dados->enviaemailcliped)) {

            $title = "Olá {$this->firstWordOfSentence($clientes->get('nome'))}, seu pedido {$pedidovendas->get('referencia')} esta em nova etapa.";

            $msg = "Seu pedido Nº <strong>{$pedidovendas->get('referencia')}</strong> recebeu nova etapa. <br/><br/>";
            $msg .= "Etapa atual: <strong>{$etapa->get('titulo')}</strong><br/>";

            if (!empty($pedidovendas->get('titular'))) {
                $msg .= "Titular: <strong>{$pedidovendas->get('titular')}</strong><br/>";
            }

            $msg .= $desc_rastreio . "<br/>";
            $msg .= $str_produtos;
            $msg .= nl2br($etapa->get('instrucao'));
            $msg .= $str_boleto;

            if (!empty($dados->mensagemcomprador)) {
                $msg .= $dados->mensagemcomprador."<br/><br/>";
            }

            $msg = $this->replaceVariablesEtapas($msg, $pedidovendas);

            $mail_destino = "";
            if (in_array($pedidovendas->get('origem'), [PedidoVendas::ORIGEM_LOJA_VIRTUAL])) {

                $mail_destino = $clientes->get('usuario', false);

            } else {

                $formasContatosVO = new FormasContatosVO();
                $formasContatosVO->codcadastro = $pedidovendas->get('codcliente');

                $formasContatos = new FormasContatos();
                $formasContatos->getMail($formasContatosVO);
                $mail_destino = $formasContatos->get('email');

            }

            if (!$this->validaMailPadrao($mail_destino)) {
                throw new SequenceException("E-mail {$mail_destino} inválido.");
            }

            $this->createMailNotification($msg, $title, $mail_destino, $pedidovendas->get('codloja'), $attachments);

        }

        if ($this->getBoolean($dados->enviaemailvendped) && $pedidovendas->get('codfornecedor') > 0) {

            $fornecedor = $this->row("fornecedores", "codfornecedor", $pedidovendas->get('codfornecedor'));

            if (!empty($fornecedor->get('email'))) {

                $title = "Olá {$this->firstWordOfSentence($fornecedor->get('razao'))}, o pedido {$pedidovendas->get('referencia')} esta em nova etapa.";

                $msg = "O pedido Nº <strong>{$pedidovendas->get('referencia')}</strong> recebeu nova etapa. <br/><br/>";
                $msg .= "Etapa atual <strong>{$etapa->get('titulo')}</strong><br/>";
                $msg .= $desc_rastreio . "<br/>";
                $msg .= $str_produtos;

                if (!empty($dados->mensagemcomprador)) {
                    $msg .= $dados->mensagemcomprador."<br/><br/>";
                }
                
                $msg .= nl2br($etapa->get('instrucao'));
                $msg .= $str_boleto;
                $msg = $this->replaceVariablesEtapas($msg, $pedidovendas);

                $this->createMailNotification($msg, $title, $fornecedor->get('email', false), $pedidovendas->get('codloja'), $attachments);
            }

        }

        //}

    }

    public function prepareSequenceNotification(RelacaoEtapasPedidosVO $dados, RowObj $etapa, RowObj $pedidovendas)
    {
        $dados->mandatoryProp(["codetapapedido", "codpedidovenda"]);

        $clientes = $this->row("cadastros", "codcadastro", $pedidovendas->get('codcliente'));

        $msg = "O Pedido Nº " . $pedidovendas->get('referencia') . " de " . $clientes->get('nome') . " está na etapa " . $etapa->get('titulo');

        $title = "Nova etapa do Pedido de Venda Nº " . $pedidovendas->get('referencia');

        $url = "/admin/pedidovendas/" . $dados->codpedidovenda;

        $this->createSequenceNotification($msg, $title, $url, $pedidovendas->get('codloja'));
    }

    public function deletarDadosAMF(RelacaoEtapasPedidosVO $dados)
    {

        //*********************************************
        //INICIA A TRANSAÇÃO
        //*********************************************
        // Comentado porque já existe bloco de transação no pedidvendas controller
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $dados->mandatoryProp(array("codrelacaoetapapedido", "codpedidovenda", "codetapapedido"));

        $this->delete(" DELETE FROM  {$this->getSchema('relacaoetapaspedidos')}
						  WHERE codrelacaoetapapedido = {$dados->codrelacaoetapapedido} ");

        // // Busca última etapa inclusa no pedido para apontas na tabela do pedido
        $sql = "SELECT * FROM {$this->getSchema('relacaoetapaspedidos')}
                WHERE codpedidovenda = {$dados->codpedidovenda}
                AND reciclar = false
                ORDER BY codrelacaoetapapedido DESC LIMIT 1 ";

        $result = $this->select($sql);

        if (getCounter($result) == 0) {
            throw new SequenceException("Não há etapas no pedido para atualizar a última etapa.");
        }

        $pedidovendas = $this->row("pedidovendas", "codpedidovenda", $result[0]->codpedidovenda);
        $etapaspedidos = $this->row("etapaspedidos", "codetapapedido", $result[0]->codetapapedido);

        $dados->codetapapedido = $etapaspedidos->get("codetapapedido");

        $this->atualizaEtapaPedidoVendas($dados, $etapaspedidos);

        $this->movimentarEstoque($dados, $etapaspedidos, $pedidovendas);

        //*********************************************
        //FINALIZA A TRANSAÇÃO
        //*********************************************
        // Comentado porque já existe bloco de transação no pedidvendas controller
        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Check if exist the same ID into relation to same pedidovendas
     */
    public function checkExist(RelacaoEtapasPedidosVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda", "codetapapedido"));

        $sql = " SELECT * FROM {$this->getSchema('relacaoetapaspedidos')}
								WHERE codpedidovenda = {$dados->codpedidovenda}
								AND codetapapedido = {$dados->codetapapedido}
								AND reciclar = false ";

        parent::select($sql);

        return getCounter($this->result) > 0;

    }

    /**
     * Check if exist the same POSTAL CODE
     */
    public function checkExistentPostalCode(RelacaoEtapasPedidosVO $dados)
    {

        $dados->mandatoryProp(array("codigopostagem"));

        $sql = " SELECT * FROM {$this->getSchema('relacaoetapaspedidos')}
								WHERE codigopostagem = '{$dados->codigopostagem}'
								AND reciclar = false ";

        return parent::select($sql);

    }

    /**
     * Insert new document just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(RelacaoEtapasPedidosVO $dados)
    {

        if (empty($dados->codrelacaoetapapedido)) {
            $dados->mandatoryProp(array('codetapapedido'));
            $dados->codrelacaoetapapedido = $this->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;

            // Ponto de entrada para função do usuário
            $func = $this->getUserFunction("tepv001");

            if (!empty($func)) {
                eval("{$func};");
            }
        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codrelacaoetapapedido', 'codetapapedido'));

        $etapaspedidos = $this->row("etapaspedidos", "codetapapedido", $dados->codetapapedido);

        if (empty($dados->datainclusao)) {
            $dados->datainclusao = $this->setQuotationMarkToDb($this->getCurrentDate());
        }

        if (empty($dados->horainclusao)) {
            $dados->horainclusao = $this->setQuotationMarkToDb($this->getCurrentTime());
        }

        if (empty($dados->enviaemaillojped)) {
            $dados->enviaemaillojped = $etapaspedidos->get('enviaemaillojped');
        }

        if (empty($dados->enviaemailcliped)) {
            $dados->enviaemailcliped = $etapaspedidos->get('enviaemailcliped');
        }

        if (empty($dados->enviaemailvendped)) {
            $dados->enviaemailvendped = $etapaspedidos->get('enviaemailvendped');
        }

        if (empty($dados->listarprodutos)) {
            $dados->listarprodutos = $etapaspedidos->get('listarprodutos');
        }

        if (empty($dados->horalimite)) {
            $dados->horalimite = $this->setQuotationMarkToDb($this->getCurrentTime());
        }

        //$dados->fluxoestoque = $etapaspedidos->get('fluxoestoque');
        //$dados->enviaanexopedido = $etapaspedidos->get('enviaanexopedido');

        //echo $dados -> codproduto;
        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        // RESGATA O REGISTRO DO CADASTRO
        $relacaoEtapasPedidosVO = new RelacaoEtapasPedidosVO();

        //$relacaoEtapasPedidosVO -> codetapapedido = $dados -> codetapapedido;
        $relacaoEtapasPedidosVO->codpedidovenda = $dados->codpedidovenda;
        $relacaoEtapasPedidosVO->codrelacaoetapapedido = $dados->codrelacaoetapapedido;

        $this->listToServices($relacaoEtapasPedidosVO);

        return $this->result;

    }

    /**
     * Atualiza
     */
    public function atualizaEtapaPedidoVendas(RelacaoEtapasPedidosVO $dados, RowObj $etapa)
    {

        $dados->mandatoryProp(array("codpedidovenda"));

        $pedidoVendasVO = new PedidoVendasVO();
        $pedidoVendasVO->codpedidovenda = $dados->codpedidovenda;

        if ($etapa->get('tipocontrole') == EtapasPedidos::TIPO_CONTROLE_INTERNO) {
            $pedidoVendasVO->codetapapedido = $dados->codetapapedido;
        }

        if ($etapa->get('tipocontrole') == EtapasPedidos::TIPO_CONTROLE_EXTERNO) {
            $pedidoVendasVO->codetapapedido = $dados->codetapapedido;
            $pedidoVendasVO->codetapaexternapedido = $dados->codetapapedido;
        }

        if ($etapa->get('tipocontrole') == EtapasPedidos::TIPO_CONTROLE_AMBOS) {
            $pedidoVendasVO->codetapapedido = $dados->codetapapedido;
            $pedidoVendasVO->codetapaexternapedido = $dados->codetapapedido;
        }

        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->forceFieldsEmpty(false);
        $pedidoVendas->atualizaEtapaPedidoVendas($pedidoVendasVO);

    }

    public function atualizaSaldoCheckin(RelacaoEtapasPedidosVO $dados, RowObj $etapa)
    {
        $dados->mandatoryProp(["codpedidovenda"]);

        if ($etapa->get("tipomovimentocheckinmercadoria") == EtapasPedidos::TIPO_MOVIMENTO_CHECKIN_MERCADORIA_ENTRADA
            || $etapa->get("tipomovimentocheckinmercadoria") == EtapasPedidos::TIPO_MOVIMENTO_CHECKIN_MERCADORIA_SAIDA) {

            $itemVO = new ProdutosPedidoVendasVO();
            $itemVO->codpedidovenda = $dados->codpedidovenda;
            $itemModel = new ProdutosPedidoVendas();
            $itemModel->listarDadosAMF($itemVO);

            foreach ($itemModel->result as $i => $item) {
                if (isset($item->codcheckinmercadoria)) {
                    $checkinVO = new CheckinMercadoriasVO();
                    $checkinVO->codcheckinmercadoria = $item->codcheckinmercadoria;

                    $checkinModel = new CheckinMercadorias();
                    $checkinModel->listarDadosAMF($checkinVO);

                    if ($etapa->get("tipomovimentocheckinmercadoria") == EtapasPedidos::TIPO_MOVIMENTO_CHECKIN_MERCADORIA_ENTRADA) {
                        $checkinVO->quantidade = $checkinModel->get("quantidade") + $item->quantidade;
                    }

                    if ($etapa->get("tipomovimentocheckinmercadoria") == EtapasPedidos::TIPO_MOVIMENTO_CHECKIN_MERCADORIA_SAIDA) {
                        $checkinVO->quantidade = $checkinModel->get("quantidade") - $item->quantidade;
                    }

                    $checkinVO->referencia = $checkinModel->get("referencia");

                    $checkinModel = new CheckinMercadorias();
                    $checkinModel->forceFieldsEmpty(false);
                    $checkinModel->insertNew($checkinVO);
                }
            }
        }
    }

    /**
     * Atualiza estoque virtual dos produtos do pedido
     */
    public function movimentarEstoque(RelacaoEtapasPedidosVO $dados, RowObj $etapa, RowObj $pedidovendas, $isDeleting = false)
    {

        // Movimenta estoque
        if (($etapa->get('fluxoestoque') >= EtapasPedidos::FLUXO_ESTOQUE_ENTRADA) && ($etapa->get('fluxoestoque') <= EtapasPedidos::FLUXO_ESTOQUE_SAIDA)) {

            $dados->mandatoryProp(array("codpedidovenda"));

            $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
            $produtosPedidoVendasVO->codpedidovenda = $dados->codpedidovenda;

            $produtosPedidoVendas = new ProdutosPedidoVendas();
            $produtosPedidoVendas->listToServices($produtosPedidoVendasVO);

            for ($i = 0; $i < $produtosPedidoVendas->getCount(); $i++) {

                $produto = $this->row("produtos", "codproduto", $produtosPedidoVendas->getItem($i, "codproduto"));

                if ((int) $produto->get("coddeposito") == 0) {
                    $produto->set("coddeposito", $this->getValParamForceFalse("depositovirtualpadrao", true));
                }

                // Somente se controlar estoque
                if ($this->getBoolean($produto->get("controlaestq"))) {

                    $fluxoestoque = $etapa->get('fluxoestoque');

                    if ($isDeleting) {
                        // Inverte o fluxo
                        $fluxoestoque = ($fluxoestoque == EtapasPedidos::FLUXO_ESTOQUE_ENTRADA ? EtapasPedidos::FLUXO_ESTOQUE_SAIDA : EtapasPedidos::FLUXO_ESTOQUE_ENTRADA);
                    }

                    if ($etapa->get('tipoestoque') == EtapasPedidos::TIPO_ESTOQUE_FISICO) {

                        $this->movimentarEstoqueFisico(
                            $produtosPedidoVendas->getItem($i, "codproduto"),
                            $produtosPedidoVendas->getItem($i, "quantidade"),
                            $fluxoestoque,
                            Estoques::ORIGEM_ETAPAS_PEDIDO_VENDAS,
                            "Movimento de estoque do produto devido a troca de etapa do pedido de venda número {$dados->codpedidovenda}, para etapa {$etapa->get('descricao')}. ",
                            $pedidovendas->get("codloja"),
                            $produto->get("codfornecedor"),
                            $produto->get("coddeposito"));
                    }

                    if ($etapa->get('tipoestoque') == EtapasPedidos::TIPO_ESTOQUE_VIRTUAL) {

                        $this->movimentarEstoqueVirtual(
                            $produtosPedidoVendas->getItem($i, "codproduto"),
                            $produtosPedidoVendas->getItem($i, "quantidade"),
                            $fluxoestoque,
                            Estoques::ORIGEM_ETAPAS_PEDIDO_VENDAS,
                            "Movimento de estoque do produto devido a troca de etapa do pedido de venda número {$dados->codpedidovenda}, para etapa {$etapa->get('descricao')}. ",
                            $pedidovendas->get("codloja"),
                            $produto->get("codfornecedor"),
                            $produto->get("coddeposito"));
                    }
                }
            }
        }
    }

    // replace content variables
    public function replaceVariablesEtapas($conteudo, RowObj $pedidovendas)
    {

        $linkboleto = $pedidovendas->get("linkboleto");
        $linkboleto = '<a href="' . $linkboleto . '">' . $linkboleto . '</a><br/>';

        // Replace palavras do conteudo do telefone
        // TROCA O A VARIAVEL "[telefone:name]" PELO NOME DO EMAIL
        $conteudo = str_replace(array("[pedidovendas:linkboleto]"), $linkboleto, $conteudo);
        // TROCA O A VARIAVEL "[telefone:name]" PELO NOME DO EMAIL
        //$conteudo = str_replace(array("[telefone:numero]"), $telefonesNotificacoes -> numero, $conteudo);
        //$conteudo = str_replace(array("[telefone:data-dia-mes]"), $this -> getDataDayMonth($telefonesNotificacoes -> datacadastro), $conteudo);

        return $conteudo;
    }

    /**
     * Pedido novo recebe nova etapa
     */
    public function insertNewStageDefault(int $codpedidovenda)
    {

        //$dados -> mandatoryProp(array('codpedidovenda'));

        $modelEtapasPedidos = new EtapasPedidos();
        $modelEtapasPedidos->getFirstSequence();

        $relacaoEtapasPedidosVO = new RelacaoEtapasPedidosVO();
        $relacaoEtapasPedidosVO->codpedidovenda = $codpedidovenda;
        $relacaoEtapasPedidosVO->codetapapedido = $modelEtapasPedidos->get('codetapapedido');
        $relacaoEtapasPedidosVO->enviaemaillojped = $modelEtapasPedidos->get('enviaemaillojped');
        $relacaoEtapasPedidosVO->enviaemailcliped = $modelEtapasPedidos->get('enviaemailcliped');
        $relacaoEtapasPedidosVO->enviaemailvendped = $modelEtapasPedidos->get('enviaemailvendped');

        $relacaoEtapasPedidosVO->fluxoestoque = $modelEtapasPedidos->get('fluxoestoque');
        $relacaoEtapasPedidosVO->enviaanexopedido = $modelEtapasPedidos->get('enviaanexopedido');

        $modelRelacaoEtapasPedidos = new RelacaoEtapasPedidos();
        $modelRelacaoEtapasPedidos->insertNewBlock($relacaoEtapasPedidosVO);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(RelacaoEtapasPedidosVO $dados)
    {
        if (empty($dados->codrelacaoetapapedido)) {
            $dados->mandatoryProp(array("codetapapedido"));
            $dados->codrelacaoetapapedido = $this->inserirDadosAMF($dados)->proximocodigo;

            // Ponto de entrada para função do usuário
            $func = $this->getUserFunction("tepv001");

            if (!empty($func)) {
                eval("{$func};");
            }
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codrelacaoetapapedido", "codpedidovenda"));

        if (empty($dados->horalimite)) {
            $dados->horalimite = $this->setQuotationMarkToDb($this->getCurrentTime());
        }

        $this->alterarDadosAMF($dados);

        return $dados->codrelacaoetapapedido;

    }

    /**
     * Incluir nova etapa no pedido de vendas com base no código da etapa
     */
    public function dinamicNewStage(RelacaoEtapasPedidosVO $dados)
    {

        $dados->mandatoryProp(array('codetapapedido', 'codpedidovenda'));

        $etapaspedidos = $this->row("etapaspedidos", "codetapapedido", $dados->codetapapedido);

        $dados->enviaemaillojped = $etapaspedidos->get('enviaemaillojped');
        $dados->enviaemailcliped = $etapaspedidos->get('enviaemailcliped');
        $dados->enviaemailvendped = $etapaspedidos->get('enviaemailvendped');

        $dados->fluxoestoque = $etapaspedidos->get('fluxoestoque');
        $dados->enviaanexopedido = $etapaspedidos->get('enviaanexopedido');

        $modelRelacaoEtapasPedidos = new RelacaoEtapasPedidos();
        $modelRelacaoEtapasPedidos->insertNewBlock($dados);

    }

    public function excluir(RelacaoEtapasPedidosVO $dados)
    {
        $dados->mandatoryProp(array("codrelacaoetapapedido"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("relacaoetapaspedidos")}
									WHERE codrelacaoetapapedido = {$dados->codrelacaoetapapedido} ");

    }

    public function atualizarSituacaoOrcamento(RelacaoEtapasPedidosVO $dados, RowObj $etapa, RowObj $pedido)
    {

        // Atualiza a situação do orçamento apenas se a ação da etapa for diferente de fazer nada e se tiver orçamento
        if ($etapa->get("acaoorcamentovenda") != EtapasPedidos::ACAO_ORCAMENTO_VENDA_NADA && !empty($pedido->get("codorcamentovenda"))) {

            $orcamentoVO = new OrcamentoVendasVO();
            $orcamentoVO->codorcamentovenda = $pedido->get("codorcamentovenda");

            // Bloqueia ou libera conforme orientação da etapa
            if ($etapa->get("acaoorcamentovenda") == EtapasPedidos::ACAO_ORCAMENTO_VENDA_BLOQUEIA) {
                $orcamentoVO->situacao = OrcamentoVendas::SITUACAO_BLOQUEADO;
            } elseif ($etapa->get("acaoorcamentovenda") == EtapasPedidos::ACAO_ORCAMENTO_VENDA_LIBERA) {
                $orcamentoVO->situacao = OrcamentoVendas::SITUACAO_LIBERADO;
            }

            $orcamento = new OrcamentoVendas();
            $orcamento->forceFieldsEmpty(false);
            $orcamento->changeSituacao($orcamentoVO);

        }

    }

}

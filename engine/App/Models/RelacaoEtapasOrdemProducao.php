<?php

class RelacaoEtapasOrdemProducao extends ADAO
{

    public function listarDadosAMF(RelacaoEtapasOrdemProducaoVO $dados = null)
    {

        $this->sql = " SELECT
		rep.*,
		ep.*,
		ep.descricao as descetapa,
        ep.descricao as etapa
		FROM {$this->getSchema('relacaoetapasordemproducao')} rep
		INNER JOIN {$this->getSchema('etapasordemproducao')} ep ON rep.codetapaordemproducao = ep.codetapaordemproducao ";

        $this->sql .= " AND rep.codordemproducao = {$dados->codordemproducao} ";

        if (!empty($dados->codetapaordemproducao)) {
            $this->sql .= " AND rep.codetapaordemproducao = {$dados->codetapaordemproducao} ";
        }

        if (!empty($dados->codrelacaoetapaordemproducao)) {
            $this->sql .= " AND rep.codrelacaoetapaordemproducao = {$dados->codrelacaoetapaordemproducao} ";
        }

        //$sql .= " ORDER BY ep.sequencia ASC ";

        $this->sql .= " ORDER BY rep.codrelacaoetapaordemproducao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosApi(RelacaoEtapasOrdemProducaoVO $dados = null)
    {
        $dados->mandatoryProp(array("codordemproducao"));

        $this->sql = " SELECT
                        re.codrelacaoetapaordemproducao,
                        re.datainclusao,
                        re.horainclusao,
                        re.codigopostagem,
                        re.mensagemcomprador,
                        e.descricao AS etapapedido,
                        e.titulo AS etapapedidotitulo,
                        e.sequencia
                        FROM {$this->getSchema('relacaoetapasordemproducao')} re
                        INNER JOIN {$this->getSchema('etapasordemproducao')} e ON e.codetapaordemproducao = re.codetapaordemproducao
						WHERE re.codordemproducao = {$dados->codordemproducao}
                        AND e.tipocontrole IN (2,3)
						AND re.reciclar = false ";

        if (!empty($dados->codrelacaoetapaordemproducao)) {
            $this->sql .= " AND re.codrelacaoetapaordemproducao = {$dados->codrelacaoetapaordemproducao} ";
            $this->lock = false;
        }

        if (!empty($dados->codordemproducao)) {
            $this->sql .= " AND re.codordemproducao = {$dados->codordemproducao} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND re.codrelacaoetapaordemproducao = 0 ";
        }

        $this->sql .= " ORDER BY re.codrelacaoetapaordemproducao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToServices(RelacaoEtapasOrdemProducaoVO $dados)
    {

        $dados->mandatoryProp(array("codordemproducao"));

        $this->sql = " SELECT
                        re.*,
                        e.titulo AS etapaordem,
                        e.color
                        FROM {$this->getSchema('relacaoetapasordemproducao')} re
                        INNER JOIN {$this->getSchema('etapasordemproducao')} e ON e.codetapaordemproducao = re.codetapaordemproducao
						WHERE re.codordemproducao = {$dados->codordemproducao}
                        AND e.tipocontrole IN (2,3)
						AND re.reciclar = false ";

        if (!empty($dados->codrelacaoetapaordemproducao)) {
            $this->sql .= " AND re.codrelacaoetapaordemproducao = {$dados->codrelacaoetapaordemproducao} ";
            $this->lock = false;
        }

        if (!empty($dados->codordemproducao)) {
            $this->sql .= " AND re.codordemproducao = {$dados->codordemproducao} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND re.codrelacaoetapaordemproducao = 0 ";
        }

        $this->sql .= " ORDER BY e.sequencia DESC ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(RelacaoEtapasOrdemProducaoVO $dados)
    {

        $dados->mandatoryProp(array("codordemproducao"));

        $this->setTable($this->getSchema("relacaoetapasordemproducao"));
        $this->setFieldAndValue("codordemproducao", $dados->codordemproducao, QueryManager::$tipo_number);
        $this->setReturningFields(array("codrelacaoetapaordemproducao"), array("proximocodigo"));

        //    throw new SequenceException($this -> getPreparedInsertStatement());

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(RelacaoEtapasOrdemProducaoVO $dados)
    {

        $dados->mandatoryProp(array("codordemproducao"));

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

        $ordensproducao = $this->row("ordensproducao", "codordemproducao", $dados->codordemproducao);
        $etapasordemproducao = $this->row("etapasordemproducao", "codetapaordemproducao", $dados->codetapaordemproducao);

        $this->setTable($this->getSchema("relacaoetapasordemproducao"));
        $this->setFieldAndValue("codetapaordemproducao", $dados->codetapaordemproducao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datainclusao", $dados->datainclusao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horainclusao", $dados->horainclusao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("enviaemailcliordem", $dados->enviaemailcliordem, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemaillojordem", $dados->enviaemaillojordem, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaanexoordem", $dados->enviaanexoordem, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("diasprazo", $dados->diasprazo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datalimite", $dados->datalimite, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horalimite", $dados->horalimite, QueryManager::$tipo_time, $this->emptyRec);

        //$this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codrelacaoetapaordemproducao", $dados->codrelacaoetapaordemproducao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        $this->atualizaEtapaOrdensProducao($dados, $etapasordemproducao);

        //$this->atualizaSaldoCheckin($dados, $etapasordemproducao);

        //$this->movimentarEstoque($dados, $etapasordemproducao, $ordensproducao);

        //$this->atualizarSituacaoOrcamento($dados, $etapasordemproducao, $ordensproducao);

        $this->prepareNotification($dados, $etapasordemproducao, $ordensproducao);
        $this->prepareSequenceNotification($dados, $etapasordemproducao, $ordensproducao);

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
    public function prepareNotification(RelacaoEtapasOrdemProducaoVO $dados, RowObj $etapa, RowObj $ordensproducao)
    {

        $dados->mandatoryProp(array("codetapaordemproducao", "codordemproducao"));

        $label_etapa = $etapa->get('titulo');

        $loja = $this->row("lojas", "codloja", $ordensproducao->get('codloja'));

        $clientes = $this->row("cadastros", "codcadastro", $ordensproducao->get('codcadastro'));

        // Relação dos produtos para exibição nas notificacoes
        $str_produtos = "";

        if ($this->getBoolean($dados->listarprodutos)) {

            $produtosOrdensProducaoVO = new ProdutosOrdensProducaoVO();
            $produtosOrdensProducaoVO->codordemproducao = $ordensproducao->get('codordemproducao');

            $produtosOrdensProducao = new ProdutosOrdensProducao();
            $produtosOrdensProducao->listToServices($produtosOrdensProducaoVO);

            if (count($produtosOrdensProducao->result) > 0) {
                //$str_produtos = view("partials.produtos-pedido-vendas-notificacoes", array('result' => $produtosOrdensProducao->result));
            }

        }

        // // Envio do link do boleto nas notificações
        // $str_boleto = "";

        // if ($this->getBoolean($etapa->get('envialinkboleto')) && !empty($ordensproducao->get('linkboleto'))) {

        //     $str_boleto .= "<br/>";
        //     $str_boleto .= "<br/>";
        //     $str_boleto .= "Acesse o link para imprimir seu boleto: ";
        //     $str_boleto .= '<a href="' . $ordensproducao->get('linkboleto') . '" >' . $ordensproducao->get('linkboleto') . '<a/>';
        //     $str_boleto .= "<br/>";

        // }

        // Tratamento de número de rastreio da transportadora
        // $desc_rastreio = "";
        // if (!empty($dados->codigopostagem)) {
        //     $desc_rastreio .= " <br/> O código de rastreio é <strong>{$dados->codigopostagem}</strong> <br/>";
        // }

        $title = "";
        if (empty($title)) {
            $title = "Nova etapa de Ordem de Produção Nº {$ordensproducao->get('referencia')} - {$etapa->get('titulo')}";
        }

        $msg = "";
        if (empty($msg)) {
            $msg .= "A Ordem Nº <strong>{$ordensproducao->get('referencia')}</strong> de <strong>{$clientes->get('nome')}</strong> recebeu uma nova etapa. <br/><br/>";
            $msg .= "Etapa atual: <strong>{$etapa->get('titulo')}</strong><br/>";

            if (!empty($ordensproducao->get('titular'))) {
                $msg .= "Titular: <strong>{$ordensproducao->get('titular')}</strong><br/>";
            }

            //$msg .= $desc_rastreio . "<br/>";
            //$msg .= $str_produtos;
            //$msg .= $str_boleto;
            $msg .= nl2br($etapa->get('instrucao'));
        }

        $attachments = array();

        if ($this->getBoolean($dados->enviaanexoordem)) {

            $vo = new OrdensProducaoVO();
            $vo->codordemproducao = $ordensproducao->get('codordemproducao');
            $vo->codloja = $ordensproducao->get('codloja');

            $attachments[] = (new OrdensProducao())->printProductionOrder($vo)->salvar("ordem-producao-" . $vo->codordemproducao);

        }

        // Envia para Loja da ordem também
        if ($this->getBoolean($dados->enviaemaillojordem)) {

            $msg = $this->replaceVariablesEtapas($msg, $ordensproducao);

            if (empty($loja->get('email'))) {
                throw new SequenceException("Não foi informado e-mail na loja, para envio de notificação.");
            }

            $this->createMailNotification($msg, $title, $loja->get('email'), $ordensproducao->get('codloja'), $attachments);
        }

        // Envia para Cliente da ordem também se for loja virtual

        if ($this->getBoolean($dados->enviaemailcliordem)) {

            $title = "Olá {$this->firstWordOfSentence($clientes->get('nome'))}, sua ordem de produção {$ordensproducao->get('referencia')} esta em nova etapa.";

            $msg = "Sua ordem de produção Nº <strong>{$ordensproducao->get('referencia')}</strong> recebeu nova etapa. <br/><br/>";
            $msg .= "Etapa atual: <strong>{$etapa->get('titulo')}</strong><br/>";

            //$msg .= $desc_rastreio . "<br/>";
            //$msg .= $str_produtos;
            $msg .= nl2br($etapa->get('instrucao'));
            //$msg .= $str_boleto;
            $msg = $this->replaceVariablesEtapas($msg, $ordensproducao);

            $mail_destino = "";

            $formasContatosVO = new FormasContatosVO();
            $formasContatosVO->codcadastro = $ordensproducao->get('codcadastro');

            $formasContatos = new FormasContatos();
            $formasContatos->getMail($formasContatosVO);
            $mail_destino = $formasContatos->get('email');

            if (!$this->validaMailPadrao($mail_destino)) {
                throw new SequenceException("E-mail {$mail_destino} inválido.");
            }

            $this->createMailNotification($msg, $title, $mail_destino, $ordensproducao->get('codloja'), $attachments);

        }

    }

    public function prepareSequenceNotification(RelacaoEtapasOrdemProducaoVO $dados, RowObj $etapa, RowObj $ordensproducao)
    {
        $dados->mandatoryProp(["codetapaordemproducao", "codordemproducao"]);

        $clientes = $this->row("cadastros", "codcadastro", $ordensproducao->get('codcadastro'));

        $msg = "A Ordem de Produção Nº " . $ordensproducao->get('referencia') . " de " . $clientes->get('nome') . " está na etapa " . $etapa->get('titulo');

        $title = "Nova etapa da Ordem de Produção Nº " . $ordensproducao->get('referencia');

        $url = "/admin/ordensproducao/" . $dados->codordemproducao;

        $this->createSequenceNotification($msg, $title, $url, $ordensproducao->get('codloja'));
    }

    public function deletarDadosAMF(RelacaoEtapasOrdemProducaoVO $dados)
    {

        //*********************************************
        //INICIA A TRANSAÇÃO
        //*********************************************
        // Comentado porque já existe bloco de transação no pedidvendas controller
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $dados->mandatoryProp(array("codrelacaoetapaordemproducao", "codordemproducao", "codetapaordemproducao"));

        $this->delete(" DELETE FROM  {$this->getSchema('relacaoetapasordemproducao')}
						  WHERE codrelacaoetapaordemproducao = {$dados->codrelacaoetapaordemproducao} ");

        // // Busca última etapa inclusa no pedido para apontas na tabela do pedido
        $sql = "SELECT * FROM {$this->getSchema('relacaoetapasordemproducao')}
                WHERE codordemproducao = {$dados->codordemproducao}
                AND reciclar = false
                ORDER BY codrelacaoetapaordemproducao DESC LIMIT 1 ";

        $result = $this->select($sql);

        if (count($result) == 0) {
            throw new SequenceException("Não há etapas no pedido para atualizar a última etapa.");
        }

        $ordensproducao = $this->row("ordensproducao", "codordemproducao", $result[0]->codordemproducao);
        $etapasordemproducao = $this->row("etapasordemproducao", "codetapaordemproducao", $result[0]->codetapaordemproducao);

        $dados->codetapaordemproducao = $etapasordemproducao->get("codetapaordemproducao");

        $this->atualizaEtapaOrdensProducao($dados, $etapasordemproducao);

        $this->movimentarEstoque($dados, $etapasordemproducao, $ordensproducao);

        //*********************************************
        //FINALIZA A TRANSAÇÃO
        //*********************************************
        // Comentado porque já existe bloco de transação no pedidvendas controller
        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Check if exist the same ID into relation to same ordensproducao
     */
    public function checkExist(RelacaoEtapasOrdemProducaoVO $dados)
    {

        $dados->mandatoryProp(array("codordemproducao", "codetapaordemproducao"));

        $sql = " SELECT * FROM {$this->getSchema('relacaoetapasordemproducao')}
								WHERE codordemproducao = {$dados->codordemproducao}
								AND codetapaordemproducao = {$dados->codetapaordemproducao}
								AND reciclar = false ";

        parent::select($sql);

        return count($this->result) > 0;

    }

    /**
     * Check if exist the same POSTAL CODE
     */
    public function checkExistentPostalCode(RelacaoEtapasOrdemProducaoVO $dados)
    {

        $dados->mandatoryProp(array("codigopostagem"));

        $sql = " SELECT * FROM {$this->getSchema('relacaoetapasordemproducao')}
								WHERE codigopostagem = '{$dados->codigopostagem}'
								AND reciclar = false ";

        return parent::select($sql);

    }

    /**
     * Insert new document just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(RelacaoEtapasOrdemProducaoVO $dados)
    {

        if (empty($dados->codrelacaoetapaordemproducao)) {
            $dados->mandatoryProp(array('codetapaordemproducao'));
            $dados->codrelacaoetapaordemproducao = $this->inserirDadosAMF($dados)->proximocodigo;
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
        $dados->mandatoryProp(array('codrelacaoetapaordemproducao', 'codetapaordemproducao'));

        $etapasordemproducao = $this->row("etapasordemproducao", "codetapaordemproducao", $dados->codetapaordemproducao);

        if (empty($dados->datainclusao)) {
            $dados->datainclusao = $this->setQuotationMarkToDb($this->getCurrentDate());
        }

        if (empty($dados->horainclusao)) {
            $dados->horainclusao = $this->setQuotationMarkToDb($this->getCurrentTime());
        }

        if (empty($dados->enviaemaillojordem)) {
            $dados->enviaemaillojordem = $etapasordemproducao->get('enviaemaillojordem');
        }

        if (empty($dados->enviaemailcliordem)) {
            $dados->enviaemailcliordem = $etapasordemproducao->get('enviaemailcliordem');
        }

        if (empty($dados->listarprodutos)) {
            $dados->listarprodutos = $etapasordemproducao->get('listarprodutos');
        }

        if (empty($dados->horalimite)) {
            $dados->horalimite = $this->setQuotationMarkToDb($this->getCurrentTime());
        }

        //$dados->fluxoestoque = $etapasordemproducao->get('fluxoestoque');
        //$dados->enviaanexoordem = $etapasordemproducao->get('enviaanexoordem');

        //echo $dados -> codproduto;
        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        return $dados;

    }

    /**
     * Atualiza
     */
    public function atualizaEtapaOrdensProducao(RelacaoEtapasOrdemProducaoVO $dados, RowObj $etapa)
    {

        $dados->mandatoryProp(array("codordemproducao"));

        $ordensProducaoVO = new OrdensProducaoVO();
        $ordensProducaoVO->codordemproducao = $dados->codordemproducao;
        $ordensProducaoVO->codetapaordemproducao = $dados->codetapaordemproducao;

        // if ($etapa->get('tipocontrole') == EtapasOrdemProducao::TIPO_CONTROLE_INTERNO) {
        //     $ordensProducaoVO->codetapaordemproducao = $dados->codetapaordemproducao;
        // }

        // if ($etapa->get('tipocontrole') == EtapasOrdemProducao::TIPO_CONTROLE_EXTERNO) {
        //     $ordensProducaoVO->codetapaordemproducao = $dados->codetapaordemproducao;
        // }

        // if ($etapa->get('tipocontrole') == EtapasOrdemProducao::TIPO_CONTROLE_AMBOS) {
        //     $ordensProducaoVO->codetapaordemproducao = $dados->codetapaordemproducao;
        // }

        //dd($ordensProducaoVO);

        $ordensProducao = new OrdensProducao();
        $ordensProducao->forceFieldsEmpty(false);
        $ordensProducao->atualizaEtapaOrdensProducao($ordensProducaoVO);

    }

    public function atualizaSaldoCheckin(RelacaoEtapasOrdemProducaoVO $dados, RowObj $etapa)
    {
        $dados->mandatoryProp(["codordemproducao"]);

        if ($etapa->get("tipomovimentocheckinmercadoria") == EtapasOrdemProducao::TIPO_MOVIMENTO_CHECKIN_MERCADORIA_ENTRADA
            || $etapa->get("tipomovimentocheckinmercadoria") == EtapasOrdemProducao::TIPO_MOVIMENTO_CHECKIN_MERCADORIA_SAIDA) {

            $itemVO = new ProdutosOrdensProducaoVO();
            $itemVO->codordemproducao = $dados->codordemproducao;
            $itemModel = new ProdutosOrdensProducao();
            $itemModel->listarDadosAMF($itemVO);

            foreach ($itemModel->result as $i => $item) {
                if (isset($item->codcheckinmercadoria)) {
                    $checkinVO = new CheckinMercadoriasVO();
                    $checkinVO->codcheckinmercadoria = $item->codcheckinmercadoria;

                    $checkinModel = new CheckinMercadorias();
                    $checkinModel->listarDadosAMF($checkinVO);

                    if ($etapa->get("tipomovimentocheckinmercadoria") == EtapasOrdemProducao::TIPO_MOVIMENTO_CHECKIN_MERCADORIA_ENTRADA) {
                        $checkinVO->quantidade = $checkinModel->get("quantidade") + $item->quantidade;
                    }

                    if ($etapa->get("tipomovimentocheckinmercadoria") == EtapasOrdemProducao::TIPO_MOVIMENTO_CHECKIN_MERCADORIA_SAIDA) {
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
    public function movimentarEstoque(RelacaoEtapasOrdemProducaoVO $dados, RowObj $etapa, RowObj $ordensproducao, $isDeleting = false)
    {

        // // Movimenta estoque
        // if (($etapa->get('fluxoestoque') >= EtapasOrdemProducao::FLUXO_ESTOQUE_ENTRADA) && ($etapa->get('fluxoestoque') <= EtapasOrdemProducao::FLUXO_ESTOQUE_SAIDA)) {

        //     $dados->mandatoryProp(array("codordemproducao"));

        //     $produtosOrdensProducaoVO = new ProdutosOrdensProducaoVO();
        //     $produtosOrdensProducaoVO->codordemproducao = $dados->codordemproducao;

        //     $produtosOrdensProducao = new ProdutosOrdensProducao();
        //     $produtosOrdensProducao->listToServices($produtosOrdensProducaoVO);

        //     for ($i = 0; $i < $produtosOrdensProducao->getCount(); $i++) {

        //         $produto = $this->row("produtos", "codproduto", $produtosOrdensProducao->getItem($i, "codproduto"));

        //         if ((int) $produto->get("coddeposito") == 0) {
        //             $produto->set("coddeposito", $this->getValParamForceFalse("depositovirtualpadrao", true));
        //         }

        //         // Somente se controlar estoque
        //         if ($this->getBoolean($produto->get("controlaestq"))) {

        //             $fluxoestoque = $etapa->get('fluxoestoque');

        //             if ($isDeleting) {
        //                 // Inverte o fluxo
        //                 $fluxoestoque = ($fluxoestoque == EtapasOrdemProducao::FLUXO_ESTOQUE_ENTRADA ? EtapasOrdemProducao::FLUXO_ESTOQUE_SAIDA : EtapasOrdemProducao::FLUXO_ESTOQUE_ENTRADA);
        //             }

        //             if ($etapa->get('tipoestoque') == EtapasOrdemProducao::TIPO_ESTOQUE_FISICO) {

        //                 $this->movimentarEstoqueFisico(
        //                     $produtosOrdensProducao->getItem($i, "codproduto"),
        //                     $produtosOrdensProducao->getItem($i, "quantidade"),
        //                     $fluxoestoque,
        //                     Estoques::ORIGEM_ETAPAS_PEDIDO_VENDAS,
        //                     "Movimento de estoque do produto devido a troca de etapa do pedido de venda número {$dados->codordemproducao}, para etapa {$etapa->get('descricao')}. ",
        //                     $ordensproducao->get("codloja"),
        //                     $produto->get("codfornecedor"),
        //                     $produto->get("coddeposito"));
        //             }

        //             if ($etapa->get('tipoestoque') == EtapasOrdemProducao::TIPO_ESTOQUE_VIRTUAL) {

        //                 $this->movimentarEstoqueVirtual(
        //                     $produtosOrdensProducao->getItem($i, "codproduto"),
        //                     $produtosOrdensProducao->getItem($i, "quantidade"),
        //                     $fluxoestoque,
        //                     Estoques::ORIGEM_ETAPAS_PEDIDO_VENDAS,
        //                     "Movimento de estoque do produto devido a troca de etapa do pedido de venda número {$dados->codordemproducao}, para etapa {$etapa->get('descricao')}. ",
        //                     $ordensproducao->get("codloja"),
        //                     $produto->get("codfornecedor"),
        //                     $produto->get("coddeposito"));
        //             }
        //         }
        //     }
        // }
    }

    // replace content variables
    public function replaceVariablesEtapas($conteudo, RowObj $ordensproducao)
    {

        $linkboleto = $ordensproducao->get("linkboleto");
        $linkboleto = '<a href="' . $linkboleto . '">' . $linkboleto . '</a><br/>';

        // Replace palavras do conteudo do telefone
        // TROCA O A VARIAVEL "[telefone:name]" PELO NOME DO EMAIL
        $conteudo = str_replace(array("[ordensproducao:linkboleto]"), $linkboleto, $conteudo);
        // TROCA O A VARIAVEL "[telefone:name]" PELO NOME DO EMAIL
        //$conteudo = str_replace(array("[telefone:numero]"), $telefonesNotificacoes -> numero, $conteudo);
        //$conteudo = str_replace(array("[telefone:data-dia-mes]"), $this -> getDataDayMonth($telefonesNotificacoes -> datacadastro), $conteudo);

        return $conteudo;
    }

    /**
     * Pedido novo recebe nova etapa
     */
    public function insertNewStageDefault(int $codordemproducao)
    {

        //$dados -> mandatoryProp(array('codordemproducao'));

        $modelEtapasOrdemProducao = new EtapasOrdemProducao();
        $modelEtapasOrdemProducao->getFirstSequence();

        $relacaoEtapasOrdemProducao = new RelacaoEtapasOrdemProducaoVO();
        $relacaoEtapasOrdemProducao->codordemproducao = $codordemproducao;
        $relacaoEtapasOrdemProducao->codetapaordemproducao = $modelEtapasOrdemProducao->get('codetapaordemproducao');
        $relacaoEtapasOrdemProducao->enviaemaillojordem = $modelEtapasOrdemProducao->get('enviaemaillojordem');
        $relacaoEtapasOrdemProducao->enviaemailcliordem = $modelEtapasOrdemProducao->get('enviaemailcliordem');

        $relacaoEtapasOrdemProducao->fluxoestoque = $modelEtapasOrdemProducao->get('fluxoestoque');
        $relacaoEtapasOrdemProducao->enviaanexoordem = $modelEtapasOrdemProducao->get('enviaanexoordem');

        $modelRelacaoEtapasOrdemProducao = new RelacaoEtapasOrdemProducao();
        $modelRelacaoEtapasOrdemProducao->insertNewBlock($relacaoEtapasOrdemProducao);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(RelacaoEtapasOrdemProducaoVO $dados)
    {
        if (empty($dados->codrelacaoetapaordemproducao)) {
            $dados->mandatoryProp(array("codetapaordemproducao"));
            $dados->codrelacaoetapaordemproducao = $this->inserirDadosAMF($dados)->proximocodigo;

            // Ponto de entrada para função do usuário
            $func = $this->getUserFunction("tepv001");

            if (!empty($func)) {
                eval("{$func};");
            }
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codrelacaoetapaordemproducao", "codordemproducao"));

        if (empty($dados->horalimite)) {
            $dados->horalimite = $this->setQuotationMarkToDb($this->getCurrentTime());
        }

        $this->alterarDadosAMF($dados);

        return $dados->codrelacaoetapaordemproducao;

    }

    /**
     * Incluir nova etapa no pedido de vendas com base no código da etapa
     */
    public function dinamicNewStage(RelacaoEtapasOrdemProducaoVO $dados)
    {

        $dados->mandatoryProp(array('codetapaordemproducao', 'codordemproducao'));

        $etapasordemproducao = $this->row("etapasordemproducao", "codetapaordemproducao", $dados->codetapaordemproducao);

        $dados->enviaemaillojordem = $etapasordemproducao->get('enviaemaillojordem');
        $dados->enviaemailcliordem = $etapasordemproducao->get('enviaemailcliordem');

        $dados->fluxoestoque = $etapasordemproducao->get('fluxoestoque');
        $dados->enviaanexoordem = $etapasordemproducao->get('enviaanexoordem');

        $modelRelacaoEtapasOrdemProducao = new RelacaoEtapasOrdemProducao();
        $modelRelacaoEtapasOrdemProducao->insertNewBlock($dados);

    }

    public function excluir(RelacaoEtapasOrdemProducaoVO $dados)
    {
        $dados->mandatoryProp(array("codrelacaoetapaordemproducao"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("relacaoetapasordemproducao")}
									WHERE codrelacaoetapaordemproducao = {$dados->codrelacaoetapaordemproducao} ");

    }

    // public function atualizarSituacaoOrcamento(RelacaoEtapasOrdemProducaoVO $dados, RowObj $etapa, RowObj $pedido)
    // {

    //     // Atualiza a situação do orçamento apenas se a ação da etapa for diferente de fazer nada e se tiver orçamento
    //     if ($etapa->get("acaoorcamentovenda") != EtapasOrdemProducao::ACAO_ORCAMENTO_VENDA_NADA && !empty($pedido->get("codorcamentovenda"))) {

    //         $orcamentoVO = new OrcamentoVendasVO();
    //         $orcamentoVO->codorcamentovenda = $pedido->get("codorcamentovenda");

    //         // Bloqueia ou libera conforme orientação da etapa
    //         if ($etapa->get("acaoorcamentovenda") == EtapasOrdemProducao::ACAO_ORCAMENTO_VENDA_BLOQUEIA) {
    //             $orcamentoVO->situacao = OrcamentoVendas::SITUACAO_BLOQUEADO;
    //         } elseif ($etapa->get("acaoorcamentovenda") == EtapasOrdemProducao::ACAO_ORCAMENTO_VENDA_LIBERA) {
    //             $orcamentoVO->situacao = OrcamentoVendas::SITUACAO_LIBERADO;
    //         }

    //         $orcamento = new OrcamentoVendas();
    //         $orcamento->forceFieldsEmpty(false);
    //         $orcamento->changeSituacao($orcamentoVO);

    //     }

    // }

}

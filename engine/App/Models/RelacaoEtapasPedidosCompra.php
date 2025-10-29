<?php

class RelacaoEtapasPedidosCompra extends ADAO
{

    public function listarDadosAMF(RelacaoEtapasPedidosCompraVO $dados = null)
    {

        $this->sql = " SELECT
		rep.*,
		ep.*,
		ep.descricao as descetapa
		FROM {$this->getSchema('relacaoetapaspedidoscompra')} rep
		INNER JOIN {$this->getSchema('etapaspedidoscompra')} ep ON rep.codetapapedidocompra = ep.codetapapedidocompra ";

        $this->sql .= " AND rep.codpedidocompra = {$dados->codpedidocompra} ";

        if (!empty($dados->codetapapedidocompra)) {
            $this->sql .= " AND rep.codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->codrelacaoetapapedidocompra)) {
            $this->sql .= " AND rep.codrelacaoetapapedidocompra = {$dados->codrelacaoetapapedidocompra} ";
        }

        //$sql .= " ORDER BY ep.sequencia ASC ";

        $this->sql .= " ORDER BY rep.codrelacaoetapapedidocompra ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosToApi(RelacaoEtapasPedidosCompraVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra"));

        $this->sql = " SELECT
                        rep.*,
                        ep.descricao,
                        ep.titulo,
                        ep.sequencia,
                        ep.inativar
                        FROM {$this->getSchema('relacaoetapaspedidoscompra')} rep
		                INNER JOIN {$this->getSchema('etapaspedidoscompra')} ep ON rep.codetapapedidocompra = ep.codetapapedidocompra
                        WHERE rep.codpedidocompra = {$dados->codpedidocompra}
                        ORDER BY ep.sequencia ASC ";

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function listToServices(RelacaoEtapasPedidosCompraVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra"));

        $this->sql = " SELECT
                        re.*,
                        e.titulo AS etapapedido,
                        e.color
                        FROM {$this->getSchema('relacaoetapaspedidoscompra')} re
                        INNER JOIN {$this->getSchema('etapaspedidos')} e ON e.codetapapedidocompra = re.codetapapedidocompra
						WHERE re.codpedidocompra = {$dados->codpedidocompra}
                        AND e.tipocontrole IN (2,3)
						AND re.reciclar = false ";

        if (!empty($dados->codrelacaoetapapedidocompra)) {
            $this->sql .= " AND re.codrelacaoetapapedidocompra = {$dados->codrelacaoetapapedidocompra} ";
            $this->lock = false;
        }

        if (!empty($dados->codpedidocompra)) {
            $this->sql .= " AND re.codpedidocompra = {$dados->codpedidocompra} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND re.codrelacaoetapapedidocompra = 0 ";
        }

        $this->sql .= " ORDER BY e.sequencia DESC ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(RelacaoEtapasPedidosCompraVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra"));

        $this->setTable($this->getSchema("relacaoetapaspedidoscompra"));
        $this->setFieldAndValue("codpedidocompra", $dados->codpedidocompra, QueryManager::$tipo_number);
        $this->setReturningFields(array("codrelacaoetapapedidocompra"), array("proximocodigo"));

        //    throw new SequenceException($this -> getPreparedInsertStatement());

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(RelacaoEtapasPedidosCompraVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra"));

        $pedidocompras = $this->row("pedidocompras", "codpedidocompra", $dados->codpedidocompra);
        $etapaspedidos = $this->row("etapaspedidoscompra", "codetapapedidocompra", $dados->codetapapedidocompra);

        $this->setTable($this->getSchema("relacaoetapaspedidoscompra"));
        $this->setFieldAndValue("codpedidocompra", $dados->codpedidocompra, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codetapapedidocompra", $dados->codetapapedidocompra, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datainclusao", $dados->datainclusao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horainclusao", $dados->horainclusao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("enviaemailcliped", $dados->enviaemailcliped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemaillojped", $dados->enviaemaillojped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemailfornped", $dados->enviaemailfornped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaanexopedido", $dados->enviaanexopedido, QueryManager::$tipo_bool, $this->emptyRec);
        //$this->setFieldAndValue("listarprodutos", $dados->listarprodutos, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        //$this->setFieldAndValue("codigopostagem", $dados->codigopostagem, QueryManager::$tipo_char, $this->emptyRec);
        //$this->setFieldAndValue("fluxoestoque", $dados->fluxoestoque, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codrelacaoetapapedidocompra", $dados->codrelacaoetapapedidocompra, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        $this->atualizarEtapaPedidoCompras($dados, $etapaspedidos);

        $this->prepareNotification($dados, $etapaspedidos, $pedidocompras);
        $this->prepareSequenceNotification($dados, $etapaspedidos, $pedidocompras);
    }

/**
 * Prepare notification content
 */
    public function prepareNotification(RelacaoEtapasPedidosCompraVO $dados, RowObj $etapa, RowObj $pedidocompras)
    {

        $dados->mandatoryProp(array("codetapapedidocompra", "codpedidocompra"));

        $label_etapa = $etapa->get('titulo');

        $loja = $this->row("lojas", "codloja", $pedidocompras->get('codloja'));

        $fornecedor = $this->row("fornecedores", "codfornecedor", $pedidocompras->get('codfornecedor'));

        // Relação dos produtos para exibição nas notificacoes
        $str_produtos = "";

        $produtosPedidoComprasVO = new ProdutosPedidoComprasVO();
        $produtosPedidoComprasVO->codpedidocompra = $pedidocompras->get('codpedidocompra');

        $produtosPedidoCompras = new ProdutosPedidoCompras();
        $produtosPedidoCompras->listToServices($produtosPedidoComprasVO);

        //dd($produtosPedidoCompras->result);

        $str_produtos = view("partials.produtos-pedido-compras-notificacoes", array('result' => $produtosPedidoCompras->result));

        //$title = "";
        //if (empty($title)) {
        $title = "Nova etapa do Pedido de Compra Nº {$pedidocompras->get('referencia')} - " . $etapa->get('titulo');
        //}

        $msg = "";

        if (empty($msg)) {
            $msg .= "O Pedido de Compra Nº <strong>{$pedidocompras->get('codpedidocompra')}</strong> de <strong>{$fornecedor->get('razao')}</strong> recebeu uma nova etapa. <br/><br/>";
            $msg .= "Etapa atual <strong>{$etapa->get('titulo')}</strong>.<br/>";
            $msg .= nl2br($etapa->get('instrucao'));
        }

        //$this->createPushNotification($msg, $title, $loja->get('codloja'));

        $attachments = array();

        // Verifica anexos
        if ($this->getBoolean($dados->enviaanexopedido)) {

            $vo = new PedidoComprasVO();
            $vo->codpedidocompra = $pedidocompras->get('codpedidocompra');
            $vo->codloja = $pedidocompras->get('codloja');

            $attachments[] = (new PedidoCompras())->printPurchaseOrder($vo)->salvar("pedido-compras-" . $vo->codpedidocompra);

        }

        // Envia para Loja do pedido também
        if ($this->getBoolean($dados->enviaemaillojped)) {

            $msg = $this->replaceVariablesEtapas($msg, $pedidocompras);

            if (empty($loja->get('email'))) {
                throw new SequenceException("Não foi informado e-mail na loja, para envio de notificação.");
            }

            $this->createMailNotification($msg, $title, $loja->get('email'), $pedidocompras->get('codloja'), $attachments);
        }

        if ($this->getBoolean($dados->enviaemailcliped)) {

            if (empty($pedidocompras->get('codcadastro'))) {
                throw new SequenceException("Não existe cliente neste pedido de compra.");
            }

            $clientes = $this->row("cadastros", "codcadastro", $pedidocompras->get('codcadastro'));

            if (!empty($clientes->get('usuario', true))) {

                $title = "Olá {$this->firstWordOfSentence($clientes->get('nome'))}, o pedido {$pedidocompras->get('referencia')} está em nova etapa - {$etapa->get('titulo')} ";

                $msg = "Gostaríamos de informar que o pedido de compra Nº <strong>{$pedidocompras->get('referencia')}</strong> recebeu nova etapa. <br/><br/>";
                $msg .= "Etapa atual <strong>{$etapa->get('titulo')}</strong><br/>";
                //$msg .= $desc_rastreio . "<br/>";
                //$msg .= $str_produtos;
                $msg .= nl2br($etapa->get('instrucao'));
                //$msg .= $str_boleto;
                $msg = $this->replaceVariablesEtapas($msg, $pedidocompras);

                $this->createMailNotification($msg, $title, $clientes->get('usuario', true), $pedidocompras->get('codloja'));
            }

        }

        if ($this->getBoolean($dados->enviaemailfornped)) {

            if (empty($fornecedor->get('email'))) {
                throw new SequenceException("Fornecedor {$fornecedor->get('razao')} sem e-mail cadastrado.");
            }

            $title = "Olá {$this->firstWordOfSentence($fornecedor->get('razao'))}, o pedido de compra {$pedidocompras->get('referencia')} está em nova etapa - {$etapa->get('titulo')} ";

            $msg = "O pedido de compra Nº <strong>{$pedidocompras->get('referencia')}</strong> recebeu nova etapa. <br/><br/>";
            $msg .= "Etapa atual <strong>{$etapa->get('titulo')}</strong><br/>";
            //$msg .= $desc_rastreio . "<br/>";
            //$msg .= $str_produtos;
            $msg .= nl2br($etapa->get('instrucao'));
            //$msg .= $str_boleto;
            $msg = $this->replaceVariablesEtapas($msg, $pedidocompras);

            $this->createMailNotification($msg, $title, $fornecedor->get('email', false), $pedidocompras->get('codloja'), $attachments);

        }

    }

    public function prepareSequenceNotification(RelacaoEtapasPedidosCompraVO $dados, RowObj $etapa, RowObj $pedidocompras)
    {
        $dados->mandatoryProp(["codetapapedidocompra", "codpedidocompra"]);

        $clientes = $this->row("cadastros", "codcadastro", $pedidocompras->get('codcadastro'));

        $msg = "O Pedido Nº " . $pedidocompras->get('referencia') . " de " . $clientes->get('nome') . " está na etapa " . $etapa->get('titulo');

        $title = "Nova etapa do Pedido de Venda Nº " . $pedidocompras->get('referencia');

        $url = "/admin/pedidos-compra/" . $dados->codpedidocompra;

        $this->createSequenceNotification($msg, $title, $url, $pedidocompras->get('codloja'));
    }

    // replace content variables
    public function replaceVariablesEtapas($conteudo, RowObj $pedidocompras)
    {

        // $linkboleto = $pedidovendas->get("linkboleto");
        // $linkboleto = '<a href="' . $linkboleto . '">' . $linkboleto . '</a><br/>';

        // Replace palavras do conteudo do telefone
        // TROCA O A VARIAVEL "[telefone:name]" PELO NOME DO EMAIL
        // $conteudo = str_replace(array("[pedidovendas:linkboleto]"), $linkboleto, $conteudo);
        // TROCA O A VARIAVEL "[telefone:name]" PELO NOME DO EMAIL
        //$conteudo = str_replace(array("[telefone:numero]"), $telefonesNotificacoes -> numero, $conteudo);
        //$conteudo = str_replace(array("[telefone:data-dia-mes]"), $this -> getDataDayMonth($telefonesNotificacoes -> datacadastro), $conteudo);

        return $conteudo;
    }

    public function atualizarEtapaPedidoCompras(RelacaoEtapasPedidosCompraVO $dados, RowObj $etapa)
    {

        $pedidoComprasVO = new PedidoComprasVO();
        $pedidoComprasVO->codetapapedidocompra = $dados->codetapapedidocompra;
        $pedidoComprasVO->codpedidocompra = $dados->codpedidocompra;

        $pedidoCompras = new PedidoCompras();
        $pedidoCompras->forceFieldsEmpty(false);
        $pedidoCompras->atualizarEtapaPedidoCompras($pedidoComprasVO);
    }

    public function insertNewStageDefault(int $codpedidocompra)
    {

        //$dados->mandatoryProp(['codpedidocompra']);

        $modelEtapasPedidos = new EtapasPedidosCompra();
        $modelEtapasPedidos->getFirstSequence();

        $relacaoEtapasPedidosVO = new RelacaoEtapasPedidosCompraVO();
        $relacaoEtapasPedidosVO->codpedidocompra = $codpedidocompra;
        $relacaoEtapasPedidosVO->codetapapedidocompra = $modelEtapasPedidos->get('codetapapedidocompra');
        $relacaoEtapasPedidosVO->enviaemaillojped = $modelEtapasPedidos->get('enviaemaillojped');
        $relacaoEtapasPedidosVO->enviaemailfornped = $modelEtapasPedidos->get('enviaemailfornped');
        $relacaoEtapasPedidosVO->enviaemailcliped = $modelEtapasPedidos->get('enviaemailcliped');
        $relacaoEtapasPedidosVO->enviaanexopedido = $modelEtapasPedidos->get('enviaanexopedido');
        //$relacaoEtapasPedidosVO->mensagem   = $modelEtapasPedidos->get('mensagem');

        $modelRelacaoEtapasPedidosCompra = new RelacaoEtapasPedidosCompra();
        $modelRelacaoEtapasPedidosCompra->insertNewBlock($relacaoEtapasPedidosVO);

    }

    /**
     * Insert new document just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(RelacaoEtapasPedidosCompraVO $dados)
    {

        //$dados -> codcadastro = 1;

        if (empty($dados->codrelacaoetapapedidocompra)) {
            $dados->codrelacaoetapapedidocompra = $this->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codrelacaoetapapedidocompra', 'codetapapedidocompra'));

        if (empty($dados->datainclusao)) {
            $dados->datainclusao = $this->setQuotationMarkToDb($this->getCurrentDate());
        }

        if (empty($dados->horainclusao)) {
            $dados->horainclusao = $this->setQuotationMarkToDb($this->getCurrentTime());
        }

        // consulta configuração das etapas
        $etapaspedidos = $this->row("etapaspedidoscompra", "codetapapedidocompra", $dados->codetapapedidocompra);

        if (empty($dados->enviaemaillojped)) {
            $dados->enviaemaillojped = $etapaspedidos->get('enviaemaillojped');
        }

        if (empty($dados->enviaemailfornped)) {
            $dados->enviaemailfornped = $etapaspedidos->get('enviaemailfornped');
        }

        if (empty($dados->enviaemailcliped)) {
            $dados->enviaemailcliped = $etapaspedidos->get('enviaemailcliped');
        }

        if (empty($dados->enviaanexopedido)) {
            $dados->enviaanexopedido = $etapaspedidos->get('enviaanexopedido');
        }

        //echo $dados -> codproduto;
        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(RelacaoEtapasPedidosCompraVO $dados)
    {
        $dados->mandatoryProp(array("codrelacaoetapapedidocompra"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("relacaoetapaspedidoscompra")}
									WHERE codrelacaoetapapedidocompra = {$dados->codrelacaoetapapedidocompra} ");
        //return $obQuery->getObjetoDados();
    }

    /**
     * Check if exist the same ID into relation to same pedidovendas
     */
    public function checkExist(RelacaoEtapasPedidosCompraVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra", "codetapapedidocompra"));

        $sql = " SELECT * FROM {$this->getSchema('relacaoetapaspedidoscompra')}
								WHERE codpedidocompra = {$dados->codpedidocompra}
								AND codetapapedidocompra = {$dados->codetapapedidocompra}
								AND reciclar = false ";

        parent::select($sql);

        return getCounter($this->result) > 0;

    }

}

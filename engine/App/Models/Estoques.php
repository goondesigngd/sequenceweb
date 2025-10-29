<?php

class Estoques extends ADAO
{

    /**
     * ENTRADA
     */
    const MOVIMENTO_ENTRADA = 1;

    /**
     * SAIDA
     */
    const MOVIMENTO_SAIDA = 2;

    /**
     * BALANCO
     */
    const MOVIMENTO_BALANCO = 3;

    /**
     * ESTOQUE FISICO
     */
    const TIPOESTOQUE_FISICO = 1;

    /**
     * ESTOQUE VIRTUAL
     */
    const TIPOESTOQUE_VIRTUAL = 2;

    /**
     * ORIGEM: LANÇAMENTO MANUAL
     */
    const ORIGEM_ACERTO_ESTOQUE = 1;

    /**
     * ORIGEM: ETAPA DE PEDIDO DE VENDA
     */
    const ORIGEM_ETAPAS_PEDIDO_VENDAS = 2;

    /**
     * ORIGEM: MOVIMENTO DE EPI
     */
    const ORIGEM_MOVIMENTO_EPI = 3;

    /**
     * Lista
     */
    public function listarDadosAMF(EstoquesVO $dados = null)
    {

        $obQuery = new QueryManager();
        $filtro = "
		SELECT codestoque as id, * FROM  {$this->getSchema("v_movimentos_estoque")} WHERE 1=1 ";

        if (!empty($dados->codestoque)) {
            $filtro .= " AND codestoque = {$dados->codestoque} ";
        }

        if (!empty($dados->codproduto)) {
            $filtro .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codfornecedor)) {
            $filtro .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->observacao)) {
            $filtro .= " AND observacao ilike '%{$dados->observacao}%' ";
        }

        if (!empty($dados->codloja)) {
            $filtro .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->coddeposito)) {
            $filtro .= " AND coddeposito = {$dados->coddeposito} ";
        }

        if (!empty($dados->tipoestoque)) {
            $filtro .= " AND tipoestoque = {$dados->tipoestoque} ";
        }

        if (!empty($dados->tipomovimento)) {
            $filtro .= " AND tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->origem)) {
            $filtro .= " AND origem = {$dados->origem} ";
        }

        if (!empty($dados->datamovimentoInicial)) {
            $filtro .= " AND datamovimento >= '{$dados->datamovimentoInicial}' ";
        }

        if (!empty($dados->datamovimentoFinal)) {
            $filtro .= " AND datamovimento <= '{$dados->datamovimentoFinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $filtro .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $filtro .= " ORDER BY datamovimento DESC";
        }

        if (!empty($dados->limite)) {
            $filtro .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $filtro .= " OFFSET {$dados->offset}";
        }

        parent::select($filtro);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EstoquesVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codestoque) AS proximocodigo
												FROM {$obQuery->getSchema('estoques')} p
												WHERE p.codfornecedor IS NULL
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('estoques')}(
            									codestoque, codfornecedor)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codestoque),0)) AS proximocodigo
												FROM {$obQuery->getSchema('estoques')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(EstoquesVO $dados)
    {

        $dados->mandatoryProp(array('codloja', 'codfornecedor', 'codproduto', 'origem', 'tipomovimento', 'tipoestoque', 'datamovimento'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("estoques"));

        //dd($dados);

        $obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("coddeposito", $dados->coddeposito, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("origem", $dados->origem, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("tipomovimento", $dados->tipomovimento, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("datamovimento", $dados->datamovimento, QueryManager::$tipo_data, $this->emptyRec);
        $obQuery->setFieldAndValue("horamovimento", $dados->horamovimento, QueryManager::$tipo_time, $this->emptyRec);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec, true);
        $obQuery->setFieldAndValue("observacao", $dados->observacao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("tipoestoque", $dados->tipoestoque, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("reciclar", 'false');

//        throw new SequenceException($dados->tipoestoque);

//        throw new SequenceException($this->getPreparedInsertStatement());

        $obQuery->setFieldAndValueWhereCondition("codestoque", $dados->codestoque, QueryManager::$tipo_number);

        // dd($obQuery->getPreparedUpdateStatement());

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        $this->destribuirSaldoExterno($dados);

    }

    public function deletarDadosAMF(EstoquesVO $dados)
    {

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('estoques')}  WHERE codestoque = {$dados->codestoque} ");

        return $obQuery->getObjetoDados();

    }

    /**
     * Smart insert Estoque
     */
    public function insertNewBlock(EstoquesVO $dados)
    {

        $dados->mandatoryProp(array('codproduto', 'codfornecedor', 'coddeposito'));

        /**
         * Mandatory field
         */
        $dados->codestoque = $this->inserirDadosAMF()->proximocodigo;

        if (empty($dados->datamovimento)) {
            $dados->datamovimento = $this->getCurrentDate();
        }

        if (empty($dados->horamovimento)) {
            $dados->horamovimento = $this->getCurrentTime();
        }

        $dados->coddeposito = $this->row("depositos", "coddeposito", $dados->coddeposito, false)->get("coddeposito");

        if (empty($dados->coddeposito)) {
            throw new SequenceException("Depósito {$dados->coddeposito} informado é inexistente. Verifique o código informado.");
        }

        $this->forceFieldsEmpty();
        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function getCountDayMovimentAProductToDashboard(EstoquesVO $dados = null)
    {
        $sql = "    SELECT
                    COUNT(codproduto) AS quantidade
                    FROM (
                    SELECT
                    e.codproduto
                    FROM {$this->getSchema('estoques')} e
                    WHERE e.reciclar = false
                    AND e.datamovimento = CURRENT_DATE
                    GROUP BY e.codproduto
                    ) tmp ";

        // if (!empty($dados->codfornecedor)) {
        //     $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        // }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getProdutosMaisMovimentadosDoDiaToDashboard(EstoquesVO $dados = null)
    {
        $sql = " SELECT
                (select descricao||' - '||sku  FROM {$this->getSchema('produtos')} where codproduto=e.codproduto) as produto,
                count(e.codestoque) quantidade
                FROM {$this->getSchema('estoques')} e
                WHERE e.reciclar = false
                AND e.datamovimento = current_date
                GROUP BY e.codproduto
                ORDER BY quantidade DESC
                LIMIT 5 ";

        // if (!empty($dados->codfornecedor)) {
        //     $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        // }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Smart insert Estoque
     */
    public function destribuirSaldoExterno(EstoquesVO $dados)
    {

        $dados->mandatoryProp(array('codproduto', 'tipoestoque'));

        $produto = $this->row("produtos", "codproduto", $dados->codproduto);

        $espelhaSaldo = $this->getValParameter("espelhasaldoprodparaprodmarketplace");


        if ($espelhaSaldo === 'S') {

            if ($dados->tipoestoque == self::TIPOESTOQUE_FISICO) {

                $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
                $produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoque");

                // Controle de estoque de minimo para os marketplaces
                // Envia estoque ZERO quando for menor que a quantidade minima do SKU
                if ($produto->get("estqminimo") > 0) {
                    if ($produtosMarketPlacesVO->quantidade < $produto->get("estqminimo")) {
                        $produtosMarketPlacesVO->quantidade = 0;
                    }
                }

                $produtosMarketPlacesVO->codproduto = $dados->codproduto;
                $produtosMarketPlacesVO->codloja = $produto->get("codloja");

                (new ProdutosMarketPlaces())->atualizaQuantidadeProdutosComuns($produtosMarketPlacesVO);

            }

            // Distribuir para produtos do marketplace somente se for movimento
            // para estoque virtual
            if ($dados->tipoestoque == self::TIPOESTOQUE_VIRTUAL) {

                $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
                $produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoquevirtual");

                // Controle de estoque de minimo para os marketplaces
                // Envia estoque ZERO quando for menor que a quantidade minima do SKU
                if ($produto->get("estqminimo") > 0) {
                    if ($produtosMarketPlacesVO->quantidade < $produto->get("estqminimo")) {
                        $produtosMarketPlacesVO->quantidade = 0;
                    }
                }

                $produtosMarketPlacesVO->codproduto = $dados->codproduto;
                $produtosMarketPlacesVO->codloja = $produto->get("codloja");

                (new ProdutosMarketPlaces())->atualizaQuantidadeProdutosComuns($produtosMarketPlacesVO);

            }
        }

    }
    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewEstoques(EstoquesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (empty($dados->codestoque)) {
            $dados->codestoque = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->horamovimento)) {
            $dados->horamovimento = $this->getCurrentTime();
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codproduto", "codfornecedor", "codloja", "tipoestoque", "tipomovimento", "origem", "datamovimento", "codestoque"));

        $this->alterarDadosAMF($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados;

    }

    public function toggleInativar(EstoquesVO $dados)
    {
        $dados->mandatoryProp(["codestoque", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("estoques"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codestoque", $dados->codestoque, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(EstoquesVO $dados = null)
    {

        $filtro = "SELECT count(codestoque) FROM {$this->getSchema("v_movimentos_estoque")} WHERE 1=1 ";

        if (!empty($dados->codestoque)) {
            $filtro .= " AND codestoque = {$dados->codestoque} ";
        }

        if (!empty($dados->codproduto)) {
            $filtro .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codfornecedor)) {
            $filtro .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codloja)) {
            $filtro .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->coddeposito)) {
            $filtro .= " AND coddeposito = {$dados->coddeposito} ";
        }

        if (!empty($dados->tipoestoque)) {
            $filtro .= " AND tipoestoque = {$dados->tipoestoque} ";
        }

        if (!empty($dados->tipomovimento)) {
            $filtro .= " AND tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->origem)) {
            $filtro .= " AND origem = {$dados->origem} ";
        }

        if (!empty($dados->datamovimentoInicial)) {
            $filtro .= " AND datamovimento >= '{$dados->datamovimentoInicial}' ";
        }

        if (!empty($dados->datamovimentoFinal)) {
            $filtro .= " AND datamovimento <= '{$dados->datamovimentoFinal}' ";
        }

        parent::select($filtro);

        return parent::getObjetoDados();
    }

    public function importSaldoMarketplace(GatewayMarketplaceVO $gatewayMarketplaceVO, $id)
    {

        switch ($gatewayMarketplaceVO->api) {

            case GatewayMarketplace::api_promob:
                try {
                    // Autentica na API da Promob para obter o token autenticado
                    $auth = new Marketplaces\libs\Promob\Authorization();
                    $auth_return = $auth->auth($gatewayMarketplaceVO->identifier, $gatewayMarketplaceVO->secret);

                    // Cria o adapter
                    $adapter = new Marketplaces\adapters\SaldoProdutoAdapter();

                    // Busca o saldo
                    $product = new Marketplaces\libs\Promob\Product($auth_return->access_token, $gatewayMarketplaceVO->token);
                    $return = $product->get($id);

                    // Se não voltou o saldo, pula
                    if (is_null($return)) {
                        return;
                    }

                    // Adapta o saldo
                    $saldo = $adapter->fromPromob($return);

                } catch (GuzzleHttp\Exception\RequestException $e) {
                    throw new SequenceException($e->getMessage());
                }

                break;
            default:
                break;
        }
    }

    // Importação da Tiny
    public function downloadFromTiny(EstoquesVO $vo, GatewayMarketplaceVO $gatewayMarketplaceVO)
    {
        $arr = [];

        $saldoFixoIntegracaoEstoque = $this->getValParamForceFalse("saldofixointegracaoestoque");

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

        $stock = new Marketplaces\libs\Tiny\Stock($gatewayMarketplace->get('token'));
        $movimentacoes = $stock->getAll();

        // Parametro que verifica origem de estoque por gatilho de API.

        //dd($movimentacoes->retorno);

        if ($movimentacoes->retorno->status == "OK") {

            foreach ($movimentacoes->retorno->produtos as $movimentacao) {

                $vo = new ProdutosVO();
                $vo->referencia = $movimentacao->produto->codigo;

                $model = new Produtos();
                $model->listarDadosAMF($vo);

                if (!empty($model->result)) {

                    $saldoReservado = ((isset($movimentacao->produto->saldoReservado)) ? $movimentacao->produto->saldoReservado : 0);
                    $saldoEstoque = (float) ($movimentacao->produto->saldo - $saldoReservado);

                    if ($saldoFixoIntegracaoEstoque == "S") {
                        $saldoEstoque = $model->get("saldoestoquevirtual");
                    }

                    //if ($saldoEstoque != (float) (empty($model->get("saldoestoquevirtual")) ? 0 : $model->get("saldoestoquevirtual"))) {
                    //if ($saldoEstoque != (float) $model->get("saldoestoquevirtual")) {

                    $this->movimentarEstoqueVirtualBalanco(
                        $model->get("codproduto"),
                        $saldoEstoque,
                        Estoques::ORIGEM_ACERTO_ESTOQUE,
                        "Movimento de balanço de produto por importação de estoque (API de estoque em tempo real)",
                        $model->get("codloja"),
                        $model->get("codfornecedor")
                    );

                    //}

                }
            }

        }

    }

}

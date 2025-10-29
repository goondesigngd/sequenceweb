<?php

class PedidoCompras extends ADAO
{

    public function listarDadosAMF(PedidoComprasVO $dados = null)
    {
        $this->sql = " SELECT p.codpedidocompra AS id, p.* ,
				(SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = p.codloja AND reciclar = false  LIMIT 1) AS loja,
		 		(SELECT descricao FROM {$this->getSchema('etapaspedidoscompra')} WHERE codetapapedidocompra = p.codetapapedidocompra LIMIT 1) AS etapa,
				(SELECT color FROM {$this->getSchema('etapaspedidoscompra')} WHERE codetapapedidocompra = p.codetapapedidocompra LIMIT 1) AS etapacolor,
                (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = p.codcadastro AND reciclar = false LIMIT 1) AS cadastro,
                (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = p.codfornecedor AND reciclar = false LIMIT 1) AS fornecedor,
				sea.codstatusenvioapi,
                sea.mensagem,
                sea.protocolo,
                sea.destino,
                sea.dataenvio,
                sea.horaenvio,
                sea.mensagem,
                sea.status AS statusenvioapi
				FROM {$this->getSchema('pedidocompras')} p
                LEFT JOIN {$this->getSchema('statusenviosapi')} sea ON sea.codpedidocompra = p.codpedidocompra
                WHERE 1=1 ";

        if (!empty($dados->codpedidocompra)) {
            $this->sql .= " AND p.codpedidocompra = {$dados->codpedidocompra} ";
        }

        if (!empty($dados->tagspedidocompras)) {
            $this->sql .= " AND " . $dados->inForMultiSelect("p.tagspedidocompras", $dados->tagspedidocompras);
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codetapapedidocompra)) {
            $this->sql .= " AND p.codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND p.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND p.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if (!empty($dados->dataemissaoinicial)) {
            $this->sql .= " AND p.dataemissao >= '{$dados->dataemissaoinicial}' ";
        }

        if (!empty($dados->dataemissaofinal)) {
            $this->sql .= " AND p.dataemissao <= '{$dados->dataemissaofinal}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY p.codpedidocompra DESC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(PedidoComprasVO $dados)
    {

        $this->setTable($this->getSchema("pedidocompras"));
        $this->setFieldAndValue("codpedidocompra", null, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("codusuario", $dados->codusuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);

        $this->setReturningFields(array("codpedidocompra"), array('proximocodigo'));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());

    }

    public function alterarDadosAMF(PedidoComprasVO $dados)
    {

        $this->setTable($this->getSchema("pedidocompras"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codendereco", $dados->codendereco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataemissao", $dados->dataemissao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaemissao", $dados->horaemissao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorfinal", $dados->valorfinal, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codtransportadora", $dados->codtransportadora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgatewaypagamento", $dados->codgatewaypagamento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("transactioncode", $dados->transactioncode, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("linkboleto", $dados->linkboleto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tagspedidocompras", $dados->tagspedidocompras, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codpedidocompra", $dados->codpedidocompra, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function insertNew(PedidoComprasVO $dados)
    {

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codpedidocompra)) {

            $dados->mandatoryProp(array('codloja'));

            $pedido = new PedidoCompras();
            $dados->codpedidocompra = $pedido->inserirDadosAMF($dados)->proximocodigo;

            if (empty($dados->referencia)) {
                $dados->referencia = $this->newReference($dados);
            }

            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(array('codpedidocompra'));

        $pedido = new PedidoCompras();
        $pedido->alterarDadosAMF($dados);

        if ($this->lastOperation == QueryManager::$insert_op) {
            $relacaoEtapasPedidos = new RelacaoEtapasPedidosCompra();
            $relacaoEtapasPedidos->insertNewStageDefault($dados->codpedidocompra);
        }

        return $dados;
    }

    public function excluir(PedidoComprasVO $dados)
    {
        $dados->mandatoryProp(array("codpedidocompra"));

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('pedidocompras')} WHERE codpedidocompra = {$dados->codpedidocompra} ");

        $this->dropFormActivities(ADAO::MODULO_PEDIDO_COMPRAS, $dados->codpedidocompra);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function toggleInativar(PedidoComprasVO $dados)
    {
        $dados->mandatoryProp(["codpedidocompra", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("pedidocompras"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpedidocompra", $dados->codpedidocompra, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(PedidoComprasVO $dados = null)
    {
        $this->sql = " SELECT count(codpedidocompra), sum(valorfinal) AS valorfinaltotal FROM {$this->getSchema('pedidocompras')} p WHERE 1=1 ";

        if (!empty($dados->codpedidocompra)) {
            $this->sql .= " AND p.codpedidocompra = {$dados->codpedidocompra} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codetapapedidocompra)) {
            $this->sql .= " AND p.codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND p.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->dataemissaoinicial)) {
            $this->sql .= " AND p.dataemissao >= '{$dados->dataemissaoinicial}' ";
        }

        if (!empty($dados->dataemissaofinal)) {
            $this->sql .= " AND p.dataemissao <= '{$dados->dataemissaofinal}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        if (!empty($dados->tagspedidocompras)) {
            $sql .= " AND " . $dados->inForMultiSelect("p.tagspedidocompras", $dados->tagspedidocompras);
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function atualizarEtapaPedidoCompras(PedidoComprasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidocompra"));

        $this->setTable($this->getSchema("pedidocompras"));
        $this->setFieldAndValue("codetapapedidocompra", $dados->codetapapedidocompra, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValueWhereCondition("codpedidocompra", $dados->codpedidocompra, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();

    }

    /**
     * Obtem dados para etiqueta de expedição de pedido de venda
     */
    public function listarDadosExpedicao(PedidoComprasVO $dados)
    {

        $this->sql = " SELECT
				c.nome AS nome_cliente,
				c.fantasia AS fantasia_cliente,
                c.usuario,
                c.tipopessoa as tipopessoa_cliente,
				pc.*,
				{$this->getSchema('retornaCpfCnpj(c.tipopessoa,pc.codcadastro)')}  as cpf_cliente,
				{$this->getSchema('retornaRgIe(c.tipopessoa,pc.codcadastro)')}  as rg_cliente,
				{$this->getSchema('retornaIe(c.tipopessoa,pc.codcadastro)')}  as ie_cliente,
				e.codendereco,
                e.cep AS cep_cliente,
				e.endereco AS endereco_cliente,
				e.numero AS numero_cliente,
				e.complemento AS complemento_cliente,
                e.adicional1,
                e.adicional2,
				(SELECT max(numerodocumento) FROM {$this->getSchema('documentos')} WHERE codcadastro = pc.codcadastro and tipodocumento = 8) AS inscmunicipal_cliente,
				(SELECT max(emailnfe) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pc.codcadastro) AS emailnfe_cliente,
                (SELECT max(email) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pc.codcadastro) AS email_cliente,
				(SELECT max(telefone) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pc.codcadastro) AS telefone_cliente,
				(SELECT max(celular) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pc.codcadastro) AS celular_cliente,
				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = e.codbairro) AS bairro_cliente,
				(SELECT descricao FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS estado_cliente,
				(SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS siglauf_cliente,
				(SELECT codigouf FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS codigouf_cliente,
				(SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade_cliente,
				(SELECT ibge FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS ibge_cidade_cliente,
				(SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS pais_cliente,
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS bacen_cliente,
				(SELECT iest FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS iest_loja,
				l.razao as razao_loja,
				l.fantasia as fantasia_loja,
				l.cnpj as cnpj_loja,
				l.ie as ie_loja,
				l.cnae as cnae_loja,
				l.inscmunicipal as inscmunicipal_loja,
				l.endereco AS endereco_loja,
				l.numero AS numero_loja,
				l.complemento AS complemento_loja,
				l.fone AS fone_loja,
				l.cep  AS cep_loja,
				l.crt  AS crt_loja,
                l.site as site_loja,

                f.razao as razao_fornecedor,
                f.fantasia as fantasia_fornecedor,
                f.endereco as endereco_fornecedor,
                f.numero as numero_fornecedor,
                f.complemento as complemento_fornecedor,
                f.cep as cep_fornecedor,
                f.fone as fone_fornecedor,
                f.cel as cel_fornecedor,
                f.cnpj as cnpj_fornecedor,
                f.ie as ie_fornecedor,
                f.email as email_fornecedor,

				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = l.codbairro) AS bairro_loja,
				(SELECT descricao FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS estado_loja,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS siglauf_loja,
				(SELECT codigouf FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS codigouf_loja,
				(SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS cidade_loja,
				(SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = l.codpais) AS pais_loja,
				(SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS ibge_loja,
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')}  WHERE codpais = l.codpais) AS bacen_loja,

				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = f.codbairro) AS bairro_fornecedor,
				(SELECT descricao FROM {$this->getSchema('estados')} WHERE codestado = f.codestado) AS estado_fornecedor,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = f.codestado) AS siglauf_fornecedor,
				(SELECT codigouf FROM {$this->getSchema('estados')} WHERE codestado = f.codestado) AS codigouf_fornecedor,
				(SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = f.codcidade) AS cidade_fornecedor,
				(SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = f.codpais) AS pais_fornecedor,
				(SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = f.codcidade) AS ibge_fornecedor,
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')}  WHERE codpais = f.codpais) AS bacen_fornecedor,
                (SELECT descricao FROM {$this->getSchema('etapaspedidoscompra')} WHERE codetapapedidocompra = pc.codetapapedidocompra ) AS etapapedidocompra,
                trans.razao AS transportadora,
                trans.cnpj AS cnpjtransportadora

				FROM {$this->getSchema('pedidocompras')} pc
                INNER JOIN {$this->getSchema('lojas')} l ON pc.codloja = l.codloja
				INNER JOIN {$this->getSchema('cadastros')} c ON pc.codcadastro = c.codcadastro
                INNER JOIN {$this->getSchema('fornecedores')} f ON pc.codfornecedor = f.codfornecedor
				LEFT JOIN {$this->getSchema('enderecos')} e ON pc.codendereco = e.codendereco
                LEFT JOIN {$this->getSchema('fornecedores')} trans ON pc.codtransportadora = trans.codfornecedor
				WHERE pc.codloja = {$dados->codloja}
				AND pc.codpedidocompra = {$dados->codpedidocompra}
				ORDER BY pc.codpedidocompra ASC
				LIMIT 1 ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Disponibilza apra controleller o outros locais do sistema
     */
    public function printPurchaseOrder(PedidoComprasVO $dados)
    {

        $model = new PedidoCompras();
        $model->listarDadosExpedicao($dados);

        $produtosPedidoComprasVO = new ProdutosPedidoComprasVO();
        $produtosPedidoComprasVO->codpedidocompra = $dados->codpedidocompra;

        //
        $produtosPedidoCompras = new ProdutosPedidoCompras();
        $produtosPedidoCompras->listToServices($produtosPedidoComprasVO);

        // Encapsulamento dos produtos do pedido de vendas
        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
            "prod_result" => $produtosPedidoCompras->result,
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $gerador = new GeradorDePdf("Pedido de Compras");
        
        if ($this->getEnv("user_view_buyorder")) {
            $gerador->escreverPagina(view($this->getEnv("user_view_buyorder"), $arr_dados, $this->getUserPath("resources")), null, null, $conf);
        } else {
            $gerador->escreverPagina(view("reports." . VIEW_BUY_ORDER, $arr_dados), null, null, $conf);
        }

        return $gerador;

    }

    public function getQuantidadePorStatusToDashboard($codfornecedor = null)
    {
        $sql = " SELECT p.codetapapedidocompra AS codetapapedidocompra,
                        (SELECT descricao FROM {$this->getSchema('etapaspedidoscompra')} WHERE codetapapedidocompra = p.codetapapedidocompra LIMIT 1) AS etapa,
                        count(p.codpedidocompra) AS quantpedidos
                        FROM {$this->getSchema('pedidocompras')} p
                        WHERE 1=1 ";

        if ($codfornecedor) {
            $sql .= " AND p.codfornecedor = {$codfornecedor} ";
        }

        $sql .= " GROUP BY codetapapedidocompra, etapa ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getQuantidadeToDashboard($codfornecedor = null)
    {
        $sql = " SELECT count(p.codpedidocompra) AS quantpedidos FROM {$this->getSchema('pedidocompras')} p
        WHERE  p.dataemissao >= CAST( EXTRACT(YEAR FROM current_date)||'-'||EXTRACT(MONTH FROM current_date)||'-01' AS DATE ) ";

        if ($codfornecedor) {
            $sql .= " AND p.codfornecedor = {$codfornecedor} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getTicketMedioToDashboard($codfornecedor = null)
    {
        $sql = " SELECT AVG(p.valorfinal) AS mediapedidos FROM {$this->getSchema('pedidocompras')} p WHERE 1=1 ";

        if ($codfornecedor) {
            $sql .= " AND p.codfornecedor = {$codfornecedor} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getTicketMedioPorFornecedorToDashboard($codfornecedor = null)
    {
        $sql = " SELECT p.codfornecedor AS codfornecedor,
                        (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = p.codfornecedor AND reciclar = false LIMIT 1) AS fornecedor,
                        AVG(p.valorfinal) AS mediapedidos
                        FROM {$this->getSchema('pedidocompras')} p
                        WHERE p.codfornecedor > 0 AND p.valorfinal > 0";

        if ($codfornecedor) {
            $sql .= " AND p.codfornecedor = {$codfornecedor} ";
        }

        $sql .= " GROUP BY codfornecedor ";

        $sql .= " ORDER BY  mediapedidos DESC";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function exportToMarketplace(PedidoComprasVO $dados, GatewayMarketplaceVO $gatewayMarketplaceVO, $tipo = "PC")
    {
        $dados->mandatoryProp(array("codpedidocompra"));

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // Obtem o pedido de compra
        $pedidoCompras = new PedidoCompras();
        $pedidoCompras->listarDadosAMF($dados);

        // Obtem os itens
        $produtosPedidoComprasVO = new ProdutosPedidoComprasVO();
        $produtosPedidoComprasVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");

        $produtosPedidoCompras = new ProdutosPedidoCompras();
        $produtosPedidoCompras->listarDadosAMF($produtosPedidoComprasVO);

        // Obtem a loja
        $lojasVO = new LojasVO();
        $lojasVO->codloja = $pedidoCompras->get("codloja");
        $lojas = new Lojas();
        $lojas->listarDadosAMF($lojasVO);

        // Obtem o cliente
        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $pedidoCompras->get("codcadastro");
        $cadastros = new Cadastros();
        $cadastros->listarDadosAMF($cadastrosVO);

        // Obtem a transportadora
        $fornecedoresVO = new FornecedoresVO();
        $fornecedoresVO->codfornecedor = $pedidoCompras->get("codtransportadora");
        $fornecedores = new Fornecedores();
        $fornecedores->listarDadosAMF($fornecedoresVO);

        // Obtem o fornecedor/representante
        $representantesVO = new FornecedoresVO();
        $representantesVO->codfornecedor = $pedidoCompras->get("codfornecedor");
        $representantes = new Fornecedores();
        $representantes->listarDadosAMF($representantesVO);

        // Obtem o endereço do cliente
        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $pedidoCompras->get("codcadastro");
        $enderecosVO->codendereco = $pedidoCompras->get("codendereco");
        $enderecos = new Enderecos();
        $enderecos->listarDadosAMF($enderecosVO);

        // Cria o cliente, transportadora e endereço
        $cliente = new Marketplaces\models\Cliente(0, $lojas->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $lojas->get("cnpj"), $lojas->get("fone"), $lojas->get("email"));
        $cliente->setIe($lojas->get("ie"));

        if ($gatewayMarketplaceVO->api == GatewayMarketplace::api_promob) {
            $tipoClienteFinal = ($cadastros->get("tipopessoa") == Cadastros::TIPO_PESSOA_JURIDICA) ? "Juridical" : "Physical";
        } else {
            $tipoClienteFinal = $cadastros->get("tipopessoa");
        }

        $clienteFinal = new Marketplaces\models\Cliente(0, $cadastros->get("nome"), $tipoClienteFinal, $cadastros->get("cpf"), $cadastros->get("fone"), $cadastros->get("email"));

        if ($cadastros->get("tipopessoa") == Cadastros::TIPO_PESSOA_JURIDICA) {
            $clienteFinal->setIe($cadastros->get("rg"));
        }

        $transportadora = new Marketplaces\models\Transportadora($fornecedores->get("identificador"), $fornecedores->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $fornecedores->get("cnpj"));
        $transportadora->setIe($fornecedores->get("ie"));

        $endereco = new Marketplaces\models\Endereco($lojas->get("endereco"), $lojas->get("numero"), $lojas->get("complemento"), $lojas->get("bairro"), $lojas->get("cidade"), $lojas->get("estado"), "BR", $lojas->get("cep"), "");

        $enderecoClienteFinal = new Marketplaces\models\Endereco($enderecos->get("endereco"), $enderecos->get("numero"), $enderecos->get("complemento"), $enderecos->get("descbairro"), $enderecos->get("desccidade"), $enderecos->get("descestado"), "BR", $enderecos->get("cep"), "");

        $enderecoTransportadora = new Marketplaces\models\Endereco($fornecedores->get("endereco"), $fornecedores->get("numero"), $fornecedores->get("complemento"), $fornecedores->get("bairro"), $fornecedores->get("cidade"), $fornecedores->get("estado"), "BR", $fornecedores->get("cep"), "");

        switch ($gatewayMarketplaceVO->api) {

            case GatewayMarketplace::api_promob:
                try {

                    // Cria a collection com os itens
                    $itens = new Marketplaces\collections\PedidoCompraItemCollection();

                    foreach ($produtosPedidoCompras->result as $item) {
                        $pcItem = new Marketplaces\models\PedidoCompraItem(0, $item->produto, $item->quantidade, $item->valorunitario, $item->reffabricante);
                        $pcItem->setSku($item->sku);
                        $itens->adicionar($pcItem);
                    }

                    // Cria o pedido
                    $pedidoCompra = new Marketplaces\models\PedidoCompra(0, $this->getDate("Y-m-d"), $itens, $pedidoCompras->get("valorfinal"), $cliente, $clienteFinal, $endereco, $enderecoClienteFinal, $transportadora, $enderecoTransportadora);
                    $pedidoCompra->setFornecedor($representantes->get("identificador"));

                    // Autentica na API da Promob para obter o token autenticado
                    $auth = new Marketplaces\libs\Promob\Authorization();
                    $auth_return = $auth->auth($gatewayMarketplaceVO->identifier, $gatewayMarketplaceVO->secret);

                    // Cria o adapter
                    $adapter = new Marketplaces\adapters\PedidoCompraAdapter();

                    // Envia o objeto
                    $dropShipping = new Marketplaces\libs\Promob\DropShipping($auth_return->access_token, $gatewayMarketplaceVO->token);
                    $id = $dropShipping->insert($adapter->toPromob($pedidoCompra));

                    // Salva o ID na tabela de status
                    $statusEnvioApiVO = new StatusEnviosApiVO();
                    $statusEnvioApiVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                    $statusEnvioApiVO->protocolo = $id;
                    $statusEnvioApiVO->destino = $gatewayMarketplaceVO->api;
                    $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
                    $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
                    $statusEnvioApiVO->mensagem = "Enviado com sucesso";
                    $statusEnvioApiVO->status = StatusEnviosApi::status_ok;
                    $statusEnvioApiVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");

                    $statusEnvioApiModel = new StatusEnviosApi();
                    $statusEnvioApiModel->deleteByCodPedidoCompra($statusEnvioApiVO); // Apaga os status antidgos do pedido (caso já tenha sido enviado mas retornou erro)
                    $statusEnvioApiModel->insertNew($statusEnvioApiVO);

                } catch (GuzzleHttp\Exception\RequestException $e) {

                    // Salva o Erro na tabela de status
                    $statusEnvioApiVO = new StatusEnviosApiVO();
                    $statusEnvioApiVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                    $statusEnvioApiVO->protocolo = "";
                    $statusEnvioApiVO->destino = $gatewayMarketplaceVO->api;
                    $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
                    $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
                    $statusEnvioApiVO->mensagem = $e->getMessage();
                    $statusEnvioApiVO->status = StatusEnviosApi::status_erro;
                    $statusEnvioApiVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");

                    $statusEnvioApiModel = new StatusEnviosApi();
                    $statusEnvioApiModel->deleteByCodPedidoCompra($statusEnvioApiVO); // Apaga os status antidgos do pedido (caso já tenha sido enviado mas retornou erro)
                    $statusEnvioApiModel->insertNew($statusEnvioApiVO);

                    $obQuery = new QueryManager();
                    $obQuery->commitTransaction(__METHOD__);

                } catch (SequenceException $e) {}

                break;

            case GatewayMarketplace::api_sequenceapi:
                try {

                    // Cria a collection com os itens
                    $itens = new Marketplaces\collections\PedidoItemCollection();

                    foreach ($produtosPedidoCompras->result as $item) {
                        $pcItem = new Marketplaces\models\PedidoItem(0, $item->produto, $item->quantidade, $item->valorunitario, $item->reffabricante);
                        $pcItem->setSku($item->sku);
                        $itens->adicionar($pcItem);
                    }

                    // Cria o pedido
                    $pedidoCompra = new Marketplaces\models\Pedido(0, null, $this->getDate("Y-m-d"), $itens, $pedidoCompras->get("valorfinal"), $clienteFinal, $enderecoClienteFinal, $enderecoClienteFinal, null, null);
                    $pedidoCompra->setObservacao($pedidoCompras->get("observacoes"));

                    $adapter = new Marketplaces\adapters\PedidoAdapter();
                    $apiPedidoVenda = new Marketplaces\libs\Worker\PedidosVenda($gatewayMarketplaceVO->urlbase, $gatewayMarketplaceVO->secret, $gatewayMarketplaceVO->identifier, $gatewayMarketplaceVO->token);
                    $retornoPedidoAPI = $apiPedidoVenda->create($adapter->toSequenceApi($pedidoCompra, $gatewayMarketplaceVO->token));

                    if (is_null($retornoPedidoAPI)) {
                        // Salva o erro na tabela de status
                        $statusEnvioApiVO = new StatusEnviosApiVO();
                        $statusEnvioApiVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                        $statusEnvioApiVO->protocolo = "";
                        $statusEnvioApiVO->destino = $gatewayMarketplaceVO->api;
                        $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
                        $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
                        $statusEnvioApiVO->mensagem = "Ocorreu um erro ao enviar o pedido";
                        $statusEnvioApiVO->status = StatusEnviosApi::status_erro;
                        $statusEnvioApiVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");
                    } else {
                        if ($retornoPedidoAPI->success) {
                            // Salva o ID na tabela de status
                            $statusEnvioApiVO = new StatusEnviosApiVO();
                            $statusEnvioApiVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                            $statusEnvioApiVO->protocolo = $retornoPedidoAPI->id;
                            $statusEnvioApiVO->destino = $gatewayMarketplaceVO->api;
                            $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
                            $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
                            $statusEnvioApiVO->mensagem = $retornoPedidoAPI->msg;
                            $statusEnvioApiVO->status = StatusEnviosApi::status_ok;
                            $statusEnvioApiVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");
                        } else {
                            // Salva o erro na tabela de status
                            $statusEnvioApiVO = new StatusEnviosApiVO();
                            $statusEnvioApiVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                            $statusEnvioApiVO->protocolo = "";
                            $statusEnvioApiVO->destino = $gatewayMarketplaceVO->api;
                            $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
                            $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
                            $statusEnvioApiVO->mensagem = $retornoPedidoAPI->msg;
                            $statusEnvioApiVO->status = StatusEnviosApi::status_erro;
                            $statusEnvioApiVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");
                        }
                    }

                    $statusEnvioApiModel = new StatusEnviosApi();
                    $statusEnvioApiModel->deleteByCodPedidoCompra($statusEnvioApiVO); // Apaga os status antidgos do pedido (caso já tenha sido enviado mas retornou erro)
                    $statusEnvioApiModel->insertNew($statusEnvioApiVO);

                } catch (GuzzleHttp\Exception\RequestException $e) {

                    $response = json_decode($e->getResponse()->getBody()->getContents());

                    // Salva o Erro na tabela de status
                    $statusEnvioApiVO = new StatusEnviosApiVO();
                    $statusEnvioApiVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                    $statusEnvioApiVO->protocolo = "";
                    $statusEnvioApiVO->destino = $gatewayMarketplaceVO->api;
                    $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
                    $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
                    $statusEnvioApiVO->mensagem = "Falha. A API retornou o seguinte erro: " . $response->msg;
                    $statusEnvioApiVO->status = StatusEnviosApi::status_erro;
                    $statusEnvioApiVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");

                    $statusEnvioApiModel = new StatusEnviosApi();
                    $statusEnvioApiModel->deleteByCodPedidoCompra($statusEnvioApiVO); // Apaga os status antidgos do pedido (caso já tenha sido enviado mas retornou erro)
                    $statusEnvioApiModel->insertNew($statusEnvioApiVO);

                } catch (SequenceException $e) {

                    // Salva o Erro na tabela de status
                    $statusEnvioApiVO = new StatusEnviosApiVO();
                    $statusEnvioApiVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                    $statusEnvioApiVO->protocolo = "";
                    $statusEnvioApiVO->destino = $gatewayMarketplaceVO->api;
                    $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
                    $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
                    $statusEnvioApiVO->mensagem = "Falha. A API retornou o seguinte erro: " . $response->msg;
                    $statusEnvioApiVO->status = StatusEnviosApi::status_erro;
                    $statusEnvioApiVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");

                    $statusEnvioApiModel = new StatusEnviosApi();
                    $statusEnvioApiModel->deleteByCodPedidoCompra($statusEnvioApiVO); // Apaga os status antidgos do pedido (caso já tenha sido enviado mas retornou erro)
                    $statusEnvioApiModel->insertNew($statusEnvioApiVO);

                }

                break;

            default:
                break;

        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function syncStatusToMarketplace(PedidoComprasVO $dados, GatewayMarketplaceVO $gatewayMarketplaceVO)
    {

        $dados->mandatoryProp(array("codpedidocompra"));

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // Obtem o pedido de compra
        $pedidoCompras = new PedidoCompras();
        $pedidoCompras->listarDadosAMF($dados);

        // Se não encontrar o pedido, retorna erro
        if (empty($pedidoCompras->result)) {
            throw new SequenceException("O pedido de compra não foi encontrado.");
        }

        // Obtem o status de envio para a API
        $statusEnvioApiVO = new StatusEnviosApiVO();
        $statusEnvioApiVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");
        $statusEnvioApi = new StatusEnviosApi();
        $statusEnvioApi->listarDadosAMF($statusEnvioApiVO);

        // Se não existir envio, retorna erro
        if (empty($statusEnvioApi->result)) {
            throw new SequenceException("O pedido de compra " . $pedidoCompras->get("codpedidocompra") . " ainda não foi enviado para o Marketplace.");
        }

        // Se não existir envio com sucesso, retorna erro
        if ($statusEnvioApi->get("status") != "ok") {
            throw new SequenceException("O pedido de compra " . $pedidoCompras->get("codpedidocompra") . " ainda não foi enviado com sucesso para o Marketplace.");
        }

        switch ($gatewayMarketplaceVO->api) {

            case GatewayMarketplace::api_promob:
                try {
                    // Autentica na API da Promob para obter o token autenticado
                    $auth = new Marketplaces\libs\Promob\Authorization();
                    $auth_return = $auth->auth($gatewayMarketplaceVO->identifier, $gatewayMarketplaceVO->secret);

                    // Cria o adapter
                    $adapter = new Marketplaces\adapters\StatusPedidoCompraAdapter();

                    // Busca o Pedido
                    $dropShipping = new Marketplaces\libs\Promob\DropShipping($auth_return->access_token, $gatewayMarketplaceVO->token);
                    $return = $dropShipping->get($statusEnvioApi->get("protocolo"));

                    // Adapta o status
                    $status = $adapter->fromPromob($return);

                    // Busca o status na tabela de etapas de pedidos do marketplace
                    $etapasPedidosGatewayMarketplaceVO = new EtapasPedidosGatewayMarketplaceVO();
                    $etapasPedidosGatewayMarketplaceVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                    $etapasPedidosGatewayMarketplaceVO->valor = $status;
                    $etapasPedidosGatewayMarketplace = new EtapasPedidosGatewayMarketplace();
                    $etapasPedidosGatewayMarketplace->listarDadosAMF($etapasPedidosGatewayMarketplaceVO);

                    // Apenas atualiza se não estiver no status definido pela API
                    if ($pedidoCompras->get("codetapapedidocompra") != $etapasPedidosGatewayMarketplace->get("codetapapedidocompra")) {

                        // Apenas atualiza se encontrar o status correspondente
                        if (!empty($etapasPedidosGatewayMarketplace->result)) {

                            // Adiciona etapa para o pedido
                            $relacaoEtapasPedidosCompraVO = new RelacaoEtapasPedidosCompraVO();
                            $relacaoEtapasPedidosCompraVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");
                            $relacaoEtapasPedidosCompraVO->codetapapedidocompra = $etapasPedidosGatewayMarketplace->get("codetapapedidocompra");
                            $relacaoEtapasPedidosCompraVO->datainclusao = $this->getCurrentDate();
                            $relacaoEtapasPedidosCompraVO->horainclusao = $this->getCurrentTime();

                            $relacaoEtapasPedidosCompra = new RelacaoEtapasPedidosCompra();
                            $relacaoEtapasPedidosCompra->insertNewBlock($relacaoEtapasPedidosCompraVO);

                            // Altera status do pedido de compra
                            $pedidoComprasVO = new PedidoComprasVO();
                            $pedidoComprasVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");
                            $pedidoComprasVO->codetapapedidocompra = $etapasPedidosGatewayMarketplace->get("codetapapedidocompra");

                            $pedidoCompras = new PedidoCompras();
                            $pedidoCompras->atualizarEtapaPedidoCompras($pedidoComprasVO);

                        }
                    }

                    // Sincronismo de Saldo
                    foreach ($return->products as $product) {
                        (new Estoques())->importSaldoMarketplace($gatewayMarketplaceVO, $product->id);
                    }

                } catch (GuzzleHttp\Exception\RequestException $e) {
                    throw new SequenceException($e->getMessage());
                }

                break;
            default:
                break;
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function newReference(PedidoComprasVO $pedidoComprasVO)
    {

        $pedidoComprasVO->mandatoryProp(array("codpedidocompra"));

        $pedidocompras = $this->row("pedidocompras", "codpedidocompra", $pedidoComprasVO->codpedidocompra);

        $pedidoComprasVO->referencia = $pedidocompras->get("referencia");

        if (empty($pedidoComprasVO->referencia)) {
            $pedidoComprasVO->referencia = $this->getPadedId($pedidoComprasVO->codpedidocompra, '0', 6, '100');
        }

        return $pedidoComprasVO->referencia;
    }

    public function listarDadosToApi(PedidoComprasVO $dados)
    {
        $this->sql = " SELECT p.codpedidocompra AS id, p.* ,
                        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = p.codloja ) AS loja,
                        (SELECT descricao FROM {$this->getSchema('etapaspedidoscompra')} WHERE codetapapedidocompra = p.codetapapedidocompra ) AS etapa,
                        (SELECT color FROM {$this->getSchema('etapaspedidoscompra')} WHERE codetapapedidocompra = p.codetapapedidocompra ) AS etapacolor,
                        (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = p.codcadastro ) AS cadastro,
                        (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = p.codfornecedor ) AS fornecedor,
                        t.razao AS transportadora,
                        t.cnpj AS cnpjtransportadora,
                        t.endereco AS enderecotransportadora,
                        t.numero AS numeroenderecotransportadora,
                        t.complemento AS complementotransportadora,
                        t.cep AS ceptransportadora,
                        (SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = t.codbairro) AS bairrotransportadora,
                        (SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = t.codcidade) AS cidadetransportadora,
                        (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = t.codestado) AS uftransportadora,
                        sea.codstatusenvioapi,
                        sea.mensagem,
                        sea.protocolo,
                        sea.destino,
                        sea.dataenvio,
                        sea.horaenvio,
                        sea.mensagem,
                        sea.status AS statusenvioapi,
                        p.codgatewaypagamento
                        FROM {$this->getSchema('pedidocompras')} p
                        LEFT JOIN {$this->getSchema('statusenviosapi')} sea ON sea.codpedidocompra = p.codpedidocompra
                        LEFT JOIN {$this->getSchema('fornecedores')} t ON t.codfornecedor = p.codtransportadora
                        WHERE 1=1 ";

        if (!empty($dados->codpedidocompra)) {
            $this->sql .= " AND p.codpedidocompra = {$dados->codpedidocompra} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codetapapedidocompra)) {
            $this->sql .= " AND p.codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND p.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND p.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if (!empty($dados->dataemissaoinicial)) {
            $this->sql .= " AND p.dataemissao >= '{$dados->dataemissaoinicial}' ";
        }

        if (!empty($dados->dataemissaofinal)) {
            $this->sql .= " AND p.dataemissao <= '{$dados->dataemissaofinal}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY p.codpedidocompra DESC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function countDataToApi(PedidoComprasVO $dados)
    {
        $this->sql = " SELECT count(p.codpedidocompra) FROM {$this->getSchema('pedidocompras')} p
                        LEFT JOIN {$this->getSchema('statusenviosapi')} sea ON sea.codpedidocompra = p.codpedidocompra
                        LEFT JOIN {$this->getSchema('fornecedores')} t ON t.codfornecedor = p.codtransportadora
                        WHERE 1=1 ";

        if (!empty($dados->codpedidocompra)) {
            $this->sql .= " AND p.codpedidocompra = {$dados->codpedidocompra} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codetapapedidocompra)) {
            $this->sql .= " AND p.codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND p.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND p.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if (!empty($dados->dataemissaoinicial)) {
            $this->sql .= " AND p.dataemissao >= '{$dados->dataemissaoinicial}' ";
        }

        if (!empty($dados->dataemissaofinal)) {
            $this->sql .= " AND p.dataemissao <= '{$dados->dataemissaofinal}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function insertNewApi(PedidoComprasVO $dados)
    {
        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codpedidocompra)) {
            $dados->codpedidocompra = $this->inserirDadosAMF($dados)->proximocodigo;

            if (empty($dados->referencia)) {
                $dados->referencia = $this->newReference($dados);
            }

            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(["codloja", "codpedidocompra"]);

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

    public function listToReport(PedidoComprasVO $dados)
    {

        $sql = " SELECT p.* ,
        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = p.codloja AND reciclar = false  LIMIT 1) AS loja,
        (SELECT descricao FROM {$this->getSchema('etapaspedidoscompra')} WHERE codetapapedidocompra = p.codetapapedidocompra LIMIT 1) AS etapa,
        coalesce((SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = p.codcadastro AND reciclar = false LIMIT 1) ,'Cons. Final - PDV') AS cliente,
        (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = p.codfornecedor AND reciclar = false LIMIT 1) AS fornecedor
        FROM {$this->getSchema('pedidocompras')} p
        WHERE 1=1 ";

        if (!empty($dados->codpedidocompra)) {
            $sql .= " AND p.codpedidocompra = {$dados->codpedidocompra} ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codetapapedidocompra)) {
            $sql .= " AND p.codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND p.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->dataemissaoinicial)) {
            $sql .= " AND p.dataemissao >= '{$dados->dataemissaoinicial}' ";
        }

        if (!empty($dados->dataemissaofinal)) {
            $sql .= " AND p.dataemissao <= '{$dados->dataemissaofinal}' ";
        }

        $sql .= " ORDER BY codpedidocompra DESC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

}

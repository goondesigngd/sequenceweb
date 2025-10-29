<?php

class PedidoVendas extends ADAO
{

    // TIPO PEDIDO
    const TIPO_PEDIDO_NORMAL = 1;
    const TIPO_PEDIDO_COMPLEMENTO = 2;
    const TIPO_PEDIDO_AJUSTE = 3;
    const TIPO_PEDIDO_DEVOLUCAO = 4;

    //ORIGEM
    const ORIGEM_MANUAL = 1;
    const ORIGEM_PDV = 2;
    const ORIGEM_LOJA_VIRTUAL = 3;
    const ORIGEM_LOJA_MARKETPLACE = 4;
    const ORIGEM_ORCAMENTO = 5;
    const ORIGEM_API_SEQUENCE = 6;

    public $origens = array(1 => "Manual", 2 => "PDV", 3 => "Loja Virtual", 4 => "Market Place", 5 => "Orc. Venda", 6 => "API");

    public function listarDadosAMF(PedidoVendasFilterVO $dados = null)
    {
        $sql = " SELECT p.codpedidovenda AS id, p.* ,
                (SELECT count(codfile) FROM {$this->getSchema("files")} WHERE p.codpedidovenda = codpedidovenda ) AS qtdfiles,
				(SELECT SUM(valortotalcomdesconto) FROM {$this->getSchema('produtospedidovendas')} WHERE reciclar = false AND codpedidovenda = p.codpedidovenda) AS valorproduto,
		 		(SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = p.codloja ) AS loja,
		 		(SELECT endereco FROM {$this->getSchema('enderecos')} WHERE codendereco = p.codendereco ) AS endereco,
		 		(SELECT max(datainclusao) as datainclusao FROM {$this->getSchema('relacaoetapaspedidos')} WHERE codetapapedido = p.codetapapedido AND codpedidovenda = p.codpedidovenda) AS dataetapa,
		 		(SELECT descricao FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapapedido ) AS etapa,
				(SELECT color FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapapedido ) AS etapacolor,
                (SELECT titulo FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapaexternapedido ) AS etapaexterna,
                (SELECT color FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapaexternapedido ) AS etapaexternacolor,
                (SELECT descricao FROM {$this->getSchema('tipospedidovendas')} WHERE codtipopedidovenda = p.tipopedido) AS tipopedidovenda,
		 		coalesce((SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = p.codcliente ) ,'Cons. Final - PDV') AS cliente
				" . $this->filter($dados);

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY p.codpedidovenda DESC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Load record just to count
     */
    public function countData(PedidoVendasFilterVO $dados = null)
    {
        $sql = " SELECT count(codpedidovenda), sum(valorfinal) AS valorfinaltotal " . $this->filter($dados);

        parent::select($sql);
        return parent::getObjetoDados();
    }

    private function filter(PedidoVendasFilterVO $dados = null)
    {

        $sql = " FROM {$this->getSchema('pedidovendas')} p
                 INNER JOIN {$this->getSchema('cadastros')} c ON p.codcliente = c.codcadastro
                 WHERE p.reciclar = false ";

        if (!empty($dados->ordemcompra)) {
            $sql .= " AND p.ordemcompra = '{$dados->ordemcompra}' ";
        }

// FILTROS
        // if (!empty($dados->seek)) {
        //     $sql .= " AND (' '||p.referencia||' '||cast(p.codpedidovenda as CHARACTER VARYING)||' '||coalesce(c.nome,'')||coalesce(p.observacoes,'')||' '||coalesce(p.transactioncode,'')||' '||coalesce(p.metodopagamento,'')||' '||coalesce(p.dadosadicionais,'')||' '||coalesce(p.titular,'')||' ')
		// 	            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        // }


        if (!empty($dados->seek)) {
            $sql .= " AND (' '||p.referencia||' '||cast(p.codpedidovenda as CHARACTER VARYING)||' '||coalesce(c.nome,'')||coalesce(p.observacoes,'')||' '||coalesce(p.transactioncode,'')||' '||coalesce(p.metodopagamento,'')||' '||coalesce(p.dadosadicionais,'')||' '||coalesce(p.titular,'')||' ')
			            ILIKE '%{$dados->seek}%' ";
        }

        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND p.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if (!empty($dados->tagspedidovendas)) {
            $sql .= " AND " . $dados->inForMultiSelect("p.tagspedidovendas", $dados->tagspedidovendas);
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= " AND p.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->idexterno)) {
            $sql .= " AND p.idexterno = '{$dados->idexterno}' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND p.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND p.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codorcamentovenda)) {
            $sql .= " AND p.codorcamentovenda = {$dados->codorcamentovenda} ";
        }

        if (!empty($dados->cupom)) {
            $sql .= " AND p.cupom = '{$dados->cupom}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        if (!empty($dados->origem)) {
            $sql .= " AND p.origem = {$dados->origem} ";
        }

        if (!empty($dados->tipopedido)) {
            $sql .= " AND p.tipopedido = {$dados->tipopedido} ";
        }

        if (!empty($dados->emissaoInicial)) {
            $sql .= " AND p.emissao >= '{$dados->emissaoInicial}' ";
        }

        if (!empty($dados->emissaoFinal)) {
            $sql .= " AND p.emissao <= '{$dados->emissaoFinal}' ";
        }


        if (!empty($dados->dataPrevisaoEntregaInicial)) {
            $sql .= " AND p.dataprevisaoentrega >= '{$dados->dataPrevisaoEntregaInicial}' ";
        }

        if (!empty($dados->dataPrevisaoEntregaFinal)) {
            $sql .= " AND p.dataprevisaoentrega <= '{$dados->dataPrevisaoEntregaFinal}' ";
        }


        // havendo consutla por data de etapa, busca
        if (!empty($dados->dataEtapaInicial) || !empty($dados->dataEtapaFinal)) {

            if (!empty($dados->codetapapedido)) {

                $sql_etapa = " AND p.codpedidovenda IN (
                                SELECT codpedidovenda FROM {$this->getSchema('relacaoetapaspedidos')}
                                WHERE codetapapedido = {$dados->codetapapedido} ";

                if (!empty($dados->dataEtapaInicial)) {
                    $sql_etapa .= " AND  datainclusao >= '{$dados->dataEtapaInicial}'  ";
                }

                if (!empty($dados->dataEtapaFinal)) {
                    $sql_etapa .= " AND  datainclusao <= '{$dados->dataEtapaFinal}' ";
                }

                $sql .= $sql_etapa . ") ";

            }

        } else {
            if (!empty($dados->codetapapedido)) {
                $sql .= " AND p.codetapapedido = {$dados->codetapapedido} ";
            }
        }

        // // Inativos
        // if (isset($dados->inativar)) {
        //     if ($this->getBoolean($dados->inativar)) {
        //         $sql .= " AND p.inativar = true ";
        //     } else {
        //         $sql .= " AND p.inativar = false ";
        //     }
        // }

        return $sql;

    }

    /**
     * Obtem dados para etiqueta de expedição de pedido de venda
     */
    public function listarDadosExpedicao(PedidoVendasVO $dados)
    {

        $this->sql = " SELECT
				c.nome AS nome_cliente,
				c.fantasia AS fantasia_cliente,
                c.usuario,
				pv.*,
                cf.parcela,
                cf.prazo,
                cf.descricao AS condicaopagamento,
                (SELECT descricao FROM {$this->getSchema('financeiras')} WHERE codfinanceira = pv.codfinanceira) AS financeira,
				{$this->getSchema('retornaCpfCnpj(c.tipopessoa,pv.codcliente)')}  as cpf_cliente,
				{$this->getSchema('retornaRgIe(c.tipopessoa,pv.codcliente)')}  as rg_cliente,
				{$this->getSchema('retornaIe(c.tipopessoa,pv.codcliente)')}  as ie_cliente,
				e.codendereco,
                e.cep AS cep_cliente,
				e.endereco AS endereco_cliente,
				e.numero AS numero_cliente,
				e.complemento AS complemento_cliente,
                e.adicional1,
                e.adicional2,
				(SELECT max(numerodocumento) FROM {$this->getSchema('documentos')} WHERE codcadastro = pv.codcliente and tipodocumento = 8) AS inscmunicipal_cliente,
				(SELECT max(emailnfe) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pv.codcliente) AS emailnfe_cliente,
                (SELECT max(email) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pv.codcliente) AS email_cliente,
				(SELECT max(telefone) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pv.codcliente) AS telefone_cliente,
				(SELECT max(celular) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = pv.codcliente) AS celular_cliente,
				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = e.codbairro) AS bairro_cliente,
				(SELECT descricao FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS estado_cliente,
				(SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS siglauf_cliente,
				(SELECT codigouf FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS codigouf_cliente,
				(SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade_cliente,
				(SELECT ibge FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS ibge_cidade_cliente,
				(SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS pais_cliente,
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS bacen_cliente,
				c.tipopessoa as tipopessoa_cliente,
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
				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = l.codbairro) AS bairro_loja,
				(SELECT descricao FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS estado_loja,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS siglauf_loja,
				(SELECT codigouf FROM {$this->getSchema('estados')} est WHERE est.codestado = l.codestado) AS codigouf_loja,
				(SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS cidade_loja,
				(SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = l.codpais) AS pais_loja,
				(SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS ibge_loja,
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')}  WHERE codpais = l.codpais) AS bacen_loja,
				 trans.razao as razaotrans,
				 trans.tipopessoa as tipopessoa_trans,
                 trans.cnpj as cnpj_trans,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = pv.codestadotransportadora) AS siglaest_transp,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = pv.codestadotransporte) AS siglaestplaca_tranp,
				(SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = pv.codcidadetransportadora) AS cidade_transp,
                (SELECT descricao FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = pv.codetapapedido AND reciclar = false  LIMIT 1) AS etapa,
				(SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = pv.codfornecedor) AS fornecedor,
                vend.razao as nome_vendedor,
                vend.cnpj as cpfcnpj_vendedor,
                vend.tipopessoa as tipopessoa_vendedor
				FROM {$this->getSchema('pedidovendas')} pv
				LEFT JOIN {$this->getSchema('enderecos')} e ON pv.codendereco = e.codendereco
				INNER JOIN {$this->getSchema('lojas')}  l ON pv.codloja = l.codloja
				INNER JOIN {$this->getSchema('cadastros')}  c ON pv.codcliente = c.codcadastro
				LEFT JOIN {$this->getSchema('fornecedores')} trans ON trans.codfornecedor = pv.codtransportadora
                LEFT JOIN {$this->getSchema('fornecedores')} vend ON vend.codfornecedor = pv.codfornecedor
                LEFT JOIN {$this->getSchema('condicoesfinanceiras')} cf ON cf.codcondicaofinanceira = pv.codcondicaofinanceira

				WHERE pv.reciclar = false
				--AND pv.codloja = {$dados->codloja}
				AND pv.codpedidovenda = {$dados->codpedidovenda}
				ORDER BY pv.codpedidovenda ASC
				LIMIT 1 ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Função que carrega dados para uso na API
     */
    public function listToServices(PedidoVendasVO $dados)
    {

        $this->sql = " SELECT p.* ,
				(SELECT SUM(valortotalcomdesconto) FROM {$this->getSchema('produtospedidovendas')} WHERE reciclar = false AND codpedidovenda = p.codpedidovenda) AS valorproduto,
		 		(SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = p.codloja AND reciclar = false  LIMIT 1) AS loja,
				(SELECT descricao FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapapedido AND reciclar = false  LIMIT 1) AS etapa,
                (SELECT titulo FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapaexternapedido AND reciclar = false  LIMIT 1) AS etapaexterna,
		 		coalesce((SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = p.codcliente AND reciclar = false LIMIT 1) ,'Cons. Final - PDV') AS cliente
				FROM {$this->getSchema('pedidovendas')} p
				WHERE reciclar = false ";

        // FILTROS
        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND p.codpedidovenda = {$dados->codpedidovenda} ";
            $this->lock = false;
        }

        if (!empty($dados->observacoes)) {
            $this->sql .= " AND p.observacoes ILIKE '%{$dados->observacoes}%' ";
            $this->lock = false;
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND p.referencia = '{$dados->referencia}' ";
            $this->lock = false;
        }

        if (!empty($dados->ordemcompra)) {
            $this->sql .= " AND p.ordemcompra = '{$dados->ordemcompra}' ";
            $this->lock = false;
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND p.codloja = {$dados->codloja} ";
            $this->lock = false;
        }

        if (!empty($dados->codetapapedido)) {
            $this->sql .= " AND p.codetapapedido = {$dados->codetapapedido} ";
            $this->lock = false;
        }

        if (!empty($dados->codetapaexternapedido)) {
            $this->sql .= " AND p.codetapaexternapedido = {$dados->codetapaexternapedido} ";
            $this->lock = false;
        }

        if (!empty($dados->cupom)) {
            $this->sql .= " AND p.cupom = '{$dados->cupom}' ";
            $this->lock = false;
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND p.codcliente = {$dados->codcliente} ";
            $this->lock = false;
        }

        if (!empty($dados->origem)) {
            $this->sql .= " AND p.origem = {$dados->origem} ";
            $this->lock = false;
        }

        /**
         * Limit just rows that use transaction code
         */
        if (!empty($dados->withtransactioncode)) {
            $this->sql .= " AND p.transactioncode is not null ";
            $this->lock = false;
        }

        if (!empty($dados->transactioncode)) {
            $this->sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
            $this->lock = false;
        }

        // if (!empty($dados -> emissaoInicial)) {
        // $this -> sql .= " AND p.emissao >= {$dados->emissaoInicial} ";
        // $this -> lock = false;
        // }

        // if (!empty($dados -> emissaoFinal)) {
        // $this -> sql .= " AND p.emissao <= {$dados->emissaoFinal} ";
        // $this -> lock = false;
        // }

        if ($this->lock) {
            $sql .= " AND codpedidovenda = 0 ";
        }

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            // lojas virtuais precisa do ultimo por padrão
            $this->sql .= " ORDER BY codpedidovenda DESC ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Função que carrega dados para uso na API
     */
    public function listToCupons(PedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("cupom"));

        $sql = " SELECT p.codpedidovenda
				FROM {$this->getSchema('pedidovendas')} p
				WHERE p.reciclar = false
                AND p.cupom = '{$dados->cupom}'
                AND p.transactioncode is not null ";

        if (!empty($dados->codcliente)) {
            $sql .= " AND p.codcliente = {$dados->codcliente} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(PedidoVendasVO $dados)
    {

        $this->setTable($this->getSchema("pedidovendas"));
        $this->setFieldAndValue("codpedidovenda", null, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codusuario", $dados->codusuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);

        if ($this->emptyRec == false) {

            $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);

            // dados transporte
            $this->setFieldAndValue("codtransportadora", $dados->codtransportadora, QueryManager::$tipo_number, $this->emptyRec);
            $this->setFieldAndValue("codestadotransportadora", $dados->codestadotransportadora, QueryManager::$tipo_number, $this->emptyRec);
            $this->setFieldAndValue("enderecotransportadora", $dados->enderecotransportadora, QueryManager::$tipo_char, $this->emptyRec);
            $this->setFieldAndValue("codcidadetransportadora", $dados->codcidadetransportadora, QueryManager::$tipo_number, $this->emptyRec);
            $this->setFieldAndValue("cnpjtransportadora", $dados->cnpjtransportadora, QueryManager::$tipo_char, $this->emptyRec);
            $this->setFieldAndValue("ietransportadora", $dados->ietransportadora, QueryManager::$tipo_char, $this->emptyRec);
            //$this -> setFieldAndValue("placatransporte", $dados -> placatransporte, QueryManager::$tipo_char, $this -> emptyRec);
            $this->setFieldAndValue("codestadotransporte", $dados->codestadotransporte, QueryManager::$tipo_number, $this->emptyRec);
            $this->setFieldAndValue("tipofrete", $dados->tipofrete, QueryManager::$tipo_number, $this->emptyRec, true);
            $this->setFieldAndValue("volumemercadoria", $dados->volumemercadoria, QueryManager::$tipo_number, $this->emptyRec);
            $this->setFieldAndValue("pesobrutomercadoria", $dados->pesobrutomercadoria, QueryManager::$tipo_number, $this->emptyRec);
            $this->setFieldAndValue("pesoliquidomercadoria", $dados->pesoliquidomercadoria, QueryManager::$tipo_number, $this->emptyRec);
            $this->setFieldAndValue("numeromercadoria", $dados->numeromercadoria, QueryManager::$tipo_number, $this->emptyRec);
            $this->setFieldAndValue("especiemercadoria", $dados->especiemercadoria, QueryManager::$tipo_char, $this->emptyRec);
            $this->setFieldAndValue("marcamercadoria", $dados->marcamercadoria, QueryManager::$tipo_char, $this->emptyRec);
            $this->setFieldAndValue("codpedidovendasuperior", $dados->codpedidovendasuperior, QueryManager::$tipo_number, $this->emptyRec);
        }

        $this->setReturningFields(array("codpedidovenda"), array('proximocodigo'));

        return $this->getNewCodeByInsert($this->getPreparedInsertStatement());

    }

    public function alterarDadosAMF(PedidoVendasVO $dados)
    {

        $this->setTable($this->getSchema("pedidovendas"));
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipopedido", $dados->tipopedido, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codendereco", $dados->codendereco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("emissao", $dados->emissao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horaemissao", $dados->horaemissao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("dataconfirmacao", $dados->dataconfirmacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("dataaceite", $dados->dataaceite, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("dataenvio", $dados->dataenvio, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("origem", $dados->origem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfinanceira", $dados->codfinanceira, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcondicaofinanceira", $dados->codcondicaofinanceira, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codportador", $dados->codportador, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("parcela", $dados->parcela, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorentrada", $dados->valorentrada, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcolaborador", $dados->codcolaborador, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("fixaparcela", $dados->fixaparcela, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("primeirovencimento", $dados->primeirovencimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("avista", $dados->avista, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valordespesa", $dados->valordespesa, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorfrete", $dados->valorfrete, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorseguro", $dados->valorseguro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorfinal", $dados->valorfinal, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValue("codtransportadora", $dados->codtransportadora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codestadotransportadora", $dados->codestadotransportadora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("enderecotransportadora", $dados->enderecotransportadora, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codcidadetransportadora", $dados->codcidadetransportadora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("cnpjtransportadora", $dados->cnpjtransportadora, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ietransportadora", $dados->ietransportadora, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("placatransporte", $dados->placatransporte, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codestadotransporte", $dados->codestadotransporte, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipofrete", $dados->tipofrete, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("volumemercadoria", $dados->volumemercadoria, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("pesobrutomercadoria", $dados->pesobrutomercadoria, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("pesoliquidomercadoria", $dados->pesoliquidomercadoria, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("numeromercadoria", $dados->numeromercadoria, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("especiemercadoria", $dados->especiemercadoria, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("marcamercadoria", $dados->marcamercadoria, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("formaentrega", $dados->formaentrega, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dadosadicionais", $dados->dadosadicionais, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("transactioncode", $dados->transactioncode, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cupom", $dados->cupom, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("metodopagamento", $dados->metodopagamento, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("linkboleto", $dados->linkboleto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codorcamentovenda", $dados->codorcamentovenda, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgatewaypagamento", $dados->codgatewaypagamento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("idexterno", $dados->idexterno, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ordemcompra", $dados->ordemcompra, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("titular", $dados->titular, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tagspedidovendas", $dados->tagspedidovendas, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataprevisaoentrega", $dados->dataprevisaoentrega, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("codpedidovendasuperior", $dados->codpedidovendasuperior, QueryManager::$tipo_number, $this->emptyRec);
	    $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();

    }

    // Somente para atualizacao de etapas do pedido
    public function atualizaEtapaPedidoVendas(PedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda"));

        $this->setTable($this->getSchema("pedidovendas"));
        $this->setFieldAndValue("codetapapedido", $dados->codetapapedido, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codetapaexternapedido", $dados->codetapaexternapedido, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();

    }

    public function deletarDadosAMF(PedidoVendasVO $dados)
    {

        //throw new SequenceException($dados -> selects[0]);

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $pedidoVendasVO = new PedidoVendasVO();
                $pedidoVendasVO->codpedidovenda = $dados->selects[$i];
                $this->deleteRow($pedidoVendasVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function deleteRow(PedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda"));

        $prodFat = $this->getRowByKey("produtosfaturamentos", "codpedidovenda", $dados->codpedidovenda, false);

        if ($prodFat->get('codpedidovenda')) {
            throw new SequenceException("Pedido não pode ser excluído, existem notas para este pedido.");
        }

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('pedidovendas')}
									WHERE codpedidovenda = {$dados->codpedidovenda} ");

    }

    public function newInsert(PedidoVendasVO $dados, array $itens, array $parcelas = null)
    {

        $dados->mandatoryProp(array('codloja'));

        if (empty($dados->codpedidovenda)) {

            /**
             * Gera novo código de pedido
             */
            $pedidoVendas = new PedidoVendas();
            $pedidoVendas->emptyRec = false;
            $dados->codpedidovenda = $pedidoVendas->inserirDadosAMF($dados)->proximocodigo;

        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codpedidovenda'));

        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->emptyRec = false;
        $pedidoVendas->alterarDadosAMF($dados);

        for ($i = 0; $i < getCounter($itens); $i++) {

            $itens[$i]->codpedidovenda = $dados->codpedidovenda;

            $produtosPedidoVendas = new ProdutosPedidoVendas();
            $produtosPedidoVendas->insertNewBlock($itens[$i]);

        }

        return $dados;
    }

    /**
     * Formulario Angular
     */
    public function insertNew(PedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array('codloja'));

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codpedidovenda)) {

            /**
             * Gera novo código de pedido
             */
            $pedidoVendas = new PedidoVendas();
            //$pedidoVendas->emptyRec = false;
            $dados->codpedidovenda = $pedidoVendas->inserirDadosAMF($dados)->proximocodigo;

            /**
             * Valida a existência da referência, código estruturado
             */
            if (empty($dados->referencia)) {
                // new reference
                $dados->referencia = $this->newReference($dados);
            }

            // data padrao do sistema
            if (empty($dados->emissao)) {
                $dados->emissao = $this->getCurrentDate();
            }

            if (empty($dados->horaemissao)) {
                $dados->horaemissao = $this->getCurrentTime();
            }

            $dados->mandatoryProp(array('codpedidovenda', 'referencia', 'emissao', 'horaemissao'));

            $this->lastOperation = QueryManager::$insert_op;

            //$this->newFlowStageForIdForm(3, 11, 'pedidovendas', $dados->codpedidovenda);

        }

        if (empty($dados->fixaparcela)) {
            $dados->fixaparcela = 'f';
        }

        if (empty($dados->avista)) {
            $dados->avista = 'f';
        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codpedidovenda'));

        $this->alterarDadosAMF($dados);

        if ($this->lastOperation == QueryManager::$insert_op) {
            $relacaoEtapasPedidos = new RelacaoEtapasPedidos();
            $relacaoEtapasPedidos->insertNewStageDefault($dados->codpedidovenda);
        }

        return $dados;

    }

    /**
     * Insert new produtc just if it does not exists, else update it
     * @param Variable type of ProdutosVO
     */
    public function insertNewBlock(PedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array('codloja'));

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codpedidovenda)) {

            /**
             * Checa transportadora padrão
             */

            if (empty($dados->codtransportadora)) {

                $par_transp = $this->getValParamForceFalse("transpadraoloja");

                if ($par_transp) {
                    $dados->codtransportadora = $par_transp;
                }

            }

            //dd($dados);

            // data padrao do sistema
            if (empty($dados->emissao)) {
                $dados->emissao = $this->getCurrentDate();
            }

            // data padrao do sistema
            if (empty($dados->horaemissao)) {
                $dados->horaemissao = $this->getCurrentTime();
            }

            if (empty($dados->tipopedido)) {
                $dados->tipopedido = 1;
            }

            // novo registro
            $dados->mandatoryProp(array('codloja', 'codcliente', 'origem', 'codendereco', 'tipopedido'));

            /**
             * atribuição de valores para transportadora
             */

            if (!empty($dados->codtransportadora)) {

                $fornecedores = $this->row("fornecedores", "codfornecedor", $dados->codtransportadora);

                $dados->codestadotransportadora = $fornecedores->get("codestado");
                $dados->enderecotransportadora = $fornecedores->get("endereco") . "," . $fornecedores->get("numero");
                $dados->codcidadetransportadora = $fornecedores->get("codcidade");
                $dados->cnpjtransportadora = $fornecedores->get("cnpjtransportadora");
                $dados->ietransportadora = $fornecedores->get("ietransportadora");
                // frete por conta do emitente
                $dados->tipofrete = "0";
                $dados->especiemercadoria = "";
                $dados->volumemercadoria = 0;
                $dados->marcamercadoria = "";
                //$dados -> pesobrutomercadoria = 0;

                if (empty($dados->pesoliquidomercadoria)) {
                    $dados->pesoliquidomercadoria = $dados->pesobrutomercadoria;
                }
            }

            /**
             * Gera novo código de pedido
             */
            $pedidoVendas = new PedidoVendas();
            $pedidoVendas->emptyRec = false;
            $dados->codpedidovenda = $pedidoVendas->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;

            /**
             * Valida a existência da referência, código estruturado
             */
            if (empty($dados->referencia)) {
                // new reference
                $dados->referencia = $this->newReference($dados);
            }

            $dados->mandatoryProp(array("codpedidovenda", "referencia"));

            /**
             * Alterna o tipo do cliente de prospecto para cliente.
             */
            $cadastrosVO = new CadastrosVO();
            $cadastrosVO->codcadastro = $dados->codcliente;
            $cadastrosVO->tipocadastro = Cadastros::TIPO_CADASTRO_CLIENTE;

            $cadastro = $this->row("cadastros", "codcadastro", $cadastrosVO->codcadastro);

            if ($cadastro->get("tipocadastro") == Cadastros::TIPO_CADASTRO_PROSPEC) {

                $cadastros = new Cadastros();
                $cadastros->forceFieldsEmpty();
                $cadastros->alterarDadosAMF($cadastrosVO);

            }

        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array("codpedidovenda"));

        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        // RESGATA O REGISTRO DO CADASTRO
        $pedidoVendasVO = new PedidoVendasVO();
        $pedidoVendasVO->codpedidovenda = $dados->codpedidovenda;
        $pedidoVendasVO->codloja = $dados->codloja;

        $this->listToServices($pedidoVendasVO);

        return $this->result;

    }

    /**
     * Generate new reference for new sales order
     */
    public function newReference(PedidoVendasVO $pedidoVendasVO)
    {

        $pedidoVendasVO->mandatoryProp(array("codpedidovenda"));

        $pedidovendas = $this->row("pedidovendas", "codpedidovenda", $pedidoVendasVO->codpedidovenda);

        $pedidoVendasVO->referencia = $pedidovendas->get("referencia");

        if (empty($pedidoVendasVO->referencia)) {
            $pedidoVendasVO->referencia = $this->getPadedId($pedidoVendasVO->codpedidovenda, '0', 6, '100');
            //$pedidovendas -> get("codloja", false) . $pedidovendas -> get("codcliente", false) . $pedidovendas -> get("codendereco", false) . $pedidovendas -> get("codpedidovenda", false);
        }

        return $pedidoVendasVO->referencia;

    }

    /**
     * Entrace and record of new sales order from marketplaces
     * NO UPDATES HERE
     */
    public function newFromMaketPlace(PedidoVendasVO $pedidoVendasVO)
    {
        $pedidoVendasVO->mandatoryProp(array("codgatewaymarketplace"));

        # code...
        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            // Check marketplace data for autentication
            $gatewaymarketplace = $this->queryManager->getRowByKey("gatewaymarketplace", "codgatewaymarketplace", $pedidoVendasVO->codgatewaymarketplace);

            //Autenticação
            $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"), $gatewaymarketplace->get("refreshtoken"));

            $autenticacaoAdapter = new Marketplaces\adapters\AutenticacaoAdapter();
            $pedidoAdapter = new Marketplaces\adapters\PedidoAdapter();

            switch ($gatewaymarketplace->get("api")) {

                case GatewayMarketplace::api_viavarejo:

                    //..
                    break;

                case GatewayMarketplace::api_b2w:

                    //Obter Pedidos
                    $b2wPedidos = new Marketplaces\libs\b2w\Order($autenticacaoAdapter->toB2W($autenticacao));

                    $pedidos = $pedidoAdapter->fromB2W($b2wPedidos->listAll());
                    break;

                case GatewayMarketplace::api_mercadolivre:
                    $dadosGateway = new GatewayMarketplaceVO();
                    $dadosGateway->codgatewaymarketplace = $gatewaymarketplace->get("codgatewaymarketplace");
                    $dadosGateway->codloja = $gatewaymarketplace->get("codloja");
                    $dadosGateway->inativar = $gatewaymarketplace->get("inativar");
                    $dadosGateway->reciclar = $gatewaymarketplace->get("reciclar");
                    $dadosGateway->identifier = $gatewaymarketplace->get("identifier");
                    $dadosGateway->secret = $gatewaymarketplace->get("secret");
                    $dadosGateway->token = $gatewaymarketplace->get("token");
                    $dadosGateway->codgateway = $gatewaymarketplace->get("codgateway");
                    $dadosGateway->ambiente = $gatewaymarketplace->get("ambiente");
                    $dadosGateway->api = $gatewaymarketplace->get("api");
                    $dadosGateway->refreshtoken = $gatewaymarketplace->get("refreshtoken");

                    $objGatewayMarketplace = new GatewayMarketplace();

                    $meli = new Marketplaces\libs\Mercadolivre\meli\Meli($autenticacao->getId(), $autenticacao->getSecret(), $autenticacao->getToken());

                    if (isset($pedidoVendasVO->referencia)) {
                        $retorno = $meli->get("/orders/" . $pedidoVendasVO->referencia . "?access_token=" . $autenticacao->getToken());
                        $pedidos = $pedidoAdapter->fromMercadoLivreSingleOrder($retorno);
                    } else {
                        $retorno = $meli->get("/orders/search?seller=331140478&access_token=" . $autenticacao->getToken());
                        $pedidos = $pedidoAdapter->fromMercadoLivre($retorno);
                    }

                    break;

                default:

                    throw new SequenceException("Api não catalogada para atualização das categorias.");

                    break;
            }

            foreach ($pedidos->getLista() as $item) {

                // Verifica se os status dos pedidos permitem que sejam importados
                if ($gatewaymarketplace->get("api") == GatewayMarketplace::api_mercadolivre && $item->getStatus() != "paid" ||
                    $gatewaymarketplace->get("api") == GatewayMarketplace::api_b2w && $item->getStatus() == "order_canceled") {
                    continue;
                } else {

                    $cadastrosVO = new CadastrosVO();
                    $cadastrosVO->codloja = $gatewaymarketplace->get("codloja");
                    $cadastrosVO->nome = $item->getCliente()->getNome();
                    $cadastrosVO->fantasia = $cadastrosVO->nome;
                    $cadastrosVO->origem = Cadastros::ORIGEM_MARKETPLACE;

                    if ($item->getCliente()->getTipoDocumento() == 'CPF') {
                        $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_FISICA;
                    }

                    if ($item->getCliente()->getTipoDocumento() == 'CNPJ') {
                        $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_JURIDICA;
                    }

                    $cadastrosVO->tipocadastro = Cadastros::TIPO_CADASTRO_CLIENTE;
                    //$cadastrosVO->usuario = $item->getCliente()->getEmail();

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelCadastros = new Cadastros();
                    $modelCadastros->insertNewBlock($cadastrosVO);

                    /** Documentos */
                    $documentosVO = new DocumentosVO();
                    $documentosVO->codcadastro = $modelCadastros->get('codcadastro');
                    $documentosVO->numerodocumento = $item->getCliente()->getNumeroDocumento();

                    if ($item->getCliente()->getTipoDocumento() == 'CPF') {
                        $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CPF;
                    }

                    if ($item->getCliente()->getTipoDocumento() == 'CNPJ') {
                        $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CNPJ;
                    }

                    $modelDocumentos = new Documentos();
                    $modelDocumentos->insertNewDocumento($documentosVO);

                    /** Formas Contato */
                    $formasContatosVO = new FormasContatosVO();
                    $formasContatosVO->codcadastro = $modelCadastros->get('codcadastro');

                    $formasContatosVO->tipocontato = FormasContatos::TIPO_CONTATO_PARTICULAR;
                    $formasContatosVO->telefone = $item->getCliente()->getTelefone();

                    // Operacao de inclusao ou update, se houver codigo do iten
                    $modelFormasContatos = new FormasContatos();
                    $modelFormasContatos->insertNewFormaContato($formasContatosVO);

                    /** Endereço cobrança */
                    $enderecosVO = new EnderecosVO();
                    $enderecosVO->codcadastro = $modelCadastros->get('codcadastro');
                    $enderecosVO->tipoimovel = 1;
                    $enderecosVO->endereco = $item->getEnderecoCobranca()->getEndereco();
                    $enderecosVO->numero = $item->getEnderecoCobranca()->getNumero();
                    $enderecosVO->complemento = $item->getEnderecoCobranca()->getComplemento();

                    $enderecosVO->cep = $item->getEnderecoCobranca()->getCep();

                    $enderecosVO->codpais = $this->row("paises", "sigla", $item->getEnderecoCobranca()->getPais())->get("codpais");

                    if (empty(trim($item->getEnderecoCobranca()->getEstado()))) {
                        throw new SequenceException("Cadastro sem UF no retorno da API.");
                    }

                    $enderecosVO->codestado = $this->row("estados", "sigla", $item->getEnderecoCobranca()->getEstado())->get("codestado");

                    $enderecosVO->adicional1 = $item->getEnderecoCobranca()->getCidade();
                    $enderecosVO->adicional2 = $item->getEnderecoCobranca()->getBairro();

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelEnderecos = new Enderecos();
                    $modelEnderecos->insertNewEndereco($enderecosVO);

                    /** Endereço entrega */
                    $enderecosVO = new EnderecosVO();
                    $enderecosVO->codcadastro = $modelCadastros->get('codcadastro');
                    $enderecosVO->tipoimovel = 1;
                    $enderecosVO->endereco = $item->getEnderecoEntrega()->getEndereco();
                    $enderecosVO->numero = $item->getEnderecoEntrega()->getNumero();
                    $enderecosVO->complemento = $item->getEnderecoEntrega()->getComplemento();

                    $enderecosVO->cep = $item->getEnderecoEntrega()->getCep();

                    $enderecosVO->codpais = $this->row("paises", "sigla", $item->getEnderecoEntrega()->getPais())->get("codpais");

                    if (empty(trim($item->getEnderecoEntrega()->getEstado()))) {
                        throw new SequenceException("UF não informado para cliente {$cadastrosVO->nome} ");
                    }

                    $enderecosVO->codestado = $this->row("estados", "sigla", $item->getEnderecoEntrega()->getEstado())->get("codestado");

                    $enderecosVO->adicional1 = $item->getEnderecoEntrega()->getCidade();
                    $enderecosVO->adicional2 = $item->getEnderecoEntrega()->getBairro();

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelEnderecos = new Enderecos();
                    $modelEnderecos->insertNewEndereco($enderecosVO);

                    $pedidoVendasVO = new PedidoVendasVO();
                    $pedidoVendasVO->referencia = $item->getId();
                    $pedidoVendasVO->codloja = $gatewaymarketplace->get("codloja");
                    $pedidoVendasVO->codendereco = $modelEnderecos->get('codendereco');
                    $pedidoVendasVO->codcliente = $modelCadastros->get('codcadastro');
                    $pedidoVendasVO->codgatewaymarketplace = $gatewaymarketplace->get('codgatewaymarketplace');
                    $pedidoVendasVO->origem = PedidoVendas::ORIGEM_LOJA_MARKETPLACE;

                    //$pedidoVendasVO->formaentrega = $this->getObjectElementByProperty($this->json_parsed->salesorder[$i], "formaentrega");

                    // operacao de inclusao ou update, se houver codigo do iten
                    $modelPedidoVendas = new PedidoVendas();
                    $modelPedidoVendas->insertNewBlock($pedidoVendasVO);

                    /**
                     * Insere estágio padrão de Novo Pedido
                     * Precisa do código do pedido de venda
                     * Ao mesmo tempo precisa ser chamado em
                     * uma altura onde passe apenas uma vez
                     */
                    $relacaoEtapasPedidos = new RelacaoEtapasPedidos();
                    $relacaoEtapasPedidos->insertNewStageDefault($modelPedidoVendas->get('codpedidovenda'));

                    foreach ($item->getItens()->getLista() as $i) {

                        $produto = $this->row("produtos", "descricao", $i->getNome());

                        // // Atribuição dos valores
                        $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
                        $produtosPedidoVendasVO->codpedidovenda = $modelPedidoVendas->get('codpedidovenda');
                        $produtosPedidoVendasVO->codproduto = $produto->get("codproduto");
                        $produtosPedidoVendasVO->descricaoauxiliar = $i->getNome();
                        $produtosPedidoVendasVO->quantidade = $i->getQuantidade();
                        $produtosPedidoVendasVO->valorunitario = $i->getPreco();

                        $produtosPedidoVendasVO->valortotal = ($produtosPedidoVendasVO->valorunitario * $produtosPedidoVendasVO->quantidade);
                        //$produtosPedidoVendasVO -> valorfrete = ($produtosPedidoVendasVO -> valortotal * $perc_frete)/100;

                        // // Operacao de inclusao ou update do produto no pedido de vendas
                        $modelProdutosPedidoVendas = new ProdutosPedidoVendas();
                        $produtosPedidoVendasVO = $modelProdutosPedidoVendas->insertNewBlock($produtosPedidoVendasVO);

                        //dd($produtosPedidoVendasVO);

                        //$item->getFrete();
                        // /$item->getDesconto();

                    }
                }
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            // $modelPedidoVendasVO->mensagem = $e->getMessage();
            throw new Exception($e->getMessage());
        } catch (Exception $e) {
            //$modelPedidoVendasVO->mensagem = $e->getMessage();

            throw new Exception($e->getMessage());
        }

    }

    public function listToReport(PedidoVendasFilterVO $dados)
    {

        $sql = " SELECT p.* ,
        (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = p.codtransportadora AND reciclar = false  LIMIT 1) AS transportadora,
        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = p.codloja AND reciclar = false  LIMIT 1) AS loja,
        (SELECT max(datainclusao) as datainclusao FROM {$this->getSchema('relacaoetapaspedidos')} WHERE codetapapedido = p.codetapapedido AND codpedidovenda = p.codpedidovenda LIMIT 1) AS dataetapa,
        (SELECT descricao FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapapedido AND reciclar = false  LIMIT 1) AS etapa,
        (SELECT titulo FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapaexternapedido AND reciclar = false  LIMIT 1) AS etapaexterna,
        (SELECT color FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapapedido AND reciclar = false  LIMIT 1) AS etapacolor,
        coalesce((SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = p.codcliente AND reciclar = false LIMIT 1) ,'Cons. Final - PDV') AS cliente,
        (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = p.codfornecedor AND reciclar = false LIMIT 1) AS fornecedor
        FROM {$this->getSchema('pedidovendas')} p
        WHERE reciclar = false ";

        // FILTROS
        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND p.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= " AND p.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfinanceira)) {
            $sql .= " AND p.codfinanceira = {$dados->codfinanceira} ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND p.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND p.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->cupom)) {
            $sql .= " AND p.cupom = '{$dados->cupom}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        if (!empty($dados->origem)) {
            $sql .= " AND p.origem = {$dados->origem} ";
        }

        if (!empty($dados->emissaoInicial)) {
            $sql .= " AND p.emissao >= '{$dados->emissaoInicial}' ";
        }

        if (!empty($dados->emissaoFinal)) {
            $sql .= " AND p.emissao <= '{$dados->emissaoFinal}' ";
        }

        if (!empty($dados->dataEtapaInicial) || !empty($dados->dataEtapaFinal)) {

            if (!empty($dados->codetapapedido)) {

                $sql_etapa .= " AND p.codpedidovenda IN (
                                SELECT codpedidovenda FROM {$this->getSchema('relacaoetapaspedidos')}
                                WHERE codetapapedido = {$dados->codetapapedido} ";

                if (!empty($dados->dataEtapaInicial)) {
                    $sql_etapa .= " AND  datainclusao >= '{$dados->dataEtapaInicial}'  ";
                }

                if (!empty($dados->dataEtapaFinal)) {
                    $sql_etapa .= " AND  datainclusao <= '{$dados->dataEtapaFinal}' ";
                }

                $sql .= $sql_etapa . ") ";

            }

        } else {
            if (!empty($dados->codetapapedido)) {
                $sql .= " AND p.codetapapedido = {$dados->codetapapedido} ";
            }
        }

        if (!empty($dados->tipopedido)) {
            $sql .= " AND p.tipopedido = {$dados->tipopedido} ";
        }

        if (!empty($dados->etapasignoradas)) {
            $sql .= " AND p.codetapapedido not in ({$dados->etapasignoradas})";
        }

        $sql .= " ORDER BY codpedidovenda DESC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function reportAbcPedidosVenda(PedidoVendasFilterVO $dados)
    {


        $sql = " SELECT 
                (SELECT nome FROM {$this->getSchema('cadastros')} WHERE p.codcliente = codcadastro) AS cliente,
                CAST(to_char(sum(p.valorfinal), '999999999D99') AS double precision ) AS valortotal,
                count(p.codpedidovenda) AS quantidadetotal 
                FROM {$this->getSchema('pedidovendas')} p 
                WHERE p.valorfinal > 0  ";

        // FILTROS
        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND p.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= " AND p.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfinanceira)) {
            $sql .= " AND p.codfinanceira = {$dados->codfinanceira} ";
        }

        if (!empty($dados->codgatewaymarketplace)) {
            $sql .= " AND p.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND p.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->cupom)) {
            $sql .= " AND p.cupom = '{$dados->cupom}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        if (!empty($dados->origem)) {
            $sql .= " AND p.origem = {$dados->origem} ";
        }

        if (!empty($dados->emissaoInicial)) {
            $sql .= " AND p.emissao >= '{$dados->emissaoInicial}' ";
        }

        if (!empty($dados->emissaoFinal)) {
            $sql .= " AND p.emissao <= '{$dados->emissaoFinal}' ";
        }

        if (!empty($dados->dataEtapaInicial) || !empty($dados->dataEtapaFinal)) {

            if (!empty($dados->codetapapedido)) {

                $sql_etapa .= " AND p.codpedidovenda IN (
                                SELECT codpedidovenda FROM {$this->getSchema('relacaoetapaspedidos')}
                                WHERE codetapapedido = {$dados->codetapapedido} ";

                if (!empty($dados->dataEtapaInicial)) {
                    $sql_etapa .= " AND  datainclusao >= '{$dados->dataEtapaInicial}'  ";
                }

                if (!empty($dados->dataEtapaFinal)) {
                    $sql_etapa .= " AND  datainclusao <= '{$dados->dataEtapaFinal}' ";
                }

                $sql .= $sql_etapa . ") ";

            }

        } else {
            if (!empty($dados->codetapapedido)) {
                $sql .= " AND p.codetapapedido = {$dados->codetapapedido} ";
            }
        }

        if (!empty($dados->tipopedido)) {
            $sql .= " AND p.tipopedido = {$dados->tipopedido} ";
        }

        if (!empty($dados->etapasignoradas)) {
            $sql .= " AND p.codetapapedido not in ({$dados->etapasignoradas})";
        }

        $sql .= " GROUP BY p.codcliente 
                ORDER BY quantidadetotal DESC  ";

                

        parent::select($sql);

        return parent::getObjetoDados();
    }


    public function getListToDashboard($codfornecedor = null)
    {
        $sql = " SELECT p.*
        FROM {$this->getSchema('pedidovendas')} p
        WHERE reciclar = false
        AND p.emissao >= CAST( EXTRACT(YEAR FROM current_date)||'-'||EXTRACT(MONTH FROM current_date)||'-01' AS DATE ) ";

        if ($codfornecedor) {
            $sql .= " AND p.codfornecedor = {$codfornecedor} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getCountDayToDashboard(PedidoVendasVO $dados = null)
    {
        $sql = " SELECT count(p.codpedidovenda) quantidade
        FROM {$this->getSchema('pedidovendas')} p
        WHERE reciclar = false
        AND p.emissao = current_date ";

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Disponibilza para controleller o outros locais do sistema
     */
    public function printSalesOrder(PedidoVendasVO $vo)
    {

        $model = new PedidoVendas();
        $model->listarDadosExpedicao($vo);

        $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
        $produtosPedidoVendasVO->codpedidovenda = $vo->codpedidovenda;

        //
        $produtosPedidoVendas = new ProdutosPedidoVendas();
        $produtosPedidoVendas->listToServices($produtosPedidoVendasVO);

        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $model->get("codcliente");

        $enderecos = new Enderecos();
        $enderecos->getEnderecoEntrega($enderecosVO);

        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
            "prod_result" => $produtosPedidoVendas->result,
            "end_entrega_result" => ($enderecos->result[0] ?? array()),
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $gerador = new GeradorDePdf("Pedido de Vendas");

        if ($this->getEnv("user_view_salesorder")) {
            $gerador->escreverPagina(view($this->getEnv("user_view_salesorder"), $arr_dados, $this->getUserPath("resources")), null, null, $conf);
        } else {
            $gerador->escreverPagina(view("reports." . VIEW_SALES_ORDER, $arr_dados), null, null, $conf);
        }

        return $gerador;

    }

    /**
     * Disponibilza para controller o outros locais do sistema
     * e listagem dos produtos
     */
    public function printSalesOrderWithProducts(PedidoVendasVO $vo)
    {

        $model = new PedidoVendas();
        $model->listarDadosExpedicao($vo);

        $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
        $produtosPedidoVendasVO->codpedidovenda = $vo->codpedidovenda;

        $produtosPedidoVendas = new ProdutosPedidoVendas();
        $produtosPedidoVendas->listToServices($produtosPedidoVendasVO);

        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $model->get("codcliente");

        $enderecos = new Enderecos();
        $enderecos->getEnderecoEntrega($enderecosVO);

        // Emcapsulamento dos produtos do pedido de vendas
        foreach ($produtosPedidoVendas->result as $i => $item) {

            $produtosPedidoVendas->result[$i]->img_src = Helpers::getImagemCapa($produtosPedidoVendas->getItemNew('codproduto', $i), 'codproduto', 60);

        }

        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
            "prod_result" => $produtosPedidoVendas->result,
            "end_entrega_result" => $enderecos->result[0],
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $gerador = new GeradorDePdf("Pedido de Vendas Com Ilustração");
        $gerador->escreverPagina(view("reports." . VIEW_SALES_ORDER_PRODUCTS_IMAGES, $arr_dados), null, null, $conf);

        return $gerador;

    }

    public function excluir(PedidoVendasVO $dados)
    {
        $dados->mandatoryProp(array("codpedidovenda"));

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('pedidovendas')}
								  WHERE codpedidovenda = {$dados->codpedidovenda} ");

        $this->dropFormActivities(ADAO::MODULO_PEDIDO_VENDAS, $dados->codpedidovenda);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function toggleInativar(PedidoVendasVO $dados)
    {
        $dados->mandatoryProp(["codpedidovenda", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("pedidovendas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    // Importação da Tiny
    public function downloadFromTiny(PedidoVendasVO $vo, GatewayMarketplaceVO $gatewayMarketplaceVO)
    {
        $arr = [];

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

        $collection = new Marketplaces\collections\PedidoCollection();
        $order = new Marketplaces\libs\Tiny\Order($gatewayMarketplace->get('token'));
        $pedidos = $order->getAll($this->getValParamForceFalse("statuspadraoimportacaopedido", false));

        //dd(getCounter($pedidos->retorno->pedidos), $pedidos->retorno->pedidos);

        $limite_entradas = 1;
        $count_entradas = 0;

        if ($pedidos->retorno->status == "OK") {

            for ($i = 0; $i < getCounter($pedidos->retorno->pedidos); $i++) {

                $pedidoResumo = $pedidos->retorno->pedidos[$i];

                // Verifica se existe o pedido (pela referência)
                $pedidoVendasVO = new PedidoVendasFilterVO();
                $pedidoVendasVO->idexterno = $pedidoResumo->pedido->id;

                $pedidoVendasModel = new PedidoVendas();
                $pedidoVendasModel->listarDadosAMF($pedidoVendasVO);

                // Não havendo idexterno no banco, busca novo da API;
                if (empty($pedidoVendasModel->result)) {

                    $pedido = $order->getOne($pedidoResumo->pedido->id);

                    if ($pedido->retorno->status == "OK") {

                        $pedidoAdapter = new Marketplaces\adapters\PedidoAdapter();
                        $pedido = $pedidoAdapter->fromTiny($pedido);
                        $collection->adicionar($pedido);

                        // salta for do laço, caso ultrapasse o limite de entradas.
                        if (($count_entradas + 1) >= $limite_entradas) {
                            break;
                        }

                        $count_entradas++;

                    } else {
                        throw new SequenceException($order->checkErrorsAPI($pedido->retorno));
                    }
                }
            }

        } else {
            throw new SequenceException($order->checkErrorsAPI($pedidos->retorno));
        }

        // Percorre a lista de pedido da API do Tiny
        foreach ($collection->getLista() as $item) {
            $this->insertNewPedidoFromMarketplace($item, $gatewayMarketplace);
        }

    }

    public function downloadFromWebhook(PedidoVendasVO $vo, GatewayMarketplaceVO $gatewayMarketplaceVO)
    {
        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

        $order = new Marketplaces\libs\Tiny\Order($gatewayMarketplace->get('token'));
        $pedido = $order->getOne($vo->idexterno);

        if ($pedido->retorno->status == "OK") {
            $pedidoAdapter = new Marketplaces\adapters\PedidoAdapter();
            $pedido = $pedidoAdapter->fromTiny($pedido);
        } else {
            throw new SequenceException($order->checkErrorsAPI($pedido->retorno));
        }

        $this->insertNewPedidoFromMarketplace($pedido, $gatewayMarketplace);
    }

    private function insertNewPedidoFromMarketplace(Marketplaces\models\Pedido $item, GatewayMarketplace $gatewayMarketplace)
    {

        // Defini como será realizada atualiazação do saldo do produto
        $importa_saldo_produto = $this->getValParameter("importasaldoproduto");

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // Verificar se existe o cadastro (pelo Documento)
        $documentosVO = new DocumentosVO();
        $documentosVO->numerodocumento = $item->getCliente()->getNumeroDocumento();

        if (empty($documentosVO->numerodocumento)) {
            throw new SequenceException("CPF/CNPJ faltando para o cliente {$item->getCliente()->getNome()} pedido {$item->getNumero()} ");
        }

        $documentosModel = new Documentos();
        $documentosModel->listarPorNumerDocumento($documentosVO);

        if (empty($documentosModel->result)) {

            // Insere o cadastro
            $cadastrosVO = $this->createVoCadastrosTiny($item, $gatewayMarketplace->get("codloja"));
            $cadastrosVO->datacadastro = $this->getCurrentDate();

            $cadastrosModel = new Cadastros();
            $cadastrosVO = $cadastrosModel->insertNewBlock($cadastrosVO);

            // Insere o documento
            $documentosModel = new Documentos();
            $documentosModel->insertNewDocumento($this->createVoDocumentosTiny($item, $cadastrosVO->codcadastro));

            // Insere a forma de contato
            $formasContatosModel = new FormasContatos();
            $formasContatosModel->insertNewFormaContato($this->createVoFormasContatosTiny($item, $cadastrosVO->codcadastro));

            // Insere o endereço
            $enderecosModel = new Enderecos();
            $enderecos = $enderecosModel->insertNewEndereco($this->createVoEnderecosTiny($item, $cadastrosVO->codcadastro));

        } else {

            // Atualiza o cadastro
            $cadastrosVO = $this->createVoCadastrosTiny($item, $gatewayMarketplace->get("codloja"));
            $cadastrosVO->codcadastro = $documentosModel->get('codcadastro');
            $cadastrosModel = new Cadastros();
            $cadastrosVO = $cadastrosModel->insertNewBlock($cadastrosVO);

            // Atualiza o documento
            $documentosVO = $this->createVoDocumentosTiny($item, $cadastrosVO->codcadastro);
            $documentosVO->coddocumento = $documentosModel->get('coddocumento');
            $documentosModel = new Documentos();
            $documentosModel->insertNewDocumento($documentosVO);

            // Obtém a forma para atualizar
            $formasContatosVO = new FormasContatosVO();
            $formasContatosVO->codcadastro = $cadastrosVO->codcadastro;
            $formasContatosModel = new FormasContatos();
            $formasContatosModel->listarDadosAMF($formasContatosVO);

            // Atualiza a forma de contato
            $formasContatosVO = $this->createVoFormasContatosTiny($item, $cadastrosVO->codcadastro);

            $formasContatosVO->codcadastro = $cadastrosVO->codcadastro;
            $formasContatosVO->codformacadastro = $formasContatosModel->get('codformacadastro');
            $formasContatosModel = new FormasContatos();
            $formasContatosModel->insertNewFormaContato($formasContatosVO);

            // Se for endereço individualizado, atualiza
            if ($this->getValParamForceFalse("cadastroenderecoindividual")) {

                //dd("individual");

                // Obtém o endereço pelo cadastro para atualizar
                $enderecosVO = new EnderecosVO();
                $enderecosVO->codcadastro = $cadastrosVO->codcadastro;

                $enderecosModel = new Enderecos();
                $enderecosModel->listarDadosAMF($enderecosVO);

                // Atualiza o endereço
                $enderecosVO = $this->createVoEnderecosTiny($item, $cadastrosVO->codcadastro);
                $enderecosVO->codendereco = $enderecosModel->get("codendereco");
                $enderecosModel = new Enderecos();
                $enderecos = $enderecosModel->insertNewEndereco($enderecosVO);

            } else {

                //dd("multiplos");
                $enderecosVO = $this->createVoEnderecosTiny($item, $cadastrosVO->codcadastro);

                $enderecosModel = new Enderecos();
                $enderecosModel->checkEnderecoPorConjuntoDados($enderecosVO);

                if (getCounter($enderecosModel->result) > 0) {
                    // Se encontra o endereço, atualiza
                    $enderecosVO->codendereco = $enderecosModel->get("codendereco");
                    $enderecosModel = new Enderecos();
                    $enderecos = $enderecosModel->insertNewEndereco($enderecosVO);
                } else {
                    // Se não encontra, insere o endereço
                    $enderecosModel = new Enderecos();
                    $enderecos = $enderecosModel->insertNewEndereco($enderecosVO);
                }
            }
        }

        $codtransportadora = null;

        // Obtem a expedição (opcional pra cadastrar transporadora)
        $expedition = new Marketplaces\libs\Tiny\Expedition($gatewayMarketplace->get('token'));
        $expedicao = $expedition->getOne($item->getId());

        if ($expedicao->retorno->status == "OK") {

            $idTransportadora = $expedicao->retorno->expedicao->transportadora->id;

            // Consulta as informações da transportadora
            $transportadora = (new Marketplaces\libs\Tiny\Contact($gatewayMarketplace->get('token')))->getOne($idTransportadora);

            if ($transportadora->retorno->status == "OK") {

                // Verificar se existe a transportadora (pelo id)
                $transportadoraVO = new FornecedoresVO();
                $transportadoraVO->idexterno = $idTransportadora;

                $transportadoraModel = new Fornecedores();
                $transportadoraModel->getAll($transportadoraVO);

                if (empty($transportadoraModel->result)) {

                    // Insere
                    $transportadoraModel = new Fornecedores();
                    $transportadoraModel->forceFieldsEmpty(false);
                    $fornVO = $transportadoraModel->insertNewBlock($this->createVoTransportadoraTiny($transportadora->retorno->contato, $gatewayMarketplace->get("codloja")));
                    $codtransportadora = $fornVO->codfornecedor;

                } else {

                    // Atualiza
                    $transportadoraVO = $this->createVoTransportadoraTiny($transportadora->retorno->contato, $gatewayMarketplace->get("codloja"));
                    $transportadoraVO->codfornecedor = $transportadoraModel->get('codfornecedor');

                    $transportadoraModel = new Fornecedores();
                    $transportadoraModel->forceFieldsEmpty(false);
                    $codtransportadora = $transportadoraModel->insertNewBlock($transportadoraVO)->codfornecedor;
                }

            } else {

                throw new SequenceException($expedition->checkErrorsAPI($transportadora->retorno));
            }

        } else {

            // Caso a conta Tiny não utilize expedição
            // codigo de erro 32
            // Expedição não encontrada pelo idObjeto informado
            if ($expedicao->retorno->codigo_erro != 32) {
                throw new SequenceException($expedition->checkErrorsAPI($expedicao->retorno));
            }
        }

        // Cria o pedido
        $pedidoVendasVO = new PedidoVendasVO();
        $pedidoVendasVO->referencia = $item->getNumero();
        $pedidoVendasVO->idexterno = $item->getId();
        $pedidoVendasVO->codloja = $gatewayMarketplace->get("codloja");
        $pedidoVendasVO->codendereco = $enderecos[0]->codendereco;
        $pedidoVendasVO->codcliente = $cadastrosVO->codcadastro;
        $pedidoVendasVO->codgatewaymarketplace = $gatewayMarketplace->get('codgatewaymarketplace');
        $pedidoVendasVO->origem = PedidoVendas::ORIGEM_LOJA_MARKETPLACE;
        $pedidoVendasVO->emissao = $this->convertDataToDb($item->getDataCriacao());
        $pedidoVendasVO->codtransportadora = $codtransportadora;

        if (empty($item->getItens()->getLista())) {
            throw new SequenceException("Pedido {$item->getNumero()} sem itens informados para importação.");
        }

        // Percorre os itens para somar os totais
        $total = 0;

        foreach ($item->getItens()->getLista() as $itemPedido) {
            $total += $itemPedido->getPreco();
        }

        $pedidoVendasVO->valortotal = $total;
        $pedidoVendasVO->valorfinal = $total;

        $modelPedidoVendas = new PedidoVendas();
        $modelPedidoVendas->insertNewBlock($pedidoVendasVO);

        // Percorre os itens
        foreach ($item->getItens()->getLista() as $itemPedido) {
            // Inicializa as variáveis auxiliares
            $infoProduto = null;
            $codfornecedor = 0;

            // Consulta as informações do produto
            $produto = (new Marketplaces\libs\Tiny\Product($gatewayMarketplace->get('token')))->getOne($itemPedido->getId());

            if ($produto->retorno->status == "OK") {

                $infoProduto = $produto->retorno->produto;

                $codfornecedor = $produto->retorno->produto->id_fornecedor;

                if (!empty($codfornecedor)) {

                    // throw new SequenceException("Produto {$infoProduto->nome} sem código de fornecedor no retorno da API.");
                    // Consulta as informações do fornecedor
                    $contact = new Marketplaces\libs\Tiny\Contact($gatewayMarketplace->get('token'));
                    $fornecedor = $contact->getOne($codfornecedor);

                    if ($fornecedor->retorno->status == "OK") {

                        $infoFornecedor = $fornecedor->retorno->contato;

                        // Verifica se existe o fornecedor cadastrado (pelo cnpj)
                        $fornecedoresVO = new FornecedoresVO();
                        $fornecedoresVO->idexterno = $infoFornecedor->id;

                        $fornecedoresModel = new Fornecedores();
                        $fornecedoresModel->getAll($fornecedoresVO);

                        if (empty($fornecedoresModel->result)) {

                            // Verifica se existe o fornecedor cadastrado (pelo id)
                            $fornecedoresVO = new FornecedoresVO();
                            $fornecedoresVO->cnpj = $infoFornecedor->cpf_cnpj;

                            $fornecedoresModel = new Fornecedores();
                            $fornecedoresModel->getAll($fornecedoresVO);
                        }

                        if (!empty($fornecedoresModel->result)) {

                            // Atualiza
                            $fornecedoresVO = $this->createVoFornecedoresTiny($infoFornecedor, $gatewayMarketplace->get("codloja"));
                            $fornecedoresVO->codfornecedor = $fornecedoresModel->get('codfornecedor');

                            $fornecedoresModel = new Fornecedores();
                            $fornecedoresModel->forceFieldsEmpty(false);
                            $codfornecedor = $fornecedoresModel->insertNewBlock($fornecedoresVO)->codfornecedor;

                        } else {

                            // Insere
                            $fornecedoresModel = new Fornecedores();
                            $fornecedoresModel->forceFieldsEmpty(false);
                            $fornVO = $fornecedoresModel->insertNewBlock($this->createVoFornecedoresTiny($infoFornecedor, $gatewayMarketplace->get("codloja")));
                            $codfornecedor = $fornVO->codfornecedor;

                        }

                    } else {
                        throw new SequenceException($contact->checkErrorsAPI($fornecedor->retorno));
                    }

                }

            } else {
                throw new SequenceException($contact->checkErrorsAPI($produto->retorno));
            }

            // havendo fornecedor padrão, descarta a consulta na API
            if ($this->getValParameter("forcefornpadraoimportpedvend") == 'S') {
                $codfornecedor = $this->getValParameter("fornpadraoprod");
            }

            // Verifica se existe o produto cadastrado (pela referência)
            // Consulta pelo id
            $produtosVO = new ProdutosVO();
            $produtosVO->idexterno = $itemPedido->getId();
            $produtosVO->codloja = $pedidoVendasVO->codloja;

            $produtosModel = new Produtos();
            $produtosModel->listarDadosAMF($produtosVO);

            if (getCounter($produtosModel->result) == 0) {

                // consulta pelo SKU, caso não hava ID no banco
                $produtosVO = new ProdutosVO();
                $produtosVO->sku = $itemPedido->getSku();
                $produtosVO->codloja = $pedidoVendasVO->codloja;

                $produtosModel = new Produtos();
                $produtosModel->listarDadosAMF($produtosVO);

            }

            if (!empty($produtosModel->result)) {

                // Atualiza
                $produtosVO = $this->createVoProdutosTiny($itemPedido, $infoProduto, $gatewayMarketplace->get("codloja"), $codfornecedor);
                $produtosVO->codproduto = $produtosModel->get('codproduto');
                $produtosModel = new Produtos();
                $produtosVO = $produtosModel->insertNewBlock($produtosVO);

                if ($importa_saldo_produto == 'alteracao_produto') {
                    $this->importacaoSaldoProdutoTiny($itemPedido, $gatewayMarketplace, $produtosVO, $item);
                }

            } else {

                // Insere
                $produtosModel = new Produtos();
                $produtosVO = $produtosModel->insertNewBlock($this->createVoProdutosTiny($itemPedido, $infoProduto, $gatewayMarketplace->get("codloja"), $codfornecedor));

                if ($importa_saldo_produto == 'novo_produto') {
                    $this->importacaoSaldoProdutoTiny($itemPedido, $gatewayMarketplace, $produtosVO, $item);
                }

            }

            if ($importa_saldo_produto == 'cada_pedido') {
                $this->importacaoSaldoProdutoTiny($itemPedido, $gatewayMarketplace, $produtosVO, $item);
            }

            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
            $produtosMarketPlacesVO->codloja = $produtosVO->codloja;
            $produtosMarketPlacesVO->codproduto = $produtosVO->codproduto;

            $fornecedores = $this->row("fornecedores", "codfornecedor", $codfornecedor, false);

            if ($this->getBoolean($fornecedores->get("sincronizaprodmktplace"))) {
                (new ProdutosMarketPlaces())->replicateProdutoctToAllGatewys($produtosMarketPlacesVO);
            }

            $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
            $produtosPedidoVendasVO->codpedidovenda = $modelPedidoVendas->get('codpedidovenda');
            $produtosPedidoVendasVO->codproduto = $produtosVO->codproduto;
            $produtosPedidoVendasVO->descricaoauxiliar = $itemPedido->getNome();
            $produtosPedidoVendasVO->quantidade = $itemPedido->getQuantidade();
            $produtosPedidoVendasVO->valorunitario = $itemPedido->getPreco();
            $produtosPedidoVendasVO->valortotal = ($produtosPedidoVendasVO->valorunitario * $produtosPedidoVendasVO->quantidade);

            $modelProdutosPedidoVendas = new ProdutosPedidoVendas();
            $produtosPedidoVendasVO = $modelProdutosPedidoVendas->insertNewBlock($produtosPedidoVendasVO);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        // Cria a etapa do pedido
        $relacaoEtapasPedidos = new RelacaoEtapasPedidos();
        $relacaoEtapasPedidos->insertNewStageDefault($modelPedidoVendas->get('codpedidovenda'));
    }

    public function importacaoSaldoProdutoTiny($itemPedido, $gatewayMarketplace, $produtosVO, $item)
    {

        // Busca estoque na API
        $stock = (new Marketplaces\libs\Tiny\Stock($gatewayMarketplace->get('token')))->getOne($itemPedido->getId());

        if ($stock->retorno->status == "OK") {

            if (!empty($stock->retorno->produto)) {

                // injeta novo saldo no produto

                // injeta novo saldo deduzindo o saldoReservado
                // Chic Charm trabalha assim
                $saldoEstoque = (float) ($stock->retorno->produto->saldo - $stock->retorno->produto->saldoReservado);

                if ($saldoEstoque != (float) $this->row("produtos", "codproduto", $produtosVO->codproduto)->get("saldoestoquevirtual")) {

                    $this->movimentarEstoqueVirtualBalanco(
                        $produtosVO->codproduto,
                        $saldoEstoque,
                        Estoques::ORIGEM_ACERTO_ESTOQUE,
                        "Movimento de balanço de produto por importação do Pedido de Venda ref: {$item->getNumero()}.",
                        $produtosVO->codloja,
                        $produtosVO->codfornecedor
                    );

                }

            }
        } else {
            throw new SequenceException($stock->checkErrorsAPI($fornecedor->retorno));
        }
    }

    // Recebe as informações do item do pedido, da request do produto, o codloja e o codfornecedor
    private function createVoProdutosTiny($item, $infoProduto, $codloja, $codfornecedor = 0, $saldoEstoque = null)
    {
        $produtosVO = new ProdutosVO();
        $produtosVO->codloja = $codloja;
        $produtosVO->idexterno = $item->getId();
        $produtosVO->referencia = $item->getSku();
        $produtosVO->sku = $item->getSku();
        $produtosVO->reffabricante = $item->getReferenciaFabricante();
        $produtosVO->descricao = $item->getNome();
        $produtosVO->custo = $item->getPreco();
        $produtosVO->venda = $item->getPreco();
        $produtosVO->tipo = Produtos::TIPO_PADRAO;
        $produtosVO->un = Produtos::UN_UN;
        $produtosVO->controlaestq = true;
        $produtosVO->permitestqneg = true;
        $produtosVO->inativar = false;

        if (!is_null($infoProduto)) {
            $produtosVO->ean = $infoProduto->gtin;
            $produtosVO->observacao = $infoProduto->descricao_complementar;
            $produtosVO->reffabricante = $infoProduto->codigo_pelo_fornecedor;

            // Sobrescreve o preço de custo se tiver informações do produto
            $produtosVO->custo = $infoProduto->preco_custo;
            $produtosVO->venda = $infoProduto->preco;

            if (!empty($codfornecedor)) {
                $produtosVO->codfornecedor = $codfornecedor;
            }
        }

        if (empty($produtosVO->codfornecedor)) {
            $produtosVO->codfornecedor = $this->getValParameter("fornpadraoprod");
        }

        return $produtosVO;
    }

    private function createVoTransportadoraTiny($item, $codloja)
    {
        $fornecedoresVO = new FornecedoresVO();
        $fornecedoresVO->idexterno = $item->id;
        $fornecedoresVO->razao = $item->nome;
        $fornecedoresVO->fantasia = $item->fantasia;
        $fornecedoresVO->cnpj = $item->cpf_cnpj;
        $fornecedoresVO->endereco = $item->endereco;
        $fornecedoresVO->numero = $item->numero;
        $fornecedoresVO->complemento = $item->complemento;
        $fornecedoresVO->cep = $item->cep;
        $fornecedoresVO->email = $item->email;
        $fornecedoresVO->fone = $item->fone;
        $fornecedoresVO->cel = $item->celular;
        $fornecedoresVO->transportadora = 't';
        $fornecedoresVO->ie = $item->ie;

        // havendo cidade e estado
        if (!empty($item->cidade) && !empty($item->uf)) {

            $fornecedoresVO->codestado = $this->row("estados", "sigla", $item->uf)->get("codestado");

            $cidadesVO = new CidadesVO();
            $cidadesVO->descricao = $item->cidade;
            $cidadesVO->siglaestado = $item->uf;

            $cidadesModel = new Cidades();
            $cidadesModel->consultaPorNome($cidadesVO);

            if (empty($cidadesModel->result)) {

                $cidadesVO = new CidadesVO();
                $cidadesVO->descricao = $item->cidade;
                $cidadesVO->siglaestado = $item->uf;

                $cidadesModel = new Cidades();
                $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

                $fornecedoresVO->codcidade = $cidadesVO->codcidade;

            } else {
                $fornecedoresVO->codcidade = $cidadesModel->get('codcidade');
            }

        }

        return $fornecedoresVO;
    }

    private function createVoFornecedoresTiny($item, $codloja)
    {

        $fornecedoresVO = new FornecedoresVO();
        $fornecedoresVO->idexterno = $item->id;
        $fornecedoresVO->razao = $item->nome;
        $fornecedoresVO->fantasia = $item->fantasia;
        $fornecedoresVO->cnpj = $item->cpf_cnpj;
        $fornecedoresVO->ie = $item->ie . $item->rg;
        $fornecedoresVO->endereco = $item->endereco;
        $fornecedoresVO->numero = $item->numero;
        $fornecedoresVO->complemento = $item->complemento;
        $fornecedoresVO->cep = $item->cep;
        //email_nfe
        $fornecedoresVO->email = $item->email;
        $fornecedoresVO->fone = $item->fone;
        $fornecedoresVO->cel = $item->celular;
        $fornecedoresVO->fornecedor = 't';
        $fornecedoresVO->observacoes = $item->site . "\n";
        //$fornecedoresVO->observacoes .= $item->contato."";

        // Permite fornecedor sem alguns dados de endereço
        if (!empty($item->cidade) && !empty($item->uf)) {

            $fornecedoresVO->codestado = $this->row("estados", "sigla", $item->uf, false)->get("codestado");

            $cidadesVO = new CidadesVO();
            $cidadesVO->descricao = $item->cidade;
            $cidadesVO->siglaestado = $item->uf;

            $cidadesModel = new Cidades();
            $cidadesModel->consultaPorNome($cidadesVO);

            if (empty($cidadesModel->result)) {

                $cidadesVO = new CidadesVO();
                $cidadesVO->descricao = $item->cidade;
                $cidadesVO->siglaestado = $item->uf;

                $cidadesModel = new Cidades();
                $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

                $fornecedoresVO->codcidade = $cidadesVO->codcidade;

            } else {
                $fornecedoresVO->codcidade = $cidadesModel->get('codcidade');
            }

        }

        return $fornecedoresVO;
    }

    private function createVoCadastrosTiny($item, $codloja)
    {
        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codloja = $codloja;
        $cadastrosVO->nome = $item->getCliente()->getNome();

        $cadastrosVO->fantasia = $cadastrosVO->nome;
        $cadastrosVO->origem = Cadastros::ORIGEM_MARKETPLACE;
        $cadastrosVO->tipocadastro = Cadastros::TIPO_CADASTRO_CLIENTE;

        if ($item->getCliente()->getTipoDocumento() == 'CPF') {
            $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_FISICA;
        } else {
            $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_JURIDICA;
        }

        return $cadastrosVO;
    }

    private function createVoDocumentosTiny($item, $codcadastro)
    {
        $documentosVO = new DocumentosVO();
        $documentosVO->codcadastro = $codcadastro;
        $documentosVO->numerodocumento = $item->getCliente()->getNumeroDocumento();

        if ($item->getCliente()->getTipoDocumento() == 'CPF') {
            $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CPF;
        } else {
            $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CNPJ;
        }

        return $documentosVO;
    }

    private function createVoFormasContatosTiny($item, $codcadastro)
    {
        $formasContatosVO = new FormasContatosVO();
        $formasContatosVO->codcadastro = $codcadastro;
        $formasContatosVO->tipocontato = FormasContatos::TIPO_CONTATO_PARTICULAR;
        $formasContatosVO->telefone = $item->getCliente()->getTelefone();

        // if(strlen($item->getCliente()->getEmail()) > 50) {
        //     $formasContatosVO->email = substr($item->getCliente()->getEmail(), 0, 50);
        //     $formasContatosVO->emailnfe = substr($item->getCliente()->getEmail(), 0, 50);
        // } else {
        //     $formasContatosVO->email = $item->getCliente()->getEmail();
        //     $formasContatosVO->emailnfe = $item->getCliente()->getEmail();
        // }

        if ($this->validaMailPadrao($item->getCliente()->getEmail())) {
            $formasContatosVO->email = $item->getCliente()->getEmail();
            $formasContatosVO->emailnfe = $item->getCliente()->getEmail();
        }

        return $formasContatosVO;
    }

    private function createVoEnderecosTiny($item, $codcadastro)
    {

        // Consulta / Insere cidade
        $cidadesVO = new CidadesVO();
        $cidadesVO->descricao = $item->getEnderecoCobranca()->getCidade();
        $cidadesVO->siglaestado = $item->getEnderecoCobranca()->getEstado();

        if (!empty($cidadesVO->descricao) && !empty($cidadesVO->siglaestado)) {

            $cidadesVO->descricao = TrataCaracteres::scapes($cidadesVO->descricao);

            $cidadesModel = new Cidades();
            $cidadesModel->consultaPorNome($cidadesVO);

            if (empty($cidadesModel->result)) {

                $cidadesVO = new CidadesVO();
                $cidadesVO->descricao = $item->getEnderecoCobranca()->getCidade();
                $cidadesVO->siglaestado = $item->getEnderecoCobranca()->getEstado();

                $cidadesModel = new Cidades();
                $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);

            } else {
                $cidadesVO->codcidade = $cidadesModel->get("codcidade");
            }

        }

        $bairrosVO = new BairrosVO();
        $bairrosVO->descricao = TrataCaracteres::scapes($item->getEnderecoCobranca()->getBairro());

        if (!empty($bairrosVO->descricao)) {

            $bairros = new Bairros();
            $bairros->getAll($bairrosVO);

            if (empty($bairros->result)) {
                $bairrosVO = new BairrosVO();
                $bairrosVO->descricao = $item->getEnderecoCobranca()->getBairro();
                $bairrosModel = new Bairros();
                $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);
            } else {
                $bairrosVO->codbairro = $bairros->get("codbairro");
            }
        }

        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $codcadastro;
        $enderecosVO->tipoimovel = 1;
        $enderecosVO->principal = true;
        $enderecosVO->endereco = TrataCaracteres::scapes($item->getEnderecoCobranca()->getEndereco());
        $enderecosVO->numero = $item->getEnderecoCobranca()->getNumero();
        $enderecosVO->complemento = $item->getEnderecoCobranca()->getComplemento();
        $enderecosVO->cep = $item->getEnderecoCobranca()->getCep();
        $enderecosVO->codpais = $this->row("paises", "descricao", $item->getEnderecoCobranca()->getPais())->get("codpais");
        $enderecosVO->codestado = $this->row("estados", "sigla", $item->getEnderecoCobranca()->getEstado(), false)->get("codestado");

        $enderecosVO->codcidade = $cidadesVO->codcidade;
        $enderecosVO->adicional1 = $item->getEnderecoCobranca()->getCidade();

        $enderecosVO->codbairro = $bairrosVO->codbairro;
        $enderecosVO->adicional2 = $item->getEnderecoCobranca()->getBairro();

        return $enderecosVO;
    }

    /**
     * Obtem dados para etiqueta de expedição de pedido de venda
     */
    public function pedidoSemDesmembramento(PedidoVendasVO $dados)
    {

        $this->sql = " SELECT
                            *
                            FROM {$this->getSchema('pedidovendas')} pv
                            WHERE (select count(codpedidocompra) FROM {$this->getSchema('pedidocompras')} where codpedidovenda = pv.codpedidovenda) = 0 ";

        if (!empty($dados->codetapapedidovenda)) {
            $this->sql .= " AND pv.codetapapedidovenda = {$dados->codetapapedidovenda} ";
        }

        $this->sql .= " ORDER BY codpedidovenda ASC LIMIT 1 ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function desmembrarParaPedidoCompra(PedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codpedidovenda"));

        // utilizado para centralização do faturamento para um dado cliente.
        $cod_cli_padrao_ped_compra = $this->getValParameter("codclipadraopedcompra");

        $origem_preco_produto = $this->getValParameter("origemprecoproddesmembpedvend");

        // Ponto de entrada para função do usuário
        $dmpv001 = $this->getUserFunction("dmpv001");

        $enderecosVO = new EnderecosVO();

        if ((int) $cod_cli_padrao_ped_compra > 0) {

            $enderecosVO->codcadastro = (int) $cod_cli_padrao_ped_compra;
            // busca o endereço
            $enderecos = new Enderecos();
            $enderecos->getEnderecoPrincipal($enderecosVO);

            if (getCounter($enderecos->result) == 0) {
                throw new SequenceException("Não identificado o endereco do cliente código:" . $enderecosVO->codcadastro . " do parâmetro codclipadraopedcompra");
            }

            $enderecosVO->codcadastro = $enderecos->get("codcadastro");
            $enderecosVO->codendereco = $enderecos->get("codendereco");

        }

        // Inicia a transaction
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // Obtém as informações do Pedido
        $pedidoVendasVO = new PedidoVendasVO();
        $pedidoVendasVO->codpedidovenda = $dados->codpedidovenda;

        // $pedidoVendasModel = new PedidoVendas();
        // $pedidoVendasModel->listarDadosAMF($pedidoVendasVO);

        $pedidoVendasModel = new PedidoVendas();
        $pedidoVendasModel->listarDadosExpedicao($pedidoVendasVO);

        // Obtém os Itens do Pedido
        $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
        $produtosPedidoVendasVO->codpedidovenda = $dados->codpedidovenda;

        $produtosPedidoVendasModel = new ProdutosPedidoVendas();
        $produtosPedidoVendasModel->listarDadosAMF($produtosPedidoVendasVO);

        if (getCounter($produtosPedidoVendasModel->result) == 0) {
            throw new SequenceException("Não existem itens para este pedido.");
        }

        // Percorre os itens e agrupa por fornecedor
        $arrayItensPorFornecedor = [];

        foreach ($produtosPedidoVendasModel->result as $pedidoVendaItem) {

            $fornecedores = $this->row("fornecedores", "codfornecedor", $pedidoVendaItem->codfornecedorproduto);

            if ($this->getBoolean($fornecedores->get("participarsplit"))) {
                $arrayItensPorFornecedor[$pedidoVendaItem->codfornecedorproduto][] = $pedidoVendaItem;
            }

        }

        if (getCounter($arrayItensPorFornecedor) == 0) {
            throw new SequenceException("Não há fornecedores habilitados para desmembrar este pedido");
        }

        // Percorre os itens agrupados
        foreach ($arrayItensPorFornecedor as $codfornecedorproduto => $itensFornecedor) {

            if (empty($codfornecedorproduto)) {
                throw new SequenceException("Não foi possível desmembrar o pedido {$pedidoVendasVO->codpedidovenda}, pois ele possui produtos sem fornecedor vinculado.");
            }

            // Cria um pedido de compra por fornecedor
            $pedidoComprasVO = new PedidoComprasVO();
            $pedidoComprasVO->codfornecedor = $codfornecedorproduto;
            $pedidoComprasVO->codloja = $pedidoVendasModel->get('codloja');

            $pedidoComprasVO->codcadastro = $pedidoVendasModel->get('codcliente');
            $pedidoComprasVO->codendereco = $pedidoVendasModel->get('codendereco');

            // havendo cliente padrão no parametro, utilizar sempre o mesmo
            if ($enderecosVO->codendereco > 0) {
                $pedidoComprasVO->codcadastro = $enderecosVO->codcadastro;
                $pedidoComprasVO->codendereco = $enderecosVO->codendereco;
            }

            $pedidoComprasVO->codpedidovenda = $pedidoVendasModel->get('codpedidovenda');
            $pedidoComprasVO->referencia = $pedidoVendasModel->get('referencia');
            $pedidoComprasVO->dataemissao = $this->getCurrentDate();
            $pedidoComprasVO->horaemissao = $this->getCurrentTime();
            $pedidoComprasVO->codtransportadora = $pedidoVendasModel->get('codtransportadora');

            if (!empty($dmpv001)) {
                $data = [];
                $data['pedidovenda'] = (array) $pedidoVendasModel->result[0];
                $data['pedidocompra'] = (array) $pedidoComprasVO;

                eval("{$dmpv001};");

                $pedidoComprasVO = $this->prepareVO($data['pedidocompra'], new PedidoComprasVO);

            }

            $pedidoComprasModel = new PedidoCompras();
            $pedidoComprasVO = $pedidoComprasModel->insertNew($pedidoComprasVO);

            $valortotal = 0;
            $valordesconto = 0;
            $valorfinal = 0;

            // Percorre os itens do fornecedor
            foreach ($itensFornecedor as $item) {
                // Cria o item do pedido de compra
                $produtosPedidoComprasVO = new ProdutosPedidoComprasVO();
                $produtosPedidoComprasVO->codpedidocompra = $pedidoComprasVO->codpedidocompra;
                $produtosPedidoComprasVO->item = $item->item;
                $produtosPedidoComprasVO->codproduto = $item->codproduto;
                $produtosPedidoComprasVO->referencia = $item->referencia;
                $produtosPedidoComprasVO->quantidade = $item->quantidade;
                $produtosPedidoComprasVO->percdesconto = $item->percdesconto;

                //dd($item, $origem_preco_produto);

                // Para pedido de compra, o preço unitário é o preço de custo do item
                if ($origem_preco_produto == 'custo-produto') {
                    $produtosPedidoComprasVO->valorunitario = $item->precocusto;
                }

                if ($origem_preco_produto == 'venda-produto') {
                    $produtosPedidoComprasVO->valorunitario = $item->valorunitario;
                }

                // Recalcula por causa do preço de custo
                $produtosPedidoComprasVO->valortotal = ($produtosPedidoComprasVO->valorunitario * $produtosPedidoComprasVO->quantidade);
                $produtosPedidoComprasVO->valordesconto = ($produtosPedidoComprasVO->percdesconto / 100) * $produtosPedidoComprasVO->valortotal;
                $produtosPedidoComprasVO->valortotalcomdesconto = $produtosPedidoComprasVO->valortotal - $produtosPedidoComprasVO->valordesconto;

                $produtosPedidoComprasVO->descricaoauxiliar = $item->descricaoauxiliar;
                $produtosPedidoComprasVO->observacoes = $item->descricaocomplementar;

                $valortotal += $produtosPedidoComprasVO->valortotal;
                $valordesconto += $produtosPedidoComprasVO->valordesconto;
                $valorfinal += $produtosPedidoComprasVO->valortotalcomdesconto;

                $produtosPedidoComprasModel = new ProdutosPedidoCompras();
                $produtosPedidoComprasModel->insertNew($produtosPedidoComprasVO);
            }

            // Atualiza o pedido de compra com os totais
            $pedidoVO = new PedidoComprasVO();
            $pedidoVO->codpedidocompra = $pedidoComprasVO->codpedidocompra;
            $pedidoModel = new PedidoCompras();
            $pedidoModel->listarDadosAMF($pedidoVO);

            $pedidoVO = $this->prepareVO($pedidoModel->result[0], new PedidoComprasVO);

            $pedidoVO->valortotal = $valortotal;
            $pedidoVO->valordesconto = $valordesconto;
            $pedidoVO->valorfinal = $valorfinal;

            $pedidoModel = new PedidoCompras();
            $pedidoModel->insertNew($pedidoVO);

        }

        /**
         * Verifica existência de parâmentro
         * que padroniza a troca de estapa do pedido de vendas
         * durante o desmembramento.
         */
        $codetapapedidovenda = $this->getValParamForceFalse("etapapedvenddesmembramento");

        if ($codetapapedidovenda) {
            $relacaoEtapasPedidosVO = new RelacaoEtapasPedidosVO();
            $relacaoEtapasPedidosVO->codpedidovenda = $pedidoVendasVO->codpedidovenda;
            $relacaoEtapasPedidosVO->codetapapedido = $codetapapedidovenda;

            if ($relacaoEtapasPedidosVO->codetapapedido !== false && $relacaoEtapasPedidosVO->codetapapedido > 0) {
                $relacaoEtapasPedidos = new RelacaoEtapasPedidos();
                $relacaoEtapasPedidos->dinamicNewStage($relacaoEtapasPedidosVO);
            }
        }

        // Commita a transação
        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function getPreview(PedidoVendasFilterVO $vo)
    {
        $arrPedidosPreview = [];

        $gateway = $this->row("gatewaymarketplace", "codgatewaymarketplace", $vo->codgatewaymarketplace);

        switch ($gateway->get("api")) {

            case GatewayMarketplace::api_sequenceapi:

                $order = new Marketplaces\libs\Worker\PedidosVenda($gateway->get("urlbase"), $gateway->get("secret"), $gateway->get("identifier"), $gateway->get("token"), $gateway->get("identificador"));
                $pedidos = $order->getPreview($vo->seek, $vo->emissaoInicial, $vo->emissaoFinal, $vo->offset);

                if ($pedidos->success) {

                    foreach ($pedidos->result as $item) {

                        array_push($arrPedidosPreview, $item);

                    }

                    return ["result" => $arrPedidosPreview, "pages" => $pedidos->paginations->numberPages];

                } else {
                    throw new SequenceException($order->checkErrorsAPI($pedidos->msg));
                }

                break;
            case GatewayMarketplace::api_tiny:

                $order = new Marketplaces\libs\Tiny\Order($gatewayMarketplace->get('token'));
                $pedidos = $order->getPreview($vo->referencia, $vo->emissaoInicial, $vo->emissaoFinal, $vo->situacao, $vo->offset);

                if ($pedidos->retorno->status == "OK") {

                    foreach ($pedidos->retorno->pedidos as $pedido) {

                        // Se houver necessidade de verificar já importados
                        if ($this->getBoolean($vo->dispensarpedidosimportados)) {

                            $tmpVO = new PedidoVendasVO();
                            $tmpVO->idexterno = $pedido->pedido->id;

                            // verifica se o pedidos já existe
                            if ((new PedidoVendas())->countData($tmpVO)[0]->count < 1) {
                                array_push($arrPedidosPreview, $pedido->pedido);
                            }

                        } else {
                            array_push($arrPedidosPreview, $pedido->pedido);
                        }

                    }

                    return ["result" => $arrPedidosPreview, "pages" => $pedidos->retorno->numero_paginas];

                } else {
                    throw new SequenceException($order->checkErrorsAPI($pedidos->retorno));
                }

                break;
            default:
                throw new SequenceException("Api não suportada");
                break;
        }

    }

    public function downloadFromPreview(PedidoVendasVO $vo, GatewayMarketplaceVO $gatewayMarketplaceVO)
    {
        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

        $order = new Marketplaces\libs\Tiny\Order($gatewayMarketplace->get('token'));
        $pedido = $order->getOne($vo->idexterno);

        if ($pedido->retorno->status == "OK") {
            $pedidoAdapter = new Marketplaces\adapters\PedidoAdapter();
            $pedido = $pedidoAdapter->fromTiny($pedido);
        } else {
            throw new SequenceException($order->checkErrorsAPI($pedido->retorno));
        }

        $this->insertNewPedidoFromMarketplace($pedido, $gatewayMarketplace);
    }

    public function listarDadosToApi(PedidoVendasVO $dados = null)
    {
        $sql = " SELECT p.codpedidovenda AS id,
                p.codcliente,
                p.codendereco,
                p.codloja,
                p.emissao,
                p.origem,
                p.valortotal,
                p.codtransportadora,
                p.codestadotransportadora,
                p.enderecotransportadora,
                p.codcidadetransportadora,
                p.cnpjtransportadora,
                p.ietransportadora,
                p.placatransporte,
                p.codestadotransporte,
                p.valordespesa,
                p.valorseguro,
                p.observacoes,
                p.valorfrete,
                p.valordesconto,
                p.valorfinal,
                p.referencia,
                p.ordemcompra,
                p.codetapapedido,
                p.codetapaexternapedido,
                p.codorcamentovenda,
                p.codgatewaypagamento,
                p.codfornecedor,
                p.idexterno,
                p.transactioncode,
                p.codfinanceira,
                p.codcondicaofinanceira,
                p.titular,
                p.tipopedido,
		 		coalesce(c.nome, 'Cons. Final - PDV') AS cliente,
				{$this->getSchema('retornaCpfCnpj(c.tipopessoa,p.codcliente)')}  as cpfcnpj,
				(SELECT descricao FROM {$this->getSchema('tipospedidovendas')} WHERE codtipopedidovenda = p.tipopedido ) AS tipopedidovenda,
                (SELECT SUM(valortotalcomdesconto) FROM {$this->getSchema('produtospedidovendas')} WHERE reciclar = false AND codpedidovenda = p.codpedidovenda) AS valorproduto,
                (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = p.codloja AND reciclar = false  LIMIT 1) AS loja,
                (SELECT fantasia FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = p.codtransportadora LIMIT 1) AS transportadora,
                (SELECT fantasia FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = p.codfornecedor LIMIT 1) AS fornecedor,
		 		(SELECT endereco FROM {$this->getSchema('enderecos')} WHERE codendereco = p.codendereco  LIMIT 1) AS endereco,
		 		(SELECT max(datainclusao) FROM {$this->getSchema('relacaoetapaspedidos')} WHERE codetapapedido = p.codetapapedido AND codpedidovenda = p.codpedidovenda LIMIT 1) AS dataetapa,
                (SELECT descricao FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapapedido AND reciclar = false  LIMIT 1) AS etapa,
                (SELECT titulo FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapaexternapedido AND reciclar = false  LIMIT 1) AS etapaexterna,
				(SELECT color FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapapedido AND reciclar = false  LIMIT 1) AS etapacolor,
				(SELECT descricao FROM {$this->getSchema('financeiras')} WHERE codfinanceira = p.codfinanceira LIMIT 1) AS tabelafinanceira,
				(SELECT descricao FROM {$this->getSchema('condicoesfinanceiras')} WHERE codcondicaofinanceira = p.codcondicaofinanceira LIMIT 1) AS condicaofinanceira
				FROM {$this->getSchema('pedidovendas')} p
				INNER JOIN {$this->getSchema('cadastros')} c ON p.codcliente = c.codcadastro
				WHERE p.reciclar = false ";

        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND p.codpedidovenda = '{$dados->codpedidovenda}' ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->idexterno)) {
            $sql .= " AND p.idexterno = '{$dados->idexterno}' ";
        }

        if (!empty($dados->codetapapedido)) {
            $sql .= " AND p.codetapapedido = {$dados->codetapapedido} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND p.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->tipopedido)) {
            $sql .= " AND p.tipopedido = {$dados->tipopedido} ";
        }

        if (!empty($dados->seek)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||p.titular||' '||p.referencia||' '||cast(p.codpedidovenda as CHARACTER VARYING)||' '||coalesce(c.nome,'')||' '))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->emissaoInicial)) {
            $sql .= " AND p.emissao >= '{$dados->emissaoInicial}' ";
        }

        if (!empty($dados->emissaoFinal)) {
            $sql .= " AND p.emissao <= '{$dados->emissaoFinal}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        $sql .= " AND p.inativar = false ";

        $sql .= " ORDER BY p.codpedidovenda DESC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(PedidoVendasVO $dados = null)
    {
        $sql = " SELECT count(codpedidovenda) FROM {$this->getSchema('pedidovendas')} p WHERE reciclar = false ";

        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND p.codpedidovenda = '{$dados->codpedidovenda}' ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->idexterno)) {
            $sql .= " AND p.idexterno = '{$dados->idexterno}' ";
        }

        if (!empty($dados->codetapapedido)) {
            $sql .= " AND p.codetapapedido = {$dados->codetapapedido} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND p.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->emissaoInicial)) {
            $sql .= " AND p.emissao >= '{$dados->emissaoInicial}' ";
        }

        if (!empty($dados->emissaoFinal)) {
            $sql .= " AND p.emissao <= '{$dados->emissaoFinal}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        $sql .= " AND p.inativar = false ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function insertNewApi(PedidoVendasVO $dados)
    {
        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codpedidovenda)) {
            $dados->codpedidovenda = $this->inserirDadosAMF($dados)->proximocodigo;

            if (empty($dados->referencia)) {
                $dados->referencia = $this->newReference($dados);
            }

            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(["codloja", "codpedidovenda", "referencia"]);

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados;
    }

    public function countDataPorEtapaApi(PedidoVendasVO $dados = null)
    {
        $sql = " SELECT p.codetapapedido,
                (SELECT descricao FROM {$this->getSchema('etapaspedidos')} WHERE codetapapedido = p.codetapapedido AND reciclar = false  LIMIT 1) AS etapa,
                count(codpedidovenda) AS quantidade
                FROM {$this->getSchema('pedidovendas')} p
                WHERE reciclar = false AND p.inativar = false ";

        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND p.codpedidovenda = '{$dados->codpedidovenda}' ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->idexterno)) {
            $sql .= " AND p.idexterno = '{$dados->idexterno}' ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND p.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->emissaoInicial)) {
            $sql .= " AND p.emissao >= '{$dados->emissaoInicial}' ";
        }

        if (!empty($dados->emissaoFinal)) {
            $sql .= " AND p.emissao <= '{$dados->emissaoFinal}' ";
        }

        if (!empty($dados->transactioncode)) {
            $sql .= " AND p.transactioncode = '{$dados->transactioncode}' ";
        }

        $sql .= " GROUP BY p.codetapapedido, etapa ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // exporta pedido de vendas para o marketplace
    public function exportSaleOrder(PedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $gatewayMarketplaceVO = new GatewayMarketplaceVO();
        $gatewayMarketplaceVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

        $gatewayMarketplaceVO = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

        switch ($gatewayMarketplaceVO->api) {
            case GatewayMarketplace::api_sequenceapi:
                $modelPedidoVendas = new PedidoVendas();
                $modelPedidoVendas->exportToMarketplace($dados);
                break;
            case GatewayMarketplace::api_tiny: //wp
                $modelPedidoVendas = new PedidoVendas();
                $modelPedidoVendas->exportToMarketplace($dados);
                break;

            case GatewayMarketplace::api_blingv3: //wp
                $modelPedidoVendas = new PedidoVendas();
                $modelPedidoVendas->exportToMarketplace($dados);
                break;
            case GatewayMarketplace::api_promob: //wp
                $modelPedidoVendas = new PedidoVendas();
                $modelPedidoVendas->exportToMarketplace($dados);
                break;
            default:
                throw new SequenceException("Não foi possível executar a ação, pois ela não está habilitada para o Marketplace selecionado.");
                break;

        }

    }

    public function exportToMarketplace(PedidoVendasVO $dados)
    {
        $dados->mandatoryProp(array("codpedidovenda", "codgatewaymarketplace"));

        $gatewayMarketplaceVO = new GatewayMarketplaceVO();
        $gatewayMarketplaceVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

        $gatewayMarketplaceVO = $this->prepareVO($gatewayMarketplace->result[0], new GatewayMarketplaceVO);

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $pedidoVendasFilterVO = new PedidoVendasFilterVO();
        $pedidoVendasFilterVO->codpedidovenda = $dados->codpedidovenda;
        // Obtem o pedido de venda
        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->listarDadosAMF($pedidoVendasFilterVO);

        // Obtem os itens
        $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
        $produtosPedidoVendasVO->codpedidovenda = $pedidoVendas->get("codpedidovenda");

        $produtosPedidoVendas = new ProdutosPedidoVendas();
        $produtosPedidoVendas->listarDadosAMF($produtosPedidoVendasVO);

        // Obtem a loja
        $lojasVO = new LojasVO();
        $lojasVO->codloja = $pedidoVendas->get("codloja");
        $lojas = new Lojas();
        $lojas->listarDadosAMF($lojasVO);

        // Obtem o cliente
        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $pedidoVendas->get("codcliente");
        $cadastros = new Cadastros();
        $cadastros->listarDadosAMF($cadastrosVO);

        // Obtem o fornecedor/representante
        $representantesVO = new FornecedoresVO();
        $representantesVO->codfornecedor = (int) $pedidoVendas->get("codfornecedor");
        $representantes = new Fornecedores();
        $representantes->listarDadosAMF($representantesVO);

        // Obtem a transportadora
        $fornecedoresVO = new FornecedoresVO();
        $fornecedoresVO->codfornecedor = (int) $pedidoVendas->get("codtransportadora");
        $fornecedores = new Fornecedores();
        $fornecedores->listarDadosAMF($fornecedoresVO);

        // Obtem o endereço do cliente
        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $pedidoVendas->get("codcliente");
        $enderecosVO->codendereco = $pedidoVendas->get("codendereco");

        $enderecos = new Enderecos();
        $enderecos->listarDadosAMF($enderecosVO);

        switch ($gatewayMarketplaceVO->api) {

            case GatewayMarketplace::api_sequenceapi:

                try {

                    // Cria a collection com os itens
                    $itens = new Marketplaces\collections\PedidoItemCollection();
                    //
                    // ITENS DO PEDIDO
                    //

                    foreach ($produtosPedidoVendas->result as $item) { //wp - valorunitario substituido por valortotalfinal
                        $item->valortotalfinal = ($item->valortotalfinal === null) ? 0 : $item->valortotalfinal / $item->quantidade;
                        $pcItem = new Marketplaces\models\PedidoItem($item->referencia, $item->produto, $item->quantidade, $item->valortotalfinal, $item->sku);
                        $pcItem->setSku($item->sku);
                        $pcItem->setUnidade($item->un);
                        $pcItem->setInformacao($item->descricaocomplementar);

                        $itens->adicionar($pcItem);
                    }

                    // Cria o cliente, transportadora e endereço
                    $cliente = new Marketplaces\models\Cliente(0, $lojas->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $lojas->get("cnpj"), $lojas->get("fone"), $lojas->get("email"));
                    $cliente->setIe($lojas->get("ie"));

                    $clienteFinal = new Marketplaces\models\Cliente(0, $cadastros->get("nome"), $cadastros->get("tipopessoa"), $cadastros->get("cpf"), $cadastros->get("telefone"), $cadastros->get("email"));

                    if ($cadastros->get("tipopessoa") == Cadastros::TIPO_PESSOA_JURIDICA) {
                        $clienteFinal->setIe($cadastros->get("rg"));
                    }

                    $endereco = new Marketplaces\models\Endereco($enderecos->get("endereco"), $enderecos->get("numero"), $enderecos->get("complemento"), $enderecos->get("descbairro"), $enderecos->get("desccidade"), $enderecos->get("descestado"), "BR", $enderecos->get("cep"), "");

                    $transportadora = new Marketplaces\models\Transportadora($fornecedores->get("identificador"), $fornecedores->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $fornecedores->get("cnpj"));
                    $transportadora->setIe($fornecedores->get("ie"));

                    $enderecoTransportadora = new Marketplaces\models\Endereco($fornecedores->get("endereco"), $fornecedores->get("numero"), $fornecedores->get("complemento"), $fornecedores->get("bairro"), $fornecedores->get("cidade"), $fornecedores->get("estado"), "BR", $fornecedores->get("cep"), "");
                    $transportadora->setEndereco($enderecoTransportadora);

                    // Cria o pedido
                    $pedidoVenda = new Marketplaces\models\Pedido($pedidoVendas->get("referencia"), null, $this->getDate("Y-m-d"), $itens, $pedidoVendas->get("valorfinal"), $clienteFinal, $endereco, $endereco, $pedidoVendas->get("valorfrete"), $pedidoVendas->get("valordesconto"));
                    $pedidoVenda->setTransportadora($transportadora);
                    //$pedidoVenda->setFornecedor($representantes->get("identificador"));

                    $observacoes = $pedidoVendas->get("observacoes");

                    if (!empty($pedidoVendas->get("codfinanceira"))) {
                        $financeira = $this->row("financeiras", "codfinanceira", $pedidoVendas->get("codfinanceira"));
                        $observacoes .= "\n";
                        $observacoes .= $financeira->get("descricao");
                    }

                    if (!empty($pedidoVendas->get("codcondicaofinanceira"))) {
                        $financeira = $this->row("condicoesfinanceiras", "codcondicaofinanceira", $pedidoVendas->get("codcondicaofinanceira"));
                        $observacoes .= " ";
                        $observacoes .= $financeira->get("descricao");
                    }

                    if (!empty($pedidoVendas->get("valorentrada"))) {
                        $observacoes .= "\n";
                        $observacoes .= "Entrada: " . Helpers::getCurrencyPrefix() . " " . Helpers::getCurrencyFormat($pedidoVendas->get("valorentrada"));
                    }

                    if (!empty($pedidoVendas->get("primeirovencimento"))) {
                        $observacoes .= "\n";
                        $observacoes .= "Primeiro Vencimento: " . $this->formataDatas($pedidoVendas->get("primeirovencimento"));
                    }

                    if (!empty($pedidoVendas->get("codfornecedor"))) {

                        $observacoes .= "\n";

                        $permissao = $this->row("permissoessistema", "codpermissaosistema", 18);
                        $vendedor = $this->row("fornecedores", "codfornecedor", $pedidoVendas->get("codfornecedor"));

                        $observacoes .= $permissao->get("labelmenu") . ": " . $vendedor->get("razao");

                        if (!empty($vendedor->get("email"))) {
                            $observacoes .= " e-mail: " . $vendedor->get("email");
                        }
                    }

                    $pedidoVenda->setObservacao($observacoes);

                    $adapter = new Marketplaces\adapters\PedidoAdapter();

                    $apiPedidoVenda = new Marketplaces\libs\Worker\PedidosVenda($gatewayMarketplaceVO->urlbase, $gatewayMarketplaceVO->secret, $gatewayMarketplaceVO->identifier, $gatewayMarketplaceVO->token, $gatewayMarketplaceVO->identificador);

                    //dd(json_encode($adapter->toSequenceApi($pedidoVenda, $gatewayMarketplaceVO->token)));
                    $retornoPedidoAPI = $apiPedidoVenda->create($adapter->toSequenceApi($pedidoVenda, $gatewayMarketplaceVO->token));

                    if ($retornoPedidoAPI->success) {

                        $dados->idexterno = $retornoPedidoAPI->id;
                        $dados->referencia = $pedidoVendas->get("referencia");
                        $dados->codloja = $pedidoVendas->get("codloja");

                        $pedidoVendas = new PedidoVendas();
                        $pedidoVendas->insertNewApi($dados);

                    } else {
                        throw new SequenceException($retornoPedidoAPI->msg);
                    }

                } catch (GuzzleHttp\Exception\ServerException $e) {
                    //dd($e->getResponse()->getBody()->getContents());
                    $response = json_decode($e->getResponse()->getBody()->getContents());
                    throw new SequenceException("Falha Server. A API retornou o seguinte erro: " . $response->msg);
                } catch (GuzzleHttp\Exception\ClientException $e) {
                    $response = json_decode($e->getResponse()->getBody()->getContents());
                    throw new SequenceException("Falha Client. A API retornou o seguinte erro: " . $response->msg);
                } catch (GuzzleHttp\Exception\RequestException $e) {
                    throw new SequenceException($e->getMessage());
                }

                break;

            case GatewayMarketplace::api_tiny: //wp

                try {

                    // Cria a collection com os itens
                    $itens = new Marketplaces\collections\PedidoItemCollection();
                    //
                    // ITENS DO PEDIDO
                    //

                    foreach ($produtosPedidoVendas->result as $item) { //wp - valorunitario substituido por valortotalfinal
                        $item->valortotalfinal = ($item->valortotalfinal === null) ? 0 : $item->valortotalfinal / $item->quantidade;
                        $pcItem = new Marketplaces\models\PedidoItem($item->referencia, $item->produto, $item->quantidade, $item->valortotalfinal, $item->sku);
                        $pcItem->setSku($item->sku);
                        $pcItem->setUnidade($item->un);
                        $pcItem->setInformacao($item->descricaocomplementar);

                        $itens->adicionar($pcItem);
                    }

                    // Cria o cliente, transportadora e endereço
                    $cliente = new Marketplaces\models\Cliente(0, $lojas->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $lojas->get("cnpj"), $lojas->get("fone"), $lojas->get("email"));
                    $cliente->setIe($lojas->get("ie"));

                    $clienteFinal = new Marketplaces\models\Cliente(0, $cadastros->get("nome"), $cadastros->get("tipopessoa"), $cadastros->get("cpf"), $cadastros->get("telefone"), $cadastros->get("email"));

                    if ($cadastros->get("tipopessoa") == Cadastros::TIPO_PESSOA_JURIDICA) {
                        $clienteFinal->setIe($cadastros->get("rg"));
                    }

                    $transportadora = new Marketplaces\models\Transportadora($fornecedores->get("identificador"), $fornecedores->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $fornecedores->get("cnpj"));
                    $transportadora->setIe($fornecedores->get("ie"));

                    $bairro = (!empty($enderecos->get("adicional2")) ? $enderecos->get("adicional2") : $enderecos->get("descbairro"));

                    $endereco = new Marketplaces\models\Endereco($enderecos->get("endereco"), $enderecos->get("numero"), $enderecos->get("complemento"), $bairro, $enderecos->get("desccidade"), $enderecos->get("descestado"), "BR", $enderecos->get("cep"), "");

                    $enderecoTransportadora = new Marketplaces\models\Endereco($fornecedores->get("endereco"), $fornecedores->get("numero"), $fornecedores->get("complemento"), $fornecedores->get("bairro"), $fornecedores->get("cidade"), $fornecedores->get("estado"), "BR", $fornecedores->get("cep"), "");

                    // Cria o pedido
                    $pedidoVenda = new Marketplaces\models\Pedido(0, null, $this->getDate("Y-m-d"), $itens, $pedidoVendas->get("valorfinal"), $clienteFinal, $endereco, $endereco, $pedidoVendas->get("valorfrete"), $pedidoVendas->get("valordesconto"));
                    $pedidoVenda->setTransportadora($transportadora);
                    //$pedidoVenda->setFornecedor($representantes->get("identificador"));

                    $observacoes = $pedidoVendas->get("observacoes");

                    if (!empty($pedidoVendas->get("codfinanceira"))) {
                        $financeira = $this->row("financeiras", "codfinanceira", $pedidoVendas->get("codfinanceira"));
                        $observacoes .= "\n";
                        $observacoes .= $financeira->get("descricao");
                    }

                    if (!empty($pedidoVendas->get("codcondicaofinanceira"))) {
                        $financeira = $this->row("condicoesfinanceiras", "codcondicaofinanceira", $pedidoVendas->get("codcondicaofinanceira"));
                        $observacoes .= " ";
                        $observacoes .= $financeira->get("descricao");
                    }

                    if (!empty($pedidoVendas->get("valorentrada"))) {
                        $observacoes .= "\n";
                        $observacoes .= "Entrada: " . Helpers::getCurrencyPrefix() . " " . Helpers::getCurrencyFormat($pedidoVendas->get("valorentrada"));
                    }

                    $pedidoVenda->setObservacao($observacoes);

                    $adapter = new Marketplaces\adapters\PedidoAdapter();

                    // dd($adapter->toTiny($pedidoVenda));

                    $apiPedidoVenda = new Marketplaces\libs\Tiny\Order($gatewayMarketplaceVO->token);
                    $retornoPedidoAPI = $apiPedidoVenda->sendOrderToTiny($adapter->toTiny($pedidoVenda));
                    //retorno.registros[ ].registro.erros[ ].erro

                    // dd($retornoPedidoAPI->retorno->registros->registro->numero);

                    if ($retornoPedidoAPI->retorno->status === "OK") { //wp
                        $dados->idexterno = $retornoPedidoAPI->retorno->registros->registro->numero;
                        $dados->referencia = $pedidoVendas->get("referencia");
                        $dados->codloja = $pedidoVendas->get("codloja");
                        $pedidoVendas = new PedidoVendas();
                        $pedidoVendas->insertNewApi($dados);

                    } else {
                        throw new SequenceException($retornoPedidoAPI->retorno->registros->registro->erros[0]->erro);
                    }

                } catch (GuzzleHttp\Exception\ServerException $e) {
                    $response = json_decode($e->getResponse()->getBody()->getContents());
                    throw new SequenceException("Falha. A API retornou o seguinte erro: " . $response->msg);
                } catch (GuzzleHttp\Exception\ClientException $e) {
                    $response = json_decode($e->getResponse()->getBody()->getContents());
                    throw new SequenceException("Falha. A API retornou o seguinte erro: " . $response->msg);
                } catch (GuzzleHttp\Exception\RequestException $e) {
                    throw new SequenceException($e->getMessage());
                }

                break;

            case GatewayMarketplace::api_blingv3: //wp

                try {

                    // Cria a collection com os itens
                    $itens = new Marketplaces\collections\PedidoItemCollection();
                    //
                    // ITENS DO PEDIDO
                    //

                    foreach ($produtosPedidoVendas->result as $item) { //wp - valorunitario substituido por valortotalfinal
                        $item->valortotalfinal = ($item->valortotalfinal === null) ? 0 : $item->valortotalfinal / $item->quantidade;
                        $pcItem = new Marketplaces\models\PedidoItem($item->referencia, $item->produto, $item->quantidade, $item->valortotalfinal, $item->sku);
                        $pcItem->setSku($item->sku);
                        $pcItem->setUnidade($item->un);
                        $pcItem->setInformacao($item->descricaocomplementar);

                        $itens->adicionar($pcItem);
                    }

                    // Cria o cliente, transportadora e endereço
                    $cliente = new Marketplaces\models\Cliente(0, $lojas->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $lojas->get("cnpj"), $lojas->get("fone"), $lojas->get("email"));
                    $cliente->setIe($lojas->get("ie"));

                    $clienteFinal = new Marketplaces\models\Cliente($cadastros->get("codcadastro"), $cadastros->get("nome"), $cadastros->get("tipopessoa"), $cadastros->get("cpf"), $cadastros->get("telefone"), $cadastros->get("email"));

                    if ($cadastros->get("tipopessoa") == Cadastros::TIPO_PESSOA_JURIDICA) {
                        $clienteFinal->setIe($cadastros->get("rg"));
                    }

                    $transportadora = new Marketplaces\models\Transportadora($fornecedores->get("identificador"), $fornecedores->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $fornecedores->get("cnpj"));
                    $transportadora->setIe($fornecedores->get("ie"));

                    $bairro = (!empty($enderecos->get("adicional2")) ? $enderecos->get("adicional2") : $enderecos->get("descbairro"));

                    $endereco = new Marketplaces\models\Endereco($enderecos->get("endereco"), $enderecos->get("numero"), $enderecos->get("complemento"), $bairro, $enderecos->get("desccidade"), $enderecos->get("descestado"), "BR", $enderecos->get("cep"), "");

                    $clienteFinal->setEndereco($endereco);

                    $enderecoTransportadora = new Marketplaces\models\Endereco($fornecedores->get("endereco"), $fornecedores->get("numero"), $fornecedores->get("complemento"), $fornecedores->get("bairro"), $fornecedores->get("cidade"), $fornecedores->get("estado"), "BR", $fornecedores->get("cep"), "");

                    // Cria o pedido
                    $pedidoVenda = new Marketplaces\models\Pedido(0, null, $this->getDate("Y-m-d"), $itens, $pedidoVendas->get("valorfinal"), $clienteFinal, $endereco, $endereco, $pedidoVendas->get("valorfrete"), $pedidoVendas->get("valordesconto"));
                    $pedidoVenda->setTransportadora($transportadora);
                    //$pedidoVenda->setFornecedor($representantes->get("identificador"));

                    $observacoes = $pedidoVendas->get("observacoes");

                    if (!empty($pedidoVendas->get("codfinanceira"))) {
                        $financeira = $this->row("financeiras", "codfinanceira", $pedidoVendas->get("codfinanceira"));
                        $observacoes .= "\n";
                        $observacoes .= $financeira->get("descricao");
                    }

                    if (!empty($pedidoVendas->get("codcondicaofinanceira"))) {
                        $financeira = $this->row("condicoesfinanceiras", "codcondicaofinanceira", $pedidoVendas->get("codcondicaofinanceira"));
                        $observacoes .= " ";
                        $observacoes .= $financeira->get("descricao");
                    }

                    if (!empty($pedidoVendas->get("valorentrada"))) {
                        $observacoes .= "\n";
                        $observacoes .= "Entrada: " . Helpers::getCurrencyPrefix() . " " . Helpers::getCurrencyFormat($pedidoVendas->get("valorentrada"));
                    }

                    $pedidoVenda->setObservacao($observacoes);

                    $tokenResponse = (new Marketplaces\libs\Blingv3\Auth())->
                        refreshToken($gatewayMarketplaceVO->identifier, $gatewayMarketplaceVO->secret, $gatewayMarketplaceVO->token, $gatewayMarketplaceVO->refreshtoken);

                    // Atualiza o Token
                    $gatewayMktVO = new GatewayMarketplaceVO();
                    $gatewayMktVO->token = base64_encode(json_encode($tokenResponse));
                    $gatewayMktVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;

                    $gatewayMktVO->mandatoryProp(array("token", "codgatewaymarketplace"));

                    $editGateway = new GatewayMarketplace();
                    $editGateway->forceFieldsEmpty();
                    $editGateway->alterarDadosAMF($gatewayMktVO);

                    $contato = (new Marketplaces\libs\Blingv3\Contact($tokenResponse->access_token))
                        ->getAll($pedidoVenda->getCliente()->getId());

                    sleep(3);

                    if (isset($contato->data) && count($contato->data) > 0) {

                        $clienteFinal->setId($contato->data[0]->id);

                    } else {

                        $contato = (new Marketplaces\libs\Blingv3\Contact($tokenResponse->access_token))
                            ->save((new Marketplaces\adapters\ContatoAdapter())->toBlingV3($clienteFinal));

                        sleep(3);

                        $clienteFinal->setId($contato->data->id);
                    }

                    for ($i = 0; $i < count($pedidoVenda->getItens()->getLista()); $i++) {
                        # code...

                        $produto = (new Marketplaces\libs\Blingv3\Product($tokenResponse->access_token))
                            ->getAll($pedidoVenda->getItem($i)->getSku());

                        sleep(3);

                        if (isset($produto->data) && count($produto->data) > 0) {

                            $pedidoVenda->getItem($i)->setId($produto->data[0]->id);

                        } else {

                            $produto = (new Marketplaces\libs\Blingv3\Product($tokenResponse->access_token))
                                ->save((new Marketplaces\adapters\ProdutoAdapter())->toBlingV3(
                                    new Marketplaces\models\Produto(
                                        null,
                                        $pedidoVenda->getItem($i)->getSku(),
                                        $pedidoVenda->getItem($i)->getNome(),
                                        $pedidoVenda->getItem($i)->getPreco()
                                    )
                                ));

                            sleep(3);

                            $pedidoVenda->getItem($i)->setId($produto->data->id);
                        }
                    }

                    $pedido = (new Marketplaces\libs\Blingv3\Order($tokenResponse->access_token))
                        ->save((new Marketplaces\adapters\PedidoAdapter())->toBlingV3($pedidoVenda));

                    if (!isset($pedido->data)) {

                    }

                } catch (GuzzleHttp\Exception\ServerException $e) {
                    $response = json_decode($e->getResponse()->getBody()->getContents());
                    dd($response);
                    throw new SequenceException("Falha Server. A API retornou o seguinte erro: " . $response);
                } catch (GuzzleHttp\Exception\ClientException $e) {
                    $response = json_decode($e->getResponse()->getBody()->getContents());

                    $msg = (new Marketplaces\libs\Blingv3\Order($tokenResponse->access_token))
                        ->checkErrorsAPI($response);

                    throw new SequenceException("Falha Client. A API retornou o seguinte erro: " . $msg);
                } catch (GuzzleHttp\Exception\RequestException $e) {
                    throw new SequenceException($e->getMessage());
                }

                break;
            case GatewayMarketplace::api_promob: //wp

                try {

                    //dd($produtosPedidoVendas->result);

                    // Cria a collection com os itens
                    $itens = new Marketplaces\collections\PedidoItemCollection();

                    //
                    // ITENS DO PEDIDO
                    //
                    $totalPercDesc = (($pedidoVendas->get("valordesconto") / ($pedidoVendas->get("valordesconto") + $pedidoVendas->get("valorfinal"))) * 100);

                    $qtdTotalItens = 0;
                    //throw new SequenceException($totalPercDesc);

                    // // Encontra o desconto dos produtos, sem os Kits
                    foreach ($produtosPedidoVendas->result as $item) {

                        $produto = $this->row("produtos", "codproduto", $item->codproduto);

                        // Não envia os kits para o promob
                        if (!$this->getBoolean($produto->get("kit"))) {
                            $qtdTotalItens += (int) $item->quantidade;
                        }
                    }

                    //$totalPercDesc = $this->monetaryRound(100 - (($pedidoVendas->get("valorfinal") / $valorTotalItens) * 100));

                    //dd($totalPercDesc, $pedidoVendas->get("valorfinal"), $valorTotalItens);

                    foreach ($produtosPedidoVendas->result as $item) {
                        //wp - valorunitario substituido por valortotalfinal

                        $produto = $this->row("produtos", "codproduto", $item->codproduto);

                        // Não envia os kits para o promob
                        if (!$this->getBoolean($produto->get("kit"))) {

                            if (empty($item->valorunitario)) {
                                $item->valorunitario = ($pedidoVendas->get("valorfinal") / $qtdTotalItens);
                                $item->valortotal = ($item->valorunitario * $item->quantidade);
                            }

                            $pcItem = new Marketplaces\models\PedidoItem($item->referencia,
                                $item->produto,
                                $item->quantidade,
                                $item->valorunitario,
                                $item->sku);
                            $pcItem->setSku($item->sku);
                            $pcItem->setUnidade($item->un);

                            //$pcItem->setValorDesconto((float) $item->valordesconto);
                            //$totalPercDesc += $item->percdesconto;
                            $pcItem->setPercDesconto(0);

                            //$pcItem->setValorTotal($item->valortotal - $item->valordesconto);
                            //$pcItem->setValorTotal($item->valortotal + $item->valorfrete);
                            $pcItem->setValorTotal($item->valortotal);

                            $pcItem->setInformacao($item->descricaocomplementar);

                            $itens->adicionar($pcItem);
                        }
                    }

                    // Monta model do cliente
                    $cliente = new Marketplaces\models\Cliente(0, $cadastros->get("nome"), $cadastros->get("tipopessoa"), $cadastros->get("cpf"), $cadastros->get("telefone"), $cadastros->get("email"));
                    $cliente->setIe($cadastros->get("rg"));

                    if ($cadastros->get("tipopessoa") == Cadastros::TIPO_PESSOA_FISICA) {
                        $cliente->setIe("ISENTO");
                    }

                    if (empty($cliente->getIe())) {
                        $cliente->setIe("ISENTO");
                    }

                    $bairro = (!empty($enderecos->get("adicional2")) ? $enderecos->get("adicional2") : $enderecos->get("descbairro"));

                    $endereco = new Marketplaces\models\Endereco($enderecos->get("endereco"), $enderecos->get("numero"), $enderecos->get("complemento"), $bairro, $enderecos->get("desccidade"), $enderecos->get("descestado"), "BR", $enderecos->get("cep"), "");

                    $pedidoVenda = new Marketplaces\models\Pedido(0, null, $this->getDate("Y-m-d"), $itens, $pedidoVendas->get("valorfinal"), $cliente, $endereco, $endereco, (float) $pedidoVendas->get("valorfrete"), $pedidoVendas->get("valordesconto"));

                    // Informa transportadoras
                    if ($pedidoVendas->get("codtransportadora")) {

                        if (empty($fornecedores->get("cnpj"))) {
                            throw new SequenceException("CNPJ da transportadora não informado.");
                        }

                        $transportadora = new Marketplaces\models\Transportadora($fornecedores->get("identificador"), $fornecedores->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $fornecedores->get("cnpj"));
                        $transportadora->setIe($fornecedores->get("ie"));
                        $transportadora->setTipoPessoa($fornecedores->get("tipopessoa"));
                        $transportadora->setFone($fornecedores->get("fone"));
                        $transportadora->setEmail($fornecedores->get("email"));

                        if (empty($transportadora->getIe())) {
                            $transportadora->setIe("ISENTO");
                        }

                        $enderecoTransportadora = new Marketplaces\models\Endereco($fornecedores->get("endereco"), $fornecedores->get("numero"), $fornecedores->get("complemento"), $fornecedores->get("bairro"), $fornecedores->get("cidade"), $fornecedores->get("estado"), "BR", $fornecedores->get("cep"), "");
                        $enderecoTransportadora->setIbge(0);
                        $transportadora->setEndereco($enderecoTransportadora);

                        $pedidoVenda->setTransportadora($transportadora);

                    }

                    // Informa representantes
                    if (!empty($pedidoVendas->get("codfornecedor"))) {

                        if (empty($representantes->get("cnpj"))) {
                            throw new SequenceException("CNPJ do Representante não informado.");
                        }

                        $representante = new Marketplaces\models\Responsavel($representantes->get("identificador"), $representantes->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $representantes->get("cnpj"));
                        $representante->setIe($representantes->get("ie"));
                        $representante->setTipoPessoa($representantes->get("tipopessoa"));
                        $representante->setFone($representantes->get("fone"));
                        $representante->setEmail($representantes->get("email"));

                        if (empty($representante->getIe())) {
                            $representante->setIe("ISENTO");
                        }

                        $enderecoRepresentante = new Marketplaces\models\Endereco($representantes->get("endereco"), $representantes->get("numero"), $representantes->get("complemento"), $representantes->get("bairro"), $representantes->get("cidade"), $representantes->get("estado"), "BR", $representantes->get("cep"), "");
                        $enderecoRepresentante->setIbge(0);
                        $representante->setEndereco($enderecoRepresentante);

                        $pedidoVenda->setResponsavel($representante);

                    }

                    $pedidoVenda->setPercDesconto($totalPercDesc);

                    $observacoes = $pedidoVendas->get("observacoes");

                    if (!empty($pedidoVendas->get("codfinanceira"))) {
                        $financeira = $this->row("financeiras", "codfinanceira", $pedidoVendas->get("codfinanceira"));
                        $observacoes .= "\n";
                        $observacoes .= $financeira->get("descricao");
                    }

                    if (!empty($pedidoVendas->get("codcondicaofinanceira"))) {
                        $financeira = $this->row("condicoesfinanceiras", "codcondicaofinanceira", $pedidoVendas->get("codcondicaofinanceira"));
                        $observacoes .= " ";
                        $observacoes .= $financeira->get("descricao");
                    }

                    if (!empty($pedidoVendas->get("valorentrada"))) {
                        $observacoes .= "\n";
                        $observacoes .= "Entrada: " . Helpers::getCurrencyPrefix() . " " . Helpers::getCurrencyFormat($pedidoVendas->get("valorentrada"));
                    }

                    $pedidoVenda->setObservacao($observacoes);
                    $pedidoVenda->setOrdemCompra($pedidoVendas->get("ordemcompra"));

                    if (empty($pedidoVendas->get("ordemcompra"))) {
                        $pedidoVenda->setOrdemCompra($pedidoVendas->get("referencia"));
                    }

                    // Autentica na API da Promob para obter o token autenticado
                    $auth = new Marketplaces\libs\Promob\Authorization();
                    $auth_return = $auth->auth($gatewayMarketplaceVO->identifier, $gatewayMarketplaceVO->secret);

                    ///throw new SequenceException("Promob");
                    $adapter = new Marketplaces\adapters\PedidoAdapter();

                    $apiPedidoVenda = new Marketplaces\libs\Promob\Order($auth_return->access_token, $gatewayMarketplaceVO->token);

                    $retornoPedidoAPI = $apiPedidoVenda->sendOrder($adapter->toPromob($pedidoVenda));

                    if (is_string($retornoPedidoAPI) && strlen($retornoPedidoAPI) > 10) { //wp
                        $dados->idexterno = $retornoPedidoAPI;
                        $dados->referencia = $pedidoVendas->get("referencia");
                        $dados->codloja = $pedidoVendas->get("codloja");
                        $pedidoVendas = new PedidoVendas();
                        $pedidoVendas->insertNewApi($dados);
                    } else {
                        throw new SequenceException("ID externo não recuperado");
                    }

                } catch (GuzzleHttp\Exception\ServerException $e) {

                    $response = json_decode($e->getResponse()->getBody()->getContents());

                    $response->msg = "";
                    foreach ($response->errors as $key => $value) {
                        $response->msg .= $key . " " . $value[0];
                    }

                    if (!empty($response->Message)) {
                        $response->msg .= $response->Message;
                    }

                    throw new SequenceException("Falha Servidor. A API retornou o seguinte erro: " . $response->msg);
                } catch (GuzzleHttp\Exception\ClientException $e) {

                    $response = $e->getResponse()->getBody()->getContents();

                    if ($response === "403 Fobidden!") {
                        throw new SequenceException($response);
                    }

                    $response = json_decode($response);

                    $response->msg = "";

                    foreach ($response as $key => $value) {

                        if (is_string($value)) {
                            $response->msg .= $value;
                        }

                        foreach ($response->errors as $keyError => $valueError) {
                            $response->msg .= $keyError . " " . $valueError[0];
                            break;
                        }
                    }

                    throw new SequenceException("Falha Client, A API retornou o seguinte erro: " . $response->msg);
                } catch (GuzzleHttp\Exception\RequestException $e) {
                    throw new SequenceException($e->getMessage());
                }

                break;
            default:
                break;

        }

        // Troca etapa do pedido, se definido no gateway
        if (!empty($gatewayMarketplaceVO->codetapapedvendtrans)) {

            // Obtem a etapa pelo status externo
            $etapasPedidosVO = new EtapasPedidosVO();
            $etapasPedidosVO->codetapapedido = $gatewayMarketplaceVO->codetapapedvendtrans;

            $modelEtapasPedidos = new EtapasPedidos();
            $modelEtapasPedidos->listToServices($etapasPedidosVO);

            if (getCounter($modelEtapasPedidos->result) == 0) {
                throw new SequenceException("Não existe etapa de pedido de venda ");
            }

            // Altera o status do pedido
            $etapaVO = new RelacaoEtapasPedidosVO();
            $etapaVO->codpedidovenda = $dados->codpedidovenda;
            $etapaVO->codetapapedido = $gatewayMarketplaceVO->codetapapedvendtrans;

            $etapaModel = new RelacaoEtapasPedidos();
            if ($etapaModel->checkExist($etapaVO)) {
                throw new SequenceException("Esta etapa já existente para o pedido de vendas.");
            }

            // Altera o status do pedido
            $etapaVO = new RelacaoEtapasPedidosVO();
            $etapaVO->codpedidovenda = $dados->codpedidovenda;
            $etapaVO->codetapapedido = $modelEtapasPedidos->get('codetapapedido');
            $etapaVO->enviaemaillojped = $modelEtapasPedidos->get('enviaemaillojped');
            $etapaVO->enviaemailcliped = $modelEtapasPedidos->get('enviaemailcliped');
            $etapaVO->enviaemailvendped = $modelEtapasPedidos->get('enviaemailvendped');
            $etapaVO->datainclusao = $this->getCurrentDate();
            $etapaVO->horainclusao = $this->getCurrentTime();

            $etapaModel = new RelacaoEtapasPedidos();
            $etapaModel->insertNew($etapaVO);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function getTotalSelloutDashboard()
    {
        $sql = " SELECT valororcamento, valorpedido, (valororcamento / valorpedido) * 100 AS porcentagem
                    FROM ( SELECT
                        ( SELECT sum(coalesce(valorfinal, 0)) FROM {$this->getSchema('orcamentovendas')} WHERE datacriacao >= '{$this->getDate("Y-m-d", strtotime("-1 month"))}') AS valororcamento,
                        ( SELECT sum(coalesce(valorfinal, 0)) FROM {$this->getSchema('pedidovendas')} WHERE emissao >= '{$this->getDate("Y-m-d", strtotime("-1 month"))}') AS valorpedido
                    ) as tmp ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function insertANewProductionOrderBySalesOrder(PedidoVendasVO $dados)
    {

        $dados->mandatoryProp(array('codpedidovenda'));

        $pedidoVendasVO = $this->prepareVO((new PedidoVendas())->rows("pedidovendas", "codpedidovenda", $dados->codpedidovenda)->getArray()[0], new PedidoVendasVO());

        $ordensProducaoVO = new OrdensProducaoVO();
        $ordensProducaoVO->codloja = $pedidoVendasVO->codloja;
        $ordensProducaoVO->codcadastro = $pedidoVendasVO->codcliente;
        //$ordensProducaoVO->dataemissao = $pedidoVendasVO->emissao;
        //$ordensProducaoVO->horaemissao = $pedidoVendasVO->horaemissao;
        $ordensProducaoVO->observacoes = $pedidoVendasVO->observacoes;
        $ordensProducaoVO->codpedidovenda = $pedidoVendasVO->codpedidovenda;
        $ordensProducaoVO->referencia = $pedidoVendasVO->referencia;
        $ordensProducaoVO->dataprevisaodentrega = $pedidoVendasVO->dataprevisaoentrega;
        $ordensProducaoVO->codetapaordemproducao = 1;

        $ordensProducaoVO = (new OrdensProducao())->insertNew($ordensProducaoVO);

    }

}

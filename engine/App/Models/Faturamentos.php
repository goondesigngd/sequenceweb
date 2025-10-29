<?php

class Faturamentos extends ADAO
{

    const FINALIDADE_EMISSAO_NORMAL = 1;
    const FINALIDADE_EMISSAO_COMPLEMENTAR = 2;
    const FINALIDADE_EMISSAO_AJUSTE = 3;
    const FINALIDADE_EMISSAO_DEVOLUVAO = 4;

    public function listarDadosAMF(FaturamentosVO $dados = null)
    {

        $this->sql = " SELECT f.codfaturamento AS id,
                        (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = f.codcliente) AS cliente,
                        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = f.codloja) AS loja,
                        f.*
                        FROM {$this->getSchema('faturamentos')} f
                        WHERE f.reciclar = false ";

        if (!empty($dados->idexterno)) {
            $this->sql .= " AND f.idexterno = '{$dados->idexterno}'";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND f.referencia = '{$dados->referencia}'";
        }

        if (!empty($dados->id)) {
            $this->sql .= " AND f.codfaturamento = {$dados->id}";
        }

        if (!empty($dados->codfaturamento)) {
            $this->sql .= " AND f.codfaturamento = {$dados->codfaturamento}";
        }

        if (!empty($dados->numeronf)) {
            $this->sql .= " AND f.numeronf = {$dados->numeronf}";
        }

        if (!empty($dados->codcontrato)) {
            $this->sql .= " AND f.codcontrato = {$dados->codcontrato}";
        }

        if (!empty($dados->codprojeto)) {
            $this->sql .= " AND f.codprojeto = {$dados->codprojeto}";
        }

        if (!empty($dados->codpedido)) {
            $this->sql .= " AND f.codpedido = {$dados->codpedido}";
        }

        if (!empty($dados->tiponota)) {
            $this->sql .= " AND f.tiponota = {$dados->tiponota}";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND f.codcliente = {$dados->codcliente}";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND f.codloja = {$dados->codloja}";
        }

        if (!empty($dados->finalidadeemissao)) {
            $this->sql .= " AND f.finalidadeemissao = {$dados->finalidadeemissao}";
        }

        if (!empty($dados->chaveacessonfe)) {
            $this->sql .= " AND f.chaveacessonfe = {$dados->chaveacessonfe}";
        }

        if (!empty($dados->emissaoinicial)) {
            $this->sql .= " AND f.dataemissao >= '{$dados->emissaoinicial}'";
        }

        if (!empty($dados->emissaofinal)) {
            $this->sql .= " AND f.dataemissao <= '{$dados->emissaofinal}'";
        }

        if (!empty($dados->datasaidainicial)) {
            $this->sql .= " AND f.datasaida >= '{$dados->datasaidainicial}'";
        }

        if (!empty($dados->datasaidafinal)) {
            $this->sql .= " AND f.datasaida <= '{$dados->datasaidafinal}'";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND f.codloja = {$dados->codloja}";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND f.codcliente = {$dados->codcliente}";
        }

        if (!empty($dados->codtransportadora)) {
            $this->sql .= " AND f.codtransportadora = {$dados->codtransportadora}";
        }

        if (!empty($dados->digitoverificadornfe)) {
            $this->sql .= " AND f.digitoverificadornfe = '{$dados->digitoverificadornfe}'";
        }

        if (!empty($dados->chaveacessonfe)) {
            $this->sql .= " AND f.chaveacessonfe = '{$dados->chaveacessonfe}'";
        }

        if (!empty($dados->serie)) {
            $this->sql .= " AND f.serie = {$dados->serie}";
        }

        if (!empty($dados->modelo)) {
            $this->sql .= " AND f.modelo = '{$dados->modelo}'";
        }

        if (!empty($dados->protocolonfe)) {
            $this->sql .= " AND f.protocolonfe = '{$dados->protocolonfe}'";
        }

        if (!empty($dados->ambientenfe)) {
            $this->sql .= " AND f.ambientenfe = {$dados->ambientenfe}";
        }

        if (!empty($dados->cancelado)) {
            $this->sql .= " AND f.cancelado = {$dados->cancelado}";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY numeronf ASC";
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

    public function inserirDadosAMF(FaturamentosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codfaturamento) AS proximocodigo
												FROM {$obQuery->getSchema('faturamentos')}  p
												WHERE p.naturezaoperacao is null
												AND p.codfaturamento is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('faturamentos')}  (
            									codfaturamento, naturezaoperacao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codfaturamento),0)) AS proximocodigo
												FROM {$obQuery->getSchema('faturamentos')}   ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(FaturamentosVO $dados)
    {

        //$dados->naturezaoperacao = TrataCaracteres::caracteresParaBanco($dados->naturezaoperacao);
        //$dados->dadosadicionais = TrataCaracteres::caracteresParaBanco($dados->dadosadicionais);

        $this->setTable($this->getSchema("faturamentos"));
        $this->setFieldAndValue("numeronf", $dados->numeronf, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codcontrato", $dados->codcontrato, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("finalidadeemissao", $dados->finalidadeemissao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codprojeto", $dados->codprojeto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codpedido", $dados->codpedido, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tiponota", $dados->tiponota, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcfop", $dados->codcfop, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("naturezaoperacao", $dados->naturezaoperacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataemissao", $dados->dataemissao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("datasaida", $dados->datasaida, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horasaida", $dados->horasaida, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codendereco", $dados->codendereco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codserienota", $dados->codserienota, QueryManager::$tipo_number, $this->emptyRec);
        // ICMS
        $this->setFieldAndValue("valorbasecalculoicms", $dados->valorbasecalculoicms, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valoricms", $dados->valoricms, QueryManager::$tipo_number, $this->emptyRec);
        // ICMS SUB
        $this->setFieldAndValue("valorbasecalculoicmssub ", $dados->valorbasecalculoicmssub, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valoricmssub", $dados->valoricmssub, QueryManager::$tipo_number, $this->emptyRec);
        // IPI
        $this->setFieldAndValue("valortotalipi", $dados->valortotalipi, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorbasecalculoipi", $dados->valorbasecalculoipi, QueryManager::$tipo_number, $this->emptyRec);
        // ISS
        // NAO TEM AINDA
        $this->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valortotalproduto", $dados->valortotalproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorfrete", $dados->valorfrete, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorseguro", $dados->valorseguro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valordespesa", $dados->valordespesa, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valortotalnota", $dados->valortotalnota, QueryManager::$tipo_number, $this->emptyRec);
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
        $this->setFieldAndValue("dadosadicionais", $dados->dadosadicionais, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("informfisco", $dados->informfisco, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("chaveacessonfe", $dados->chaveacessonfe, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("protocolonfe", $dados->protocolonfe, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("digitoverificadornfe", $dados->digitoverificadornfe, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ambientenfe", $dados->ambientenfe, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codigoretornonfe", $dados->codigoretornonfe, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("dataenvionfe", $dados->dataenvionfe, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("serie", $dados->serie, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("modelo", $dados->modelo, QueryManager::$tipo_char, $this->emptyRec);
        // $this->setFieldAndValue("cancelado", $dados->cancelado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfinanceira", $dados->codfinanceira, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcondicaofinanceira	", $dados->codcondicaofinanceira, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codportador", $dados->codportador, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("parcela", $dados->parcela, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorentrada", $dados->valorentrada, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcolaborador", $dados->codcolaborador, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("fixaparcela", $dados->fixaparcela, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("primeirovencimento", $dados->primeirovencimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("avista", $dados->avista, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("emailenvio", $dados->emailenvio, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("idexterno", $dados->idexterno, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("xmlnota", $dados->xmlnota, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codfaturamento", $dados->codfaturamento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function getDadosFaturamentoNfe(FaturamentosVO $dados)
    {

        $this->sql = " SELECT
				(SELECT nome FROM {$this->getSchema('cadastros')}   WHERE codcadastro = f.codcliente) AS nome_cliente,
				(SELECT fantasia FROM {$this->getSchema('cadastros')}   WHERE codcadastro = f.codcliente) AS fantasia_cliente,
				f.*,
				{$this->getSchema('retornaCpfCnpj(c.tipopessoa,f.codcliente)')}  as cpf_cliente,
				{$this->getSchema('retornaRgIe(c.tipopessoa,f.codcliente)')}  as rg_cliente,
				{$this->getSchema('retornaIe(c.tipopessoa,f.codcliente)')}  as ie_cliente,
				e.cep AS cep_cliente,
				e.endereco AS endereco_cliente,
				e.numero AS numero_cliente,
				e.complemento AS complemento_cliente,
				(SELECT max(numerodocumento) FROM {$this->getSchema('documentos')} WHERE codcadastro = f.codcliente and tipodocumento = 8) AS inscmunicipal_cliente,
				(SELECT max(emailnfe) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = f.codcliente) AS emailnfe_cliente,
				(SELECT max(telefone) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = f.codcliente) AS telefone_cliente,
				(SELECT max(celular) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = f.codcliente) AS celular_cliente,
				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = e.codbairro) AS bairro_cliente,
				(SELECT descricao FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS estado_cliente,
				(SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS siglauf_cliente,
				(SELECT codigouf FROM {$this->getSchema('estados')} WHERE codestado = e.codestado) AS codigouf_cliente,
				(SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS desc_cidade_cliente,
				(SELECT codigomunicipio FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS codigomunicipio_cliente,
                (SELECT ibge FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS ibge_cidade_cliente,
				(SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS pais_cliente,
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS bacen_cliente,
				c.tipopessoa as tipopessoa_cliente,
                c.estrangeiro as estrangeiro_cliente,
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
				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = l.codbairro) AS bairro_loja,
				(SELECT descricao FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS estado_loja,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS siglauf_loja,
				(SELECT codigouf FROM {$this->getSchema('estados')} est WHERE est.codestado = l.codestado) AS codigouf_loja,
				(SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS cidade_loja,
				(SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = l.codpais) AS pais_loja,
				(SELECT codigomunicipio FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS codigomunicipio_loja,
                (SELECT ibge FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS ibge_loja,
				(SELECT codigopaisbacen FROM {$this->getSchema('paises')}  WHERE codpais = l.codpais) AS bacen_loja,
				 trans.razao as razaotrans,
				 trans.tipopessoa as tipopessoa_trans,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = f.codestadotransportadora) AS siglaest_transp,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = f.codestadotransporte) AS siglaestplaca_tranp,
				(SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = f.codcidadetransportadora) AS cidade_transp
				FROM {$this->getSchema('faturamentos')} f
				LEFT JOIN {$this->getSchema('enderecos')}  e ON f.codendereco = e.codendereco
				INNER JOIN {$this->getSchema('lojas')}  l ON f.codloja = l.codloja
				INNER JOIN {$this->getSchema('cadastros')}  c ON f.codcliente = c.codcadastro
				LEFT JOIN {$this->getSchema('fornecedores')}  trans ON trans.codfornecedor = f.codtransportadora
				WHERE f.reciclar = false
				AND numeronf = {$dados->numeronf}
				AND serie = '{$dados->serie}'
				AND codfaturamento = {$dados->codfaturamento}
				ORDER BY f.numeronf ASC
				LIMIT 1 ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * function that verify if exists a
     * number like informate number in {$dados->numeronf}
     * from specific store
     */
    public function getExistentNumber(FaturamentosVO $dados)
    {

        $dados->mandatoryProp(array("codloja", "numeronf", "serie"));

        $this->sql = " SELECT f.* FROM {$this->getSchema('faturamentos')} f
        WHERE f.reciclar = false
        AND f.codloja = {$dados->codloja}
        AND f.numeronf = {$dados->numeronf}
        AND f.serie = '{$dados->serie}' ";

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    /**
     * function that bring the last number of invoice
     * and the especific store
     */
    public function getLastNumberOfInvoice(FaturamentosVO $dados)
    {
        $this->sql = " SELECT max(f.numeronf)+1 as nextnf FROM {$this->getSchema('faturamentos')} f WHERE f.reciclar = false AND f.codloja = {$dados->codloja} AND f.serie = '{$dados->serie}' ";
        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    /**
     * este metodo irá alterar somente o campo link do xml da nota ap�s gerado;
     */
    public function atualizarLinkXmlDanfe(FaturamentosVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->updateDados("
						UPDATE {$obQuery->getSchema('faturamentos')}  SET
								linkxml = '{$dados->linkxml}'
						 		WHERE codfaturamento = {$dados->codfaturamento}
						 		AND numeronf = {$dados->numeronf}
						 		AND chaveacessonfe = '{$dados->chaveacessonfe}'
				");
        return $obQuery->getObjetoDados();
    }

    public function insertNewNota(FaturamentosVO $dados, array $arrItens, array $arrTitulos)
    {

        if (getCounter($arrItens) == 0) {
            throw new SequenceException("Nao foram encotrado itens para esta nota");
        }

        $dados->mandatoryProp(array("codcliente", "codloja", "numeronf", "serie", "codserienota"));

        //********************************************
        //**** VALIDA SEQUENCIA DE NUMERACAO DE NOTAS
        //********************************************
        $fatValidateVO = new FaturamentosVO();
        $fatValidateVO->numeronf = $dados->numeronf;
        $fatValidateVO->serie = $dados->serie;
        $fatValidateVO->codloja = $dados->codloja;

        // trará o último numero de nota se este já existir
        $arr = $this->getExistentNumber($fatValidateVO);

        if (getCounter($arr) > 0) {

            $this->getLastNumberOfInvoice($fatValidateVO);

            $dados->numeronf = $this->getItemNew("nextnf");
        }

        //********************************************
        //********************************************
        //********************************************
        //********************************************
        //********************************************
        //**** RATEIO DE VALORES E SOMATORIOS TOTAIS
        //********************************************
        $total_frete = 0;
        $total_desconto = 0;
        $total_despesas = 0;
        $total_seguro = 0;
        $total_icms = 0;
        $total_base_icms = 0;
        $total_ipi = 0;
        $total_base_ipi = 0;

        $dados->valortotalproduto = 0;
        $dados->valortotalnota = 0;

        for ($i = 0; $i < getCounter($arrItens); $i++) {

            //***********  Totais ICMS
            $total_icms += (float) $arrItens[$i]->valoricms;

            $total_base_icms += (float) $arrItens[$i]->baseicms;

            //***********  Totais IPI
            $total_ipi += (float) $arrItens[$i]->valoripi;

            $total_base_ipi += (float) $arrItens[$i]->vbcipi;

            // valor do frete
            $total_frete += (float) $arrItens[$i]->valorfrete;

            // descontos totais
            $total_desconto += (float) $arrItens[$i]->valordesconto;

            // despesas aceessorias
            $total_despesas += (float) $arrItens[$i]->valordespesa;

            // total seguro
            $total_seguro += (float) $arrItens[$i]->valorseguro;

            $dados->valortotalproduto += (float) $arrItens[$i]->valortotalfinal;
            $dados->valortotalnota += (float) $arrItens[$i]->valortotalcomdesconto;

        }

        // Rateeio de valores nos itens
        $frete_item = ($total_frete / getCounter($arrItens));
        $desconto_item = ($total_desconto / getCounter($arrItens));
        $seguro_item = ($total_seguro / getCounter($arrItens));
        $despesa_item = ($total_despesas / getCounter($arrItens));

        // TOTAIS ICMS
        $dados->valoricms = $total_icms;
        $dados->valorbasecalculoicms = $total_base_icms;

        // TOTAIS IPI
        $dados->valortotalipi = $total_ipi;
        $dados->valorbasecalculoipi = $total_base_ipi;

        //TOTAIS OUTROS
        $dados->valordesconto = $total_desconto;
        $dados->valorfrete = $total_frete;
        $dados->valordespesa = $total_despesas;
        $dados->valorseguro = $total_seguro;

        //********************************************
        //********************************************
        //********************************************
        //********************************************
        //****  resgatar novo numero de nota fiscal
        //********************************************
        $dados->codfaturamento = $this->inserirDadosAMF()->proximocodigo;

        //********************************************
        //**** INCLUSÃO DOS ITENS DA NOTA
        //********************************************

        // tramento do campo de informacoes complementares
        $infCpl = "Pedido(s): [";

        $str_cod_pedidovenda = "";

        for ($i = 0; $i < getCounter($arrItens); $i++) {

            if (!($arrItens[$i] instanceof ProdutosFaturamentosVO)) {
                throw new SequenceException("Os itens enviados nao sao itens do tipo ProdutosFaturamentosVO");
            }

            $produtosFaturamentosVO = (object) $arrItens[$i];

            $produtosFaturamentosVO->valorfrete = $frete_item;
            $produtosFaturamentosVO->valordesconto = $desconto_item;
            $produtosFaturamentosVO->valorseguro = $seguro_item;
            $produtosFaturamentosVO->valordespesa = $despesa_item;

            $produtosFaturamentosVO->codfaturamento = $dados->codfaturamento;

            if ($produtosFaturamentosVO->codfaturamento == 0) {
                throw new SequenceException("Nao existe codigo de faturamento para update em:" . __METHOD__);
            }

            if ($produtosFaturamentosVO->codpedidovenda == 0) {
                throw new SequenceException("Nao foi informado o codigo do pedido de vendas" . __METHOD__);
            }

            if ($produtosFaturamentosVO->item == 0) {
                throw new SequenceException("Nao foi informado numero de item para o produto: " . $produtosFaturamentosVO->codproduto);
            }

            $produtosFaturamentos = new ProdutosFaturamentos();
            $produtosFaturamentosVO->codprodutofaturamento = (int) $produtosFaturamentos->inserirDadosAMF()->proximocodigo;

            if ($produtosFaturamentosVO->codprodutofaturamento == 0) {
                throw new SequenceException("Nao foi gerado codigo sequencial para produtos do faturamento");
            }

            // para nao repetir o numero do pedido
            if (strpos($str_cod_pedidovenda, $produtosFaturamentosVO->codpedidovenda) === false) {
                $str_cod_pedidovenda .= $produtosFaturamentosVO->codpedidovenda . ",";
            }

            $produtosFaturamentos = new ProdutosFaturamentos();
            $produtosFaturamentos->emptyRec = false;
            $produtosFaturamentos->alterarDadosAMF($produtosFaturamentosVO);
        }

        $str_cod_pedidovenda = $this->utils->removeCharEnd($str_cod_pedidovenda, 1);

        $infCpl .= $str_cod_pedidovenda . "]";

        $dados->dadosadicionais .= $infCpl;

        //********************************************
        //**** INCLUSÃO DAS PARCELAS DA NOTA
        //********************************************
        for ($i = 0; $i < getCounter($arrTitulos); $i++) {

            if (!($arrTitulos[$i] instanceof ParcelasOrcamentoVO)) {
                throw new SequenceException("Os titulos enviados nao sao registros do tipo ParcelasOrcamentoVO");
            }

            $parcelasOrcamentoVO = (object) $arrTitulos[$i];

            $parcelasOrcamentoVO->codfaturamento = $dados->codfaturamento;

            if ($parcelasOrcamentoVO->codfaturamento == 0) {
                throw new SequenceException("Nao foi informado o codigo da fatura para os itens");
            }

            $parcelasOrcamento = new ParcelasOrcamento();
            $parcelasOrcamentoVO->codparcelaorcamento = $parcelasOrcamento->inserirDadosAMF()->proximocodigo;

            if ($parcelasOrcamentoVO->codparcelaorcamento == 0) {
                throw new SequenceException("Nao foi gerado codigo sequencial para titulos do faturamento");
            }

            //$parcelasOrcamento -> emptyRec = false;
            $parcelasOrcamento->alterarDadosAMF($parcelasOrcamentoVO);
        }

        //********************************************
        //**** INCLUSÃO DOS TITULOS DA NOTA (Contas a receber)
        //********************************************
        for ($i = 0; $i < getCounter($arrTitulos); $i++) {

            if (!($arrTitulos[$i] instanceof ParcelasOrcamentoVO)) {
                throw new SequenceException("Os titulos enviados nao sao registros do tipo ParcelasOrcamentoVO");
            }

            $parcelasOrcamentoVO = (object) $arrTitulos[$i];

            $contasReceberVO = new ContasReceberVO();
            $contasReceberVO->codfaturamento = $dados->codfaturamento;

            if ($contasReceberVO->codfaturamento == 0) {
                throw new SequenceException("Nao foi informado o codigo da fatura para os titulos de contas a receber");
            }
            $contasReceber = new ContasReceber();
            $contasReceberVO->codcontareceber = $contasReceber->inserirDadosAMF()->proximocodigo;
            $contasReceberVO->codloja = $dados->codloja;
            $contasReceberVO->codcliente = $dados->codcliente;
            $contasReceberVO->emissao = $dados->dataemissao;
            $contasReceberVO->documento = $dados->numeronf;
            $contasReceberVO->parcela = $parcelasOrcamentoVO->numeroparcela;
            $contasReceberVO->vencimento = $parcelasOrcamentoVO->vencimento;
            $contasReceberVO->valorconta = $parcelasOrcamentoVO->valorparcela;
            $contasReceberVO->origem = 3;
            $contasReceberVO->observacoes = "Parcela gerar atraves faturamento ";

            if ($contasReceberVO->codcontareceber == 0) {
                throw new SequenceException("Nao foi gerado codigo sequencial para titulos do contas a receber");
            }

            $contasReceber->emptyRec = false;
            $contasReceber->alterarDadosAMF($contasReceberVO);

        }

        //********************************************
        //**** GRAVA CABECALHO DE NOTA
        //********************************************
        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        //********************************************
        //**** ATUALIZA PROXIMO NUMERO DE NOTA
        //********************************************
        $seriesNotasVO = new SeriesNotasVO();
        $seriesNotasVO->codserienota = $dados->codserienota;
        $seriesNotasVO->proximanota = (1 + (integer) $dados->numeronf);

        $seriesNotas = new SeriesNotas();
        $seriesNotas->emptyRec = false;
        $seriesNotas->alterarDadosAMF($seriesNotasVO);

    }

    public function insertNewBlock(FaturamentosVO $dados)
    {

        $dados->mandatoryProp(array('codloja'));

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codfaturamento)) {
            $faturamentos = new Faturamentos();
            $dados->codfaturamento = $faturamentos->inserirDadosAMF($dados)->proximocodigo;

            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(array('codfaturamento'));

        $faturamentos = new Faturamentos();
        $faturamentos->emptyRec = false;
        $faturamentos->alterarDadosAMF($dados);

        return $dados;

    }

    public function downloadFromMarketplace(FaturamentosVO $vo, GatewayMarketplaceVO $gatewayVO)
    {

        // Defini como será realizada atualiazação do saldo do produto
        $importa_nota_com_volume = $this->getValParameter("importnotatinycomvolume");

        $arr = [];

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayVO);

        $collection = new Marketplaces\collections\NotaFiscalCollection();
        $invoice = new Marketplaces\libs\Tiny\Invoice($gatewayMarketplace->get('token'));
        $notas = $invoice->getAll();

        //dd($notas);

        $limite_entradas = 1;
        $count_entradas = 0;

        if ($notas->retorno->status == "OK") {

            for ($i = 0; $i < getCounter($notas->retorno->notas_fiscais); $i++) {

                $notaResumo = $notas->retorno->notas_fiscais[$i];
                //dd($notaResumo);

                // Verifica se existe a nota (pela referência)
                $faturamentosVO = new FaturamentosVO();
                $faturamentosVO->idexterno = $notaResumo->nota_fiscal->id;

                $faturamentosModel = new Faturamentos();
                $faturamentosModel->listarDadosAMF($faturamentosVO);

                // Se não existe, puxa todos os dados da nota
                if (getCounter($faturamentosModel->result) == 0) {

                    $nota = $invoice->getOne($notaResumo->nota_fiscal->id);

                    //dd($nota);

                    if ($nota->retorno->status == "OK") {

                        // importa somente se houver informção de volume no sistema
                        // meblo utiliza assim mas chcic charm não.
                        if ($importa_nota_com_volume == 'S') {
                            // Salta faturamentos que não possuam referências
                            if (empty($nota->retorno->nota_fiscal->numero_volumes)) {
                                continue;
                            }
                        }

                        $notaAdapter = new Marketplaces\adapters\NotaFiscalAdapter();
                        $nota = $notaAdapter->fromTiny($nota);
                        $collection->adicionar($nota);

                        // salta for do laço, caso ultrapasse o limite de entradas.
                        if (($count_entradas + 1) >= $limite_entradas) {
                            break;
                        }

                        $count_entradas++;

                    } else {
                        throw new SequenceException($invoice->checkErrorsAPI($nota->retorno));
                    }
                }
            }

        } else {
            throw new SequenceException($invoice->checkErrorsAPI($notas->retorno));
        }

        $arrNotas = $collection->getLista();

        //dd($arrNotas);

        foreach ($arrNotas as $item) {
            $this->insertNewFaturamentoFromMarketplace($item, $gatewayMarketplace);
        }

    }

    public function insertNewFaturamentoFromMarketplace(Marketplaces\models\NotaFiscal $item, GatewayMarketplace $gatewayMarketplace)
    {

        // Defini como será realizada atualiazação do saldo do produto
        $importa_saldo_produto = $this->getValParameter("importasaldoproduto");

        /**
         * Inicia bloco de transação
         */
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // Verificar se existe o cadastro (pelo Documento)
        $documentosVO = new DocumentosVO();
        $documentosVO->numerodocumento = $item->getCliente()->getNumeroDocumento();

        $documentosModel = new Documentos();
        $documentosModel->listarPorNumerDocumento($documentosVO);

        if (empty($documentosModel->result)) {
            // Insere o cadastro
            $cadastrosVO = new CadastrosVO();
            $cadastrosVO->codloja = $gatewayMarketplace->get("codloja");
            $cadastrosVO->nome = $item->getCliente()->getNome();
            $cadastrosVO->fantasia = $cadastrosVO->nome;
            $cadastrosVO->origem = Cadastros::ORIGEM_MARKETPLACE;
            $cadastrosVO->tipocadastro = Cadastros::TIPO_CADASTRO_CLIENTE;
            $cadastrosVO->datacadastro = $this->getCurrentDate();

            if ($item->getCliente()->getTipoDocumento() == 'CPF') {
                $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_FISICA;
            } else {
                $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_JURIDICA;
            }

            $cadastrosModel = new Cadastros();
            $cadastrosVO = $cadastrosModel->insertNewBlock($cadastrosVO);

            // Insere o documento
            $documentosVO = new DocumentosVO();
            $documentosVO->codcadastro = $cadastrosVO->codcadastro;
            $documentosVO->numerodocumento = $item->getCliente()->getNumeroDocumento();

            if ($item->getCliente()->getTipoDocumento() == 'CPF') {
                $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CPF;
            } else {
                $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CNPJ;
            }

            $documentosModel = new Documentos();
            $documentosModel->insertNewDocumento($documentosVO);

            // Insere a forma de contato
            $formasContatosVO = new FormasContatosVO();
            $formasContatosVO->codcadastro = $cadastrosVO->codcadastro;
            $formasContatosVO->tipocontato = FormasContatos::TIPO_CONTATO_PARTICULAR;
            $formasContatosVO->telefone = $item->getCliente()->getTelefone();

            if (strlen($item->getCliente()->getEmail()) > 50) {
                $formasContatosVO->email = substr($item->getCliente()->getEmail(), 0, 50);
                $formasContatosVO->emailnfe = substr($item->getCliente()->getEmail(), 0, 50);
            } else {
                $formasContatosVO->email = $item->getCliente()->getEmail();
                $formasContatosVO->emailnfe = $item->getCliente()->getEmail();
            }

            $formasContatosModel = new FormasContatos();
            $formasContatosModel->insertNewFormaContato($formasContatosVO);

            /**
             * Fase validação do endereço
             */
            // Consulta / Insere cidade
            $cidadesVO = new CidadesVO();
            $cidadesVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getCidade());
            $cidadesVO->siglaestado = $item->getEndereco()->getEstado();

            if (!empty($cidadesVO->descricao) && !empty($cidadesVO->siglaestado)) {

                $cidadesModel = new Cidades();
                $cidadesModel->consultaPorNome($cidadesVO);

                if (empty($cidadesModel->result)) {
                    $cidadesVO = new CidadesVO();
                    $cidadesVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getCidade());
                    $cidadesVO->siglaestado = TrataCaracteres::scapes($item->getEndereco()->getEstado());
                    $cidadesModel = new Cidades();
                    $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);
                } else {
                    $cidadesVO->codcidade = $cidadesModel->get("codcidade");
                }

            }

            $bairrosVO = new BairrosVO();
            $bairrosVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getBairro());

            if (!empty($bairrosVO->descricao)) {

                $bairros = new Bairros();
                $bairros->getAll($bairrosVO);

                if (empty($bairros->result)) {
                    $bairrosVO = new BairrosVO();
                    $bairrosVO->descricao = $item->getEndereco()->getBairro();
                    $bairrosModel = new Bairros();
                    $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);
                } else {
                    $bairrosVO->codbairro = $bairros->get("codbairro");
                }
            }

            $enderecosVO = new EnderecosVO();
            $enderecosVO->codcadastro = $cadastrosVO->codcadastro;
            $enderecosVO->tipoimovel = 1;
            $enderecosVO->endereco = TrataCaracteres::scapes($item->getEndereco()->getEndereco());
            $enderecosVO->numero = $item->getEndereco()->getNumero();
            $enderecosVO->complemento = TrataCaracteres::scapes($item->getEndereco()->getComplemento());
            $enderecosVO->cep = $item->getEndereco()->getCep();
            $enderecosVO->codpais = $this->row("paises", "descricao", $item->getEndereco()->getPais())->get("codpais");
            $enderecosVO->codestado = $this->row("estados", "sigla", $item->getEndereco()->getEstado(), false)->get("codestado");

            $enderecosVO->codcidade = $cidadesVO->codcidade;
            $enderecosVO->adicional1 = TrataCaracteres::scapes($item->getEndereco()->getCidade());

            $enderecosVO->codbairro = $bairrosVO->codbairro;
            $enderecosVO->adicional2 = TrataCaracteres::scapes($item->getEndereco()->getBairro());

            $enderecosModel = new Enderecos();
            $enderecos = $enderecosModel->insertNewEndereco($enderecosVO);

        } else {

            // Atualiza o cadastro
            $cadastrosVO = new CadastrosVO();
            $cadastrosVO->codcadastro = $documentosModel->get('codcadastro');
            $cadastrosVO->codloja = $gatewayMarketplace->get("codloja");
            $cadastrosVO->nome = $item->getCliente()->getNome();
            $cadastrosVO->fantasia = $cadastrosVO->nome;
            $cadastrosVO->origem = Cadastros::ORIGEM_MARKETPLACE;
            $cadastrosVO->tipocadastro = Cadastros::TIPO_CADASTRO_CLIENTE;
            $cadastrosVO->datacadastro = $this->getCurrentDate();

            if ($item->getCliente()->getTipoDocumento() == 'CPF') {
                $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_FISICA;
            } else {
                $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_JURIDICA;
            }

            $cadastrosModel = new Cadastros();
            $cadastrosVO = $cadastrosModel->insertNewBlock($cadastrosVO);

            // Atualiza o documento
            $documentosVO = new DocumentosVO();
            $documentosVO->coddocumento = $documentosModel->get('coddocumento');
            $documentosVO->codcadastro = $cadastrosVO->codcadastro;
            $documentosVO->numerodocumento = $item->getCliente()->getNumeroDocumento();

            if ($item->getCliente()->getTipoDocumento() == 'CPF') {
                $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CPF;
            } else {
                $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CNPJ;
            }

            $documentosModel = new Documentos();
            $documentosModel->insertNewDocumento($documentosVO);

            // Obtém a forma para atualizar
            $formasContatosVO = new FormasContatosVO();
            $formasContatosVO->codcadastro = $cadastrosVO->codcadastro;
            $formasContatosModel = new FormasContatos();
            $formasContatosModel->listarDadosAMF($formasContatosVO);

            // Atualiza a forma de contato
            $formasContatosVO = new FormasContatosVO();
            $formasContatosVO->codformacadastro = $formasContatosModel->get('codformacadastro');
            $formasContatosVO->tipocontato = FormasContatos::TIPO_CONTATO_PARTICULAR;
            $formasContatosVO->telefone = $item->getCliente()->getTelefone();
            $formasContatosVO->codcadastro = $cadastrosVO->codcadastro;

            if (strlen($item->getCliente()->getEmail()) > 50) {
                $formasContatosVO->email = substr($item->getCliente()->getEmail(), 0, 50);
                $formasContatosVO->emailnfe = substr($item->getCliente()->getEmail(), 0, 50);
            } else {
                $formasContatosVO->email = $item->getCliente()->getEmail();
                $formasContatosVO->emailnfe = $item->getCliente()->getEmail();
            }

            $formasContatosModel = new FormasContatos();
            $formasContatosModel->insertNewFormaContato($formasContatosVO);

            $enderecosVO = new EnderecosVO();
            $enderecosModel = new Enderecos();

            // Se for endereço individualizado, atualiza
            if ($this->getValParamForceFalse("cadastroenderecoindividual")) {

                // Obtém o primeiro indice de endereço para utilizar
                $enderecosVO = new EnderecosVO();
                $enderecosVO->codcadastro = $cadastrosVO->codcadastro;
                $enderecosModel->listarDadosAMF($enderecosVO);

            } else {

                $enderecosVO = new EnderecosVO();
                $enderecosVO->endereco = TrataCaracteres::scapes($item->getEndereco()->getEndereco());
                $enderecosVO->numero = $item->getEndereco()->getNumero();
                $enderecosVO->complemento = TrataCaracteres::scapes($item->getEndereco()->getComplemento());
                $enderecosVO->cep = $item->getEndereco()->getCep();
                $enderecosVO->codcadastro = $cadastrosVO->codcadastro;

                $enderecosModel = new Enderecos();
                $enderecosModel->checkEnderecoPorConjuntoDados($enderecosVO);

            }

            $enderecosVO->codendereco = $enderecosModel->get("codendereco");

            /**
             * Fase validação do endereço
             */
            // Consulta / Insere cidade
            $cidadesVO = new CidadesVO();
            $cidadesVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getCidade());
            $cidadesVO->siglaestado = $item->getEndereco()->getEstado();

            if (!empty($cidadesVO->descricao) && !empty($cidadesVO->siglaestado)) {

                $cidadesModel = new Cidades();
                $cidadesModel->consultaPorNome($cidadesVO);

                if (empty($cidadesModel->result)) {
                    $cidadesVO = new CidadesVO();
                    $cidadesVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getCidade());
                    $cidadesVO->siglaestado = TrataCaracteres::scapes($item->getEndereco()->getEstado());
                    $cidadesModel = new Cidades();
                    $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);
                } else {
                    $cidadesVO->codcidade = $cidadesModel->get("codcidade");
                }

            }

            $bairrosVO = new BairrosVO();
            $bairrosVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getBairro());

            if (!empty($bairrosVO->descricao)) {

                $bairros = new Bairros();
                $bairros->getAll($bairrosVO);

                if (empty($bairros->result)) {
                    $bairrosVO = new BairrosVO();
                    $bairrosVO->descricao = $item->getEndereco()->getBairro();
                    $bairrosModel = new Bairros();
                    $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);
                } else {
                    $bairrosVO->codbairro = $bairros->get("codbairro");
                }
            }

            $enderecosVO = new EnderecosVO();
            $enderecosVO->codcadastro = $cadastrosVO->codcadastro;
            $enderecosVO->tipoimovel = 1;
            $enderecosVO->principal = true;
            $enderecosVO->endereco = TrataCaracteres::scapes($item->getEndereco()->getEndereco());
            $enderecosVO->numero = $item->getEndereco()->getNumero();
            $enderecosVO->complemento = TrataCaracteres::scapes($item->getEndereco()->getComplemento());
            $enderecosVO->cep = $item->getEndereco()->getCep();
            $enderecosVO->codpais = $this->row("paises", "descricao", $item->getEndereco()->getPais())->get("codpais");
            $enderecosVO->codestado = $this->row("estados", "sigla", $item->getEndereco()->getEstado(), false)->get("codestado");

            $enderecosVO->codcidade = $cidadesVO->codcidade;
            $enderecosVO->adicional1 = $item->getEndereco()->getCidade();

            $enderecosVO->codbairro = $bairrosVO->codbairro;
            $enderecosVO->adicional2 = $item->getEndereco()->getBairro();

            $enderecosModel = new Enderecos();
            $enderecos = $enderecosModel->insertNewEndereco($enderecosVO);

        }

        // Cria o faturamento
        $faturamentosVO = new FaturamentosVO();
        $faturamentosVO->codloja = $gatewayMarketplace->get("codloja");
        $faturamentosVO->idexterno = $item->getId();
        $faturamentosVO->numeronf = $item->getNumero();
        $faturamentosVO->referencia = $item->getReferencia();
        $faturamentosVO->dataemissao = $item->getDataEmissao();
        $faturamentosVO->datasaida = $item->getDataSaida();
        $faturamentosVO->horasaida = $item->getHoraSaida();
        $faturamentosVO->tiponota = $item->getTipo();
        $faturamentosVO->finalidadeemissao = Faturamentos::FINALIDADE_EMISSAO_NORMAL;
        $faturamentosVO->naturezaoperacao = $item->getNaturezaOperacao();
        $faturamentosVO->chaveacessonfe = $item->getChaveAcesso();
        $faturamentosVO->serie = $item->getSerie();
        $faturamentosVO->valortotalproduto = $item->getTotais()->getValorProdutos();
        $faturamentosVO->valorfrete = $item->getTotais()->getValorFrete();
        $faturamentosVO->valorseguro = $item->getTotais()->getValorSeguro();
        $faturamentosVO->valordespesa = $item->getTotais()->getValorOutros();
        $faturamentosVO->valorbasecalculoicms = $item->getTotais()->getBaseIcms();
        $faturamentosVO->valoricms = $item->getTotais()->getValorIcms();
        $faturamentosVO->valorbasecalculoicmssub = $item->getTotais()->getBaseIcmsSt();
        $faturamentosVO->valoricmssub = $item->getTotais()->getValorIcmsSt();
        $faturamentosVO->valortotalipi = $item->getTotais()->getValoripi();
        $faturamentosVO->valordesconto = $item->getTotais()->getValorDesconto();
        $faturamentosVO->valortotalnota = $item->getTotais()->getValorTotalComDesconto();
        $faturamentosVO->codcliente = $cadastrosVO->codcadastro;
        $faturamentosVO->codendereco = $enderecos->codendereco;

        $codtransportadora = null;

        if (!empty($item->cnpjTransportadora)) {
            // Verificar se existe a transportadora (pelo CNPJ)
            $transportadoraVO = new FornecedoresVO();
            $transportadoraVO->cnpj = $item->cnpjTransportadora;

            $transportadoraModel = new Fornecedores();
            $transportadoraModel->getAll($transportadoraVO);

            if (!empty($transportadoraModel->result)) {
                $transportadoraVO = new FornecedoresVO();
                $transportadoraVO->codfornecedor = $transportadoraModel->get('codfornecedor');
            }

            $transportadoraVO->razao = $item->nomeTransportadora;
            $transportadoraVO->fantasia = $item->nomeTransportadora;
            $transportadoraVO->cnpj = $item->cnpjTransportadora;
            $transportadoraVO->endereco = $item->enderecoTransportadora;
            $transportadoraVO->transportadora = 't';

            $cidadesVO = new CidadesVO();
            $cidadesVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getCidade());
            $cidadesVO->siglaestado = $item->getEndereco()->getEstado();

            if (!empty($cidadesVO->descricao) && !empty($cidadesVO->siglaestado)) {

                $cidadesModel = new Cidades();
                $cidadesModel->consultaPorNome($cidadesVO);

                if (empty($cidadesModel->result)) {
                    $cidadesVO = new CidadesVO();
                    $cidadesVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getCidade());
                    $cidadesVO->siglaestado = TrataCaracteres::scapes($item->getEndereco()->getEstado());
                    $cidadesModel = new Cidades();
                    $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);
                } else {
                    $cidadesVO->codcidade = $cidadesModel->get("codcidade");
                }

                $transportadoraVO->codcidade = $cidadesVO->codcidade;

            }

            $bairrosVO = new BairrosVO();
            $bairrosVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getBairro());

            if (!empty($bairrosVO->descricao)) {

                $bairros = new Bairros();
                $bairros->getAll($bairrosVO);

                if (empty($bairros->result)) {
                    $bairrosVO = new BairrosVO();
                    $bairrosVO->descricao = $item->getEndereco()->getBairro();
                    $bairrosModel = new Bairros();
                    $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);
                } else {
                    $bairrosVO->codbairro = $bairros->get("codbairro");
                }
                $transportadoraVO->codbairro = $bairrosVO->codbairro;

            }

            $transportadoraModel = new Fornecedores();
            $transportadoraModel->forceFieldsEmpty(false);
            $transportadoraVO = $transportadoraModel->insertNewBlock($transportadoraVO);

            // Info Transportadora
            $faturamentosVO->codtransportadora = $transportadoraVO->codfornecedor;
            $faturamentosVO->codestadotransportadora = $transportadoraVO->codestado;
            $faturamentosVO->enderecotransportadora = $transportadoraVO->endereco;
            $faturamentosVO->codcidadetransportadora = $transportadoraVO->codcidade;
            $faturamentosVO->cnpjtransportadora = $transportadoraVO->codcidade;
        }

        if (empty($faturamentosVO->chaveacessonfe)) {
            throw new SequenceException("Chave de acesso não localizada na API de importação para NF {$faturamentosVO->numeronf}");
        }

        // XML
        $xmlInvoice = new Marketplaces\libs\Tiny\Invoice($gatewayMarketplace->get('token'));
        $xmlNota = $xmlInvoice->getXml($item->getId());
        $faturamentosVO->xmlnota = $xmlNota;

        $modelFaturamentos = new Faturamentos();
        $faturamentosVO = $modelFaturamentos->insertNewBlock($faturamentosVO);

        $arrItens = $item->getItens()->getLista();

        // Percorre os itens
        foreach ($arrItens as $itemNota) {
            // Inicializa as variáveis auxiliares
            $infoProduto = null;
            $codfornecedor = 0;

            // Consulta as informações do produto
            $product = new Marketplaces\libs\Tiny\Product($gatewayMarketplace->get('token'));

            $produto = $product->getOne($itemNota->getId());

            if ($produto->retorno->status == "OK") {
                $infoProduto = $produto->retorno->produto;
                $codfornecedor = $produto->retorno->produto->id_fornecedor;
            } else {
                throw new SequenceException($product->checkErrorsAPI($produto->retorno));
            }

            if (!empty($codfornecedor)) {

                // Consulta as informações do fornecedor
                $contact = new Marketplaces\libs\Tiny\Contact($gatewayMarketplace->get('token'));
                $fornecedor = $contact->getOne($codfornecedor);

                if ($fornecedor->retorno->status == "OK") {

                    $infoFornecedor = $fornecedor->retorno->contato;

                    // Verifica se existe o fornecedor cadastrado (pelo id)
                    $fornecedoresVO = new FornecedoresVO();
                    $fornecedoresVO->idexterno = $infoFornecedor->id;

                    $fornecedoresModel = new Fornecedores();
                    $fornecedoresModel->getAll($fornecedoresVO);

                    if (empty($fornecedoresModel->result)) {

                        // Verifica se existe o fornecedor cadastrado (pelo cnpj)
                        $fornecedoresVO = new FornecedoresVO();
                        $fornecedoresVO->cnpj = $infoFornecedor->cpf_cnpj;

                        $fornecedoresModel = new Fornecedores();
                        $fornecedoresModel->getAll($fornecedoresVO);
                    }

                    if (!empty($fornecedoresModel->result)) {
                        $fornecedoresVO->codfornecedor = $fornecedoresModel->get('codfornecedor');
                    }

                    // Insere
                    $fornecedoresVO->idexterno = $infoFornecedor->codigo;
                    $fornecedoresVO->razao = $infoFornecedor->nome;
                    $fornecedoresVO->fantasia = $infoFornecedor->fantasia;
                    $fornecedoresVO->cnpj = $infoFornecedor->cpf_cnpj;
                    $fornecedoresVO->ie = $infoFornecedor->ie . $infoFornecedor->rg;
                    $fornecedoresVO->endereco = $infoFornecedor->endereco;
                    $fornecedoresVO->numero = $infoFornecedor->numero;
                    $fornecedoresVO->complemento = $infoFornecedor->complemento;
                    $fornecedoresVO->cep = $infoFornecedor->cep;
                    $fornecedoresVO->email = $infoFornecedor->email;
                    $fornecedoresVO->fone = $infoFornecedor->fone;
                    $fornecedoresVO->cel = $infoFornecedor->celular;
                    $fornecedoresVO->fornecedor = 't';
                    $fornecedoresVO->observacoes = $infoFornecedor->site . "\n";

                    $cidadesVO = new CidadesVO();
                    $cidadesVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getCidade());
                    $cidadesVO->siglaestado = $item->getEndereco()->getEstado();

                    if (!empty($cidadesVO->descricao) && !empty($cidadesVO->siglaestado)) {

                        $cidadesModel = new Cidades();
                        $cidadesModel->consultaPorNome($cidadesVO);

                        if (empty($cidadesModel->result)) {
                            $cidadesVO = new CidadesVO();
                            $cidadesVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getCidade());
                            $cidadesVO->siglaestado = TrataCaracteres::scapes($item->getEndereco()->getEstado());
                            $cidadesModel = new Cidades();
                            $cidadesVO = $cidadesModel->insertNewBlock($cidadesVO);
                        } else {
                            $cidadesVO->codcidade = $cidadesModel->get("codcidade");
                        }

                        $fornecedoresVO->codcidade = $cidadesVO->codcidade;

                    }

                    $bairrosVO = new BairrosVO();
                    $bairrosVO->descricao = TrataCaracteres::scapes($item->getEndereco()->getBairro());

                    if (!empty($bairrosVO->descricao)) {

                        $bairros = new Bairros();
                        $bairros->getAll($bairrosVO);

                        if (empty($bairros->result)) {
                            $bairrosVO = new BairrosVO();
                            $bairrosVO->descricao = $item->getEndereco()->getBairro();
                            $bairrosModel = new Bairros();
                            $bairrosVO = $bairrosModel->insertNewBlock($bairrosVO);
                        } else {
                            $bairrosVO->codbairro = $bairros->get("codbairro");
                        }

                        $fornecedoresVO->codbairro = $bairrosVO->codbairro;

                    }

                    $fornecedoresModel = new Fornecedores();
                    $fornecedoresModel->forceFieldsEmpty(false);
                    $codfornecedor = $fornecedoresModel->insertNewBlock($fornecedoresVO)->codfornecedor;

                } else {
                    throw new SequenceException($contact->checkErrorsAPI($fornecedor->retorno));
                }
            }

            // havendo fornecedor padrão, descarta a consulta na API
            if ($this->getValParameter("forcefornpadraoimportpedvend") == 'S') {
                $codfornecedor = $this->getValParameter("fornpadraoprod");
            }

            // Verifica se existe o produto cadastrado (pela referência)
            // Consulta pelo id
            $produtosVO = new ProdutosVO();
            $produtosVO->idexterno = $itemNota->getId();
            $produtosVO->codloja = $faturamentosVO->codloja;

            $produtosModel = new Produtos();
            $produtosModel->listarDadosAMF($produtosVO);

            if (getCounter($produtosModel->result) == 0) {

                // consulta pelo SKU, caso não hava ID no banco
                $produtosVO = new ProdutosVO();
                $produtosVO->sku = $infoProduto->codigo;
                $produtosVO->codloja = $faturamentosVO->codloja;

                $produtosModel = new Produtos();
                $produtosModel->listarDadosAMF($produtosVO);

            }

            if (!empty($produtosModel->result)) {

                // Atualiza
                $produtosVO = $this->createVoProdutosTiny($itemNota, $infoProduto, $gatewayMarketplace->get("codloja"), $codfornecedor);
                $produtosVO->codproduto = $produtosModel->get('codproduto');
                $produtosModel = new Produtos();
                $produtosVO = $produtosModel->insertNewBlock($produtosVO);

                if ($importa_saldo_produto == 'alteracao_produto') {
                    $this->importacaoSaldoProdutoTiny($itemNota, $gatewayMarketplace, $produtosVO, $item);
                }

            } else {

                // Insere
                $produtosModel = new Produtos();
                $produtosVO = $produtosModel->insertNewBlock($this->createVoProdutosTiny($itemNota, $infoProduto, $gatewayMarketplace->get("codloja"), $codfornecedor));

                if ($importa_saldo_produto == 'novo_produto') {
                    $this->importacaoSaldoProdutoTiny($itemNota, $gatewayMarketplace, $produtosVO, $item);
                }

            }

            // cada_pedido
            if ($importa_saldo_produto == 'cada_pedido') {
                $this->importacaoSaldoProdutoTiny($itemNota, $gatewayMarketplace, $produtosVO, $item);
            }

            // Verifica se existe CFOP
            $cfopVO = new CfopsVO();
            $cfopVO->cfop = $itemNota->getCfop();
            $cfopModel = new Cfops();
            $cfopModel->listarDadosAMF($cfopVO);

            if (!empty($cfopModel->result)) {
                // Atualiza
                $cfopVO = new CfopsVO();
                $cfopVO->codcfop = $cfopModel->get('codcfop');
                $cfopVO->cfop = $itemNota->getCfop();
                $cfopVO->descricao = $itemNota->getNaturezaOperacao();
                $cfopVO->tipo = $item->getTipo();

                $cfopModel = new Cfops();
                $codcfop = $cfopModel->insertNewCfop($cfopVO);
            } else {
                // Insere
                $cfopVO = new CfopsVO();
                $cfopVO->cfop = $itemNota->getCfop();
                $cfopVO->descricao = $itemNota->getNaturezaOperacao();
                $cfopVO->tipo = $item->getTipo();

                $cfopModel = new Cfops();
                $codcfop = $cfopModel->insertNewCfop($cfopVO);
            }

            // Verifica se existe NCM
            $ncmVO = new NcmsVO();
            $ncmVO->ncm = $itemNota->getNcm();
            $ncmModel = new Ncms();
            $ncmModel->listarDadosAMF($ncmVO);

            if (!empty($ncmModel->result)) {
                // Atualiza
                $ncmVO = new NcmsVO();
                $ncmVO->codncm = $ncmModel->get('codncm');
                $ncmVO->ncm = $itemNota->getNcm();
                $ncmVO->descricao = $ncmModel->get('descricao');

                $ncmModel = new Ncms();
                $codncm = $ncmModel->insertNewNcms($ncmVO);
            } else {
                // Insere
                $ncmVO = new NcmsVO();
                $ncmVO->ncm = $itemNota->getNcm();
                $ncmVO->descricao = $itemNota->getNcm();

                $ncmModel = new Ncms();
                $codncm = $ncmModel->insertNewNcms($ncmVO);
            }

            $produtosFaturamentosVO = new ProdutosFaturamentosVO();
            $produtosFaturamentosVO->codfaturamento = $faturamentosVO->codfaturamento;
            $produtosFaturamentosVO->codproduto = $produtosVO->codproduto;
            $produtosFaturamentosVO->quantidade = $itemNota->getQuantidade();
            $produtosFaturamentosVO->valorunitario = $itemNota->getValorUnitario();
            $produtosFaturamentosVO->valortotal = $itemNota->getValorTotal();
            $produtosFaturamentosVO->valortotalfinal = $itemNota->getValorTotal();
            $produtosFaturamentosVO->codncm = $codncm;
            $produtosFaturamentosVO->codcfop = $codcfop;

            $modelProdutosFaturamentos = new ProdutosFaturamentos();
            $produtosFaturamentosVO = $modelProdutosFaturamentos->insertNewBlock($produtosFaturamentosVO);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
    }

    public function importacaoSaldoProdutoTiny($itemNota, $gatewayMarketplace, $produtosVO, $item)
    {

        // Busca estoque na API
        $stock = (new Marketplaces\libs\Tiny\Stock($gatewayMarketplace->get('token')))->getOne($itemNota->getId());

        if ($stock->retorno->status == "OK") {

            if (!empty($stock->retorno->produto)) {

                // injeta novo saldo no produto

                // injeta novo saldo deduzindo o saldoReservado
                // Chic Charm trabalha assim
                $saldoEstoque = (float) ($stock->retorno->produto->saldo - $stock->retorno->produto->saldoReservado);

                // Movimenta o saldo somente se o saldo da Tiny for diferente do saldo atual.
                if ($saldoEstoque != (float) $this->row("produtos", "codproduto", $produtosVO->codproduto)->get("saldoestoquevirtual")) {

                    // dd($saldoEstoque, (float) $this->row("produtos", "codproduto", $produtosVO->codproduto)->get("saldoestoquevirtual"));

                    $this->movimentarEstoqueVirtualBalanco(
                        $produtosVO->codproduto,
                        $saldoEstoque,
                        Estoques::ORIGEM_ACERTO_ESTOQUE,
                        "Movimento de balanço de produto por importação de Notas Fiscais  ref: {$item->getNumero()}.",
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
        $produtosVO->tipo = Produtos::TIPO_PADRAO;
        $produtosVO->un = Produtos::UN_UN;
        $produtosVO->controlaestq = true;
        $produtosVO->permitestqneg = true;

        if (!is_null($infoProduto)) {

            $produtosVO->referencia = $infoProduto->codigo;
            $produtosVO->sku = $infoProduto->codigo;
            $produtosVO->descricao = $infoProduto->nome;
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

    public function excluir(FaturamentosVO $dados)
    {
        $dados->mandatoryProp(array("codfaturamento"));

        $faturamento = $this->row("faturamentos", "codfaturamento", $dados->codfaturamento);

        $dados->numeronf = $faturamento->get("numeronf");
        $dados->serie = $faturamento->get("serie");
        $dados->codloja = $faturamento->get("codloja");
        $dados->codfaturamento = $faturamento->get("codfaturamento");
        $dados->chaveacessonfe = $faturamento->get("chaveacessonfe");

        $this->deletarDadosAMF($dados);
    }

    public function deletarDadosAMF(FaturamentosVO $dados)
    {

        if (empty($dados->numeronf)) {
            throw new SequenceException("Nao informado numero de nota fiscal");
        }

        if (empty($dados->serie)) {
            throw new SequenceException("Nao informado Serie da nota fiscal {$dados->numeronf} ");
        }

        if (empty($dados->codloja)) {
            throw new SequenceException("nao informado Loja da nota fiscal {$dados->numeronf}");
        }

        if (empty($dados->codfaturamento)) {
            throw new SequenceException("Nao informado codigo do faturamento da nota fiscal {$dados->numeronf}");
        }

        // if (!empty($dados->chaveacessonfe)) {
        //     throw new SequenceException("Esta nota foi {$dados->numeronf} transmitida e não pode ser excluída. Tente transmitir o cancelamento no SPED.");
        // }

        $arr = $this->getExistentNumber($dados);

        if (getCounter($arr) > 0) {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $obQuery = new QueryManager();
            $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('faturamentos')}
                                WHERE codfaturamento = {$dados->codfaturamento} ");

            // exclusao de SPEDNFE
            $spedNfeVO = new SpedNfeVO();
            $spedNfeVO->numeronf = $dados->numeronf;
            $spedNfeVO->serie = $dados->serie;
            $spedNfeVO->codloja = $dados->codloja;

            $spedNfe = new SpedNfe();
            $spedNfe->deletaSped($spedNfeVO);

            // exclusao de contas a receber
            $contasReceberVO = new ContasReceberVO();
            $contasReceberVO->codfaturamento = $dados->codfaturamento;
            $contasReceberVO->codloja = $dados->codloja;
            $contasReceberVO->documento = $dados->numeronf;
            $contasReceberVO->origem = 3;

            $contasReceber = new ContasReceber();
            // $contasReceber->deletarContasGerarFaturamento($contasReceberVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        }
    }

    public function toggleInativar(FaturamentosVO $dados)
    {
        $dados->mandatoryProp(["codfaturamento", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("faturamentos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codfaturamento", $dados->codfaturamento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(FaturamentosVO $dados = null) {
        $this->sql = " SELECT count(f.*), sum(f.valortotalnota) AS valortotalnotatotal FROM {$this->getSchema('faturamentos')} f WHERE f.reciclar = false ";

        if (!empty($dados->idexterno)) {
            $this->sql .= " AND f.idexterno = '{$dados->idexterno}'";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND f.referencia = '{$dados->referencia}'";
        }

        if (!empty($dados->codfaturamento)) {
            $this->sql .= " AND f.codfaturamento = {$dados->codfaturamento}";
        }

        if (!empty($dados->numeronf)) {
            $this->sql .= " AND f.numeronf = {$dados->numeronf}";
        }

        if (!empty($dados->codcontrato)) {
            $this->sql .= " AND f.codcontrato = {$dados->codcontrato}";
        }

        if (!empty($dados->codprojeto)) {
            $this->sql .= " AND f.codprojeto = {$dados->codprojeto}";
        }

        if (!empty($dados->codpedido)) {
            $this->sql .= " AND f.codpedido = {$dados->codpedido}";
        }

        if (!empty($dados->tiponota)) {
            $this->sql .= " AND f.tiponota = {$dados->tiponota}";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND f.codcliente = {$dados->codcliente}";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND f.codloja = {$dados->codloja}";
        }

        if (!empty($dados->finalidadeemissao)) {
            $this->sql .= " AND f.finalidadeemissao = {$dados->finalidadeemissao}";
        }

        if (!empty($dados->chaveacessonfe)) {
            $this->sql .= " AND f.chaveacessonfe = {$dados->chaveacessonfe}";
        }

        if (!empty($dados->emissaoinicial)) {
            $this->sql .= " AND f.dataemissao >= '{$dados->emissaoinicial}'";
        }

        if (!empty($dados->emissaofinal)) {
            $this->sql .= " AND f.dataemissao <= '{$dados->emissaofinal}'";
        }

        if (!empty($dados->datasaidainicial)) {
            $this->sql .= " AND f.datasaida >= '{$dados->datasaidainicial}'";
        }

        if (!empty($dados->datasaidafinal)) {
            $this->sql .= " AND f.datasaida <= '{$dados->datasaidafinal}'";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND f.codloja = {$dados->codloja}";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND f.codcliente = {$dados->codcliente}";
        }

        if (!empty($dados->codtransportadora)) {
            $this->sql .= " AND f.codtransportadora = {$dados->codtransportadora}";
        }

        if (!empty($dados->digitoverificadornfe)) {
            $this->sql .= " AND f.digitoverificadornfe = '{$dados->digitoverificadornfe}'";
        }

        if (!empty($dados->chaveacessonfe)) {
            $this->sql .= " AND f.chaveacessonfe = '{$dados->chaveacessonfe}'";
        }

        if (!empty($dados->serie)) {
            $this->sql .= " AND f.serie = {$dados->serie}";
        }

        if (!empty($dados->modelo)) {
            $this->sql .= " AND f.modelo = '{$dados->modelo}'";
        }

        if (!empty($dados->protocolonfe)) {
            $this->sql .= " AND f.protocolonfe = '{$dados->protocolonfe}'";
        }

        if (!empty($dados->ambientenfe)) {
            $this->sql .= " AND f.ambientenfe = {$dados->ambientenfe}";
        }

        if (!empty($dados->cancelado)) {
            $this->sql .= " AND f.cancelado = {$dados->cancelado}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function exportToMarketplace(FaturamentosVO $dados, GatewayMarketplaceVO $gatewayMarketplaceVO)
    {

        $dados->mandatoryProp(array("codfaturamento"));

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // Obtem o faturamento
        $faturamentos = new Faturamentos();
        $faturamentos->listarDadosAMF($dados);

        // Obtem os itens
        $produtosFaturamentoVO = new ProdutosFaturamentosVO();
        $produtosFaturamentoVO->codfaturamento = $faturamentos->get("codfaturamento");
        $produtosFaturamento = new ProdutosFaturamentos();
        $produtosFaturamento->listarDadosAMF($produtosFaturamentoVO);

        // Obtem o cliente
        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $faturamentos->get("codcliente");
        $cadastros = new Cadastros();
        $cadastros->listarDadosAMF($cadastrosVO);

        // Obtem o endereço da nota
        $enderecosVO = new EnderecosVO();
        $enderecosVO->codendereco = $faturamentos->get("codendereco");
        $enderecos = new Enderecos();
        $enderecos->listarDadosAMF($enderecosVO);

        // Obtem a transportadora
        $fornecedoresVO = new FornecedoresVO();
        $fornecedoresVO->codcadastro = $faturamentos->get("codtransportadora");
        $fornecedores = new Fornecedores();
        $fornecedores->listarDadosAMF($fornecedoresVO);

        // Cria a collection com os Itens do Faturamento
        $itens = new Marketplaces\collections\NotaFiscalItemCollection();
        foreach ($produtosFaturamento->result as $item) {
            $itens->adicionar(new Marketplaces\models\NotaFiscalItem(0, $item->produto, $item->quantidade, null, $item->valorunitario, $item->valortotal, $item->ncm, $item->cfop, null));
        }

        // Cria a Model do Cliente
        $tipoCliente = ($cadastros->get("tipopessoa") == Cadastros::TIPO_PESSOA_JURIDICA) ? "Juridical" : "Physical";
        $cliente = new Marketplaces\models\Cliente(0, $cadastros->get("nome"), $tipoCliente, $cadastros->get("cpf"), $cadastros->get("fone"), $cadastros->get("email"));

        // Cria a Model do Endereço
        $endereco = new Marketplaces\models\Endereco($enderecos->get("endereco"), $enderecos->get("numero"), $enderecos->get("complemento"), $enderecos->get("descbairro"), $enderecos->get("desccidade"), $enderecos->get("descestado"), "BR", $enderecos->get("cep"), "");

        // Cria a Model da Transportadora
        $transportadora = new Marketplaces\models\Transportadora(0, $fornecedores->get("razao"), Cadastros::TIPO_PESSOA_JURIDICA, $fornecedores->get("cnpj"));
        $transportadora->setIe($fornecedores->get("ie"));

        // Cria a Model com os Totais do Faturamento
        $totais = new Marketplaces\models\NotaFiscalTotal($faturamentos->get("valortotalproduto"), $faturamentos->get("valorfrete"), $faturamentos->get("valorseguro"), null, $faturamentos->get("valorbasecalculoicms"), $faturamentos->get("valoricms"), $faturamentos->get("valorbasecalculoicmssub"), $faturamentos->get("valoricmssub"), $faturamentos->get("valortotalipi"), null, null, $faturamentos->get("valordesconto"), $faturamentos->get("valortotalnota"));

        // Cria a Model do Faturamento
        $notaFiscal = new Marketplaces\models\NotaFiscal(0, $faturamentos->get("numeronf"), $faturamentos->get("dataemissao"), null, null, $itens, $cliente, $endereco, $transportadora, $totais, null, null, null, $faturamentos->get("serie"), $faturamentos->get("chaveacessonfe"));

        // Verifica para qual API mandar
        switch ($gatewayMarketplaceVO->api) {

            case GatewayMarketplace::api_promob:
                try {
                    // Autentica na API da Promob para obter o token autenticado
                    $auth = new Marketplaces\libs\Promob\Authorization();
                    $auth_return = $auth->auth($gatewayMarketplaceVO->identifier, $gatewayMarketplaceVO->secret);

                    // Cria o adapter
                    $adapter = new Marketplaces\adapters\NotaFiscalAdapter();

                    // Cria a instância da Model
                    $dropShipping = new Marketplaces\libs\Promob\DropShipping($auth_return->access_token, $gatewayMarketplaceVO->token);

                    // Buscar o codpedidocompra
                    $pedidoComprasVO = new PedidoComprasVO();
                    $pedidoComprasVO->referencia = $faturamentos->get("referencia");
                    // $pedidoComprasVO->codcadastro = $faturamentos->get("codcliente");
                    $pedidoComprasVO->codloja = $faturamentos->get("codloja");

                    $pedidoCompras = new PedidoCompras();
                    $pedidoCompras->listarDadosAMF($pedidoComprasVO);

                    if (empty($pedidoCompras->result)) {
                        // Se não encontrou pedido de compra vinculado, dá erro
                        throw new SequenceException("O faturamento não possui um pedido de compra vinculado");
                    }

                    $statusEnvioApiVO = new StatusEnviosApiVO();
                    $statusEnvioApiVO->codpedidocompra = $pedidoCompras->get("codpedidocompra");
                    $statusEnvioApiModel = new StatusEnviosApi();
                    $statusEnvioApiModel->listarDadosAMF($statusEnvioApiVO);

                    if (empty($statusEnvioApiModel->result)) {
                        // Se não encontrou status de envio para a API vinculado, dá erro
                        throw new SequenceException("O pedido de compra vinculado ao faturamento não foi enviado para o Marketplace");
                    }

                    if (empty($statusEnvioApiModel->get("protocolo"))) {
                        // Se não encontrou protocolo no envio, dá erro
                        throw new SequenceException("O pedido de compra vinculado ao faturamento não foi enviado corretamente para o Marketplace ou não recebeu nenhum protocolo como retorno");
                    }

                    $idPedidoCompra = $statusEnvioApiModel->get("protocolo");
                    $idFile = $dropShipping->sendFile($idPedidoCompra, $idPedidoCompra . ".xml", $faturamentos->get("xmlnota"));
                    
                    // Alimentar o faturamento com o código do arquivo
                    $objNF = $adapter->toPromob($notaFiscal, $idFile);

                    // Envia o objeto
                    $id = $dropShipping->sendInvoice($idPedidoCompra, $objNF);

                    // Salva o ID na tabela de status
                    $statusEnvioApiVO = new StatusEnviosApiVO();
                    $statusEnvioApiVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                    $statusEnvioApiVO->protocolo = $id;
                    $statusEnvioApiVO->destino = $gatewayMarketplaceVO->api;
                    $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
                    $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
                    $statusEnvioApiVO->mensagem = "Enviado com sucesso";
                    $statusEnvioApiVO->status = StatusEnviosApi::status_ok;
                    $statusEnvioApiVO->codfaturamento = $faturamentos->get("codfaturamento");

                    $statusEnvioApiModel = new StatusEnviosApi();

                    // Apaga os status antidgos do faturamento (caso já tenha sido enviado mas retornou erro)
                    $statusEnvioApiModel->deleteByCodFaturamento($statusEnvioApiVO);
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
                    $statusEnvioApiVO->codfaturamento = $faturamentos->get("codfaturamento");

                    $statusEnvioApiModel = new StatusEnviosApi();

                    // Apaga os status antidgos do faturamento (caso já tenha sido enviado mas retornou erro)
                    $statusEnvioApiModel->deleteByCodFaturamento($statusEnvioApiVO);
                    $statusEnvioApiModel->insertNew($statusEnvioApiVO);

                    $obQuery = new QueryManager();
                    $obQuery->commitTransaction(__METHOD__);

                } catch (SequenceException $e) {

                    // Salva o Erro na tabela de status
                    $statusEnvioApiVO = new StatusEnviosApiVO();
                    $statusEnvioApiVO->codgatewaymarketplace = $gatewayMarketplaceVO->codgatewaymarketplace;
                    $statusEnvioApiVO->protocolo = "";
                    $statusEnvioApiVO->destino = $gatewayMarketplaceVO->api;
                    $statusEnvioApiVO->dataenvio = $this->getDate("Y-m-d");
                    $statusEnvioApiVO->horaenvio = $this->getDate("H:i:s");
                    $statusEnvioApiVO->mensagem = $e->getMessage();
                    $statusEnvioApiVO->status = StatusEnviosApi::status_erro;
                    $statusEnvioApiVO->codfaturamento = $faturamentos->get("codfaturamento");

                    $statusEnvioApiModel = new StatusEnviosApi();

                    // Apaga os status antidgos do faturamento (caso já tenha sido enviado mas retornou erro)
                    $statusEnvioApiModel->deleteByCodFaturamento($statusEnvioApiVO);
                    $statusEnvioApiModel->insertNew($statusEnvioApiVO);

                    $obQuery = new QueryManager();
                    $obQuery->commitTransaction(__METHOD__);

                }

                break;

            default:
                break;

        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function listarDadosToApi(FaturamentosVO $dados)
    {
        $this->sql = " SELECT
                        f.codfaturamento,
                        f.numeronf,
                        f.tiponota,
                        f.naturezaoperacao,
                        f.dataemissao,
                        f.datasaida,
                        f.horasaida,
                        f.codloja,
                        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = f.codloja) AS loja,
                        f.codcliente,
                        (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = f.codcliente) AS cliente,
                        f.codendereco,
                        e.endereco AS endereco,
                        e.numero AS numero,
                        e.complemento AS complemento,
                        e.cep AS cep,
                        (SELECT descricao FROM {$this->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS uf,
                        (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS uf,
                        (SELECT coalesce(descricao,e.adicional1) FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade,
                        (SELECT descricao FROM {$this->getSchema('paises')} WHERE codpais = e.codpais) AS pais,
                        (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = f.codtransportadora) AS transportadora,
                        f.cnpjtransportadora,
                        f.enderecotransportadora,
                        (SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = f.codcidadetransportadora) AS cidadetransportadora,
                        (SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = f.codestadotransportadora) AS uftransportadora,
                        (SELECT acessonf FROM {$this->getSchema('spednfe')} WHERE codfaturamento = f.codfaturamento LIMIT 1) AS linknfe,
                        f.dadosadicionais,
                        f.valorbasecalculoicms,
                        f.valoricms,
                        f.valorbasecalculoicmssub,
                        f.valoricmssub,
                        f.valortotalipi,
                        f.valordesconto,
                        f.valortotalproduto,
                        f.valorfrete,
                        f.valorseguro,
                        f.valordespesa,
                        f.valortotalnota,
                        f.serie,
                        f.chaveacessonfe,
                        f.idexterno,
                        f.referencia,
                        f.cancelado,
                        f.reciclar
                        FROM {$this->getSchema('faturamentos')} f
                        LEFT JOIN {$this->getSchema("enderecos")} e ON e.codendereco = f.codendereco
                        WHERE f.reciclar = false ";

        if (!empty($dados->idexterno)) {
            $this->sql .= " AND f.idexterno = '{$dados->idexterno}'";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND f.referencia = '{$dados->referencia}'";
        }

        if (!empty($dados->codfaturamento)) {
            $this->sql .= " AND f.codfaturamento = {$dados->codfaturamento}";
        }

        if (!empty($dados->numeronf)) {
            $this->sql .= " AND f.numeronf = {$dados->numeronf}";
        }

        if (!empty($dados->tiponota)) {
            $this->sql .= " AND f.tiponota = {$dados->tiponota}";
        }

        if (!empty($dados->emissaoinicial)) {
            $this->sql .= " AND f.dataemissao >= '{$dados->emissaoinicial}'";
        }

        if (!empty($dados->emissaofinal)) {
            $this->sql .= " AND f.dataemissao <= '{$dados->emissaofinal}'";
        }

        if (!empty($dados->datasaidainicial)) {
            $this->sql .= " AND f.datasaida >= '{$dados->datasaidainicial}'";
        }

        if (!empty($dados->datasaidafinal)) {
            $this->sql .= " AND f.datasaida <= '{$dados->datasaidafinal}'";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND f.codloja = {$dados->codloja}";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND f.codcliente = {$dados->codcliente}";
        }

        $this->sql .= " ORDER BY numeronf ASC";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function countDataToApi(FaturamentosVO $dados)
    {
        $this->sql = " SELECT count(f.codfaturamento) FROM {$this->getSchema('faturamentos')} f
                        LEFT JOIN {$this->getSchema("enderecos")} e ON e.codendereco = f.codendereco
                        WHERE f.reciclar = false ";

        if (!empty($dados->idexterno)) {
            $this->sql .= " AND f.idexterno = '{$dados->idexterno}'";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND f.referencia = '{$dados->referencia}'";
        }

        if (!empty($dados->codfaturamento)) {
            $this->sql .= " AND f.codfaturamento = {$dados->codfaturamento}";
        }

        if (!empty($dados->numeronf)) {
            $this->sql .= " AND f.numeronf = {$dados->numeronf}";
        }

        if (!empty($dados->tiponota)) {
            $this->sql .= " AND f.tiponota = {$dados->tiponota}";
        }

        if (!empty($dados->emissaoinicial)) {
            $this->sql .= " AND f.dataemissao >= '{$dados->emissaoinicial}'";
        }

        if (!empty($dados->emissaofinal)) {
            $this->sql .= " AND f.dataemissao <= '{$dados->emissaofinal}'";
        }

        if (!empty($dados->datasaidainicial)) {
            $this->sql .= " AND f.datasaida >= '{$dados->datasaidainicial}'";
        }

        if (!empty($dados->datasaidafinal)) {
            $this->sql .= " AND f.datasaida <= '{$dados->datasaidafinal}'";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND f.codloja = {$dados->codloja}";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND f.codcliente = {$dados->codcliente}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function getPreview(FaturamentosVO $vo, GatewayMarketplaceVO $gatewayMarketplaceVO)
    {
        $arrNotasPreview = [];

        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

        $order = new Marketplaces\libs\Tiny\Invoice($gatewayMarketplace->get('token'));
        $notas = $order->getPreview($vo->numeronf, $vo->emissaoinicial, $vo->emissaofinal, $vo->situacao, $vo->offset);

        if ($notas->retorno->status == "OK") {

            foreach ($notas->retorno->notas_fiscais as $nota) {

                if ($this->getBoolean($vo->dispensarfaturamentosimportados)) {

                    $tmpVO = new FaturamentosVO();
                    $tmpVO->idexterno = $nota->nota_fiscal->id;

                    if ((new Faturamentos())->countData($tmpVO)[0]->count < 1) {
                        array_push($arrNotasPreview, $nota->nota_fiscal);
                    }

                } else {
                    array_push($arrNotasPreview, $nota->nota_fiscal);
                }

            }

            return ["result" => $arrNotasPreview, "pages" => $notas->retorno->numero_paginas];

        } else {
            throw new SequenceException($order->checkErrorsAPI($notas->retorno));
        }

    }

    public function downloadFromPreview(FaturamentosVO $vo, GatewayMarketplaceVO $gatewayMarketplaceVO)
    {
        $gatewayMarketplace = new GatewayMarketplace();
        $gatewayMarketplace->listarDadosAMF($gatewayMarketplaceVO);

        $order = new Marketplaces\libs\Tiny\Invoice($gatewayMarketplace->get('token'));
        $nota = $order->getOne($vo->idexterno);

        if ($nota->retorno->status == "OK") {
            $adapter = new Marketplaces\adapters\NotaFiscalAdapter();
            $nota = $adapter->fromTiny($nota);
        } else {
            throw new SequenceException($order->checkErrorsAPI($nota->retorno));
        }

        $this->insertNewFaturamentoFromMarketplace($nota, $gatewayMarketplace);
    }

    public function getCountDayToDashboard(FaturamentosVO $dados = null)
    {
        $sql = " SELECT count(p.codfaturamento) quantidade
        FROM {$this->getSchema('faturamentos')} p
        WHERE reciclar = false
        AND p.dataemissao = current_date ";

        // if (!empty($dados->codfornecedor)) {
        //     $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        // }

        parent::select($sql);

        return parent::getObjetoDados();
    }

}

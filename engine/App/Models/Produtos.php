<?php

class Produtos extends ADAO
{

    /**
     * 1 = SERIADO (Produto Padrão)
     * 2 = ITEN (produtos orindos de software de layout)
     * 3 = Agregados (Que podem ser filhos de outro produtos)
     * 4 = Composto que permite cadastro de especificações como Cores e Tamanhos,  Tecidos
     */
    const TIPO_PADRAO = 1;
    const TIPO_ITEM = 2;
    const TIPO_AGREGADO = 3;
    const TIPO_COMPOSTO = 4;

    const UN_UN = 1;
    const UN_MTS = 2;
    const UN_KG = 3;
    const UN_LT = 4;

    const IMPORTADO_SIM = 1;
    const IMPORTADO_NAO = 2;

    public function listarDadosAMF(ProdutosVO $dados = null)
    {

        $sql = " SELECT p.*,
                    p.codproduto AS id,
                    (p.largura||'x'||p.altura||'x'||p.comprimento) as dimenssoes,
					(select descricao from {$this->getSchema("paginas")} WHERE codpagina = p.codpagina AND inativar = false ) as pagina,
					(select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codproduto = codproduto ) AS qtdfoto
					FROM {$this->getSchema("produtos")} p
					WHERE p.reciclar = false ";

        if (!empty($dados->codloja)) {
            $sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND p.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->tagsprodutos)) {
            $sql .= " AND " . $dados->inForMultiSelect("p.tagsprodutos", $dados->tagsprodutos);
        }

        if (!empty($dados->ids)) {
            $sql .= " AND p.codproduto in ({$dados->ids}) ";
        }

        if (!empty($dados->ca)) {
            $sql .= " AND p.ca = {$dados->ca} ";
        }

        if (!empty($dados->codmarca)) {
            $sql .= " AND p.codmarca = {$dados->codmarca} ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia ILIKE '%{$dados->referencia}%' ";
        }

        if (!empty($dados->idexterno)) {
            $sql .= " AND p.idexterno = '{$dados->idexterno}' ";
        }

        if (!empty($dados->ca)) {
            $sql .= " AND p.ca ILIKE '%{$dados->ca}%' ";
        }

        if (!empty($dados->codigobarra)) {
            $sql .= " AND p.codigobarra ILIKE '{$dados->codigobarra}' ";
        }

        if (!empty($dados->slug)) {
            $sql .= " AND p.slug ILIKE '{$dados->slug}' ";
        }

        if (!empty($dados->reffabricante)) {
            $sql .= " AND p.reffabricante ILIKE '%{$dados->reffabricante}%' ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND p.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->observacao)) {
            $sql .= " AND p.observacao ILIKE '%{$dados->observacao}%' ";
        }

        if (!empty($dados->fichatecnica)) {
            $sql .= " AND p.fichatecnica ILIKE '%{$dados->fichatecnica}%' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND p.sku ILIKE '%{$dados->sku}%' ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND (p.codfornecedor = {$dados->codfornecedor} OR p.codfornecedor IS NULL )";
        }

        if (!empty($dados->un)) {
            $sql .= " AND p.un = {$dados->un} ";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND p.tipo = {$dados->tipo} ";
        }
        /*
        if (!empty($dados -> codfornecedor)) {
        $this -> sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }
         */
        if (!empty($dados->controlaestq)) {
            $sql .= " AND p.controlaestq = {$dados->controlaestq} ";
        }

        if (!empty($dados->permitestqneg)) {
            $sql .= " AND p.permitestqneg = {$dados->permitestqneg} ";
        }

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND p.codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->codgrupo2)) {
            $sql .= " AND p.codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgrupo3)) {
            $sql .= " AND p.codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgrupo4)) {
            $sql .= " AND p.codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->codsuperior)) {
            $sql .= " AND p.codsuperior = {$dados->codsuperior} ";
        }

        if (!empty($dados->destaqueinicial)) {
            $sql .= " AND p.destaqueinicial = {$dados->destaqueinicial} ";
        }

        if (!empty($dados->destaquefinal)) {
            $sql .= " AND p.destaquefinal = {$dados->destaquefinal} ";
        }

        if (!empty($dados->inativar)) {

            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND p.inativar = 't' ";
            }

            if (!$this->getBoolean($dados->inativar)) {
                $sql .= " AND p.inativar = 'f' ";
            }
        }

        //throw new SequenceException($sql);

        if (!empty($dados->produtoimg)) {

            if ($dados->produtoimg == 1) {
                $sql .= " AND ( select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codproduto = codproduto ) > 0";
            }

            if ($dados->produtoimg == 2) {
                $sql .= " AND ( select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codproduto = codproduto ) = 0";
            }

        }

        $sql .= " ORDER BY p.descricao ASC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT " . $dados->limite;
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    private function getFiltersToCountRegisters(ProdutosVO $dados)
    {

        // somente serão lsitados produtos que contenham grupo 1 e 2
        $sql = " FROM {$this->getSchema("produtos")} p
					LEFT JOIN {$this->getSchema("grupoprodutos1")} gp1 ON gp1.codgrupo1 = p.codgrupo1
					LEFT JOIN {$this->getSchema("grupoprodutos2")} gp2 ON gp2.codgrupo2 = p.codgrupo2
					WHERE p.reciclar = false
					AND p.inativar = false
					AND gp1.reciclar = false
					AND gp2.reciclar = false  ";

        if ($dados->visivelsite === true) {
            $sql .= " AND p.visivelsite = true ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND p.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codmarca)) {
            $sql .= " AND p.codmarca = {$dados->codmarca} ";
        }

        if (!empty($dados->codcategoriaproduto)) {
            $sql .= " AND p.codcategoriaproduto = {$dados->codcategoriaproduto} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ( p.codloja = {$dados->codloja} OR p.codloja is null)";
        }

        if (!empty($dados->seek)) {

            //$dados -> seek = ' ' . trim($dados -> seek) . ' ';
            //$sql .= " AND (p.referencia||cast(p.codproduto as CHARACTER VARYING)||coalesce(p.descricao,'')||coalesce(p.observacao,'')||coalesce(p.fichatecnica,'')) ILIKE '%{$dados->seek}%' ";
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||p.referencia||' '||cast(p.codproduto as CHARACTER VARYING)||' '||coalesce(p.descricao,'')||' '||coalesce(p.fichatecnica,'')||' '||coalesce(p.observacao,'')||' '||coalesce(gp1.descricao,'')||' '||coalesce(gp2.descricao,'')||' '))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia ILIKE '{$dados->referencia}' ";
        }

        if (!empty($dados->ca)) {
            $sql .= " AND p.ca ILIKE '%{$dados->ca}%' ";
        }

        if (!empty($dados->slug)) {
            $sql .= " AND p.slug ILIKE '{$dados->slug}' ";
        }

        if (!empty($dados->codigobarra)) {
            $sql .= " AND p.codigobarra ILIKE '{$dados->codigobarra}' ";
        }

        if (!empty($dados->reffabricante)) {
            $sql .= " AND p.reffabricante ILIKE '%{$dados->reffabricante}%' ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND p.descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Com são campos booleanos se vier nulos nãi interfere no filtro
        if ($dados->infoproduto === true) {
            $sql .= " AND p.infoproduto = true ";
        }

        // Com são campos booleanos se vier nulos nãi interfere no filtro
        if ($dados->infoproduto === false) {
            $sql .= " AND p.infoproduto = false ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND p.sku ILIKE '%{$dados->sku}%' ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->un)) {
            $sql .= " AND p.un = {$dados->un} ";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND p.tipo = {$dados->tipo} ";
        }

        if (!empty($dados->controlaestq)) {
            $sql .= " AND p.controlaestq = {$dados->controlaestq} ";
        }

        if (!empty($dados->permitestqneg)) {
            $sql .= " AND p.permitestqneg = {$dados->permitestqneg} ";
        }

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND p.codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->codgrupo2)) {
            $sql .= " AND p.codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgrupo3)) {
            $sql .= " AND p.codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgrupo4)) {
            $sql .= " AND p.codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->destaqueinicial)) {
            $sql .= " AND p.destaqueinicial <= {$dados->destaqueinicial} ";
        }

        if (!empty($dados->destaquefinal)) {
            $sql .= " AND p.destaquefinal >= {$dados->destaquefinal} ";
        }

        if (!empty($dados->ocultadestaques)) {
            $sql .= " AND p.destaqueinicial is null AND p.destaquefinal is null ";
        }

        if (!empty($dados->inativar)) {
            $sql .= " AND p.inativar = {$dados->inativar} ";
        }

        if (!empty($dados->produtoimg)) {

            if ($dados->produtoimg == 1) {
                $sql .= " AND ( SELECT count(codfotocadastro) from {$this->getSchema("fotoscadastros")} WHERE p.codproduto = codproduto ) > 0";
            }

            if ($dados->produtoimg == 2) {
                $sql .= " AND ( SELECT count(codfotocadastro) from {$this->getSchema("fotoscadastros")} WHERE p.codproduto = codproduto ) = 0";
            }
        }

        if ($dados->compreco === true) {
            $sql .= " AND p.venda > 0 ";
        }

        if ($dados->sempreco === true) {
            $sql .= " AND  coalesce(venda,0) = 0";
        }

        // you could entrace with any sql conditions, in not, =, or, !=, ...
        if ($dados->sqlcondition) {
            $sql .= $this->queryManager->getPreparedSqlCondition($dados->sqlcondition);
            $this->lock = false;
        }

        if (!empty($dados->sql_statement)) {
            $sql .= $dados->sql_statement;
        }

        return $sql;
    }

    public function getCountRegistersToApi(ProdutosVO $dados)
    {

        $sql = " SELECT count(p.codproduto) AS countreg ";

        $sql .= $this->getFiltersToCountRegisters($dados);

        parent::select($sql);

        $arr = parent::getObjetoDados();

        $this->countResults = $arr[0]->countreg;

    }

    public function getProductsToApi(ProdutosVO $dados)
    {

        $sql = " SELECT p.*,
                    p.codproduto AS id,
					gp1.descricao AS descgrupo1,
					gp2.descricao AS descgrupo2,
                    (select descricao from {$this->getSchema("marcas")} WHERE codmarca = p.codmarca  ) as marca,
					(select descricao from {$this->getSchema("paginas")} WHERE codpagina = p.codpagina ) as pagina,
					(select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codproduto = codproduto ) AS qtdfoto";

        $sql .= $this->getFiltersToCountRegisters($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Retorna as opções de busca da grade de produtos com base na Busca de produtos
     */
    public function listGridFromProductsSeek(ProdutosVO $dados = null)
    {

        $sql = " SELECT
        MAX(ep.codgrupoespecificacao) as codgrupoespecificacao,
        MAX((SELECT descricao FROM {$this->getSchema("grupoespecificacoesproduto")} WHERE codgrupoespecificacaoproduto = ep.codgrupoespecificacao)) as grupoespecificacao,
        gp.codespecificacaoproduto,
        MAX(ep.descricao) as descricao
        FROM {$this->getSchema("gradeprodutos")} gp
        LEFT JOIN {$this->getSchema("especificacoesproduto")} ep ON ep.codespecificacaoproduto = gp.codespecificacaoproduto
        WHERE gp.codproduto IN (SELECT p.codproduto {$this->getFiltersToCountRegisters($dados)} )
        GROUP BY gp.codespecificacaoproduto
        ORDER BY codgrupoespecificacao ";

        // if (!empty($dados->limite)) {
        //     $sql .= " LIMIT {$dados->limite}";
        // }

        // if (!empty($dados->offset)) {
        //     $sql .= " OFFSET {$dados->offset}";
        // }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    /**
     * Retorna as opções de busca da grade de produtos com base na Busca de produtos
     */
    public function listBrandsFromProductsSeek(ProdutosVO $dados = null)
    {

        $sql = " SELECT
        m.codmarca,
        m.descricao
        FROM {$this->getSchema("marcas")} m
        WHERE m.codmarca IN (SELECT p.codmarca {$this->getFiltersToCountRegisters($dados)} )
        ORDER BY m.codmarca ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    /**
     * Produtos em destaque
     */
    public function getProdutosDestaque(ProdutosVO $dados = null)
    {

        $sql = " SELECT *
		FROM {$this->getSchema("produtos")} p
		WHERE p.reciclar = false
		AND (p.destaqueinicial is not null AND p.destaquefinal >= current_date  AND p.destaqueinicial <= current_date  ) ";

        if (!empty($dados->codloja)) {
            $sql .= " AND ( p.codloja = {$dados->codloja} OR p.codloja is null) ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND p.descricao = '{$dados->descricao}' ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND p.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->produtoimg)) {

            if ($dados->produtoimg == 1) {
                $sql .= " AND ( SELECT count(codfotocadastro) from {$this->getSchema("fotoscadastros")} WHERE p.codproduto = codproduto ) > 0";
            }

            if ($dados->produtoimg == 2) {
                $sql .= " AND ( SELECT count(codfotocadastro) from {$this->getSchema("fotoscadastros")} WHERE p.codproduto = codproduto ) = 0";
            }
        }

        if (!empty($dados->importado)) {
            $sql .= " AND p.importado = {$dados->importado} ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentReference(ProdutosVO $dados)
    {

        $dados->mandatoryProp(array('referencia', 'codproduto'));

        parent::select("SELECT p.referencia, p.codproduto FROM {$this->getSchema('produtos')} p
        WHERE p.referencia = '{$dados->referencia}'
        AND p.codproduto != {$dados->codproduto} ");

        return parent::getObjetoDados();

    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentDescription(ProdutosVO $dados)
    {

        $dados->mandatoryProp(array('descricao', 'codproduto'));

        $sql = " SELECT p.sku FROM {$this->getSchema('produtos')} p
        WHERE lower(p.descricao) = lower('{$dados->descricao}')
        AND p.codproduto != {$dados->codproduto}
        AND p.reciclar = false
        AND p.inativar = false ";

        if (!empty($dados->codloja)) {
            $sql .= "AND p.codloja = {$dados->codloja} ";
        }

        $arr = $this->select($sql);

        return (getCounter($arr) > 0);

    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentSKU(ProdutosVO $dados)
    {

        $dados->mandatoryProp(array('sku', 'codproduto'));

        parent::select(" SELECT p.sku, p.descricao, p.codproduto FROM {$this->getSchema('produtos')} p
                    WHERE p.sku = '{$dados->sku}'
                    AND p.codproduto != {$dados->codproduto} ");

        return parent::getObjetoDados();

    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentSlug(ProdutosVO $dados)
    {

        $dados->mandatoryProp(array('slug', 'codproduto'));

        $arr = $this->select("SELECT p.slug FROM {$this->getSchema('produtos')} p
                                WHERE p.slug = '{$dados->slug}'
                                AND p.codproduto != {$dados->codproduto}");

        return (getCounter($arr) > 0);

    }

    public function pesquisaParaImportacaoXml(ProdutosVO $dados)
    {

        $sql = " SELECT codproduto, codloja, referencia, descricao, saldoestoquevirtual, saldoestoque, inativar
                        FROM {$this->getSchema("produtos")}
					    WHERE reciclar = false ";

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao = '{$dados->descricao}' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND upper(sku) = upper('{$dados->sku}') ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND lower(referencia) = lower('{$dados->referencia}') ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->importado)) {
            $sql .= " AND importado = {$dados->importado} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codproduto) AS proximocodigo
												FROM {$obQuery->getSchema("produtos")} a
												WHERE a.descricao is null
												AND a.codproduto is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("produtos")} (
            									codproduto, descricao, datacadastro)
    											VALUES (null,null,current_date) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codproduto),0)) AS proximocodigo
												FROM {$obQuery->getSchema("produtos")}  ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ProdutosVO $dados)
    {

        $dados->dataalteracao = $this->getCurrentDate();

        if (!empty($dados->sku)) {
            $dados->sku = $this->skuFormatter($dados->sku);
        }

        // Se vier do flex
        if ($this->emptyRec && empty($dados->slug)) {

            // Criar slug
            $dados->slug = $this->createSlug($dados->descricao);
        }

        if (!empty($dados->slug)) {
            if ($this->checkExistentSlug($dados)) {
                //throw new SequenceException("Já existe a SLUG {$dados->slug} em outro produto. ");
                $dados->slug = $dados->slug . "-" . $dados->codproduto;
            }
        }

        if (!empty($dados->referencia)) {

            $prodRefModel = new Produtos();
            $prodRefModel->checkExistentReference($dados);

            if (getCounter($prodRefModel->result) > 0) {
                throw new SequenceException("Já existe a referência {$dados->referencia} em outro produto ID {$prodRefModel->get('codproduto')}.");
            }
        }

        if (!empty($dados->sku)) {

            $prodRefModel = new Produtos();
            $prodRefModel->checkExistentSKU($dados);

            if (getCounter($prodRefModel->result) > 0) {
                throw new SequenceException("Já existe um SKU {$dados->sku} em outro produto ID {$prodRefModel->get('codproduto')}.");
            }
        }

        /**
         * Definição da tabela
         */
        $this->setTable($this->getSchema("produtos"));

        //Gambiarra temporária
        if (!empty($dados->codsuperior)) {
            $this->setFieldAndValue("codsuperior", $dados->codsuperior, QueryManager::$tipo_number, $this->emptyRec);
        }

        // se não vem do flex
        if (!$this->emptyRec) {
            $this->setFieldAndValue("pontuacao", $dados->pontuacao, QueryManager::$tipo_number, $this->emptyRec);
        }

        //throw new SequenceException($dados->cst);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("custo", $dados->custo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("margem", $dados->margem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("venda", $dados->venda, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("ipi", $dados->ipi, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("regime", $dados->regime, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("icms", $dados->icms, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codncm", $dados->codncm, QueryManager::$tipo_number, $this->emptyRec);
        // $this->setFieldAndValue("ean", $dados->ean, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("origem", $dados->origem, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("cst", $dados->cst, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("un", $dados->un, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("estqminimo", $dados->estqminimo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupo1", $dados->codgrupo1, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupo2", $dados->codgrupo2, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupo3", $dados->codgrupo3, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupo4", $dados->codgrupo4, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("reffabricante", $dados->reffabricante, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("observacao", $dados->observacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("controlaestq", $dados->controlaestq, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("permitestqneg", $dados->permitestqneg, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("fichatecnica", $dados->fichatecnica, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("textocomplementar", $dados->textocomplementar, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codpagina", $dados->codpagina, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("link", $dados->link, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("importado", $dados->importado, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codigobarra", $dados->codigobarra, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("sku", $dados->sku, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("slug", $dados->slug, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataalteracao", $dados->dataalteracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("visivelsite", $dados->visivelsite, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("altura", $dados->altura, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("largura", $dados->largura, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("comprimento", $dados->comprimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("diametro", $dados->diametro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("peso", $dados->peso, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("modbc", $dados->modbc, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("perccomissao", $dados->perccomissao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorcomissao", $dados->valorcomissao, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("valordeclarado", $dados->valordeclarado, QueryManager::$tipo_number, $this->emptyRec, true);
        $this->setFieldAndValue("destaqueinicial", $dados->destaqueinicial, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("destaquefinal", $dados->destaquefinal, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("precoanterior", $dados->precoanterior, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("embeddedcode", $dados->embeddedcode, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("variacaoprecode", $dados->variacaoprecode, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("variacaoprecoate", $dados->variacaoprecoate, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("formatoencomenda", $dados->formatoencomenda, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("qtdminped", $dados->qtdminped, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("qtdmaxped", $dados->qtdmaxped, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("maxparcelas", $dados->maxparcelas, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codmarca", $dados->codmarca, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcategoriaproduto", $dados->codcategoriaproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("fretegratis", $dados->fretegratis, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("infoproduto", $dados->infoproduto, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("codservicomunicipio", $dados->codservicomunicipio, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("aliqissqn", $dados->aliqissqn, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("kit", $dados->kit, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("ca", $dados->ca, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("periodicidadetroca", $dados->periodicidadetroca, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("validadeca", $dados->validadeca, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("idexterno", $dados->idexterno, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("headerinfprodproj", $dados->headerinfprodproj, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tagsprodutos", $dados->tagsprodutos, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codproduto", $dados->codproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        $this->ativarDesativarProdutosMP($dados);
    }

    // Reativar produtos do marketplace.
    public function ativarDesativarProdutosMP(ProdutosVO $dados)
    {

        if (!empty($dados->inativar)) {

            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
            $produtosMarketPlacesVO->codproduto = $dados->codproduto;

            // Ao reativar um produtos, reativar tambem nos marketplaces
            if (!$this->getBoolean($dados->inativar)) {

                $produto = $this->row("produtos", "codproduto", $dados->codproduto);

                $paramTipoOrigemEstoque = $this->getValParameter("origemquantidadepmp");

                if ($paramTipoOrigemEstoque == 'virtual') {
                    $produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoquevirtual") > 0 ? $produto->get("saldoestoquevirtual") : 0;
                }

                if ($paramTipoOrigemEstoque == 'fisico') {
                    $produtosMarketPlacesVO->quantidade = (float) $produto->get("saldoestoque") > 0 ? $produto->get("saldoestoque") : 0;
                }

                $produtosMarketPlacesVO->descricao = $produto->get("descricao");
                $produtosMarketPlacesVO->preco = $produto->get("venda");

                ///$produtosMarketPlacesVO->quantidade = $produto->get("saldoestoquevirtual");

                if (!$this->getBoolean($produto->get("controlaestq"))) {
                    $produtosMarketPlacesVO->quantidade = 1;
                }

                (new ProdutosMarketPlaces())->ativarProdutosComuns($produtosMarketPlacesVO);

            } else {
                (new ProdutosMarketPlaces())->desativarProdutosComuns($produtosMarketPlacesVO);
            }
        }
    }

    public function alteraProdutosPorImportacao(ProdutosVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->codfornecedor = TrataCaracteres::controleValorZerado($dados->codfornecedor);
        $dados->codncm = TrataCaracteres::controleValorZerado($dados->codncm);
        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $obQuery->selectDados("
					UPDATE {$obQuery->getSchema("produtos")} SET
					descricao			='{$dados->descricao}',
					codfornecedor		= {$dados->codfornecedor},
					referencia			= '{$dados->referencia}',
					custo				= {$dados->custo},
					margem				= {$dados->margem},
					venda				= {$dados->venda},
					ipi					= {$dados->ipi},
					icms				= {$dados->icms},
					un					= {$dados->un},
					tipo				= {$dados->tipo},
					reffabricante		='{$dados->reffabricante}',
					controlaestq		= {$dados->controlaestq},
					permitestqneg		= {$dados->permitestqneg},
					estqminimo			= {$dados->estqminimo},
					inativar			= {$dados->inativar},
					reciclar			= false
					WHERE codproduto	= {$dados->codproduto}
				");

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(ProdutosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $ProdutosVO = new ProdutosVO();
                $ProdutosVO->codproduto = $dados->selects[$i];
                $this->excluir($ProdutosVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(ProdutosVO $dados)
    {
        
        $this->setTable($this->getSchema("produtos"));
        $this->setFieldAndValueWhereCondition("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $this->delete($this->getPreparedDeleteStatement());

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codproduto = $dados->codproduto;

        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->excluirFotosPorGrupo($fotosCadastrosVO);

    }

    /**
     * Insert new produtc just if it does not exists, else update it
     * @param Variable type of ProdutosVO
     *
     */
    public function insertNewProduct(ProdutosVO $dados)
    {

        $this->lastOperation = QueryManager::$update_op;

        /**
         * Mandatory field
         */

        $dados->mandatoryProp(array('referencia'));
        $dados->mandatoryProp(array('codfornecedor'));

        /**
         * Valida a referencia
         */
        if (!empty($dados->referencia)) {

            /**
             * Do reference validade, can not exists more then one record with this reference
             */
            $tempProd = new ProdutosVO();
            $tempProd->referencia = trim($dados->referencia);
            $produtos = new Produtos();
            $produtos->pesquisaParaImportacaoXml($tempProd);

            // verifica se já existe o produto para entrar no update
            if (getCounter($produtos->result) > 0) {

                // obtem o id do produto para uptade.
                $dados->codproduto = $produtos->get('codproduto');

            }

            if (empty($dados->descricao)) {
                $dados->descricao = $produtos->get('descricao');
            }

        }

        // Ao inserir novo produto
        if (empty($dados->codproduto)) {

            $dados->mandatoryProp(array('descricao'));

            $this->lastOperation = QueryManager::$insert_op;

            /**
             * Do description validade, can not exists more then one record with this reference
             */

            $tempProd = new ProdutosVO();
            $tempProd->descricao = $dados->descricao;

            $produtos = new Produtos();
            $produtos->pesquisaParaImportacaoXml($tempProd);

            if (getCounter($produtos->result) > 0) {
                throw new SequenceException("Já existe esta descrição {$produtos->get('descricao')} para o código {$produtos->get('referencia')} ");
            }

            // obtem novo ID do produto.
            $dados->codproduto = $produtos->inserirDadosAMF()->proximocodigo;
            $dados->importado = Produtos::IMPORTADO_SIM;

        }

        $tempProd = new ProdutosVO();
        $tempProd->codproduto = $dados->codproduto;
        $tempProd->descricao = $dados->descricao;

        $produtos = new Produtos();
        if ($produtos->checkExistentDescription($tempProd)) {
            throw new SequenceException("Já existe esta descrição {$tempProd->descricao} de produto.");
        }

        if (empty($dados->tipo)) {
            $dados->tipo = Produtos::TIPO_PADRAO;
        }

        if (empty($dados->un)) {
            $dados->un = Produtos::UN_UN;
        }

        if (!empty($dados->descricao)) {
            if (empty($dados->slug)) {
                $dados->slug = $this->createSlug($dados->descricao);
            }
        }

        if (!empty($dados->codfornecedor)) {
            if (empty($this->getRowByKey("fornecedores", "codfornecedor", $dados->codfornecedor, false)->get("razao"))) {
                throw new SequenceException("Fornecedor não encontrado. Verifique o código enviado.");
            }
        }

        if (!empty($dados->codgrupo1)) {
            if (empty($this->getRowByKey("grupoprodutos1", "codgrupo1", $dados->codgrupo1, false)->get("descricao"))) {
                throw new SequenceException("Grupo1 não encontrado. Verifique o código enviado.");
            }
        }

        if (!empty($dados->codgrupo2)) {
            if (empty($this->getRowByKey("grupoprodutos2", "codgrupo2", $dados->codgrupo2, false)->get("descricao"))) {
                throw new SequenceException("Grupo2 não encontrado. Verifique o código enviado.");
            }
        }

        if (!empty($dados->codgrupo3)) {
            if (empty($this->getRowByKey("grupoprodutos3", "codgrupo3", $dados->codgrupo3, false)->get("descricao"))) {
                throw new SequenceException("Grupo3 não encontrado. Verifique o código enviado.");
            }
        }

        if (!empty($dados->codgrupo4)) {
            if (empty($this->getRowByKey("grupoprodutos4", "codgrupo4", $dados->codgrupo4, false)->get("descricao"))) {
                throw new SequenceException("Grupo4 não encontrado. Verifique o código enviado.");
            }
        }

        if (!empty($dados->codmarca)) {
            if (empty($this->getRowByKey("marcas", "codmarca", $dados->codmarca, false)->get("descricao"))) {
                throw new SequenceException("Marca não encontrado. Verifique o código enviado.");
            }
        }

        if (!empty($dados->codcategoriaproduto)) {
            if (empty($this->getRowByKey("categoriasprodutos", "codcategoriaproduto", $dados->codcategoriaproduto, false)->get("descricao"))) {
                throw new SequenceException("Categoria não encontrado. Verifique o código enviado.");
            }
        }

        $this->utils->getValueFromArray((array) $dados, "referencia", true);
        $this->utils->getValueFromArray((array) $dados, "codproduto", true);

        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function listToReport(ProdutosVO $dados = null)
    {

        $sql = " SELECT p.*,
                    (select descricao from {$this->getSchema("paginas")} WHERE codpagina = p.codpagina AND inativar = false ) as pagina,
					(select descricao from {$this->getSchema("marcas")} WHERE codmarca = p.codmarca ) as marca,
                    (select descricao from {$this->getSchema("categoriasprodutos")} WHERE codcategoriaproduto = p.codcategoriaproduto ) as categoriaproduto,
					(select descricao from {$this->getSchema("grupoprodutos1")} WHERE codgrupo1 = p.codgrupo1 ) as grupo1,
					(select descricao from {$this->getSchema("grupoprodutos2")} WHERE codgrupo2 = p.codgrupo2 ) as grupo2,
					(select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codproduto = codproduto ) AS qtdfoto
					FROM {$this->getSchema("produtos")} p
					WHERE p.reciclar = false ";

        if (!empty($dados->reffabricante)) {
            $sql .= " AND p.reffabricante = '{$dados->reffabricante}' ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND p.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND p.tipo = {$dados->tipo} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND p.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND p.codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->codgrupo2)) {
            $sql .= " AND p.codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgrupo3)) {
            $sql .= " AND p.codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgrupo4)) {
            $sql .= " AND p.codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->un)) {
            $sql .= " AND p.un = {$dados->un} ";
        }

        if (!empty($dados->validadecainicial)) {
            $sql .= " AND p.validadeca >= '{$dados->validadecainicial}' ";
        }

        if (!empty($dados->validadecafinal)) {
            $sql .= " AND p.validadeca <= '{$dados->validadecafinal}' ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND p.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND p.sku ILIKE '%{$dados->sku}%' ";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND p.tipo = {$dados->tipo} ";
        }

        if (!empty($dados->inativar)) {

            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND p.inativar = 't' ";
            }

            if (!$this->getBoolean($dados->inativar)) {
                $sql .= " AND p.inativar = 'f' ";
            }
        }

        $sql .= " ORDER BY p.descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Load all records
     */
    public function getAll(ProdutosVO $dados = null)
    {

        $sql = " SELECT
                p.codproduto as id,
                (select razao from {$this->getSchema("fornecedores")} WHERE codfornecedor = p.codfornecedor ) as fornecedor,
                (select descricao from {$this->getSchema("paginas")} WHERE codpagina = p.codpagina AND inativar = false ) as pagina,
                (select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codproduto = codproduto ) AS qtdfoto,
                * " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function toggleInativar(ProdutosVO $dados)
    {
        $dados->mandatoryProp(["codproduto", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("produtos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codproduto", $dados->codproduto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(ProdutosVO $dados = null)
    {
        $sql = " SELECT count(codproduto), sum(venda) AS vendatotal " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(ProdutosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('produtos')} p
	            WHERE p.reciclar = false ";

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND codproduto = {$dados->id} ";
        }

        if (!empty($dados->tagsprodutos)) {
            $sql .= " AND " . $dados->inForMultiSelect("p.tagsprodutos", $dados->tagsprodutos);
        }

        if (!empty($dados->ids)) {
            $sql .= " AND p.codproduto in ({$dados->ids}) ";
        }

        if (!empty($dados->codmarca)) {
            $sql .= " AND codmarca = {$dados->codmarca} ";
        }

        if (!empty($dados->codcategoriaproduto)) {
            $sql .= " AND codcategoriaproduto = {$dados->codcategoriaproduto} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->codgrupo2)) {
            $sql .= " AND codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgrupo3)) {
            $sql .= " AND codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgrupo4)) {
            $sql .= " AND codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->codsuperior)) {
            $sql .= " AND codsuperior = {$dados->codsuperior} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND  codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(descricao,'')||' '||coalesce(referencia,'')||' '||coalesce(sku,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND referencia ilike '%{$dados->referencia}%' ";
        }

        if (!empty($dados->reffabricante)) {
            $sql .= " AND reffabricante ilike '%{$dados->reffabricante}%' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND sku ilike '%{$dados->sku}%' ";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND tipo = {$dados->tipo} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->ca)) {
            $sql .= " AND ca ilike '%{$dados->ca}%' ";
        }

        if (!empty($dados->filtroimagem)) {

            if ($dados->filtroimagem == 1) {
                $sql .= " AND (select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codproduto = codproduto ) > 0 ";
            }

            if ($dados->filtroimagem == 2) {
                $sql .= " AND (select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codproduto = codproduto ) = 0 ";
            }

        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND p.inativar = true ";
            } else {
                $sql .= " AND p.inativar = false ";
            }
        }

//dd($sql);

        return $sql;

    }

    /**
     * Utilizado pelo formulário do angular
     *
     */
    public function insertNew(ProdutosVO $dados)
    {
        $model = new Produtos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codproduto)) {
            $model->lastOperation = QueryManager::$insert_op;
            $dados->codproduto = $model->inserirDadosAMF()->proximocodigo;

            $jsonEstruct = $this->getValParameter("jsonestruturacampos");

            if (!empty($jsonEstruct)) {
                $dados->headerinfprodproj = $jsonEstruct;
            }

        }

        if (empty($dados->referencia)) {
            $dados->referencia = $dados->codproduto;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        if (empty($dados->permitestqneg)) {
            $dados->permitestqneg = 'f';
        }

        if (empty($dados->controlaestq)) {
            $dados->controlaestq = 'f';
        }

        if (empty($dados->visivelsite)) {
            $dados->visivelsite = 'f';
        }

        if (empty($dados->fretegratis)) {
            $dados->fretegratis = 'f';
        }

        if (empty($dados->infoproduto)) {
            $dados->infoproduto = 'f';
        }

        if (empty($dados->kit)) {
            $dados->kit = 'f';
        }

        $dados->mandatoryProp(array('referencia', 'descricao', 'tipo', 'un'));

        $model = new Produtos();
        if ($model->checkExistentDescription($dados)) {
            throw new SequenceException("A descricao {$dados->descricao} já existe em outro produto para esta loja.");
        }

        $model = new Produtos();
        //$model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        // Salva o dado do atleta
        if (isset($dados->dadopainelenergia) && getCounter($dados->dadopainelenergia) > 0) {

            $voDadoPainel = $this->prepareVO($dados->dadopainelenergia, new DadosPaineisEnergiaVO);

            if (!empty($voDadoPainel->coddadopainelenergia)) {
                $voDadoPainel->coddadopainelenergia = $this->row("dadospaineisenergia", "codproduto", $dados->codproduto, false)->get("coddadopainelenergia");
            }

            $voDadoPainel->codproduto = $dados->codproduto;

            $modelDadoPainel = new DadosPaineisEnergia();
            $modelDadoPainel->insertNew($voDadoPainel);

        }

        return $dados;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(ProdutosVO $dados)
    {
        $model = new Produtos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codproduto)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codproduto = $model->inserirDadosAMF()->proximocodigo;

            if (empty($dados->referencia)) {
                $dados->referencia = $dados->codproduto;
            }

            if (empty($dados->sku)) {
                $dados->sku = $dados->referencia;
            }

            $dados->mandatoryProp(array('referencia', 'descricao', 'tipo', 'un'));

        }

        // if (empty($dados->referencia)) {
        //     $dados->referencia = $dados->codproduto;
        // }

        //$dados->mandatoryProp(array('referencia', 'descricao', 'tipo', 'un'));

        if (!empty($dados->descricao) && (new Produtos())->checkExistentDescription($dados)) {
            throw new SequenceException("O produto {$dados->descricao} já existe para esta loja.");
        }

        $model = new Produtos();
        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;

    }

    // Downloag plan of products
    public function listToDownloadPlan(ProdutosVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $sql = "  SELECT
                        p.codproduto,
                        p.descricao,
                        p.custo,
                        p.margem,
                        p.venda,
                        p.referencia,
                        p.reffabricante,
                        p.un,
                        p.tipo,
                        p.codfornecedor,
                        --p.codgrupo1,
                        --p.codgrupo2,
                        --p.codgrupo3,
                        --p.codgrupo4,
                        (
                        coalesce((SELECT descricao FROM {$this->getSchema('grupoprodutos1')} WHERE codgrupo1 = p.codgrupo1),'')||' > '||
                        coalesce((SELECT descricao FROM {$this->getSchema('grupoprodutos2')} WHERE codgrupo2 = p.codgrupo2),'')||' > '||
                        coalesce((SELECT descricao FROM {$this->getSchema('grupoprodutos3')} WHERE codgrupo3 = p.codgrupo3),'')||' > '||
                        coalesce((SELECT descricao FROM {$this->getSchema('grupoprodutos4')} WHERE codgrupo4 = p.codgrupo4),'')
                        ) AS grupos,
                        -- p.codcategoriaproduto,
                        (SELECT descricao FROM {$this->getSchema('categoriasprodutos')} WHERE codcategoriaproduto = p.codcategoriaproduto) AS categoriaproduto,
                        p.observacao,
                        p.fichatecnica,
                        p.textocomplementar,
                        p.estqminimo,
                        p.ipi,
                        --p.codncm,
                        (SELECT ncm FROM {$this->getSchema('ncms')} WHERE codncm = p.codncm) AS ncm,
                        p.icms,
                        p.codpagina,
                        p.link,
                        p.codigobarra,
                        p.destaqueinicial,
                        p.destaquefinal,
                        p.largura,
                        p.altura,
                        p.comprimento,
                        p.diametro,
                        p.peso,
                        p.perccomissao,
                        p.valorcomissao,
                        p.precoanterior,
                        p.valordeclarado,
                        p.formatoencomenda,
                        {$this->getSchema('str_especificacoes_produto')}(p.codproduto) as especificacoes,
                        --p.codmarca,
                        (select descricao from {$this->getSchema('marcas')} WHERE codmarca = p.codmarca) AS marca,
                        p.codloja,
                        p.variacaoprecode,
                        p.variacaoprecoate,
                        p.qtdminped,
                        p.qtdmaxped,
                        p.maxparcelas,
                        p.sku,
                        p.slug,
                        p.saldoestoque,
                        p.saldoestoquevirtual,
                        (CASE p.fretegratis WHEN true THEN 'S' ELSE 'N' END) AS fretegratis,
                        (CASE p.infoproduto WHEN true THEN 'S' ELSE 'N' END) AS infoproduto,
                        (CASE p.visivelsite WHEN true THEN 'S' ELSE 'N' END) AS visivelsite,
                        (CASE p.controlaestq WHEN true THEN 'S' ELSE 'N' END) AS controlaestq,
                        (CASE p.permitestqneg WHEN true THEN 'S' ELSE 'N' END) AS permitestqneg,
                        (CASE p.inativar WHEN true THEN 'S' ELSE 'N' END) AS inativar
                        FROM {$this->getSchema("produtos")} p
                        WHERE p.reciclar=false
                        AND p.codloja = {$dados->codloja} ";

        // if (!empty($dados->codloja)) {
        //     $sql .= " AND codloja = {$dados->codloja} ";
        // }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->id)) {
            $sql .= " AND codproduto = {$dados->id} ";
        }

        if (!empty($dados->codmarca)) {
            $sql .= " AND codmarca = {$dados->codmarca} ";
        }

        if (!empty($dados->codcategoriaproduto)) {
            $sql .= " AND codcategoriaproduto = {$dados->codcategoriaproduto} ";
        }

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->codgrupo2)) {
            $sql .= " AND codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgrupo3)) {
            $sql .= " AND codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgrupo4)) {
            $sql .= " AND codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->codfornecedor)) {
            //$sql .= " AND ( codfornecedor = {$dados->codfornecedor} OR codfornecedor IS NULL) ";
            // não pode pesquisar nulo nos filter dos produtos no front-end
            $sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->descricao)) {
            //$sql .= " AND descricao ilike '%{$dados->descricao}%' ";
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND referencia ilike '%{$dados->referencia}%' ";
        }

        if (!empty($dados->reffabricante)) {
            $sql .= " AND reffabricante ilike '%{$dados->reffabricante}%' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND sku ilike '%{$dados->sku}%' ";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND tipo = {$dados->tipo} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->ca)) {
            $sql .= " AND ca ilike '%{$dados->ca}%' ";
        }

        if (!empty($dados->inativar)) {
            $sql .= " AND inativar = {$dados->inativar} ";
        }

        //dd($sql);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY codproduto ASC ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function listarDadosToApi(ProdutosApiVO $dados = null)
    {
        $sql = " SELECT
                        p.codproduto AS id,
                        p.descricao,
                        p.codfornecedor,
                        p.referencia,
                        p.custo,
                        p.venda,
                        p.codgrupo1,
                        p.codgrupo2,
                        p.codgrupo3,
                        p.codgrupo4,
                        p.reffabricante,
                        p.observacao,
                        p.fichatecnica,
                        p.saldoestoque,
                        p.codigobarra AS ean,
                        p.codigobarra,
                        p.datacadastro,
                        p.dataalteracao,
                        p.sku,
                        p.saldoestoquevirtual,
                        p.codloja,
                        p.codmarca,
                        p.codcategoriaproduto,
                        p.idexterno,
                        p.ipi,
                        m.descricao as marca,
                        c.descricao as categoria,
                        dpe.potencia
					";

        $sql .= $this->stringFilterToApi($dados);

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY p.descricao ASC ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(ProdutosApiVO $dados = null)
    {
        $sql = " SELECT count(p.codproduto) ";
        $sql .= $this->stringFilterToApi($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function stringFilterToApi(ProdutosApiVO $dados = null)
    {

        $sql = " FROM {$this->getSchema("produtos")} p
        LEFT JOIN {$this->getSchema("marcas")} m ON m.codmarca = p.codmarca
        LEFT JOIN {$this->getSchema("categoriasprodutos")} c ON c.codcategoriaproduto = p.codcategoriaproduto
        LEFT JOIN {$this->getSchema("dadospaineisenergia")} dpe ON dpe.codproduto = p.codproduto
        WHERE p.reciclar = false ";

        //(select descricao from {$this->getSchema("marcas")} WHERE codmarca = p.codmarca ) as marca,
        //(select descricao from {$this->getSchema("categoriasprodutos")} WHERE codcategoriaproduto = p.codcategoriaproduto ) as categoria

        if (!empty($dados->seek)) {
            //$sql .= " AND (p.referencia||cast(p.codproduto as CHARACTER VARYING)||coalesce(p.descricao,'')||coalesce(p.observacao,'')||coalesce(p.fichatecnica,'')) ILIKE '%{$dados->seek}%' ";
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||p.referencia||' '||coalesce(p.sku,'')||' '||cast(p.codproduto as CHARACTER VARYING)||' '||coalesce(p.descricao,'')||' '||coalesce(p.fichatecnica,'')||' '||coalesce(p.observacao,'')||' '||coalesce(m.descricao,'')||' '||coalesce(c.descricao,'')||' '))
    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND p.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND p.referencia ILIKE '%{$dados->referencia}%' ";
        }

        if (!empty($dados->idexterno)) {
            $sql .= " AND p.idexterno = '{$dados->idexterno}' ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND p.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND p.sku ILIKE '%{$dados->sku}%' ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND (p.codfornecedor = {$dados->codfornecedor} OR cp.odfornecedor IS NULL )";
        }

        if (!empty($dados->codcategoriaproduto)) {
            $sql .= " AND p.codcategoriaproduto = {$dados->codcategoriaproduto} ";
        }

        if (!empty($dados->codmarca)) {
            $sql .= " AND p.codmarca = {$dados->codmarca} ";
        }

        if ($dados->semprecovenda === false) {
            $sql .= " AND p.venda > 0 ";
        }

        $sql .= " AND p.inativar = 'f' ";

        return $sql;

    }

    public function listMarcaRelacionadasToApi(ProdutosApiVO $dados = null)
    {

        $sql = "  SELECT
                    p.codmarca,
                    (SELECT descricao FROM {$this->getSchema("marcas")} where codmarca = p.codmarca)  AS marca,
                    max(p.codcategoriaproduto) as codcategoriaproduto,
                    (SELECT descricao FROM {$this->getSchema("categoriasprodutos")} where codcategoriaproduto = max(p.codcategoriaproduto))  AS categoriaproduto
                    FROM {$this->getSchema("produtos")} p
                    WHERE p.reciclar = false
                    AND p.codmarca is not null ";

        if (!empty($dados->codcategoriaproduto)) {
            $sql .= " AND p.codcategoriaproduto = {$dados->codcategoriaproduto} ";
        }

        $sql .= " GROUP BY p.codmarca
                ORDER BY marca ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function totalProdutosAtivosDashboard(ProdutosVO $dados = null)
    {
        $sql = " SELECT count(codproduto) total
        FROM {$this->getSchema("produtos")}
        WHERE reciclar = false
        AND inativar = false ";

        if (!empty($dados->codloja)) {
            $sql .= "AND codloja = {$dados->codloja} ";
        }

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listarDadosBySKU(ProdutosVO $dados)
    {
        $dados->mandatoryProp(['sku']);

        $sql = " SELECT p.* FROM {$this->getSchema("produtos")} p WHERE p.reciclar = false AND p.sku = '{$dados->sku}' ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function getDisponibilidade(ProdutosFilterVO $vo)
    {
        try {
            //code...

            $arrPedidosPreview = [];

            $gateway = $this->row("gatewaymarketplace", "codgatewaymarketplace", $vo->codgatewaymarketplace);

            switch ($gateway->get("api")) {

                case GatewayMarketplace::api_sequenceapi:

                    $apiProduto = new Marketplaces\libs\Worker\Produtos($gateway->get("urlbase"), $gateway->get("secret"), $gateway->get("identifier"), $gateway->get("token"), $gateway->get("identificador"));
                    $produto = $apiProduto->disponibilidade($vo->seek, $vo->offset);

                    //dd($produto);

                    if ($produto->success) {

                        foreach ($produto->result as $item) {

                            // // Se houver necessidade de verificar já importados
                            // if ($this->getBoolean($vo->dispensarpedidosimportados)) {

                            //     $tmpVO = new PedidoVendasVO();
                            //     $tmpVO->idexterno = $pedido->pedido->id;

                            //     // verifica se o pedidos já existe
                            //     if ((new PedidoVendas())->countData($tmpVO)[0]->count < 1) {
                            //         array_push($arrPedidosPreview, $pedido->pedido);
                            //     }

                            // } else {
                            array_push($arrPedidosPreview, $item);
                            //}

                        }

                        return ["result" => $arrPedidosPreview, "pages" => $produto->paginations->numberPages];

                    } else {
                        throw new SequenceException($order->checkErrorsAPI($pedidos->msg));
                    }

                    break;
                default:
                    throw new SequenceException("Api não suportada");
                    break;

            }

        } catch (GuzzleHttp\Exception\ServerException $e) {
            $response = json_decode($e->getResponse()->getBody()->getContents());
            throw new SequenceException("Falha Server. A API retornou o seguinte erro: " . $response->msg);
        } catch (GuzzleHttp\Exception\ClientException $e) {
            $response = json_decode($e->getResponse()->getBody()->getContents());
            throw new SequenceException("Falha client. A API retornou o seguinte erro: " . $response->msg);
        } catch (GuzzleHttp\Exception\RequestException $e) {
            throw new SequenceException($e->getMessage());
        }

    }

}

<?php

class OrcamentoVendas extends ADAO
{

    const SITUACAO_LIBERADO = 1;
    const SITUACAO_BLOQUEADO = 2;

    public function listarDadosAMF(OrcamentoVendasVO $dados = null)
    {

        $sql = " SELECT o.codorcamentovenda as id,
                        ((valordesconto*100)/ valortotal) AS percdesconto,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = o.codcliente ) AS cliente,
                        (SELECT f.razao FROM {$this->getSchema("fornecedores")} f WHERE f.codfornecedor = o.codfornecedor ) AS fornecedor,
                        (SELECT e.endereco FROM {$this->getSchema("enderecos")} e WHERE e.codendereco = o.codendereco ) AS endereco,
                        (SELECT cf.descricao FROM {$this->getSchema("condicoesfinanceiras")} cf WHERE cf.codcondicaofinanceira = o.codcondicaofinanceira ) AS condicaofinanceira,
                        (SELECT count(codpedidovenda) FROM {$this->getSchema('pedidovendas')} p WHERE p.codorcamentovenda = o.codorcamentovenda) AS qtdpedidos,
                        (SELECT count(codfile) FROM {$this->getSchema("files")} WHERE o.codorcamentovenda = codorcamentovenda ) AS qtdfiles,
                        (SELECT descricao FROM {$this->getSchema("estagiosorcamentovendas")} WHERE codestagioorcamentovenda = o.codestagioorcamentovenda ) AS estagio,
                        o.* " . $this->filter($dados);

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY o.datacriacao, cliente, fornecedor ASC";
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

    public function countData(OrcamentoVendasVO $dados = null)
    {
        $sql = "SELECT count(codorcamentovenda), sum(valorfinal) AS valorfinaltotal " . $this->filter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function filter(OrcamentoVendasVO $dados = null)
    {

        $sql = " FROM {$this->getSchema("orcamentovendas")} as o 
                 LEFT JOIN {$this->getSchema("cadastros")} as c ON c.codcadastro = o.codcliente 
                 WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND o.codorcamentovenda = {$dados->id} ";
        }

        if (!empty($dados->codorcamentovenda)) {
            $sql .= " AND o.codorcamentovenda = {$dados->codorcamentovenda} ";
        }

        if (!empty($dados->tagsorcamentovendas)) {
            $sql .= " AND " . $dados->inForMultiSelect("o.tagsorcamentovendas", $dados->tagsorcamentovendas);
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND o.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND o.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->situacao)) {
            $sql .= " AND o.situacao = {$dados->situacao} ";
        }

        if (!empty($dados->codestagioorcamentovenda)) {
            $sql .= " AND o.codestagioorcamentovenda = {$dados->codestagioorcamentovenda} ";
        }

        if (!empty($dados->ordemcompra)) {
            $sql .= " AND o.ordemcompra = '{$dados->ordemcompra}' ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND o.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND o.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->datacriacaoinicial)) {
            $sql .= " AND o.datacriacao >= '{$dados->datacriacaoinicial}' ";
        }

        if (!empty($dados->datacriacaofinal)) {
            $sql .= " AND o.datacriacao <= '{$dados->datacriacaofinal}' ";
        }

        // FILTROS
        // if (!empty($dados->seek)) {
        //     $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(o.observacoes,'')||' '||coalesce(c.nome,'')||' '))
        //             ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        // }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||cast(o.codorcamentovenda as CHARACTER VARYING)||coalesce(c.nome,'')||coalesce(o.observacoes,'')||' '))
			            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        return $sql;

    }

    public function inserirDadosAMF(OrcamentoVendasVO $dados)
    {
        // $obQuery = new QueryManager();
        // $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codorcamentovenda) AS proximocodigo FROM {$obQuery->getSchema('orcamentovendas')} i WHERE i.datacriacao is null ");
        // $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('orcamentovendas')}(codorcamentovenda, datacriacao) VALUES (null,null) ");
        // $obQuery->setSqlRecuperaProximoCodigo("    SELECT (COALESCE(MAX(codorcamentovenda),0)) AS proximocodigo FROM {$obQuery->getSchema('orcamentovendas')} ");
        // return $obQuery->getCodigoRegistro();

        $dados->mandatoryProp(array("codcliente", "codloja"));

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("orcamentovendas"));
        $obQuery->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
        $obQuery->setReturningFields(array("codorcamentovenda"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

    }

    public function alterarDadosAMF(OrcamentoVendasVO $dados)
    {

        $this->setTable($this->getSchema("orcamentovendas"));

        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codtransportadora", $dados->codtransportadora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codendereco", $dados->codendereco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datacriacao", $dados->datacriacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horacriacao", $dados->horacriacao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValue("codfinanceira", $dados->codfinanceira, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcondicaofinanceira", $dados->codcondicaofinanceira, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codportador", $dados->codportador, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("parcela", $dados->parcela, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorentrada", $dados->valorentrada, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("fixaparcela", $dados->fixaparcela, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("primeirovencimento", $dados->primeirovencimento, QueryManager::$tipo_data, $this->emptyRec);
        //$this->setFieldAndValue("avista", $dados->avista, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorfrete", $dados->valorfrete, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorseguro", $dados->valorseguro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorfinal", $dados->valorfinal, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValue("ordemcompra", $dados->ordemcompra, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("situacao", $dados->situacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codestagioorcamentovenda", $dados->codestagioorcamentovenda, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tagsorcamentovendas", $dados->tagsorcamentovendas, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codorcamentovenda", $dados->codorcamentovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(OrcamentoVendasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $dados->mandatoryProp(array("codcliente", "codloja"));

        if (empty($dados->codorcamentovenda)) {

            $dados->codorcamentovenda = $this->inserirDadosAMF($dados)->proximocodigo;

            $dados->situacao = self::SITUACAO_LIBERADO;

            if (empty($dados->referencia)) {
                $dados->referencia = $this->getPadedId($dados->codorcamentovenda, '0');
            }

            if (empty($dados->datacriacao)) {
                $dados->datacriacao = $this->getCurrentDate();
            }

            if (empty($dados->horacriacao)) {
                $dados->horacriacao = $this->getCurrentTime();
            }

            $estagio_inicial = (int) $this->getValParameter("estagioinicialprodutoprojeto");

            if ($estagio_inicial > 0) {
                $dados->codestagioorcamentovenda = $estagio_inicial;
            }

            // Ponto de entrada para função do usuário
            $func = $this->getUserFunction("orcven002");

            if (!empty($func)) {
                eval("{$func};");
            }

        }

        $dados->mandatoryProp(array("datacriacao"));

        $this->alterarDadosAMF($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados;

    }

    public function excluir(OrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(array("codorcamentovenda"));

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("orcamentovendas")} WHERE codorcamentovenda = {$dados->codorcamentovenda} ");

        $this->dropFormActivities(ADAO::MODULO_ORCAMENTO_VENDAS, $dados->codorcamentovenda);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function toggleInativar(OrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(["codorcamentovenda", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("orcamentovendas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codorcamentovenda", $dados->codorcamentovenda, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function printPreOrder(OrcamentoVendasVO $vo)
    {

        $model = new OrcamentoVendas();
        $model->listarDadosImpressao($vo);

        $produtosOrcamentoVendasVO = new ProdutosOrcamentoVendaVO();
        $produtosOrcamentoVendasVO->codorcamentovenda = $vo->codorcamentovenda;

        $produtosOrcamentoVendas = new ProdutosOrcamentoVendas();
        $produtosOrcamentoVendas->listarDadosAMF($produtosOrcamentoVendasVO);

        $enderecosVO = new EnderecosVO();
        $enderecosVO->codcadastro = $model->get("codcliente");

        $enderecos = new Enderecos();
        $enderecos->getEnderecoEntrega($enderecosVO);

        $arr_dados = [
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
            "prod_result" => $produtosOrcamentoVendas->result,
            "end_entrega_result" => $enderecos->result[0],
        ];

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $gerador = new GeradorDePdf("Orçamento de Vendas");

        if ($this->getEnv("user_view_preorder")) {
            $gerador->escreverPagina(view($this->getEnv("user_view_preorder"), $arr_dados, $this->getUserPath("resources")), null, null, $conf);
        } else {
            $gerador->escreverPagina(view("reports." . VIEW_PREORDER, $arr_dados), null, null, $conf);
        }

        return $gerador;

    }

    public function listarDadosImpressao(OrcamentoVendasVO $dados)
    {

        $sql = " SELECT
				c.nome AS nome_cliente,
				c.fantasia AS fantasia_cliente,
                c.tipocadastro,
                c.usuario,
				ov.*,
                cf.parcela,
                cf.prazo,
                cf.descricao AS condicaopagamento,
                (SELECT descricao FROM {$this->getSchema('financeiras')} WHERE codfinanceira = ov.codfinanceira) AS financeira,
				{$this->getSchema('retornaCpfCnpj(c.tipopessoa,ov.codcliente)')}  as cpf_cliente,
				{$this->getSchema('retornaRgIe(c.tipopessoa,ov.codcliente)')}  as rg_cliente,
                e.cep AS cep_cliente,
				e.endereco AS endereco_cliente,
				e.numero AS numero_cliente,
				e.complemento AS complemento_cliente,
                e.adicional1,
                e.adicional2,
				(SELECT descricao FROM {$this->getSchema('bairros')} WHERE codbairro = e.codbairro) AS bairro_cliente,
				(SELECT sigla FROM {$this->getSchema('estados')}  WHERE codestado = e.codestado) AS siglauf_cliente,
				(SELECT descricao FROM {$this->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade_cliente,
                (SELECT max(email) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = ov.codcliente) AS email_cliente,
				(SELECT max(telefone) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = ov.codcliente) AS telefone_cliente,
				(SELECT max(celular) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = ov.codcliente) AS celular_cliente,
				l.fantasia as fantasia_loja,
				l.endereco AS endereco_loja,
				l.numero AS numero_loja,
				l.complemento AS complemento_loja,
				l.cep  AS cep_loja,
				(SELECT sigla FROM {$this->getSchema('estados')} WHERE codestado = l.codestado) AS siglauf_loja,
				(SELECT descricao FROM {$this->getSchema('cidades')} WHERE codcidade = l.codcidade) AS cidade_loja,
				(SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = ov.codfornecedor) AS fornecedor,
                (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = ov.codtransportadora ) AS transportadora
				FROM {$this->getSchema('orcamentovendas')} ov
				LEFT JOIN {$this->getSchema('enderecos')}  e ON ov.codendereco = e.codendereco
				INNER JOIN {$this->getSchema('lojas')}  l ON ov.codloja = l.codloja
				INNER JOIN {$this->getSchema('cadastros')}  c ON ov.codcliente = c.codcadastro
                LEFT JOIN {$this->getSchema('condicoesfinanceiras')} cf ON cf.codcondicaofinanceira = ov.codcondicaofinanceira
				WHERE  ov.codloja = {$dados->codloja}
				AND ov.codorcamentovenda = {$dados->codorcamentovenda}
				ORDER BY ov.codorcamentovenda ASC
				LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function simulacaoRentabilidade(OrcamentoVendasVO $dados)
    {

        $sql = " SELECT
                        'Valor Orçamento' as conta,
                        0 as percentual,
                        valorfinal as valor
                        FROM {$this->getSchema('orcamentovendas')} WHERE codorcamentovenda = {$dados->codorcamentovenda}

                        UNION ALL

                            SELECT
                            '    '||'Desconto Orçamento',
                            0 ,
                            valordesconto*-1
                            FROM {$this->getSchema('orcamentovendas')} WHERE codorcamentovenda = {$dados->codorcamentovenda}

                        UNION ALL

                            SELECT
                            '    '||'Frete',
                            0 ,
                            valorfrete*-1
                            FROM {$this->getSchema('orcamentovendas')} WHERE codorcamentovenda = {$dados->codorcamentovenda}

                        UNION ALL

                            SELECT
                            '    '||descricao,

                            (
                            CASE WHEN tipocalculo=1 THEN
                                percentual
                            ELSE
                                0
                            END
                            )*-1,

                            (
                            CASE WHEN tipocalculo=1 THEN
                                (SELECT (ov.valorfinal/100)*percentual FROM {$this->getSchema('orcamentovendas')} ov WHERE ov.codorcamentovenda = {$dados->codorcamentovenda})
                            ELSE
                                valorfixo
                            END
                            )*-1

                            FROM {$this->getSchema('aditivossimuladorrentabilidade')} WHERE inativar = false

                        UNION ALL

                            SELECT
                            '    '||'Acréscimos / desconcos da condição de pagamento',
                            coalesce((
                            CASE WHEN tipopercentual=1 THEN
                                cf.percentual
                            ELSE
                                cf.percentual*-1
                            END
                            ),0),
                            coalesce((
                            CASE WHEN tipopercentual=1 THEN
                                (SELECT (ov.valorfinal/100)*cf.percentual FROM {$this->getSchema('orcamentovendas')} ov WHERE ov.codorcamentovenda = {$dados->codorcamentovenda})
                            ELSE
                                (SELECT (ov.valorfinal/100)*cf.percentual FROM {$this->getSchema('orcamentovendas')} ov WHERE ov.codorcamentovenda = {$dados->codorcamentovenda})*-1
                            END
                            ),0)
                            FROM {$this->getSchema('orcamentovendas')} ov
                            LEFT JOIN {$this->getSchema('condicoesfinanceiras')} cf ON cf.codcondicaofinanceira = ov.codcondicaofinanceira
                            WHERE codorcamentovenda = {$dados->codorcamentovenda}



                        UNION ALL

                            SELECT
                            (SELECT '    '||'Comissão '||descricao FROM {$this->getSchema('grupocolaboradores')} WHERE codgrupocolaborador = cov.codgrupocolaborador),
                            cov.percentual*-1,

                            (
                            CASE WHEN formacalculo=1 THEN
                                (SELECT (ov.valorfinal/100)*cov.percentual FROM {$this->getSchema('orcamentovendas')} ov WHERE ov.codorcamentovenda = {$dados->codorcamentovenda})
                            ELSE
                                cov.valor
                            END
                            )*-1

                            FROM {$this->getSchema('comissoesorcamentovendas')} cov
                            WHERE cov.codorcamentovenda = {$dados->codorcamentovenda} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function changeSituacao(OrcamentoVendasVO $dados)
    {
        $dados->mandatoryProp(array("codorcamentovenda", "situacao"));
        $this->alterarDadosAMF($dados);
        return $dados;
    }

    public function listAllProductsProjectsFromPreOrder(OrcamentoVendasVO $dados)
    {

        if (empty($dados->codorcamentovenda)) {
            $dados->mandatoryProp(array("codorcamentovenda"));
        }

        $obQuery = new QueryManager();
        $sql = " SELECT
                (pp.item||' '||p.descricao||' '||p.referencia) AS seek,
				pp.codprodutoprojeto as id,
                p.descricao AS produto,
                p.referencia,
				pp.*,
                (SELECT descricao FROM {$obQuery->getSchema("estagiosprodutosprojetos")} where codestagioprodutoprojeto = pp.codestagioprodutoprojeto ) as estagio
				FROM {$obQuery->getSchema("produtosprojetos")} pp
                LEFT JOIN {$obQuery->getSchema("projetos")} pj ON pj.codprojeto = pp.codprojeto
				LEFT JOIN {$obQuery->getSchema("produtos")} p ON p.codproduto = pp.codproduto
                WHERE pj.codorcamentovenda = {$dados->codorcamentovenda} ";

        $sql .= " ORDER BY item ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

}

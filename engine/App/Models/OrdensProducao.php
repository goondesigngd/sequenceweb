<?php

class OrdensProducao extends ADAO
{

    public function listarDadosAMF(OrdensProducaoFilterVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sql = "SELECT op.*,
                    op.codordemproducao AS id,
                    coalesce((SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = op.codcadastro) ,'Cons. Final - PDV') AS cliente,
				    (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = op.codloja) AS loja,
		 		    (SELECT descricao FROM {$this->getSchema('etapasordemproducao')} WHERE codetapaordemproducao = op.codetapaordemproducao ) AS etapa,
                    (SELECT color FROM {$this->getSchema('etapasordemproducao')} WHERE codetapaordemproducao = op.codetapaordemproducao ) AS etapacolor
                   " . $this->filter($dados);

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY op.codordemproducao DESC";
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

    public function countData(OrdensProducaoFilterVO $dados = null)
    {
        $sql = " SELECT count(codordemproducao) " . $this->filter($dados);

        parent::select($sql);
        return parent::getObjetoDados();
    }

    private function filter(OrdensProducaoFilterVO $dados = null)
    {

        $sql = " FROM {$this->getSchema('ordensproducao')} op
                 INNER JOIN {$this->getSchema('cadastros')} c ON op.codcadastro = c.codcadastro
                 WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND op.codordemproducao = '{$dados->id}' ";
        }

        if (!empty($dados->codordemproducao)) {
            $sql .= " AND op.codordemproducao = '{$dados->codordemproducao}' ";
        }

        // FILTROS
        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||op.referencia||' '||cast(op.codpedidovenda as CHARACTER VARYING)||' '||coalesce(c.nome,'')||coalesce(op.observacoes,'')||' '))
			            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->tagsordensproducao)) {
            $sql .= " AND " . $dados->inForMultiSelect("op.tagsordensproducao", $dados->tagsordensproducao);
        }

        if (!empty($dados->codpedidovenda)) {
            $sql .= " AND op.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND op.referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= " AND op.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND op.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND op.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->emissaoInicial)) {
            $sql .= " AND op.dataemissao >= '{$dados->emissaoInicial}' ";
        }

        if (!empty($dados->emissaoFinal)) {
            $sql .= " AND op.dataemissao <= '{$dados->emissaoFinal}' ";
        }


        if (!empty($dados->previsaoInicial)) {
            $sql .= " AND op.dataprevisaodentrega >= '{$dados->previsaoInicial}' ";
        }

        if (!empty($dados->previsaoFinal)) {
            $sql .= " AND op.dataprevisaodentrega <= '{$dados->previsaoFinal}' ";
        }

        // havendo consutla por data de etapa, busca
        if (!empty($dados->dataEtapaInicial) || !empty($dados->dataEtapaFinal)) {

            if (!empty($dados->codetapapedido)) {

                $sql_etapa .= " AND op.codpedidovenda IN (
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
                $sql .= " AND op.codetapapedido = {$dados->codetapapedido} ";
            }
        }

        // // Inativos
        // if (isset($dados->inativar)) {
        //     if ($this->getBoolean($dados->inativar)) {
        //         $sql .= " AND op.inativar = true ";
        //     } else {
        //         $sql .= " AND op.inativar = false ";
        //     }
        // }

        return $sql;

    }

    public function inserirDadosAMF(OrdensProducaoVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codordemproducao) AS proximocodigo
												FROM {$obQuery->getSchema('ordensproducao')} op 
												WHERE op.referencia IS NULL ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('ordensproducao')}(
            									codordemproducao, referencia)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codordemproducao),0)) AS proximocodigo
												FROM {$obQuery->getSchema('ordensproducao')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(OrdensProducaoVO $dados)
    {

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("ordensproducao"));
        $obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("dataemissao", $dados->dataemissao, QueryManager::$tipo_data, $this->emptyRec);
        $obQuery->setFieldAndValue("horaemissao", $dados->horaemissao, QueryManager::$tipo_time, $this->emptyRec);
        $obQuery->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("codpedidovenda", $dados->codpedidovenda, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("dataprevisaodentrega", $dados->dataprevisaodentrega, QueryManager::$tipo_data, $this->emptyRec);
        $obQuery->setFieldAndValue("codetapaordemproducao", $dados->codetapaordemproducao, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("tagsordensproducao", $dados->tagsordensproducao, QueryManager::$tipo_char, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codordemproducao", $dados->codordemproducao, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function insertNew(OrdensProducaoVO $dados)
    {
        if (empty($dados->codordemproducao)) {
            $dados->id = $dados->codordemproducao = $this->inserirDadosAMF()->proximocodigo;
        }


        if(empty($dado->dataemissao)){
            $dados->dataemissao = $this->getCurrentDate();
        }

        if(empty($dado->dataemissao)){
            $dados->horaemissao = $this->getCurrentTime();
        }

        $dados->mandatoryProp(array("codloja", "codcadastro", "dataemissao", "referencia", "codetapaordemproducao"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    

    public function excluir(OrdensProducaoVO $dados)
    {
        $dados->mandatoryProp(array("codordemproducao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("ordensproducao")} WHERE codordemproducao = {$dados->codordemproducao} ");
    }

/**
 * Disponibilza para controleller o outros locais do sistema
 */
    public function printProductionOrder(OrdensProducaoVO $vo)
    {

        $model = new OrdensProducao();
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

        $gerador = new GeradorDePdf("Ordens de Produção");

        if ($this->getEnv("user_view_salesorder")) {
            $gerador->escreverPagina(view($this->getEnv("user_view_salesorder"), $arr_dados, $this->getUserPath("resources")), null, null, $conf);
        } else {
            $gerador->escreverPagina(view("reports." . VIEW_SALES_ORDER, $arr_dados), null, null, $conf);
        }

        return $gerador;

    }

    public function atualizaEtapaOrdensProducao(OrdensProducaoVO $dados)
    {

        $dados->mandatoryProp(array("codordemproducao"));

        $this->setTable($this->getSchema("ordensproducao"));
        $this->setFieldAndValue("codetapaordemproducao", $dados->codetapaordemproducao, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codordemproducao", $dados->codordemproducao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();

    }

}

<?php

class ContasPagar extends ADAO
{

    public function listarDadosAMF(ContasPagarFilterVO $dados = null)
    {

        $obQuery = new QueryManager();

        $filtro = "
					SELECT
                    (
                        CASE
                            WHEN (cp.posicao = 1) THEN
                            current_date - cp.vencimento
                        END
                    ) AS diasatraso,
					f.razao AS fornecedor,
					cp.*,
					l.razao
					FROM {$obQuery->getSchema('contaspagar')} cp
					LEFT JOIN {$obQuery->getSchema('fornecedores')} f ON cp.codfornecedor = f.codfornecedor
					LEFT JOIN {$obQuery->getSchema('lojas')} l ON cp.codloja = l.codloja
					WHERE cp.reciclar = false ";

        if (!empty($dados->codcontapagar)) {
            $filtro .= "AND cp.codcontapagar = {$dados->codcontapagar} ";
        }

        if (!empty($dados->codplanoconta)) {
            $filtro .= "AND cp.codplanoconta = {$dados->codplanoconta} ";
        }

        if (!empty($dados->codfornecedor)) {
            $filtro .= "AND cp.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->codloja)) {
            $filtro .= "AND cp.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->origem)) {
            $filtro .= "AND cp.origem = {$dados->origem} ";
        }

        if (!empty($dados->posicao)) {
            $filtro .= "AND cp.posicao = {$dados->posicao} ";
        }

        if (!empty($dados->documento)) {
            $filtro .= "AND cp.documento = '{$dados->documento}' ";
        }

        if (!empty($dados->parcelainicial)) {
            $filtro .= "AND cp.parcela >= {$dados->parcelainicial} ";
        }

        if (!empty($dados->parcelafinal)) {
            $filtro .= "AND cp.parcela <= {$dados->parcelafinal} ";
        }

        if (!empty($dados->emissaoinicial)) {
            $filtro .= "AND cp.emissao >= {$dados->emissaoinicial} ";
        }

        if (!empty($dados->emissaofinal)) {
            $filtro .= "AND cp.emissao <= {$dados->emissaofinal} ";
        }

        if (!empty($dados->vencimentoinicial)) {
            $filtro .= "AND cp.vencimento >= {$dados->vencimentoinicial} ";
        }

        if (!empty($dados->vencimentofinal)) {
            $filtro .= "AND cp.vencimento <= {$dados->vencimentofinal} ";
        }

        if (!empty($dados->pagamentoinicial)) {
            $filtro .= "AND cp.pagamento >= {$dados->pagamentoinicial} ";
        }

        if (!empty($dados->pagamentofinal)) {
            $filtro .= "AND cp.pagamento <= {$dados->pagamentofinal} ";
        }

        if (!empty($dados->observacoes)) {
            $filtro .= "AND cp.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        $filtro .= " ORDER BY cp.posicao, cp.vencimento ASC ";

        if (!empty($dados->limite)) {
            $filtro .= " LIMIT " . $dados->limite;
        }

        $obQuery->selectDados($filtro);

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(ContasPagarVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcontapagar) AS proximocodigo
												FROM {$obQuery->getSchema('contaspagar')} c
												WHERE c.codfornecedor is not null
												AND c.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('contaspagar')}(
            									codcontapagar, codfornecedor)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codcontapagar),0)) AS proximocodigo
												FROM {$obQuery->getSchema('contaspagar')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function insertRegistroDinamico(ContasPagarVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->selectDados("
			INSERT INTO {$obQuery->getSchema('contaspagar')}(
			            codloja,
			            codfornecedor,
			            codplanoconta,
			            documento,
			            parcela,
			            emissao,
			            vencimento,
			            pagamento,
			            valorconta,
			            valorpago,
			            valorsaldo,
			            posicao,
			            origem,
			            observacoes,
			            reciclar
			            )VALUES (
			            {$dados->codloja},
			            {$dados->codfornecedor},
			            {$dados->codplanoconta},
			            {$dados->documento},
			            {$dados->parcela},
			            {$dados->emissao},
			            {$dados->vencimento},
			            {$dados->pagamento},
			            {$dados->valorconta},
			            {$dados->valorpago},
			            {$dados->valorsaldo},
			            {$dados->posicao},
			            {$dados->origem},
			            '{$dados->observacoes}',
			            false)
			");
    }

    /**
     * Check if exist the same ID
     */
    public function checkExist(ContasPagarVO $dados)
    {

        $dados->mandatoryProp(array("codcontapagar", "codloja", "documento", "parcela"));

        $sql = " SELECT * FROM {$this->getSchema('contaspagar')}
								WHERE codcontapagar != {$dados->codcontapagar}
								AND codloja = {$dados->codloja}
								AND documento = '{$dados->documento}'
								AND parcela = {$dados->parcela}
								AND codfornecedor = {$dados->codfornecedor}
								AND reciclar = false ";

        parent::select($sql);

        return getCounter($this->result) > 0;

    }

    public function alterarDadosAMF(ContasPagarVO $dados)
    {

        //** VERIFICA SE JÁ EXISTE UMA RELACAO PRA O PEDIDO COM A MESMA SEQUENCIA
        if ($this->checkExist($dados)) {
            throw new SequenceException("Já existe um registro com o mesmo número, parcela, loja para este fornecedor.");
        }

        $this->setTable($this->getSchema("contaspagar"));

        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codplanoconta", $dados->codplanoconta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("documento", $dados->documento, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("parcela", $dados->parcela, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("emissao", $dados->emissao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("vencimento", $dados->vencimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("valorconta", $dados->valorconta, QueryManager::$tipo_number, $this->emptyRec);

        // Este valores precisam ser alimentados pela movimentações, e não manualmente.
        //$this->setFieldAndValue("valorpago", $dados->valorpago, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorsaldo", $dados->valorsaldo, QueryManager::$tipo_number, $this->emptyRec);
        //$this->setFieldAndValue("pagamento", $dados->pagamento, QueryManager::$tipo_data, $this->emptyRec);
        //$this->setFieldAndValue("posicao", $dados->posicao, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValue("origem", $dados->origem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcontapagar", $dados->codcontapagar, QueryManager::$tipo_number);

        //throw new SequenceException($this -> getPreparedUpdateStatement());

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(ContasPagarVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $contasPagarVO = new ContasPagarVO();
                $contasPagarVO->codcontapagar = $dados->selects[$i];
                $this->deleteRow($contasPagarVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(ContasPagarVO $dados)
    {

        $dados->mandatoryProp(array("codcontapagar"));

        $conta = $this->row("contaspagar", "codcontapagar", $dados->codcontapagar);

        if ($conta->get("posicao") == 2) {
            throw new SequenceException("Conta baixada não pode ser excluída antes do estorno de lançamento.");
        }

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $this->executeSql(" DELETE FROM {$obQuery->getSchema('contaspagar')}
									WHERE codcontapagar = {$dados->codcontapagar}
									AND posicao = 1 ");

        // deleta os lacamentos dos titulos
        $lancamentosVO = new LancamentosVO();
        $lancamentosVO->codmodulo = $dados->codcontapagar;
        $lancamentosVO->modulo = 2;

        $lancamentos = new Lancamentos();
        $lancamentos->deletaLancDeTitulos($lancamentosVO);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Load all records
     */
    public function getAll(ContasPagarFilterVO $dados = null)
    {

        $sql = " SELECT
                (
                    CASE
                        WHEN (cp.posicao = 1) THEN
                        current_date - cp.vencimento
                    END
                ) AS diasatraso,
                cp.codcontapagar as id,
                f.razao as fornecedor,
                (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = cp.codloja) as loja,
                cp.* " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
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

    public function toggleInativar(ContasPagarVO $dados)
    {
        $dados->mandatoryProp(["codcontapagar", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("contaspagar"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcontapagar", $dados->codcontapagar, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(ContasPagarVO $dados = null) {
        $sql = " SELECT count(cp.codcontapagar), sum(cp.valorconta) AS valorcontatotal, sum(cp.valorpago) AS valorpagototal, sum(cp.valorsaldo) AS valorsaldototal " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(ContasPagarVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('contaspagar')} cp 
                LEFT JOIN {$this->getSchema('fornecedores')} f ON cp.codfornecedor = f.codfornecedor 
	            WHERE cp.reciclar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND cp.codcontapagar = {$dados->id} ";
        }

        if (!empty($dados->codcontapagar)) {
            $sql .= "AND cp.codcontapagar = {$dados->codcontapagar} ";
        }

        if (!empty($dados->codplanoconta)) {
            $sql .= "AND cp.codplanoconta = {$dados->codplanoconta} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= "AND cp.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= "AND cp.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->origem)) {
            $sql .= "AND cp.origem = {$dados->origem} ";
        }

        if (!empty($dados->posicao)) {
            $sql .= "AND cp.posicao = {$dados->posicao} ";
        }

        if (!empty($dados->documento)) {
            $sql .= "AND cp.documento = '{$dados->documento}' ";
        }

        if (!empty($dados->parcela)) {
            $sql .= " AND cp.parcela = {$dados->parcela} ";
        }

        if (!empty($dados->parcelainicial)) {
            $sql .= "AND cp.parcela >= {$dados->parcelainicial} ";
        }

        if (!empty($dados->parcelafinal)) {
            $sql .= "AND cp.parcela <= {$dados->parcelafinal} ";
        }

        if (!empty($dados->emissaoinicial)) {
            $sql .= "AND cp.emissao >= '{$dados->emissaoinicial}' ";
        }

        if (!empty($dados->emissaofinal)) {
            $sql .= "AND cp.emissao <= '{$dados->emissaofinal}' ";
        }

        if (!empty($dados->vencimentoinicial)) {
            $sql .= "AND cp.vencimento >= '{$dados->vencimentoinicial}' ";
        }

        if (!empty($dados->vencimentofinal)) {
            $sql .= "AND cp.vencimento <= '{$dados->vencimentofinal}' ";
        }

        if (!empty($dados->pagamentoinicial)) {
            $sql .= "AND cp.pagamento >= '{$dados->pagamentoinicial}' ";
        }

        if (!empty($dados->pagamentofinal)) {
            $sql .= "AND cp.pagamento <= '{$dados->pagamentofinal}' ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= "AND cp.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->seek)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(f.razao,' ')||coalesce(f.fantasia,' ')||coalesce(cp.documento,' ')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";

        }

        return $sql;

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewBlock(ContasPagarVO $dados)
    {
        if (empty($dados->codcontapagar)) {
            $dados->codcontapagar = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codfornecedor", "parcela", "codloja", "codplanoconta", "documento", "parcela", "vencimento", "emissao"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function listToReport(ContasPagarFilterVO $dados = null)
    {
        $this->sql = "SELECT (SELECT razao FROM " . $this->getSchema('fornecedores') . " WHERE codfornecedor = cp.codfornecedor) AS razao, "
        . "(SELECT descricao FROM " . $this->getSchema('v_planocontas') . " WHERE codplanoconta = cp.codplanoconta) AS planocontas, "
        . "cp.* FROM " . $this->getSchema('contaspagar') . " cp WHERE reciclar=false ";

        if (!is_null($dados->codloja)) {
            $this->sql .= " AND cp.codloja = {$dados->codloja} ";
        }

        if (!is_null($dados->emissaoinicial)) {
            $this->sql .= " AND cp.emissao >= '{$dados->emissaoinicial}' ";
        }

        if (!is_null($dados->emissaofinal)) {
            $this->sql .= " AND cp.emissao <= '{$dados->emissaofinal}' ";
        }

        if (!is_null($dados->vencimentoinicial)) {
            $this->sql .= " AND cp.vencimento >= '{$dados->vencimentoinicial}' ";
        }

        if (!is_null($dados->vencimentofinal)) {
            $this->sql .= " AND cp.vencimento <= '{$dados->vencimentofinal}' ";
        }

        if (!is_null($dados->pagamentoinicial)) {
            $this->sql .= " AND cp.pagamento >= '{$dados->pagamentoinicial}' ";
        }

        if (!is_null($dados->pagamentofinal)) {
            $this->sql .= " AND cp.pagamento <= '{$dados->pagamentofinal}' ";
        }

        if (!is_null($dados->codfornecedor)) {
            $this->sql .= " AND cp.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!is_null($dados->documento)) {
            $this->sql .= " AND cp.documento = '{$dados->documento}' ";
        }

        if (!is_null($dados->posicao)) {
            $this->sql .= " AND cp.posicao = {$dados->posicao} ";
        }

        if (!is_null($dados->parcela)) {
            $this->sql .= " AND cp.parcela = {$dados->parcela} ";
        }

        if (!is_null($dados->parcelainicial)) {
            $this->sql .= " AND cp.parcela >= {$dados->parcelainicial} ";
        }

        if (!is_null($dados->parcelafinal)) {
            $this->sql .= " AND cp.parcela <= {$dados->parcelafinal} ";
        }

        if (!is_null($dados->codplanoconta)) {
            $this->sql .= " AND cp.codplanoconta = {$dados->codplanoconta} ";
        }

        if (!is_null($dados->codcontapagar)) {
            $this->sql .= " AND cp.codcontapagar = {$dados->codcontapagar} ";
        }

        $this->sql .= " ORDER BY cp.documento, cp.parcela ASC ";

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

// Downloag plan of products
    public function listToDownloadPlan(ContasPagarFilterVO $dados)
    {
        $sql = " SELECT
    cp.codcontapagar,
    cp.codloja,
    cp.codfornecedor,
    (SELECT razao FROM {$this->getSchema('fornecedores')} WHERE codfornecedor = cp.codfornecedor) AS fornecedor,
    cp.codplanoconta,
    (SELECT descricao FROM  {$this->getSchema('planocontas')} WHERE codplanoconta = cp.codplanoconta) AS planocontas,
    cp.documento,
    cp.parcela,
    cp.emissao,
    cp.vencimento,
    cp.pagamento,
    cp.valorconta,
    cp.valorpago,
    cp.valorsaldo,
    cp.posicao,
    cp.origem,
    cp.observacoes,
    (
        CASE
            WHEN (posicao = 1) THEN
                current_date - cp.vencimento
        END
    ) AS diasatraso
    FROM {$this->getSchema('contaspagar')} cp
    WHERE cp.reciclar = false ";

        // se houver somente numero de faturamento.
        if (!empty($dados->codfaturamento)) {
            $sql .= " AND cp.codfaturamento = {$dados->codfaturamento} ";
        }

        if (!empty($dados->documento)) {
            $sql .= " AND cp.documento = '{$dados->documento}' ";
        }

        if (!empty($dados->parcela)) {
            $sql .= " AND cp.parcela = {$dados->parcela} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND cp.codfornecedor = {$dados->codfornecedor} ";
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->codloja)) {
            $sql .= " AND cp.codloja = {$dados->codloja} ";
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->codcontapagar)) {
            $sql .= " AND cp.codcontapagar = {$dados->codcontapagar} ";
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->posicao)) {
            $sql .= " AND cp.posicao = {$dados->posicao} ";
        }

        if (!empty($dados->hash)) {
            $sql .= " AND cp.hash = '{$dados->hash}' ";
        }

        if (!empty($dados->parcelainicial)) {
            $sql .= " AND cp.parcela >= '{$dados->parcelainicial} ";
        }

        if (!empty($dados->parcelafinal)) {
            $sql .= " AND cp.parcela <= '{$dados->parcelafinal} ";
        }

        if (!empty($dados->emissaoinicial)) {
            $sql .= " AND cp.emissao >= '{$dados->emissaoinicial}' ";
        }

        if (!empty($dados->emissaofinal)) {
            $sql .= " AND cp.emissao <= '{$dados->emissaofinal}' ";
        }

        if (!empty($dados->vencimentoinicial)) {
            $sql .= " AND cp.vencimento >= '{$dados->vencimentoinicial}' ";
        }

        if (!empty($dados->vencimentofinal)) {
            $sql .= " AND cp.vencimento <= '{$dados->vencimentofinal}' ";
        }

        if (!empty($dados->pagamentoinicial)) {
            $sql .= " AND cp.pagamento >= '{$dados->pagamentoinicial}' ";
        }

        if (!empty($dados->pagamentofinal)) {
            $sql .= " AND cp.pagamento <= '{$dados->pagamentofinal}' ";
        }

        $sql .= " ORDER BY cp.vencimento ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }
}

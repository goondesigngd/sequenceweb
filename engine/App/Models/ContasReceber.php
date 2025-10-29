<?php

use OpenBoleto\Agente;
use OpenBoleto\Banco\Sicredi;

class ContasReceber extends ADAO
{

    public function listarDadosAMF(ContasReceberFilterVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sql = "
		SELECT
			'true' as gerar,
			(
				CASE
                    WHEN (posicao = 1) THEN
					    current_date - cr.vencimento
				END
			) AS diasatraso,
			c.nome,
			cr.*,
			l.razao
			FROM {$obQuery->getSchema('contasreceber')} cr
			LEFT JOIN {$obQuery->getSchema('cadastros')} c ON cr.codcliente = c.codcadastro
			LEFT JOIN {$obQuery->getSchema('lojas')} l     ON cr.codloja = l.codloja
			WHERE cr.reciclar = false ";

        if (!empty($dados->codcontareceber)) {
            $sql .= "AND cr.codcontareceber = {$dados->codcontareceber} ";
        }

        if (!empty($dados->codplanoconta)) {
            $sql .= "AND cr.codplanoconta = {$dados->codplanoconta} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= "AND cr.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= "AND cr.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->origem)) {
            $sql .= "AND cr.origem = {$dados->origem} ";
        }

        if (!empty($dados->posicao)) {
            $sql .= "AND cr.posicao = {$dados->posicao} ";
        }

        if (!empty($dados->documento)) {
            $sql .= "AND cr.documento = '{$dados->documento}' ";
        }

        if (!empty($dados->codcontrato)) {
            $sql .= "AND cr.codcontrato = {$dados->codcontrato} ";
        }

        if (!empty($dados->parcelainicial)) {
            $sql .= "AND cr.parcela >= {$dados->parcelainicial} ";
        }

        if (!empty($dados->parcelafinal)) {
            $sql .= "AND cr.parcela <= {$dados->parcelafinal} ";
        }

        if (!empty($dados->emissaoinicial)) {
            $sql .= "AND cr.emissao >= {$dados->emissaoinicial} ";
        }

        if (!empty($dados->emissaofinal)) {
            $sql .= "AND cr.emissao <= {$dados->emissaofinal} ";
        }

        if (!empty($dados->vencimentoinicial)) {
            $sql .= "AND cr.vencimento >= {$dados->vencimentoinicial} ";
        }

        if (!empty($dados->vencimentofinal)) {
            $sql .= "AND cr.vencimento <= {$dados->vencimentofinal} ";
        }

        if (!empty($dados->pagamentoinicial)) {
            $sql .= "AND cr.pagamento >= {$dados->pagamentoinicial} ";
        }

        if (!empty($dados->pagamentofinal)) {
            $sql .= "AND cr.pagamento <= {$dados->pagamentofinal} ";
        }

        if (!empty($dados->codbordero)) {
            $sql .= "AND cr.codbordero = {$dados->codbordero} ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= "AND cr.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->hash)) {
            $sql .= "AND cr.hash = '{$dados->hash}' ";
        }

        // Este filtro e usado pela consulta de titulos para
        // geracao dos borderos, se a propriedade bordera nao
        // estiver nula entao nao traga os titulos que ja estao vinculados a um bordero.

        if (($dados->borderosVO != null) or ($dados->boletosVO != null)) {
            $sql .= " AND ((cr.codbordero is null) OR (cr.codbordero < 1)) ";
        }

        // altera a ordenacao e houver codigo de cliente
        if (!empty($dados->codcliente)) {
            $sql .= " ORDER BY cr.documento, cr.parcela ASC ";
        } else {
            $sql .= " ORDER BY cr.posicao, cr.vencimento ASC ";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT " . $dados->limite;
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista registros para cobraça no envio ao cliente
     */
    public function listToBilling(ContasReceberVO $dados = null)
    {

        $sql = " SELECT *,
			(
				CASE
                    WHEN (posicao = 1) THEN
					    current_date - cr.vencimento
				END
			) AS diasatraso
			FROM {$this->getSchema('contasreceber')} cr
            WHERE cr.reciclar = false
            AND cr.posicao = 1 ";

        // se houver somente numero de faturamento.
        if (!empty($dados->codfaturamento)) {
            $sql .= " AND cr.codfaturamento = {$dados->codfaturamento} ";
            $this->lock = false;
        }

        if (!empty($dados->documento)) {
            $sql .= " AND cr.documento = '{$dados->documento}' ";
            $this->lock = false;
        }

        if (!empty($dados->parcela)) {
            $sql .= " AND cr.parcela = {$dados->parcela} ";
            $this->lock = false;
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND cr.codcliente = {$dados->codcliente} ";
            $this->lock = false;
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->codloja)) {
            $sql .= " AND cr.codloja = {$dados->codloja} ";
            $this->lock = false;
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->codcontareceber)) {
            $sql .= " AND cr.codcontareceber = {$dados->codcontareceber} ";
            $this->lock = false;
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->posicao)) {
            $sql .= " AND cr.posicao = {$dados->posicao} ";
            $this->lock = false;
        }

        if (!empty($dados->hash)) {
            $sql .= "AND cr.hash = '{$dados->hash}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND cr.codcontareceber = 0 ";
        }

        $sql .= " ORDER BY cr.vencimento ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToDocuments(ContasReceberVO $dados = null)
    {

        $sql = " SELECT *
			FROM {$this->getSchema('contasreceber')} cr
			WHERE cr.reciclar = false ";

        // se houver somente numero de faturamento.
        if (!empty($dados->codfaturamento)) {
            $sql .= " AND cr.codfaturamento = {$dados->codfaturamento} ";
            $this->lock = false;
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->codloja)) {
            $sql .= " AND cr.codloja = {$dados->codloja} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND cr.codcontareceber = 0";
        }

        $sql .= " ORDER BY cr.codcontareceber ASC ";

        //throw new Exception($this -> sql);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ContasReceberVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcontareceber) AS proximocodigo
												FROM {$obQuery->getSchema('contasreceber')} c
												WHERE c.codcliente is not null
												AND c.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('contasreceber')}(
            									codcontareceber, codcliente, hash)
    											VALUES (null,null, '{$this->compositeToken()}') ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codcontareceber),0)) AS proximocodigo
												FROM {$obQuery->getSchema('contasreceber')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function insertRegistroDinamico(ContasReceberVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->codcliente = TrataCaracteres::controleValorZerado($dados->codcliente);
        $dados->codcontrato = TrataCaracteres::controleValorZerado($dados->codcontrato);
        $dados->codloja = TrataCaracteres::controleValorZerado($dados->codloja);
        $dados->codplanoconta = TrataCaracteres::controleValorZerado($dados->codplanoconta);

        $obQuery->updateDados("
			INSERT INTO {$obQuery->getSchema('contasreceber')}(
			            codcontrato,
			            codloja,
			            codcliente,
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
                        reciclar,
                        hash
			            )VALUES (
			            {$dados->codcontrato},
			            {$dados->codloja},
			            {$dados->codcliente},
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
                        false,
                        '{$this->compositeToken()}')
			");
    }

    /**
     * Check if exist the same ID
     */
    public function checkExist(ContasReceberVO $dados)
    {

        $dados->mandatoryProp(array("codcontareceber", "codloja", "documento", "parcela"));

        $sql = " SELECT * FROM {$this->getSchema('contasreceber')}
								WHERE codcontareceber != {$dados->codcontareceber}
								AND codloja = {$dados->codloja}
								AND documento = '{$dados->documento}'
								AND parcela = {$dados->parcela}
								AND codcliente = {$dados->codcliente}
								AND reciclar = false ";

        parent::select($sql);

        return getCounter($this->result) > 0;

    }

    public function alterarDadosAMF(ContasReceberVO $dados)
    {

        //** VERIFICA SE JÁ EXISTE UMA RELACAO PRA O PEDIDO COM A MESMA SEQUENCIA
        if ($this->checkExist($dados)) {
            throw new SequenceException("Já existe um registro com o mesmo número, parcela, loja para este cliente.");
        }

        $this->setTable($this->getSchema("contasreceber"));
        $this->setFieldAndValue("codcontrato", $dados->codcontrato, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfaturamento", $dados->codfaturamento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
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
        $this->setFieldAndValue("transactioncode", $dados->transactioncode, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("metodopagamento", $dados->metodopagamento, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("linkboleto", $dados->linkboleto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codportador", $dados->codportador, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcontareceber", $dados->codcontareceber, QueryManager::$tipo_number);

        //throw new SequenceException($this -> getPreparedUpdateStatement());

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(ContasReceberVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $contasReceberVO = new ContasReceberVO();
                $contasReceberVO->codcontareceber = $dados->selects[$i];
                $this->excluir($contasReceberVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(ContasReceberVO $dados)
    {

        $dados->mandatoryProp(array("codcontareceber"));

        $conta = $this->row("contasreceber", "codcontareceber", $dados->codcontareceber);

        if ($conta->get("posicao") == 2) {
            throw new SequenceException("Conta baixada não pode ser excluída antes do estorno de lançamento.");
        }

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $this->executeSql(" DELETE FROM {$obQuery->getSchema('contasreceber')}
									WHERE codcontareceber = {$dados->codcontareceber}
									AND posicao = 1 ");

        // deleta os lacamentos dos titulos
        $lancamentosVO = new LancamentosVO();
        $lancamentosVO->codmodulo = $dados->codcontareceber;
        $lancamentosVO->modulo = 1;

        $lancamentos = new Lancamentos();
        $lancamentos->deletaLancDeTitulos($lancamentosVO);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Load all records
     */
    public function getAll(ContasReceberVO $dados = null)
    {

        $sql = " SELECT
			(
				CASE
                    WHEN (posicao = 1) THEN
					    current_date - cr.vencimento
				END
			) AS diasatraso,
                cr.codcontareceber as id,
                c.nome as cliente,
                (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = cr.codloja) as loja,
                (SELECT count(*) FROM {$this->getSchema('relacaoboletoscontasreceber')} WHERE codcontareceber = cr.codcontareceber) as qtdeboletos,
                cr.* " . $this->getFilter($dados);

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

    public function toggleInativar(ContasReceberVO $dados)
    {
        $dados->mandatoryProp(["contasreceber", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("codcontareceber"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcontareceber", $dados->codcontareceber, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(ContasReceberVO $dados = null)
    {
        $sql = " SELECT count(cr.codcontareceber), sum(cr.valorconta) AS valorcontatotal, sum(cr.valorpago) AS valorpagototal, sum(cr.valorsaldo) AS valorsaldototal " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(ContasReceberVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('contasreceber')} cr 
                LEFT JOIN {$this->getSchema('cadastros')} c ON cr.codcliente = c.codcadastro 
	            WHERE cr.reciclar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND cr.codcontareceber = {$dados->id} ";
        }

        if (!empty($dados->codcontareceber)) {
            $sql .= "AND cr.codcontareceber = {$dados->codcontareceber} ";
        }

        if (!empty($dados->codplanoconta)) {
            $sql .= "AND cr.codplanoconta = {$dados->codplanoconta} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= "AND cr.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= "AND cr.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->origem)) {
            $sql .= "AND cr.origem = {$dados->origem} ";
        }

        if (!empty($dados->posicao)) {
            $sql .= "AND cr.posicao = {$dados->posicao} ";
        }

        if (!empty($dados->documento)) {
            $sql .= "AND cr.documento = '{$dados->documento}' ";
        }

        if (!empty($dados->codcontrato)) {
            $sql .= "AND cr.codcontrato = {$dados->codcontrato} ";
        }

        if (!empty($dados->parcela)) {
            $sql .= " AND cr.parcela = {$dados->parcela} ";
        }

        if (!empty($dados->parcelainicial)) {
            $sql .= "AND cr.parcela >= {$dados->parcelainicial} ";
        }

        if (!empty($dados->parcelafinal)) {
            $sql .= "AND cr.parcela <= {$dados->parcelafinal} ";
        }

        if (!empty($dados->emissaoinicial)) {
            $sql .= "AND cr.emissao >= '{$dados->emissaoinicial}' ";
        }

        if (!empty($dados->emissaofinal)) {
            $sql .= "AND cr.emissao <= '{$dados->emissaofinal}' ";
        }

        if (!empty($dados->vencimentoinicial)) {
            $sql .= "AND cr.vencimento >= '{$dados->vencimentoinicial}' ";
        }

        if (!empty($dados->vencimentofinal)) {
            $sql .= "AND cr.vencimento <= '{$dados->vencimentofinal}' ";
        }

        if (!empty($dados->pagamentoinicial)) {
            $sql .= "AND cr.pagamento >= '{$dados->pagamentoinicial}' ";
        }

        if (!empty($dados->pagamentofinal)) {
            $sql .= "AND cr.pagamento <= '{$dados->pagamentofinal}' ";
        }

        if (!empty($dados->codbordero)) {
            $sql .= "AND cr.codbordero = {$dados->codbordero} ";
        }

        if (!empty($dados->observacoes)) {
            $sql .= "AND cr.observacoes ILIKE '%{$dados->observacoes}%' ";
        }

        if (!empty($dados->hash)) {
            $sql .= "AND cr.hash = '{$dados->hash}' ";
        }

        if (!empty($dados->seek)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(c.nome,'')||coalesce(c.fantasia,'')||coalesce(cr.documento,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";

        }

// Este filtro e usado pela consulta de titulos para
        // geracao dos borderos, se a propriedade bordera nao
        // estiver nula entao nao traga os titulos que ja estao vinculados a um bordero.

        if (($dados->borderosVO != null) or ($dados->boletosVO != null)) {
            $sql .= " AND ((cr.codbordero is null) OR (cr.codbordero < 1)) ";
        }

        // altera a ordenacao e houver codigo de cliente
        // if (!empty($dados->codcliente)) {
        //     $sql .= " ORDER BY cr.documento, cr.parcela ASC ";
        // } else {
        //     $sql .= " ORDER BY cr.posicao, cr.vencimento ASC ";
        // }

        return $sql;

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewBlock(ContasReceberVO $dados)
    {
        if (empty($dados->codcontareceber)) {
            $dados->codcontareceber = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        //$dados->mandatoryProp(array("codloja", "codcontareceber"));
        $dados->mandatoryProp(array("codcliente", "parcela", "codloja", "documento", "codplanoconta", "parcela", "vencimento", "emissao"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    /**
     *
     * Este metodo deleta as contas que ainda n�o foram baixadas quando o contrato � gerado.
     * @param ContasReceberVO $dados
     */
    public function deletarContasGerarContrato(ContasReceberVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados("
									DELETE FROM {$obQuery->getSchema('contasreceber')}
									WHERE codcontrato = {$dados->codcontrato}
									AND posicao = 1
									AND origem = {$dados->origem}
									");
        return $obQuery->getObjetoDados();
    }

    /**
     *
     * Este metodo deleta as contas que ainda n�o foram baixadas quando a nota � gerada.
     * @param ContasReceberVO $dados
     */
    public function deletarContasGerarFaturamento(ContasReceberVO $dados)
    {

        $obQuery = new QueryManager();

        $sql = " DELETE FROM {$obQuery->getSchema('contasreceber')}
									WHERE documento = '{$dados->documento}'
									AND posicao = 1
									AND origem = {$dados->origem}
									AND codloja = {$dados->codloja}
									AND codfaturamento = {$dados->codfaturamento} ";
        //throw new Exception($sql);

        $obQuery->deleteDados($sql);
        return $obQuery->getObjetoDados();
    }

    public function listaTitulosNotasBoletos(ContasReceberVO $dados = null)
    {

        $obQuery = new QueryManager();

        $filtro = " SELECT
					c.nome,
					cr.*,
					l.razao
					FROM {$obQuery->getSchema('contasreceber')} cr
					LEFT JOIN {$obQuery->getSchema('cadastros')} c ON cr.codcliente = c.codcadastro
					LEFT JOIN {$obQuery->getSchema('lojas')} l     ON cr.codloja = l.codloja
					WHERE cr.reciclar = false ";

        if (!empty($dados->documento)) {
            $filtro .= "AND cr.documento = '{$dados->documento}' ";
        } elseif (!empty($dados->codcontrato)) {
            $filtro .= "AND cr.codcontrato = {$dados->codcontrato} ";
        }

        $filtro .= " AND cr.codloja = {$dados->codloja} ";

        $filtro .= " AND cr.origem = {$dados->origem} ";

        $filtro .= " ORDER BY cr.vencimento ASC ";

        $obQuery->selectDados($filtro);

        return $obQuery->getObjetoDados();
    }

    // Alterar por Border�
    public function alterarTitulosBorderos(ContasReceberVO $dados)
    {

        $obQuery = new QueryManager();

        //$dados -> codbordero = TrataCaracteres::controleValorZerado($dados -> codbordero);

        $obQuery->selectDados(" UPDATE {$obQuery->getSchema('contasreceber')} SET
									codbordero = {$dados->codbordero}
									WHERE codcontareceber = {$dados->codcontareceber}
									AND codcliente = {$dados->codcliente}
									AND codloja = {$dados->codloja}
									AND posicao = 1
								");

        return $obQuery->getObjetoDados();
    }

    public function alterarTitulosBoletos(ContasReceberVO $dados)
    {

        $obQuery = new QueryManager();

        //$dados->codbordero = TrataCaracteres::controleValorZerado ( $dados->codbordero );

        $obQuery->selectDados(" UPDATE {$obQuery->getSchema('contasreceber')}  SET
									nossonumero = '{$dados->nossonumero}',
									coddadobancario = {$dados->coddadobancario},
									codigodigitavel = '{$dados->codigodigitavel}',
									codigobarras	= '{$dados->codigobarras}'
									WHERE codcontareceber = {$dados->codcontareceber}
									AND codloja = {$dados->codloja}
									AND posicao = 1
								");

        return $obQuery->getObjetoDados();
    }

    /* Coleta informacoes do modulo financeiro e cria notificacoes */
    public function newsPaperNotify()
    {

        /**
         * lista as contas de um determinado período
         * E cria uma notificacao apartir disto
         */

        $contasReceberVO = new ContasReceberVO();
        $contasReceberVO->posicao = 1;
        /* pega somente o dia de amanha */
        $contasReceberVO->vencimentoinicial = $this->setQuotationMarkToDb($this->getCurrentDate(1));
        $contasReceberVO->vencimentofinal = $this->setQuotationMarkToDb($this->getCurrentDate(1));

        $this->listarDadosAMF($contasReceberVO);

        if ($this->countResults > 0) {
            $this->newNotification("Olá financeiro, existem {$this->countResults} registros com vencimento para amanha.", "Sr(a). Financeiro");

        }

    }

    public function listToReport(ContasReceberFilterVO $dados = null)
    {
        $sql = " SELECT 
        c.nome AS nome, 
        (SELECT max(emailnfe) FROM {$this->getSchema('formascontatos')} WHERE codcadastro = cr.codcliente) AS emailnfe, 
        (SELECT descricao FROM {$this->getSchema('planocontas')} WHERE codplanoconta = cr.codplanoconta) AS planocontas, 
        cr.* 
        FROM {$this->getSchema('contasreceber')} cr 
        LEFT JOIN {$this->getSchema('cadastros')} c ON c.codcadastro = cr.codcliente 
        WHERE cr.reciclar = false ";

        if (!is_null($dados->codloja)) {
            $sql .= " AND cr.codloja = {$dados->codloja} ";
        }

        if (!is_null($dados->emissaoinicial)) {
            $sql .= " AND cr.emissao >= '{$dados->emissaoinicial}' ";
        }

        if (!is_null($dados->emissaofinal)) {
            $sql .= " AND cr.emissao <= '{$dados->emissaofinal}' ";
        }

        if (!is_null($dados->vencimentoinicial)) {
            $sql .= " AND cr.vencimento >= '{$dados->vencimentoinicial}' ";
        }

        if (!is_null($dados->vencimentofinal)) {
            $sql .= " AND cr.vencimento <= '{$dados->vencimentofinal}' ";
        }

        if (!is_null($dados->pagamentoinicial)) {
            $sql .= " AND cr.pagamento >= '{$dados->pagamentoinicial}' ";
        }

        if (!is_null($dados->pagamentofinal)) {
            $sql .= " AND cr.pagamento <= '{$dados->pagamentofinal}' ";
        }

        if (!is_null($dados->codcliente)) {
            $sql .= " AND cr.codcliente = '{$dados->codcliente}' ";
        }

        if (!is_null($dados->documento)) {
            $sql .= " AND cr.documento = '{$dados->documento}' ";
        }

        if (!is_null($dados->posicao)) {
            $sql .= " AND cr.posicao = {$dados->posicao} ";
        }

        if (!is_null($dados->parcelainicial)) {
            $sql .= " AND cr.parcela >= {$dados->parcelainicial} ";
        }

        if (!is_null($dados->parcelafinal)) {
            $sql .= " AND cr.parcela <=  {$dados->parcelafinal} ";
        }

        if (!is_null($dados->codplanoconta)) {
            $sql .= " AND cr.codplanoconta = {$dados->codplanoconta} ";
        }

        if (!is_null($dados->codcontareceber)) {
            $sql .= " AND cr.codcontareceber = {$dados->codcontareceber} ";
        }

        $sql .= " ORDER BY c.nome ASC, cr.documento ASC, cr.parcela ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function generateBoleto(ContasReceberVO $contasReceberVO)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $contasReceber = new ContasReceber();
        $contasReceber->listToBilling($contasReceberVO);

        if (getCounter($contasReceber->result) == 0) {

            $contasReceber = new ContasReceber();
            $contasReceberVO = $contasReceber->insertNew($contasReceberVO);

            $contasReceber = new ContasReceber();
            $contasReceber->listToBilling($contasReceberVO);

        }

        /**
         * Dados da loja
         */
        $loja = $this->row("lojas", "codloja", $contasReceber->get("codloja"));
        $estado = $this->row("estados", "codestado", $loja->get('codestado'));
        $cidade = $this->row("cidades", "codcidade", $loja->get('codcidade'));

        $cedente = new Agente($loja->get('razao'), $loja->get('cnpj'), $loja->get('endereco'), $loja->get('cep'), $cidade->get('descricao'), $cidade->get('siglaestado'));

        /**
         * Dados do cliente
         */

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $contasReceber->get('codcliente');

        $cadastros = new Cadastros();
        $cadastros->listToServices($cadastrosVO);

        $pedidoVendasVO = new PedidoVendasVO();
        $pedidoVendasVO->codcliente = $contasReceber->get('codcliente');
        $pedidoVendasVO->codloja = $contasReceber->get('codloja');
        $pedidoVendasVO->codpedidovenda = $contasReceber->get('documento');

        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->listToServices($pedidoVendasVO);

        $endereco = $this->row("enderecos", "codendereco", $pedidoVendas->get('codendereco'));
        $estado = $this->row("estados", "codestado", $endereco->get('codestado'));

        $sacado = new Agente($cadastros->get('nome'), $cadastros->get('cpf'), $endereco->get('endereco') . ", " . $endereco->get('numero') . " " . $endereco->get('complemento'), $endereco->get('cep'), $endereco->get('adicional1') . " - " . $endereco->get('adicional2'), $estado->get('sigla'));

        $boleto = new Sicredi(array(
            // Parâmetros obrigatórios
            'valor' => $contasReceber->get("valorconta"),
            'sequencial' => $contasReceber->get("codcontareceber"), // 5 dígitos
            'sacado' => $sacado,
            'cedente' => $cedente,
            'agencia' => 718, // 4 dígitos
            'carteira' => '51', // 3 dígitos
            'conta' => 10295, // 5 dígitos
            'contaDv' => 3,
            'numeroDocumento' => $contasReceber->get("documento") . '/' . $contasReceber->get("parcela"), // 7 dígitos
            // Parâmetros recomendáveis
            //'logoPath' => 'http://empresa.com.br/logo.jpg', // Logo da sua empresa
            'logoPath' => get_logo($loja->get("codloja")),
            'descricaoDemonstrativo' => array( // Até 5
                'Compra de materiais cosméticos',
                'Compra de alicate',
            ),
            'instrucoes' => array( // Até 8
                //'Após o dia 30/11 cobrar 2% de mora e 1% de juros ao dia.',//
                'Caixa: Não receber após a data de vencimento.',
                '**** VALORES EM REAIS *****',
                'ATENCAO:',
                'O pedido apenas será liberado após o pagamento deste boleto.',
                'Pagamentos com cheque serão liberados após a compensação',
            ),

            // Parâmetros opcionais
            //'resourcePath' => '../resources',
            'moeda' => Sicredi::MOEDA_REAL,
            'dataDocumento' => new DateTime($contasReceber->get('emissao')),
            'dataVencimento' => new DateTime($contasReceber->get('vencimento')),
            'dataProcessamento' => new DateTime($contasReceber->get('emissao')),
            //'contraApresentacao' => true,
            //'pagamentoMinimo' => 23.00,
            'aceite' => 'N',
            //'especieDoc' => 'ABC',
            //'usoBanco' => 'Uso banco',
            //'layout' => 'layout.phtml',
            //'logoPath' => 'http://boletophp.com.br/img/opensource-55x48-t.png',
            //'sacadorAvalista' => new Agente('Antônio da Silva', '02.123.123/0001-11'),
            //'descontosAbatimentos' => 123.12,
            //'moraMulta' => 123.12,
            //'outrasDeducoes' => 123.12,
            //'outrosAcrescimos' => 123.12,
            //'valorCobrado' => 123.12,
            //'valorUnitario' => 123.12,
            //'quantidade' => 1,
        ));

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $boleto->getOutput();
    }

    public function insertNew(ContasReceberVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        $dados->mandatoryProp(array("codloja", "codcliente", "documento", "valorconta", "origem"));

        if (empty($dados->codcontareceber)) {
            $dados->codcontareceber = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->parcela)) {
            $dados->parcela = 1;
        }

        if (empty($dados->emissao)) {
            $dados->emissao = $this->getCurrentDate();
        }

        if (empty($dados->vencimento)) {
            $dados->vencimento = $this->getCurrentDate("+3");
        }

        if (empty($dados->observacoes)) {
            $dados->observacoes = "Conta gerada automaticamente pela API.";
        }

        $dados->codplanoconta = 15;
        $dados->posicao = 1;

        $this->alterarDadosAMF($dados);

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

        return $dados;

    }

    // Downloag plan of products
    public function listToDownloadPlan(ContasReceberFilterVO $dados)
    {
        $sql = " SELECT
        cr.codcontareceber,
        cr.codloja,
        cr.codcliente,
        (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = cr.codcliente) AS cliente,
        cr.codplanoconta,
        (SELECT descricao FROM  {$this->getSchema('planocontas')} WHERE codplanoconta = cr.codplanoconta) AS planocontas,
        cr.documento,
        cr.parcela,
        cr.emissao,
        cr.vencimento,
        cr.pagamento,
        cr.valorconta,
        cr.valorpago,
        cr.valorsaldo,
        cr.posicao,
        cr.origem,
        cr.observacoes,
        (
            CASE
                WHEN (posicao = 1) THEN
                    current_date - cr.vencimento
            END
        ) AS diasatraso
        FROM {$this->getSchema('contasreceber')} cr
        WHERE cr.reciclar = false ";

        // se houver somente numero de faturamento.
        if (!empty($dados->codfaturamento)) {
            $sql .= " AND cr.codfaturamento = {$dados->codfaturamento} ";
        }

        if (!empty($dados->documento)) {
            $sql .= " AND cr.documento = '{$dados->documento}' ";
        }

        if (!empty($dados->parcela)) {
            $sql .= " AND cr.parcela = {$dados->parcela} ";
        }

        if (!empty($dados->codcliente)) {
            $sql .= " AND cr.codcliente = {$dados->codcliente} ";
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->codloja)) {
            $sql .= " AND cr.codloja = {$dados->codloja} ";
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->codcontareceber)) {
            $sql .= " AND cr.codcontareceber = {$dados->codcontareceber} ";
        }

        // se houver somente numero de faturamento.
        if (!empty($dados->posicao)) {
            $sql .= " AND cr.posicao = {$dados->posicao} ";
        }

        if (!empty($dados->hash)) {
            $sql .= " AND cr.hash = '{$dados->hash}' ";
        }

        if (!empty($dados->parcelainicial)) {
            $sql .= " AND cr.parcela >= '{$dados->parcelainicial}' ";
        }

        if (!empty($dados->parcelafinal)) {
            $sql .= " AND cr.parcela <= '{$dados->parcelafinal}' ";
        }

        if (!empty($dados->emissaoinicial)) {
            $sql .= " AND cr.emissao >= '{$dados->emissaoinicial}' ";
        }

        if (!empty($dados->emissaofinal)) {
            $sql .= " AND cr.emissao <= '{$dados->emissaofinal}' ";
        }

        if (!empty($dados->vencimentoinicial)) {
            $sql .= " AND cr.vencimento >= '{$dados->vencimentoinicial}' ";
        }

        if (!empty($dados->vencimentofinal)) {
            $sql .= " AND cr.vencimento <= '{$dados->vencimentofinal}' ";
        }

        if (!empty($dados->pagamentoinicial)) {
            $sql .= " AND cr.pagamento >= '{$dados->pagamentoinicial}' ";
        }

        if (!empty($dados->pagamentofinal)) {
            $sql .= " AND cr.pagamento <= '{$dados->pagamentofinal}' ";
        }

        $sql .= " ORDER BY cr.vencimento ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // Downloag plan of products
    public function clientesGerarBoletosAntecipados()
    {
        $sql = " SELECT
            cr.codloja,
            cr.codcliente,
            cr.codportador,
            sum(cr.valorsaldo) as valor
            FROM  {$this->getSchema('contasreceber')} cr
            LEFT JOIN  {$this->getSchema('relacaoboletoscontasreceber')} rbcr ON cr. codcontareceber = rbcr.codcontareceber
            WHERE cr.reciclar = false
            AND cr.vencimento = (current_date+9)
            AND cr.posicao = 1
            AND cr.codportador is not null
            AND rbcr.codboleto is null
            GROUP BY cr.codloja, cr.codcliente, cr.codportador ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function contasGerarBoletosAntecipados(ContasReceberFilterVO $dados)
    {

        $dados->mandatoryProp(array("codcliente", "codloja", "codportador"));

        $sql = " SELECT
            cr.*
            FROM  {$this->getSchema('contasreceber')} cr
            WHERE cr.reciclar = false
            AND cr.vencimento = current_date+9
            AND cr.posicao = 1
            AND cr.codportador = {$dados->codportador} 
            AND cr.codcliente = {$dados->codcliente} 
            AND cr.codloja = {$dados->codloja} 
            ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

}

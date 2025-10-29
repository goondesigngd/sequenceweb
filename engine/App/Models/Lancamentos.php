<?php 

class Lancamentos extends ADAO
{


    // MODULO
    const MODULO_CONTAS_RECEBER = 1;
    const MODULO_CONTAS_PAGAR = 2;

    const LOTE_AUTOMATICO = 1;
    const LOTE_MANUAL = 2;
    const LOTE_ESTORNO = 3;
    const LOTE_JUROS_ACRESCIMOS = 4;

    public function listarDadosAMF(LancamentosVO $dados = null)
    {

        

        $sqlFiltros = " SELECT
						l.codlancamento AS id,
                        l.*,
						(SELECT tipoconta FROM {$this->getSchema('planocontas')} pc WHERE pc.codplanoconta = l.codplanocontacredito) AS tipoconta,
						{$this->getSchema('identacao_planocontas(l.codplanocontacredito)')} AS desccontacredito,
						{$this->getSchema('identacao_planocontas(l.codplanocontadebito)')} AS desccontadebito,
						(
							CASE WHEN (SELECT tipoconta FROM {$this->getSchema('planocontas')} pc WHERE pc.codplanoconta = l.codplanocontacredito) = 3 THEN
								l.valor
							ELSE
								l.valor*(-1)
							END
						) AS valorsinal, -- valor tratado para o grid da tela de lancamentos
						(
						CASE
							WHEN (l.lote = 3) or (l.lote = 4 and coalesce(l.codestorno) > 0)THEN  -- se for lancamento de estorno
								l.valor*(-1)
							ELSE
								l.valor
							END
						) AS valorlanccontas  -- valor tratado para grid dos lancamentos do contas a pagar e receber
						FROM
						{$this->getSchema('lancamentos')} l
						WHERE reciclar = false ";

        if (!empty($dados->codlancamento)) {
            $sqlFiltros .= " AND l.codlancamento = {$dados->codlancamento} ";
        }

        if (!empty($dados->codmodulo)) {
            $sqlFiltros .= " AND l.codmodulo = {$dados->codmodulo} ";
        }

        if (!empty($dados->modulo)) {
            $sqlFiltros .= " AND l.modulo = {$dados->modulo} ";
        }

        if (!empty($dados->codloja)) {
            $sqlFiltros .= " AND l.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codplanocontadebito)) {
            $sqlFiltros .= " AND l.codplanocontadebito = {$dados->codplanocontadebito} ";
        }

        if (!empty($dados->codplanocontacredito)) {
            $sqlFiltros .= " AND l.codplanocontacredito = {$dados->codplanocontacredito} ";
        }

        if (!empty($dados->lote)) {
            $sqlFiltros .= " AND l.lote = {$dados->lote} ";
        }

        if (!empty($dados->historico)) {
            $sqlFiltros .= " AND l.historico ILIKE '%{$dados->historico}%' ";
        }

        if (!empty($dados->datalancamento)) {
            $sqlFiltros .= "AND l.datalancamento = {$dados->datalancamento} ";
        }

        if (!empty($dados->datalancamentoinicial)) {
            $sqlFiltros .= "AND l.datalancamento >= {$dados->datalancamentoinicial} ";
        }

        if (!empty($dados->datalancamentofinal)) {
            $sqlFiltros .= "AND l.datalancamento <= {$dados->datalancamentofinal} ";
        }

        //$sqlFiltros .= " ORDER BY l.codlancamento ASC ";
        $sqlFiltros .= " ORDER BY l.datalancamento ASC, l.codlancamento ASC ";

        parent::select($sqlFiltros);

        return parent::getObjetoDados();
    }

    
    public function inserirDadosAMF(LancamentosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codlancamento) AS proximocodigo
												FROM {$obQuery->getSchema('lancamentos')} a
												WHERE a.historico is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('lancamentos')}(
            									codlancamento, historico)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codlancamento),0)) AS proximocodigo
												FROM {$obQuery->getSchema('lancamentos')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(LancamentosVO $dados)
    {

        //$dados->mandatoryProp(array('codmodulo', 'lote', 'modulo'));

        $dados->historico = TrataCaracteres::caracteresParaBanco($dados->historico);

        $this->setTable($this->getSchema("lancamentos"));
        $this->setFieldAndValue("historico", $dados->historico, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codplanocontacredito", $dados->codplanocontacredito, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codplanocontadebito", $dados->codplanocontadebito, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("lote", $dados->lote, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("modulo", $dados->modulo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codmodulo", $dados->codmodulo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codestorno", $dados->codestorno, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datalancamento", $dados->datalancamento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codlancamento", $dados->codlancamento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(LancamentosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('lancamentos')}
                                WHERE codlancamento	= {$dados->codlancamento}
                                AND  lote = 3 ");

        //       return $obQuery->getObjetoDados();
    }

    // remove os lacamentos quando existe exclusão de titulos abertos
    public function deletaLancDeTitulos(LancamentosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('lancamentos')}
									WHERE modulo = {$dados->modulo}
									AND codmodulo = {$dados->codmodulo}
									AND  lote != 2 ");

    }

    /**
     * Load all records
     */
    public function getAll(LancamentosVO $dados = null)
    {

        $sql = " SELECT
                codlancamento as id,
                l.*,
						(SELECT tipoconta FROM {$this->getSchema('planocontas')} pc WHERE pc.codplanoconta = l.codplanocontacredito) AS tipoconta,
                        {$this->getSchema('identacao_planocontas(l.codplanocontacredito)')} AS planocontacredito,
						{$this->getSchema('identacao_planocontas(l.codplanocontadebito)')} AS planocontadebito,
						(
							CASE WHEN (SELECT tipoconta FROM {$this->getSchema('planocontas')} pc WHERE pc.codplanoconta = l.codplanocontacredito) = 3 THEN
								l.valor
							ELSE
								l.valor*(-1)
							END
						) AS valor  -- valor tratado para grid dos lancamentos do contas a pagar e receber

                " . $this->getFilter($dados);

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

    /**
     * Load record just to count
     */
    public function countData(LancamentosVO $dados = null) {
        $sql = " SELECT count(codlancamento), sum(valor) AS valortotal " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function toggleInativar(LancamentosVO $dados) {
        $dados->mandatoryProp(["codlancamento", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("lancamentos"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codlancamento", $dados->codlancamento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Filter SQL
     */
    public function getFilter(LancamentosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('lancamentos')} l
	            WHERE reciclar = false ";

        if (!empty($dados->codlancamento)) {
            $sql .= " AND codlancamento = {$dados->codlancamento} ";
        }

        if (!empty($dados->codplanocontacredito)) {
            $sql .= " AND codplanocontacredito = {$dados->codplanocontacredito} ";
        }

        if (!empty($dados->codplanocontadebito)) {
            $sql .= " AND codplanocontadebito = {$dados->codplanocontadebito} ";
        }

        if (!empty($dados->datalancamentoinicial)) {
            $sql .= "AND l.datalancamento >= '{$dados->datalancamentoinicial}' ";
        }

        if (!empty($dados->datalancamentofinal)) {
            $sql .= "AND l.datalancamento <= '{$dados->datalancamentofinal}' ";
        }

        if (!empty($dados->historico)) {
            $sql .= " AND historico ilike '%{$dados->historico}%' ";
        }

        return $sql;

    }

    public function livroCaixa(LancamentosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sqlFiltros = "
				SELECT
				l.codlancamento,
				l.datalancamento,
				pcd.descricao AS origem,
				pcc.descricao AS destino,
				pcc.tipoconta,
				(
				CASE
					WHEN pcc.tipoconta <> 3 THEN
						-l.valor
					WHEN pcc.tipoconta = 3 THEN
						l.valor
				END
				) AS valor,

				(
				CASE
					WHEN pcc.tipoconta <> 3 THEN
						'D'
					WHEN pcc.tipoconta = 3 THEN
						'C'
				END
				) AS tipomovimento,
				l.historico

				FROM {$obQuery->getSchema('lancamentos')} l 
				LEFT JOIN {$obQuery->getSchema('planocontas')} pcd ON l.codplanocontadebito = pcd.codplanoconta
				LEFT JOIN {$obQuery->getSchema('planocontas')}  pcc ON l.codplanocontacredito = pcc.codplanoconta
				WHERE l.reciclar = false
				ORDER BY l.codlancamento DESC
				";

        /*
        if(!empty($dados->codmodulo)){
        $sqlFiltros .= " AND l.codmodulo = {$dados->codmodulo} ";
        }

        if(!empty($dados->modulo)){
        $sqlFiltros .= " AND l.modulo = {$dados->modulo} ";
        }

         */

        $obQuery->selectDados($sqlFiltros);

        return $obQuery->getObjetoDados();
    }


    public function movimentoCaixaMesDashbord(LancamentosVO $dados = null)
    {

        $sql = " 
                SELECT 
                max(descricao) as caixas,
                sum(valor) as valor
                FROM {$this->getSchema('movimentos_caixa')} 
                WHERE 1=1 
                AND datalancamento between cast(extract(year from current_date)||'-'|| extract(month from current_date)||'-01' as date ) and current_date 
                GROUP BY codplanoconta 
                ORDER BY caixas ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToReport(LancamentosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sqlFiltros = " SELECT
						l.*,
						(SELECT tipoconta FROM {$obQuery->getSchema('planocontas')} pc WHERE pc.codplanoconta = l.codplanocontacredito) AS tipoconta,
						{$obQuery->getSchema('identacao_planocontas(l.codplanocontacredito)')} AS desccontacredito,
						{$obQuery->getSchema('identacao_planocontas(l.codplanocontadebito)')} AS desccontadebito,
						(
							CASE WHEN (SELECT tipoconta FROM {$obQuery->getSchema('planocontas')} pc WHERE pc.codplanoconta = l.codplanocontacredito) = 3 THEN
								l.valor
							ELSE
								l.valor*(-1)
							END
						) AS valorsinal,
						(
						CASE
							WHEN (l.lote = 3) or (l.lote = 4 and coalesce(l.codestorno) > 0)THEN
								l.valor*(-1)
							ELSE
								l.valor
							END
						) AS valorlanccontas
						FROM
						{$obQuery->getSchema('lancamentos')} l
						WHERE 1=1 AND reciclar = false ";

        if (!empty($dados->codlancamento)) {
            $sqlFiltros .= " AND l.codlancamento = {$dados->codlancamento} ";
        }

        if (!empty($dados->codmodulo)) {
            $sqlFiltros .= " AND l.codmodulo = {$dados->codmodulo} ";
        }

        if (!empty($dados->modulo)) {
            $sqlFiltros .= " AND l.modulo = {$dados->modulo} ";
        }

        if (!empty($dados->codloja)) {
            $sqlFiltros .= " AND l.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codplanocontadebito)) {
            $sqlFiltros .= " AND l.codplanocontadebito = {$dados->codplanocontadebito} ";
        }

        if (!empty($dados->codplanocontacredito)) {
            $sqlFiltros .= " AND l.codplanocontacredito = {$dados->codplanocontacredito} ";
        }

        if (!empty($dados->lote)) {
            $sqlFiltros .= " AND l.lote = {$dados->lote} ";
        }

        if (!empty($dados->historico)) {
            $sqlFiltros .= " AND l.historico ILIKE '%{$dados->historico}%' ";
        }

        if (!empty($dados->datalancamento)) {
            $sqlFiltros .= "AND l.datalancamento = '{$dados->datalancamento}' ";
        }

        if (!empty($dados->datalancamentoinicial)) {
            $sqlFiltros .= "AND l.datalancamento >= '{$dados->datalancamentoinicial}' ";
        }

        if (!empty($dados->datalancamentofinal)) {
            $sqlFiltros .= "AND l.datalancamento <= '{$dados->datalancamentofinal}' ";
        }

        $sqlFiltros .= " ORDER BY l.datalancamento DESC ";

        parent::select($sqlFiltros);

        return parent::getObjetoDados();
    }


/**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(LancamentosVO $dados)
    {

        //$model->lastOperation = QueryManager::$update_op;
    
        $dados->mandatoryProp(array('valor', 'codplanocontacredito', 'codplanocontadebito', 'historico','lote','datalancamento'));

        if($dados->lote == 1){
            $dados->mandatoryProp(array('codmodulo', 'modulo'));
        }

        $contacredito = $this->row("planocontas", "codplanoconta", $dados->codplanocontacredito);
        $contadebito = $this->row("planocontas", "codplanoconta", $dados->codplanocontadebito);

        if($contacredito->get("tipoconta") ==  $contadebito->get("tipoconta") ){
            throw new SequenceException("Os tipo de conta de entrada e saídas não podem ser do mesmos.");
        }

        if (empty($dados->codlancamento)) {
            $model = new Lancamentos();
            //$model->lastOperation = QueryManager::$insert_op;
            $dados->codlancamento = $model->inserirDadosAMF()->proximocodigo;
        }

        $model = new Lancamentos();
        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }


    public function listToContas(LancamentosVO $dados)
    {
        
        $dados->mandatoryProp(array('codmodulo', 'modulo'));

        $sqlFiltros = " SELECT
						l.codlancamento AS id,
                        l.*,
						(SELECT descricao FROM {$this->getSchema('planocontas')} pc WHERE pc.codplanoconta = l.codplanocontacredito) AS planoconta,
						(CASE
							WHEN (l.lote = 3) or (l.lote = 4 and coalesce(l.codestorno) > 0)THEN  -- se for lancamento de estorno
								l.valor*(-1)
							ELSE
								l.valor
							END
						) AS valor  -- valor tratado para grid dos lancamentos do contas a pagar e receber
						FROM
						{$this->getSchema('lancamentos')} l
						WHERE reciclar = false ";

        if (!empty($dados->codlancamento)) {
            $sqlFiltros .= " AND l.codlancamento = {$dados->codlancamento} ";
        }

        if (!empty($dados->codmodulo)) {
            $sqlFiltros .= " AND l.codmodulo = {$dados->codmodulo} ";
        }

        if (!empty($dados->modulo)) {
            $sqlFiltros .= " AND l.modulo = {$dados->modulo} ";
        }

        if (!empty($dados->codloja)) {
            $sqlFiltros .= " AND l.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->lote)) {
            $sqlFiltros .= " AND l.lote = {$dados->lote} ";
        }

        if (!empty($dados->historico)) {
            $sqlFiltros .= " AND l.historico ILIKE '%{$dados->historico}%' ";
        }

        if (!empty($dados->datalancamento)) {
            $sqlFiltros .= "AND l.datalancamento = {$dados->datalancamento} ";
        }

        $sqlFiltros .= " ORDER BY l.datalancamento ASC, l.codlancamento ASC ";

        parent::select($sqlFiltros);

        return parent::getObjetoDados();
    }

}

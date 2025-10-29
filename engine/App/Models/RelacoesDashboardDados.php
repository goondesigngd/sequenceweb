<?php

class RelacoesDashboardDados extends ADAO
{

    public function listarDadosAMF(RelacoesDashboardDadosVO $dados)
    {

        $dados->mandatoryProp(array("coddashboard"));

        $this->sql = " SELECT
                rt.*,
                (SELECT nome FROM {$this->getSchema('dadosdashboard')} where coddadodashboard = rt.coddadodashboard) as dadodashboard
		FROM {$this->getSchema('relacaodashboarddados')} rt
                WHERE 1=1 ";

        $this->sql .= " AND rt.coddashboard = {$dados->coddashboard} ";

        if (!empty($dados->coddadodashboard)) {
            $this->sql .= " AND rt.coddadodashboard = {$dados->coddadodashboard} ";
        }

        $this->sql .= " ORDER BY coddadodashboard ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listDistinctToAPi(RelacoesDashboardDadosVO $dados)
    {

        $this->sql = " SELECT
						*
						FROM
						(SELECT
						DISTINCT ON (rt.coddadodashboard) coddadodashboard,
						rt.coddashboard,
						rt.codproduto,
						(select nome FROM {$this->getSchema('dadosdashboard')} where coddadodashboard = rt.coddadodashboard limit 1) as dadodashboard
						FROM {$this->getSchema('relacaodashboarddados')} rt ) TB1
						WHERE  1=1  ";

        if (!empty($dados->coddadodashboard)) {
            $this->sql .= " AND tb1.coddadodashboard = {$dados->coddadodashboard} ";
            $this->lock = false;
        }

        if (!empty($dados->coddashboard)) {
            $this->sql .= " AND tb1.coddashboard = {$dados->coddashboard} ";
            $this->lock = false;
        }

        // Permite que venha todos, pois não é vinculado a página alguma
        if ($this->lock) {
            //    $this -> sql .= " AND coddashboard = 0 ";
        }

        if (getCounter($dados->ordem) == 0) {
            $dados->ordem = array('dadodashboard' => 'ASC');
        }

        $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToApi(RelacoesDashboardDadosVO $dados)
    {

        $this->sql = " SELECT
						rt.coddadodashboard,
						rt.coddashboard,
						rt.codproduto,
						(select nome FROM {$this->getSchema('dadosdashboard')} where coddadodashboard = rt.coddadodashboard limit 1) as dadodashboard
						FROM {$this->getSchema('relacaodashboarddados')} rt
						WHERE 1=1 ";

        if (!empty($dados->coddadodashboard)) {
            $this->sql .= " AND rt.coddadodashboard = {$dados->coddadodashboard} ";
            $this->lock = false;
        }

        if (!empty($dados->coddashboard)) {
            $this->sql .= " AND rt.coddashboard = {$dados->coddashboard} ";
            $this->lock = false;
        }

        // Permite que venha todos, pois não é vinculado a página alguma
        if ($this->lock) {
            //    $this -> sql .= " AND coddashboard = 0 ";
        }

        if (getCounter($dados->ordem) == 0) {
            $dados->ordem = array('dadodashboard' => 'ASC');
        }

        $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentDadoDashboard(RelacoesDashboardDadosVO $dados)
    {

        $dados->mandatoryProp(array('coddadodashboard', 'coddashboard'));

        $this->select("SELECT codrelacaodashboarddado
                    FROM {$this->getSchema('relacaodashboarddados')} ct
                    WHERE ct.coddadodashboard = {$dados->coddadodashboard}
                    AND  ct.coddashboard = {$dados->coddashboard} ");

        return ($this->countResults > 0);
    }

    public function inserirDadosAMF(RelacoesDashboardDadosVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {

                $dados->coddadodashboard = $dados->selects[$i];

                if ($this->checkExistentDadoDashboard($dados)) {
                    continue;
                }

                $dados->mandatoryProp(array("coddadodashboard", "coddashboard"));

                $obQuery = new QueryManager();

                $obQuery->setTable($this->getSchema("relacaodashboarddados"));
                $obQuery->setFieldAndValue("coddadodashboard", $dados->coddadodashboard, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("coddashboard", $dados->coddashboard, QueryManager::$tipo_number);

                $obQuery->setReturningFields(array("codrelacaodashboarddado"), array("proximocodigo"));

                //throw new SequenceException($obQuery -> getPreparedInsertStatement());

                $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
            }
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
    }

    public function deletarDadosAMF(RelacoesDashboardDadosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $RelacoesDashboardDadosVO = new RelacoesDashboardDadosVO();
                $RelacoesDashboardDadosVO->codrelacaodashboarddado = $dados->selects[$i];
                $this->deleteRow($RelacoesDashboardDadosVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery -> commitTransaction(__METHOD__);
    }

    public function deleteRow(RelacoesDashboardDadosVO $dados)
    {

        $dados->mandatoryProp(array("codrelacaodashboarddado"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('relacaodashboarddados')}
								 WHERE codrelacaodashboarddado = {$dados->codrelacaodashboarddado} ");

    }

    // MÉTODOS SEQUENCE ANGULAR
	public function insertDados(RelacoesDashboardDadosVO $dados) {

		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codrelacaodashboarddado) AS proximocodigo
												FROM {$obQuery->getSchema("relacaodashboarddados")} a
												WHERE a.coddashboard is null ");

		$obQuery -> setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("relacaodashboarddados")} (
            									coddashboard, coddadodashboard)
    											VALUES ($dados->coddashboard, $dados->coddadodashboard) ");

		$obQuery -> setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codrelacaodashboarddado),0)) AS proximocodigo
												FROM {$obQuery->getSchema("relacaodashboarddados")}  ");

        return $obQuery -> getCodigoRegistro();
        
	}

	public function updateDados(RelacoesDashboardDadosVO $dados) {

		$this -> setTable($this -> getSchema("relacaodashboarddados"));
		$this -> setFieldAndValue("coddashboard", $dados -> coddashboard, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("coddadodashboard", $dados -> coddadodashboard, QueryManager::$tipo_number, $this -> emptyRec);

		$this -> setFieldAndValueWhereCondition("codrelacaodashboarddado", $dados -> codrelacaodashboarddado, QueryManager::$tipo_number);
		$this -> update($this -> getPreparedUpdateStatement());

		return $this -> getObjetoDados();
    }
    
    public function excluir(RelacoesDashboardDadosVO $dados) {
        $dados->mandatoryProp(array("codrelacaodashboarddado"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("relacaodashboarddados")}
									WHERE codrelacaodashboarddado = {$dados->codrelacaodashboarddado} ");
        //return $obQuery->getObjetoDados();
    }
    
    public function excluirPorDado(RelacoesDashboardDadosVO $dados) {
        $dados->mandatoryProp(array("coddashboard"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("relacaodashboarddados")}
									WHERE coddashboard = {$dados->coddashboard} ");
        //return $obQuery->getObjetoDados();
    }

}

<?php

class DadosDashboard extends ADAO {
	
	public function listarDadosAMF(DadosDashboardVO $dados = null) {
		$this->sql = " SELECT coddadodashboard as id, * FROM {$this->getSchema('dadosdashboard')} WHERE 1=1 ";

        if (!empty($dados->coddadodashboard)) {
            $this->sql .= " AND coddadodashboard = {$dados->coddadodashboard} ";
        }

        if (!empty($dados->tipo)) {
            $this->sql .= " AND tipo = {$dados->tipo} ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND nome ILIKE '%{$dados->nome}%' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY nome ASC";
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
	
	public function inserirDadosAMF(DadosDashboardVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(coddadodashboard) AS proximocodigo FROM {$obQuery->getSchema('dadosdashboard')} i WHERE i.nome is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('dadosdashboard')}(coddadodashboard, nome) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(coddadodashboard),0)) AS proximocodigo FROM {$obQuery->getSchema('dadosdashboard')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(DadosDashboardVO $dados) {
        
        $this->setTable($this->getSchema("dadosdashboard"));
        
        $this->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cor", $dados->cor, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("icone", $dados->icone, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nomemetodo", $dados->nomemetodo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("ordem", $dados->ordem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("link", $dados->link, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddadodashboard", $dados->coddadodashboard, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(DadosDashboardVO $dados) {
        if (empty($dados->coddadodashboard)) {
            $dados->coddadodashboard = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "coddadodashboard"));

        $this->alterarDadosAMF($dados);

        return $dados->coddadodashboard;

    }

    public function excluir(DadosDashboardVO $dados) {
        $dados->mandatoryProp(array("coddadodashboard"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("dadosdashboard")} WHERE coddadodashboard = {$dados->coddadodashboard} ");
    }

    public function toggleInativar(DadosDashboardVO $dados) {
        $dados->mandatoryProp(["coddadodashboard", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("dadosdashboard"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("coddadodashboard", $dados->coddadodashboard, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(DadosDashboardVO $dados = null) {
        $this->sql = "SELECT count(coddadodashboard) FROM {$this->getSchema("dadosdashboard")} WHERE 1=1 ";

        if (!empty($dados->coddadodashboard)) {
            $this->sql .= " AND coddadodashboard = {$dados->coddadodashboard} ";
        }

        if (!empty($dados->tipo)) {
            $this->sql .= " AND tipo = {$dados->tipo} ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND nome ILIKE '%{$dados->nome}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
}
<?php

class ApiClients extends ADAO {
	
	public function listarDadosAMF(ApiClientsVO $dados = null) {
		$this->sql = " SELECT ac.codapiclient as id, ac.* FROM {$this->getSchema('apiclients')} ac WHERE 1=1 ";

        if (!empty($dados->codapiclient)) {
            $this->sql .= " AND ac.codapiclient = {$dados->codapiclient} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ac.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND ac.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->token)) {
            $this->sql .= " AND ac.token = '{$dados->token}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY ac.descricao ASC";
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
	
	public function inserirDadosAMF(ApiClientsVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codapiclient) AS proximocodigo FROM {$obQuery->getSchema('apiclients')} i WHERE i.codloja is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('apiclients')}(codapiclient, codloja) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codapiclient),0)) AS proximocodigo FROM {$obQuery->getSchema('apiclients')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(ApiClientsVO $dados) {
        $this->setTable($this->getSchema("apiclients"));
        
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("token", $dados->token, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codapiclient", $dados->codapiclient, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ApiClientsVO $dados) {
        if (empty($dados->codapiclient)) {
            $dados->codapiclient = $this->inserirDadosAMF()->proximocodigo;
            //$dados->token = $this->getI dHash();
            $dados->token = $this->compositeToken();
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codloja", "descricao", "token", "codapiclient"));

        $this->alterarDadosAMF($dados);

        return $dados->codapiclient;

    }

    public function excluir(ApiClientsVO $dados) {
        $dados->mandatoryProp(array("codapiclient"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("apiclients")} WHERE codapiclient = {$dados->codapiclient} ");
    }

    public function toggleInativar(ApiClientsVO $dados) {
        $dados->mandatoryProp(["codapiclient", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("apiclients"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codapiclient", $dados->codapiclient, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(ApiClientsVO $dados = null) {
        $this->sql = "SELECT count(codapiclient) FROM {$this->getSchema("apiclients")} WHERE 1=1 ";

        if (!empty($dados->codapiclient)) {
            $this->sql .= " AND codapiclient = {$dados->codapiclient} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->token)) {
            $this->sql .= " AND token = '{$dados->token}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
    
}
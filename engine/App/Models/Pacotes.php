<?php

class Pacotes extends ADAO {
	
	public function listarDadosAMF(PacotesVO $dados = null) {
		$this->sql = " SELECT codpacote as id,
                        (SELECT tp.descricao FROM {$this->getSchema("tipospacote")} tp WHERE codtipopacote = tp.codtipopacote LIMIT 1) AS tipo,  
                        * 
                        FROM {$this->getSchema('pacotes')} WHERE 1=1 ";

        if (!empty($dados->codpacote)) {
            $this->sql .= " AND codpacote = {$dados->codpacote} ";
        }

        if (!empty($dados->codtipopacote)) {
            $this->sql .= " AND codtipopacote = {$dados->codtipopacote} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY descricao ASC";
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
	
	public function inserirDadosAMF(PacotesVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codpacote) AS proximocodigo FROM {$obQuery->getSchema('pacotes')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('pacotes')}(codpacote, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codpacote),0)) AS proximocodigo FROM {$obQuery->getSchema('pacotes')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(PacotesVO $dados) {
        $this->setTable($this->getSchema("pacotes"));
        
        $this->setFieldAndValue("codtipopacote", $dados->codtipopacote, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("maximofuncionarios", $dados->maximofuncionarios, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codpacote", $dados->codpacote, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(PacotesVO $dados) {
        if (empty($dados->codpacote)) {
            $dados->codpacote = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(array("descricao", "codpacote"));

        $this->alterarDadosAMF($dados);

        return $dados->codpacote;

    }

    public function excluir(PacotesVO $dados) {
        $dados->mandatoryProp(array("codpacote"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("pacotes")} WHERE codpacote = {$dados->codpacote} ");
    }

    public function toggleInativar(PacotesVO $dados) {
        $dados->mandatoryProp(["codpacote", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("pacotes"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpacote", $dados->codpacote, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PacotesVO $dados = null) {
        $this->sql = "SELECT count(codpacote) FROM {$this->getSchema("pacotes")} WHERE 1=1 ";

        if (!empty($dados->codpacote)) {
            $this->sql .= " AND codpacote = {$dados->codpacote} ";
        }

        if (!empty($dados->codtipopacote)) {
            $this->sql .= " AND codtipopacote = {$dados->codtipopacote} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
}
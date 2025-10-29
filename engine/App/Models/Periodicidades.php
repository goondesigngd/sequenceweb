<?php

class Periodicidades extends ADAO {
	
	public function listarDadosAMF(PeriodicidadesVO $dados = null) {
		$this->sql = " SELECT codperiodicidade as id, * FROM {$this->getSchema('periodicidades')} WHERE 1=1 ";

        if (!empty($dados->codperiodicidade)) {
            $this->sql .= " AND codperiodicidade = {$dados->codperiodicidade} ";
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
	
	public function inserirDadosAMF(PeriodicidadesVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codperiodicidade) AS proximocodigo FROM {$obQuery->getSchema('periodicidades')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('periodicidades')}(codperiodicidade, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codperiodicidade),0)) AS proximocodigo FROM {$obQuery->getSchema('periodicidades')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(PeriodicidadesVO $dados) {
        $this->setTable($this->getSchema("periodicidades"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("periodo", $dados->periodo, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codperiodicidade", $dados->codperiodicidade, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(PeriodicidadesVO $dados) {
        if (empty($dados->codperiodicidade)) {
            $dados->codperiodicidade = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(array("descricao", "codperiodicidade"));

        $this->alterarDadosAMF($dados);

        return $dados->codperiodicidade;

    }

    public function excluir(PeriodicidadesVO $dados) {
        $dados->mandatoryProp(array("codperiodicidade"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("periodicidades")} WHERE codperiodicidade = {$dados->codperiodicidade} ");
    }

    public function toggleInativar(PeriodicidadesVO $dados) {
        $dados->mandatoryProp(["codperiodicidade", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("periodicidades"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codperiodicidade", $dados->codperiodicidade, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PeriodicidadesVO $dados = null) {
        $this->sql = "SELECT count(codperiodicidade) FROM {$this->getSchema("periodicidades")} WHERE 1=1 ";

        if (!empty($dados->codperiodicidade)) {
            $this->sql .= " AND codperiodicidade = {$dados->codperiodicidade} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
}
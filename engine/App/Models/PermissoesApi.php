<?php

class PermissoesApi extends ADAO {
	
	public function listarDadosAMF(PermissoesApiVO $dados = null) {
		$this->sql = " SELECT codpermissaoapi as id, * FROM {$this->getSchema('permissoesapi')} WHERE 1=1 ";

        if (!empty($dados->codpermissaoapi)) {
            $this->sql .= " AND codpermissaoapi = {$dados->codpermissaoapi} ";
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
	
	public function inserirDadosAMF(PermissoesApiVO $dados) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codpermissaoapi) AS proximocodigo FROM {$obQuery->getSchema('permissoesapi')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('permissoesapi')}(codpermissaoapi, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codpermissaoapi),0)) AS proximocodigo FROM {$obQuery->getSchema('permissoesapi')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(PermissoesApiVO $dados) {
        $this->setTable($this->getSchema("permissoesapi"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValueWhereCondition("codpermissaoapi", $dados->codpermissaoapi, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(PermissoesApiVO $dados) {
        if (empty($dados->codpermissaoapi)) {
            $dados->codpermissaoapi = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        $dados->mandatoryProp(array("descricao", "codpermissaoapi"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(PermissoesApiVO $dados) {
        $dados->mandatoryProp(array("codpermissaoapi"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("permissoesapi")} WHERE codpermissaoapi = {$dados->codpermissaoapi} ");
    }

    public function toggleInativar(PermissoesApiVO $dados) {
        $dados->mandatoryProp(["codpermissaoapi", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("permissoesapi"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpermissaoapi", $dados->codpermissaoapi, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PermissoesApiVO $dados = null) {
        $this->sql = "SELECT count(codpermissaoapi) FROM {$this->getSchema("permissoesapi")} WHERE 1=1 ";

        if (!empty($dados->codpermissaoapi)) {
            $this->sql .= " AND codpermissaoapi = {$dados->codpermissaoapi} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
}
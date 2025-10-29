<?php

class PermissoesMarketplace extends ADAO {
	
	public function listarDadosAMF(PermissoesMarketplaceVO $dados = null) {
		$this->sql = " SELECT codpermissaomarketplace as id, * FROM {$this->getSchema('permissoesmarketplace')} WHERE 1=1 ";

        if (!empty($dados->codpermissaomarketplace)) {
            $this->sql .= " AND codpermissaomarketplace = {$dados->codpermissaomarketplace} ";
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
	
	public function inserirDadosAMF(PermissoesMarketplaceVO $dados) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codpermissaomarketplace) AS proximocodigo FROM {$obQuery->getSchema('permissoesmarketplace')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('permissoesmarketplace')}(codpermissaomarketplace, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codpermissaomarketplace),0)) AS proximocodigo FROM {$obQuery->getSchema('permissoesmarketplace')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(PermissoesMarketplaceVO $dados) {
        $this->setTable($this->getSchema("permissoesmarketplace"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValueWhereCondition("codpermissaomarketplace", $dados->codpermissaomarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(PermissoesMarketplaceVO $dados) {
        if (empty($dados->codpermissaomarketplace)) {
            $dados->codpermissaomarketplace = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        $dados->mandatoryProp(array("descricao", "codpermissaomarketplace"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(PermissoesMarketplaceVO $dados) {
        $dados->mandatoryProp(array("codpermissaomarketplace"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("permissoesmarketplace")} WHERE codpermissaomarketplace = {$dados->codpermissaomarketplace} ");
    }

    public function toggleInativar(PermissoesMarketplaceVO $dados) {
        $dados->mandatoryProp(["codpermissaomarketplace", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("permissoesmarketplace"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpermissaomarketplace", $dados->codpermissaomarketplace, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PermissoesMarketplaceVO $dados = null) {
        $this->sql = "SELECT count(codpermissaomarketplace) FROM {$this->getSchema("permissoesmarketplace")} WHERE 1=1 ";

        if (!empty($dados->codpermissaomarketplace)) {
            $this->sql .= " AND codpermissaomarketplace = {$dados->codpermissaomarketplace} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
}
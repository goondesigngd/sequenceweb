<?php

class ConcessoesPermissoesMarketplace extends ADAO {

    public function listarDadosAMF(ConcessoesPermissoesMarketplaceVO $dados) {
        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $this->sql = " SELECT cpa.*,
                        ( SELECT descricao FROM {$this->getSchema('permissoesmarketplace')} WHERE codpermissaomarketplace = cpa.codpermissaomarketplace ) AS permissao
		                FROM {$this->getSchema('concessoespermissoesmarketplace')} cpa
                        WHERE 1=1 ";

        $this->sql .= " AND cpa.codgatewaymarketplace = {$dados->codgatewaymarketplace} ";

        if (!empty($dados->codpermissaomarketplace)) {
            $this->sql .= " AND cpa.codpermissaomarketplace = {$dados->codpermissaomarketplace} ";
        }

        $this->sql .= " ORDER BY codpermissaomarketplace ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // Checa a existência de uma concessão repetida
    public function checkConcessaoExists(ConcessoesPermissoesMarketplaceVO $dados) {
        $dados->mandatoryProp(array('codpermissaomarketplace', 'codgatewaymarketplace'));

        $this->select("SELECT codconcessaopermissaomarketplace FROM {$this->getSchema('concessoespermissoesmarketplace')} cpa 
                        WHERE cpa.codpermissaomarketplace = {$dados->codpermissaomarketplace} AND cpa.codgatewaymarketplace = {$dados->codgatewaymarketplace} ");

        return ($this->countResults > 0);
    }

    public function inserirDadosAMF(ConcessoesPermissoesMarketplaceVO $dados = null) {
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $dados->codpermissaomarketplace = $dados->selects[$i];
                if ($this->checkConcessaoExists($dados)) {
                    continue;
                }

                $dados->mandatoryProp(array("codpermissaomarketplace", "codgatewaymarketplace"));

                $obQuery = new QueryManager();
                $obQuery->setTable($this->getSchema("concessoespermissoesmarketplace"));
                $obQuery->setFieldAndValue("codpermissaomarketplace", $dados->codpermissaomarketplace, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number);

                $obQuery->setReturningFields(array("codconcessaopermissaomarketplace"), array("proximocodigo"));
                $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
            }
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
    }

    public function deletarDadosAMF(ConcessoesPermissoesMarketplaceVO $dados) {
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $ConcessoesPermissoesMarketplaceVO = new ConcessoesPermissoesMarketplaceVO();
                $ConcessoesPermissoesMarketplaceVO->codconcessaopermissaomarketplace = $dados->selects[$i];
                $this->deleteRow($ConcessoesPermissoesMarketplaceVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
    }

    public function deleteRow(ConcessoesPermissoesMarketplaceVO $dados) {
        $dados->mandatoryProp(array("codconcessaopermissaomarketplace"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('concessoespermissoesmarketplace')} WHERE codconcessaopermissaomarketplace = {$dados->codconcessaopermissaomarketplace} ");
    }

    // MÉTODOS SEQUENCE ANGULAR
	public function insertDados(ConcessoesPermissoesMarketplaceVO $dados) {
		$obQuery = new QueryManager();

		$obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codconcessaopermissaomarketplace) AS proximocodigo
                                                    FROM {$obQuery->getSchema("concessoespermissoesmarketplace")} a
                                                    WHERE a.codgatewaymarketplace is null ");

		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("concessoespermissoesmarketplace")} (
            									codgatewaymarketplace, codpermissaomarketplace)
    											VALUES ($dados->codgatewaymarketplace, $dados->codpermissaomarketplace) ");

		$obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codconcessaopermissaomarketplace),0)) AS proximocodigo
												FROM {$obQuery->getSchema("concessoespermissoesmarketplace")}  ");

        return $obQuery->getCodigoRegistro();
        
	}

	public function updateDados(ConcessoesPermissoesMarketplaceVO $dados) {
		$this->setTable($this->getSchema("concessoespermissoesmarketplace"));
		$this->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number, $this->emptyRec);
		$this->setFieldAndValue("codpermissaomarketplace", $dados->codpermissaomarketplace, QueryManager::$tipo_number, $this->emptyRec);

		$this->setFieldAndValueWhereCondition("codconcessaopermissaomarketplace", $dados->codconcessaopermissaomarketplace, QueryManager::$tipo_number);
		$this->update($this->getPreparedUpdateStatement());

		return $this->getObjetoDados();
    }
    
    public function excluir(ConcessoesPermissoesMarketplaceVO $dados) {
        $dados->mandatoryProp(array("codconcessaopermissaomarketplace"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("concessoespermissoesmarketplace")} WHERE codconcessaopermissaomarketplace = {$dados->codconcessaopermissaomarketplace} ");
    }
    
    public function excluirPorMarketplace(ConcessoesPermissoesMarketplaceVO $dados) {
        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("concessoespermissoesmarketplace")} WHERE codgatewaymarketplace = {$dados->codgatewaymarketplace} ");
    }
    
    public function excluirPorPermissao(ConcessoesPermissoesMarketplaceVO $dados) {
        $dados->mandatoryProp(array("codpermissaomarketplace"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("concessoespermissoesmarketplace")} WHERE codpermissaomarketplace = {$dados->codpermissaomarketplace} ");
    }

}

<?php

class ConcessoesPermissoesApi extends ADAO {

    public function listarDadosAMF(ConcessoesPermissoesApiVO $dados) {
        $dados->mandatoryProp(array("codapiclient"));

        $this->sql = " SELECT cpa.*,
                        ( SELECT descricao FROM {$this->getSchema('permissoesapi')} WHERE codpermissaoapi = cpa.codpermissaoapi ) AS permissao
		                FROM {$this->getSchema('concessoespermissoesapi')} cpa
                        WHERE 1=1 ";

        $this->sql .= " AND cpa.codapiclient = {$dados->codapiclient} ";

        if (!empty($dados->codpermissaoapi)) {
            $this->sql .= " AND cpa.codpermissaoapi = {$dados->codpermissaoapi} ";
        }

        $this->sql .= " ORDER BY codpermissaoapi ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // Checa a existência de uma concessão repetida
    public function checkConcessaoExists(ConcessoesPermissoesApiVO $dados) {
        $dados->mandatoryProp(array('codpermissaoapi', 'codapiclient'));

        $this->select("SELECT codconcessaopermissaoapi FROM {$this->getSchema('concessoespermissoesapi')} cpa 
                        WHERE cpa.codpermissaoapi = {$dados->codpermissaoapi} AND cpa.codapiclient = {$dados->codapiclient} ");

        return ($this->countResults > 0);
    }

    public function inserirDadosAMF(ConcessoesPermissoesApiVO $dados = null) {
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $dados->codpermissaoapi = $dados->selects[$i];
                if ($this->checkConcessaoExists($dados)) {
                    continue;
                }

                $dados->mandatoryProp(array("codpermissaoapi", "codapiclient"));

                $obQuery = new QueryManager();
                $obQuery->setTable($this->getSchema("concessoespermissoesapi"));
                $obQuery->setFieldAndValue("codpermissaoapi", $dados->codpermissaoapi, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("codapiclient", $dados->codapiclient, QueryManager::$tipo_number);

                $obQuery->setReturningFields(array("codconcessaopermissaoapi"), array("proximocodigo"));
                $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
            }
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
    }

    public function deletarDadosAMF(ConcessoesPermissoesApiVO $dados) {
        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $ConcessoesPermissoesApiVO = new ConcessoesPermissoesApiVO();
                $ConcessoesPermissoesApiVO->codconcessaopermissaoapi = $dados->selects[$i];
                $this->deleteRow($ConcessoesPermissoesApiVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
    }

    public function deleteRow(ConcessoesPermissoesApiVO $dados) {
        $dados->mandatoryProp(array("codconcessaopermissaoapi"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('concessoespermissoesapi')} WHERE codconcessaopermissaoapi = {$dados->codconcessaopermissaoapi} ");
    }

    // MÉTODOS SEQUENCE ANGULAR
	public function insertDados(ConcessoesPermissoesApiVO $dados) {
		$obQuery = new QueryManager();

		$obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codconcessaopermissaoapi) AS proximocodigo
                                                    FROM {$obQuery->getSchema("concessoespermissoesapi")} a
                                                    WHERE a.codapiclient is null ");

		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("concessoespermissoesapi")} (
            									codapiclient, codpermissaoapi)
    											VALUES ($dados->codapiclient, $dados->codpermissaoapi) ");

		$obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codconcessaopermissaoapi),0)) AS proximocodigo
												FROM {$obQuery->getSchema("concessoespermissoesapi")}  ");

        return $obQuery->getCodigoRegistro();
        
	}

	public function updateDados(ConcessoesPermissoesApiVO $dados) {
		$this->setTable($this->getSchema("concessoespermissoesapi"));
		$this->setFieldAndValue("codapiclient", $dados->codapiclient, QueryManager::$tipo_number, $this->emptyRec);
		$this->setFieldAndValue("codpermissaoapi", $dados->codpermissaoapi, QueryManager::$tipo_number, $this->emptyRec);

		$this->setFieldAndValueWhereCondition("codconcessaopermissaoapi", $dados->codconcessaopermissaoapi, QueryManager::$tipo_number);
		$this->update($this->getPreparedUpdateStatement());

		return $this->getObjetoDados();
    }
    
    public function excluir(ConcessoesPermissoesApiVO $dados) {
        $dados->mandatoryProp(array("codconcessaopermissaoapi"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("concessoespermissoesapi")} WHERE codconcessaopermissaoapi = {$dados->codconcessaopermissaoapi} ");
    }
    
    public function excluirPorApiClient(ConcessoesPermissoesApiVO $dados) {
        $dados->mandatoryProp(array("codapiclient"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("concessoespermissoesapi")} WHERE codapiclient = {$dados->codapiclient} ");
    }
    
    public function excluirPorPermissao(ConcessoesPermissoesApiVO $dados) {
        $dados->mandatoryProp(array("codpermissaoapi"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("concessoespermissoesapi")} WHERE codpermissaoapi = {$dados->codpermissaoapi} ");
    }

}

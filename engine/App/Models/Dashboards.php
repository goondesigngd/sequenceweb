<?php

class Dashboards extends ADAO {
	
	public function listarDadosAMF(DashboardsVO $dados = null) {
		$this->sql = " SELECT coddashboard as id, * FROM {$this->getSchema('dashboards')} WHERE 1=1 ";

        if (!empty($dados->coddashboard)) {
            $this->sql .= " AND coddashboard = {$dados->coddashboard} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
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
	
	public function inserirDadosAMF(DashboardsVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(coddashboard) AS proximocodigo FROM {$obQuery->getSchema('dashboards')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('dashboards')}(coddashboard, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(coddashboard),0)) AS proximocodigo FROM {$obQuery->getSchema('dashboards')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(DashboardsVO $dados) {
        $this->setTable($this->getSchema("dashboards"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddashboard", $dados->coddashboard, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(DashboardsVO $dados) {
        if (empty($dados->coddashboard)) {
            $dados->coddashboard = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "coddashboard"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(DashboardsVO $dados) {
        $dados->mandatoryProp(array("coddashboard"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("dashboards")} WHERE coddashboard = {$dados->coddashboard} ");
    }

    public function toggleInativar(DashboardsVO $dados) {
        $dados->mandatoryProp(["coddashboard", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("dashboards"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddashboard", $dados->coddashboard, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(DashboardsVO $dados = null) {
        $this->sql = "SELECT count(coddashboard) FROM {$this->getSchema("dashboards")} WHERE 1=1 ";

        if (!empty($dados->coddashboard)) {
            $this->sql .= " AND coddashboard = {$dados->coddashboard} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function getDadosDashboard(DashboardsVO $dados) {
        $dados->mandatoryProp(array("coddashboard"));
        
		$this->sql = " SELECT dd.* 
                        FROM {$this->getSchema('dadosdashboard')} dd 
                        LEFT JOIN {$this->getSchema('relacaodashboarddados')} r ON r.coddadodashboard = dd.coddadodashboard 
                        WHERE r.coddashboard = {$dados->coddashboard} ORDER BY dd.ordem ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
}
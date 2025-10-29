<?php

class InstanciasWorkers extends ADAO {
	
	public function listarDadosAMF(InstanciasWorkersVO $dados = null) {
		$this->sql = " SELECT codinstanciaworker as id, * FROM {$this->getSchema('instanciasworkers')} WHERE 1=1 ";

        if (!empty($dados->codinstanciaworker)) {
            $this->sql .= " AND codinstanciaworker = {$dados->codinstanciaworker} ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND nome ILIKE '%{$dados->nome}%' ";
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
	
	public function inserirDadosAMF(InstanciasWorkersVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codinstanciaworker) AS proximocodigo FROM {$obQuery->getSchema('instanciasworkers')} i WHERE i.nome is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('instanciasworkers')}(codinstanciaworker, nome) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codinstanciaworker),0)) AS proximocodigo FROM {$obQuery->getSchema('instanciasworkers')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(InstanciasWorkersVO $dados) {
        $this->setTable($this->getSchema("instanciasworkers"));
        
        $this->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("urlbase", $dados->urlbase, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("token", $dados->token, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("lg", $dados->lg, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("quantidademaximalote", $dados->quantidademaximalote, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codinstanciaworker", $dados->codinstanciaworker, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(InstanciasWorkersVO $dados) {
        if (empty($dados->codinstanciaworker)) {
            $dados->codinstanciaworker = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(["nome", "codinstanciaworker"]);

        $this->alterarDadosAMF($dados);

        return $dados->codinstanciaworker;

    }

    public function excluir(InstanciasWorkersVO $dados) {
        $dados->mandatoryProp(["codinstanciaworker"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("instanciasworkers")} WHERE codinstanciaworker = {$dados->codinstanciaworker} ");
    }

    public function toggleInativar(InstanciasWorkersVO $dados) {
        $dados->mandatoryProp(["codinstanciaworker", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("instanciasworkers"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codinstanciaworker", $dados->codinstanciaworker, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(InstanciasWorkersVO $dados = null) {
        $this->sql = "SELECT count(codinstanciaworker) FROM {$this->getSchema("instanciasworkers")} WHERE 1=1 ";

        if (!empty($dados->codinstanciaworker)) {
            $this->sql .= " AND codinstanciaworker = {$dados->codinstanciaworker} ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND nome ILIKE '%{$dados->nome}%' ";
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
	
	public function listarDadosToSend(InstanciasWorkersVO $dados = null) {
		$this->sql = " SELECT codinstanciaworker as id, * 
                        FROM {$this->getSchema('instanciasworkers')} 
                        WHERE inativar = false 
                        AND urlbase IS NOT NULL 
                        AND token IS NOT NULL 
                        AND lg IS NOT NULL 
                        AND quantidademaximalote IS NOT NULL ";

        parent::select($this->sql);

        return parent::getObjetoDados();
	}
}
<?php

class Setores extends ADAO {
	
	public function listarDadosAMF(SetoresVO $dados = null) {
		$this->sql = " SELECT s.codsetor as id, 
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = s.codcliente ) AS cliente,
                        s.* FROM {$this->getSchema('setores')} s WHERE 1=1 ";

        if (!empty($dados->codsetor)) {
            $this->sql .= " AND s.codsetor = {$dados->codsetor} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND s.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND s.descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND s.inativar = true ";
            } else {
                $this->sql .= " AND s.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY s.descricao ASC";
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
	
	public function inserirDadosAMF(SetoresVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codsetor) AS proximocodigo FROM {$obQuery->getSchema('setores')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('setores')}(codsetor, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codsetor),0)) AS proximocodigo FROM {$obQuery->getSchema('setores')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(SetoresVO $dados) {
        $this->setTable($this->getSchema("setores"));
        
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codsetor", $dados->codsetor, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(SetoresVO $dados) {
        if (empty($dados->codsetor)) {
            $dados->codsetor = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codcliente", "codsetor"));

        $this->alterarDadosAMF($dados);

        return $dados->codsetor;

    }

    public function excluir(SetoresVO $dados) {
        $dados->mandatoryProp(array("codsetor"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("setores")} WHERE codsetor = {$dados->codsetor} ");
    }

    public function toggleInativar(SetoresVO $dados) {
        $dados->mandatoryProp(["codsetor", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("setores"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codsetor", $dados->codsetor, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(SetoresVO $dados = null) {
        $this->sql = "SELECT count(codsetor) FROM {$this->getSchema("setores")} WHERE 1=1 ";

        if (!empty($dados->codsetor)) {
            $this->sql .= " AND codsetor = {$dados->codsetor} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND codcliente = {$dados->codcliente} ";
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
}
<?php

class DepartamentosUsuario extends ADAO {
	
	public function listarDadosAMF(DepartamentosUsuarioVO $dados = null) {
		$this->sql = " SELECT coddepartamentousuario as id, * FROM {$this->getSchema('departamentosusuario')} WHERE 1=1 ";

        if (!empty($dados->coddepartamentousuario)) {
            $this->sql .= " AND coddepartamentousuario = {$dados->coddepartamentousuario} ";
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
	
	public function inserirDadosAMF(DepartamentosUsuarioVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(coddepartamentousuario) AS proximocodigo FROM {$obQuery->getSchema('departamentosusuario')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('departamentosusuario')}(coddepartamentousuario, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(coddepartamentousuario),0)) AS proximocodigo FROM {$obQuery->getSchema('departamentosusuario')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(DepartamentosUsuarioVO $dados) {
        $this->setTable($this->getSchema("departamentosusuario"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddepartamentousuario", $dados->coddepartamentousuario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(DepartamentosUsuarioVO $dados) {
        if (empty($dados->coddepartamentousuario)) {
            $dados->coddepartamentousuario = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "coddepartamentousuario"));

        $this->alterarDadosAMF($dados);

        return $dados->coddepartamentousuario;

    }

    public function excluir(DepartamentosUsuarioVO $dados) {
        $dados->mandatoryProp(array("coddepartamentousuario"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("departamentosusuario")} WHERE coddepartamentousuario = {$dados->coddepartamentousuario} ");
    }

    public function toggleInativar(DepartamentosUsuarioVO $dados) {
        $dados->mandatoryProp(["coddepartamentousuario", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("departamentosusuario"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddepartamentousuario", $dados->coddepartamentousuario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(DepartamentosUsuarioVO $dados = null) {
        $this->sql = "SELECT count(coddepartamentousuario) FROM {$this->getSchema("departamentosusuario")} WHERE 1=1 ";

        if (!empty($dados->coddepartamentousuario)) {
            $this->sql .= " AND coddepartamentousuario = {$dados->coddepartamentousuario} ";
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
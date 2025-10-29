<?php

class TurmasAtleta extends ADAO {
	
	public function listarDadosAMF(TurmasAtletaVO $dados = null) {
		$this->sql = " SELECT codturmaatleta as id, * FROM {$this->getSchema('turmasatleta')} WHERE 1=1 ";

        if (!empty($dados->codturmaatleta)) {
            $this->sql .= " AND codturmaatleta = {$dados->codturmaatleta} ";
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
	
	public function inserirDadosAMF(TurmasAtletaVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codturmaatleta) AS proximocodigo FROM {$obQuery->getSchema('turmasatleta')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('turmasatleta')}(codturmaatleta, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codturmaatleta),0)) AS proximocodigo FROM {$obQuery->getSchema('turmasatleta')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(TurmasAtletaVO $dados) {
        $this->setTable($this->getSchema("turmasatleta"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codturmaatleta", $dados->codturmaatleta, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(TurmasAtletaVO $dados) {
        if (empty($dados->codturmaatleta)) {
            $dados->codturmaatleta = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codturmaatleta"));

        $this->alterarDadosAMF($dados);

        return $dados->codturmaatleta;

    }

    public function excluir(TurmasAtletaVO $dados) {
        $dados->mandatoryProp(array("codturmaatleta"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("turmasatleta")} WHERE codturmaatleta = {$dados->codturmaatleta} ");
    }

    public function toggleInativar(TurmasAtletaVO $dados) {
        $dados->mandatoryProp(["codturmaatleta", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("turmasatleta"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codturmaatleta", $dados->codturmaatleta, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(TurmasAtletaVO $dados = null) {
        $this->sql = "SELECT count(codturmaatleta) FROM {$this->getSchema("turmasatleta")} WHERE 1=1 ";

        if (!empty($dados->codturmaatleta)) {
            $this->sql .= " AND codturmaatleta = {$dados->codturmaatleta} ";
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
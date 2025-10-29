<?php

class PosicoesAtleta extends ADAO {
	
	public function listarDadosAMF(PosicoesAtletaVO $dados = null) {
		$this->sql = " SELECT codposicaoatleta as id, * FROM {$this->getSchema('posicoesatleta')} WHERE 1=1 ";

        if (!empty($dados->codposicaoatleta)) {
            $this->sql .= " AND codposicaoatleta = {$dados->codposicaoatleta} ";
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
	
	public function inserirDadosAMF(PosicoesAtletaVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codposicaoatleta) AS proximocodigo FROM {$obQuery->getSchema('posicoesatleta')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('posicoesatleta')}(codposicaoatleta, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codposicaoatleta),0)) AS proximocodigo FROM {$obQuery->getSchema('posicoesatleta')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(PosicoesAtletaVO $dados) {
        $this->setTable($this->getSchema("posicoesatleta"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codposicaoatleta", $dados->codposicaoatleta, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(PosicoesAtletaVO $dados) {
        if (empty($dados->codposicaoatleta)) {
            $dados->codposicaoatleta = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codposicaoatleta"));

        $this->alterarDadosAMF($dados);

        return $dados->codposicaoatleta;

    }

    public function excluir(PosicoesAtletaVO $dados) {
        $dados->mandatoryProp(array("codposicaoatleta"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("posicoesatleta")} WHERE codposicaoatleta = {$dados->codposicaoatleta} ");
    }

    public function toggleInativar(PosicoesAtletaVO $dados) {
        $dados->mandatoryProp(["codposicaoatleta", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("posicoesatleta"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codposicaoatleta", $dados->codposicaoatleta, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PosicoesAtletaVO $dados = null) {
        $this->sql = "SELECT count(codposicaoatleta) FROM {$this->getSchema("posicoesatleta")} WHERE 1=1 ";

        if (!empty($dados->codposicaoatleta)) {
            $this->sql .= " AND codposicaoatleta = {$dados->codposicaoatleta} ";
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
<?php

class LocaisAvaliacao extends ADAO {
	
	public function listarDadosAMF(LocaisAvaliacaoVO $dados = null) {
		$this->sql = " SELECT codlocalavaliacao as id, * FROM {$this->getSchema('locaisavaliacao')} WHERE 1=1 ";

        if (!empty($dados->codlocalavaliacao)) {
            $this->sql .= " AND codlocalavaliacao = {$dados->codlocalavaliacao} ";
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
	
	public function inserirDadosAMF(LocaisAvaliacaoVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codlocalavaliacao) AS proximocodigo FROM {$obQuery->getSchema('locaisavaliacao')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('locaisavaliacao')}(codlocalavaliacao, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codlocalavaliacao),0)) AS proximocodigo FROM {$obQuery->getSchema('locaisavaliacao')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(LocaisAvaliacaoVO $dados) {
        $this->setTable($this->getSchema("locaisavaliacao"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codlocalavaliacao", $dados->codlocalavaliacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(LocaisAvaliacaoVO $dados) {
        if (empty($dados->codlocalavaliacao)) {
            $dados->codlocalavaliacao = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codlocalavaliacao"));

        $this->alterarDadosAMF($dados);

        return $dados->codlocalavaliacao;

    }

    public function excluir(LocaisAvaliacaoVO $dados) {
        $dados->mandatoryProp(array("codlocalavaliacao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("locaisavaliacao")} WHERE codlocalavaliacao = {$dados->codlocalavaliacao} ");
    }

    public function toggleInativar(LocaisAvaliacaoVO $dados) {
        $dados->mandatoryProp(["codlocalavaliacao", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("locaisavaliacao"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codlocalavaliacao", $dados->codlocalavaliacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(LocaisAvaliacaoVO $dados = null) {
        $this->sql = "SELECT count(codlocalavaliacao) FROM {$this->getSchema("locaisavaliacao")} WHERE 1=1 ";

        if (!empty($dados->codlocalavaliacao)) {
            $this->sql .= " AND codlocalavaliacao = {$dados->codlocalavaliacao} ";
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
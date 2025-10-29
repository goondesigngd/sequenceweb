<?php

class TiposPacote extends ADAO {
	
	public function listarDadosAMF(TiposPacoteVO $dados = null) {
		$this->sql = " SELECT codtipopacote as id, * FROM {$this->getSchema('tipospacote')} WHERE 1=1 ";

        if (!empty($dados->codtipopacote)) {
            $this->sql .= " AND codtipopacote = {$dados->codtipopacote} ";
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
	
	public function inserirDadosAMF(TiposPacoteVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codtipopacote) AS proximocodigo FROM {$obQuery->getSchema('tipospacote')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('tipospacote')}(codtipopacote, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codtipopacote),0)) AS proximocodigo FROM {$obQuery->getSchema('tipospacote')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(TiposPacoteVO $dados) {
        $this->setTable($this->getSchema("tipospacote"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codtipopacote", $dados->codtipopacote, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(TiposPacoteVO $dados) {
        if (empty($dados->codtipopacote)) {
            $dados->codtipopacote = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codtipopacote"));

        $this->alterarDadosAMF($dados);

        return $dados->codtipopacote;

    }

    public function excluir(TiposPacoteVO $dados) {
        $dados->mandatoryProp(array("codtipopacote"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("tipospacote")} WHERE codtipopacote = {$dados->codtipopacote} ");
    }

    public function toggleInativar(TiposPacoteVO $dados) {
        $dados->mandatoryProp(["codtipopacote", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("tipospacote"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codtipopacote", $dados->codtipopacote, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(TiposPacoteVO $dados = null) {
        $this->sql = "SELECT count(codtipopacote) FROM {$this->getSchema("tipospacote")} WHERE 1=1 ";

        if (!empty($dados->codtipopacote)) {
            $this->sql .= " AND codtipopacote = {$dados->codtipopacote} ";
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
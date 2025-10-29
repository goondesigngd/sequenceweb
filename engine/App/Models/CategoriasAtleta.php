<?php

class CategoriasAtleta extends ADAO {
	
	public function listarDadosAMF(CategoriasAtletaVO $dados = null) {
		$this->sql = " SELECT codcategoriaatleta as id, * FROM {$this->getSchema('categoriasatleta')} WHERE 1=1 ";

        if (!empty($dados->codcategoriaatleta)) {
            $this->sql .= " AND codcategoriaatleta = {$dados->codcategoriaatleta} ";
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
	
	public function inserirDadosAMF(CategoriasAtletaVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codcategoriaatleta) AS proximocodigo FROM {$obQuery->getSchema('categoriasatleta')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('categoriasatleta')}(codcategoriaatleta, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codcategoriaatleta),0)) AS proximocodigo FROM {$obQuery->getSchema('categoriasatleta')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(CategoriasAtletaVO $dados) {
        $this->setTable($this->getSchema("categoriasatleta"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codcategoriaatleta", $dados->codcategoriaatleta, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(CategoriasAtletaVO $dados) {
        if (empty($dados->codcategoriaatleta)) {
            $dados->codcategoriaatleta = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codcategoriaatleta"));

        $this->alterarDadosAMF($dados);

        return $dados->codcategoriaatleta;

    }

    public function excluir(CategoriasAtletaVO $dados) {
        $dados->mandatoryProp(array("codcategoriaatleta"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("categoriasatleta")} WHERE codcategoriaatleta = {$dados->codcategoriaatleta} ");
    }

    public function toggleInativar(CategoriasAtletaVO $dados) {
        $dados->mandatoryProp(["codcategoriaatleta", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("categoriasatleta"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codcategoriaatleta", $dados->codcategoriaatleta, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(CategoriasAtletaVO $dados = null) {
        $this->sql = "SELECT count(codcategoriaatleta) FROM {$this->getSchema("categoriasatleta")} WHERE 1=1 ";

        if (!empty($dados->codcategoriaatleta)) {
            $this->sql .= " AND codcategoriaatleta = {$dados->codcategoriaatleta} ";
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
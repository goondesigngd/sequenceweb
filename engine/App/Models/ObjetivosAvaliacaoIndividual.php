<?php

class ObjetivosAvaliacaoIndividual extends ADAO {
	
	public function listarDadosAMF(ObjetivosAvaliacaoIndividualVO $dados = null) {
		$this->sql = " SELECT codobjetivoavaliacaoindividual as id, 
                        ( select titulo FROM {$this->getSchema('pesquisas')} WHERE codpesquisa = oai.codpesquisa) AS pesquisa,
                        * 
                        FROM {$this->getSchema('objetivosavaliacaoindividual')} oai WHERE 1=1 ";

        if (!empty($dados->codobjetivoavaliacaoindividual)) {
            $this->sql .= " AND codobjetivoavaliacaoindividual = {$dados->codobjetivoavaliacaoindividual} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND oai.inativar = true ";
            } else {
                $this->sql .= " AND oai.inativar = false ";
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
	
	public function inserirDadosAMF(ObjetivosAvaliacaoIndividualVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codobjetivoavaliacaoindividual) AS proximocodigo FROM {$obQuery->getSchema('objetivosavaliacaoindividual')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('objetivosavaliacaoindividual')}(codobjetivoavaliacaoindividual, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codobjetivoavaliacaoindividual),0)) AS proximocodigo FROM {$obQuery->getSchema('objetivosavaliacaoindividual')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(ObjetivosAvaliacaoIndividualVO $dados) {
        $this->setTable($this->getSchema("objetivosavaliacaoindividual"));
        
        $this->setFieldAndValue("codpesquisa", $dados->codpesquisa, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codobjetivoavaliacaoindividual", $dados->codobjetivoavaliacaoindividual, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ObjetivosAvaliacaoIndividualVO $dados) {
        if (empty($dados->codobjetivoavaliacaoindividual)) {
            $dados->codobjetivoavaliacaoindividual = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codobjetivoavaliacaoindividual"));

        $this->alterarDadosAMF($dados);

        return $dados->codobjetivoavaliacaoindividual;

    }

    public function excluir(ObjetivosAvaliacaoIndividualVO $dados) {
        $dados->mandatoryProp(array("codobjetivoavaliacaoindividual"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("objetivosavaliacaoindividual")} WHERE codobjetivoavaliacaoindividual = {$dados->codobjetivoavaliacaoindividual} ");
    }

    public function toggleInativar(ObjetivosAvaliacaoIndividualVO $dados) {
        $dados->mandatoryProp(["codobjetivoavaliacaoindividual", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("objetivosavaliacaoindividual"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codobjetivoavaliacaoindividual", $dados->codobjetivoavaliacaoindividual, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(ObjetivosAvaliacaoIndividualVO $dados = null) {
        $this->sql = "SELECT count(codobjetivoavaliacaoindividual) FROM {$this->getSchema("objetivosavaliacaoindividual")} WHERE 1=1 ";

        if (!empty($dados->codobjetivoavaliacaoindividual)) {
            $this->sql .= " AND codobjetivoavaliacaoindividual = {$dados->codobjetivoavaliacaoindividual} ";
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
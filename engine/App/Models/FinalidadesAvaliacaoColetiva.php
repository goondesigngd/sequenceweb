<?php

class FinalidadesAvaliacaoColetiva extends ADAO {
	
	public function listarDadosAMF(FinalidadesAvaliacaoColetivaVO $dados = null) {
		$this->sql = " SELECT codfinalidadeavaliacaocoletiva as id, 
                        ( select titulo FROM {$this->getSchema('pesquisas')} WHERE codpesquisa = fac.codpesquisa) AS pesquisa,
                        *
                       FROM {$this->getSchema('finalidadesavaliacaocoletiva')} fac WHERE 1=1 ";

        if (!empty($dados->codfinalidadeavaliacaocoletiva)) {
            $this->sql .= " AND codfinalidadeavaliacaocoletiva = {$dados->codfinalidadeavaliacaocoletiva} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND fac.inativar = true ";
            } else {
                $this->sql .= " AND fac.inativar = false ";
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
	
	public function inserirDadosAMF(FinalidadesAvaliacaoColetivaVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codfinalidadeavaliacaocoletiva) AS proximocodigo FROM {$obQuery->getSchema('finalidadesavaliacaocoletiva')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('finalidadesavaliacaocoletiva')}(codfinalidadeavaliacaocoletiva, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codfinalidadeavaliacaocoletiva),0)) AS proximocodigo FROM {$obQuery->getSchema('finalidadesavaliacaocoletiva')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(FinalidadesAvaliacaoColetivaVO $dados) {
        $this->setTable($this->getSchema("finalidadesavaliacaocoletiva"));
        
        $this->setFieldAndValue("codpesquisa", $dados->codpesquisa, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codfinalidadeavaliacaocoletiva", $dados->codfinalidadeavaliacaocoletiva, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(FinalidadesAvaliacaoColetivaVO $dados) {
        if (empty($dados->codfinalidadeavaliacaocoletiva)) {
            $dados->codfinalidadeavaliacaocoletiva = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codfinalidadeavaliacaocoletiva"));

        $this->alterarDadosAMF($dados);

        return $dados->codfinalidadeavaliacaocoletiva;

    }

    public function excluir(FinalidadesAvaliacaoColetivaVO $dados) {
        $dados->mandatoryProp(array("codfinalidadeavaliacaocoletiva"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("finalidadesavaliacaocoletiva")} WHERE codfinalidadeavaliacaocoletiva = {$dados->codfinalidadeavaliacaocoletiva} ");
    }

    public function toggleInativar(FinalidadesAvaliacaoColetivaVO $dados) {
        $dados->mandatoryProp(["codfinalidadeavaliacaocoletiva", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("finalidadesavaliacaocoletiva"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codfinalidadeavaliacaocoletiva", $dados->codfinalidadeavaliacaocoletiva, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(FinalidadesAvaliacaoColetivaVO $dados = null) {
        $this->sql = "SELECT count(codfinalidadeavaliacaocoletiva) FROM {$this->getSchema("finalidadesavaliacaocoletiva")} WHERE 1=1 ";

        if (!empty($dados->codfinalidadeavaliacaocoletiva)) {
            $this->sql .= " AND codfinalidadeavaliacaocoletiva = {$dados->codfinalidadeavaliacaocoletiva} ";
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
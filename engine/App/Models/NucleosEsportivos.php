<?php

class NucleosEsportivos extends ADAO {
	
	public function listarDadosAMF(NucleosEsportivosVO $dados = null) {
		$this->sql = " SELECT codnucleoesportivo as id, * FROM {$this->getSchema('nucleosesportivos')} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codnucleoesportivo = {$dados->id} ";
        }


        if (!empty($dados->codnucleoesportivo)) {
            $this->sql .= " AND codnucleoesportivo = {$dados->codnucleoesportivo} ";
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
	
	public function inserirDadosAMF(NucleosEsportivosVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codnucleoesportivo) AS proximocodigo FROM {$obQuery->getSchema('nucleosesportivos')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('nucleosesportivos')}(codnucleoesportivo, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codnucleoesportivo),0)) AS proximocodigo FROM {$obQuery->getSchema('nucleosesportivos')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(NucleosEsportivosVO $dados) {
        $this->setTable($this->getSchema("nucleosesportivos"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codnucleoesportivo", $dados->codnucleoesportivo, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(NucleosEsportivosVO $dados) {
        if (empty($dados->codnucleoesportivo)) {
            $dados->codnucleoesportivo = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codnucleoesportivo"));

        $this->alterarDadosAMF($dados);

        return $dados->codnucleoesportivo;

    }

    public function excluir(NucleosEsportivosVO $dados) {
        $dados->mandatoryProp(array("codnucleoesportivo"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("nucleosesportivos")} WHERE codnucleoesportivo = {$dados->codnucleoesportivo} ");
    }

    public function toggleInativar(NucleosEsportivosVO $dados) {
        $dados->mandatoryProp(["codnucleoesportivo", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("nucleosesportivos"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codnucleoesportivo", $dados->codnucleoesportivo, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(NucleosEsportivosVO $dados = null) {
        $this->sql = "SELECT count(codnucleoesportivo) FROM {$this->getSchema("nucleosesportivos")} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codnucleoesportivo = {$dados->id} ";
        }

        if (!empty($dados->codnucleoesportivo)) {
            $this->sql .= " AND codnucleoesportivo = {$dados->codnucleoesportivo} ";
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
<?php

class MotivosMovimentoEpi extends ADAO {
	
	public function listarDadosAMF(MotivosMovimentoEpiVO $dados = null) {
		$this->sql = " SELECT codmotivomovimentoepi as id, * FROM {$this->getSchema('motivosmovimentoepi')} WHERE 1=1 ";

        if (!empty($dados->codmotivomovimentoepi)) {
            $this->sql .= " AND codmotivomovimentoepi = {$dados->codmotivomovimentoepi} ";
        }

        if (!empty($dados->tipomovimento)) {
            $this->sql .= " AND tipomovimento = {$dados->tipomovimento} ";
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
	
	public function inserirDadosAMF(MotivosMovimentoEpiVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codmotivomovimentoepi) AS proximocodigo FROM {$obQuery->getSchema('motivosmovimentoepi')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('motivosmovimentoepi')}(codmotivomovimentoepi, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codmotivomovimentoepi),0)) AS proximocodigo FROM {$obQuery->getSchema('motivosmovimentoepi')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(MotivosMovimentoEpiVO $dados) {
        $this->setTable($this->getSchema("motivosmovimentoepi"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tipomovimento", $dados->tipomovimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codmotivomovimentoepi", $dados->codmotivomovimentoepi, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // public function getListToDashboard(MotivosMovimentoEpiVO $dados = null)
    // {
    //     $auxSQL = " SELECT count(pme.codprodutomovimentoepi) 
    //                     FROM {$this->getSchema("produtosmovimentoepi")} pme 
    //                     LEFT JOIN {$this->getSchema("movimentosepi")} me ON me.codmovimentoepi = pme.codmovimentoepi 
    //                     WHERE m.codmotivomovimentoepi = pme.codmotivomovimentoepi ";

    //     if($dados->codcliente) {
    //         $auxSQL .= " AND me.codcliente = {$dados->codcliente} ";
    //     }

    //     $sql = " SELECT 
    //                 ({$auxSQL}) AS qtditens, 
    //                 m.descricao AS descricao  
    //                 FROM {$this->getSchema('motivosmovimentoepi')} m 
    //                 ORDER BY qtditens DESC, descricao ASC LIMIT 5 ";

    //     parent::select($sql);
    //     return parent::getObjetoDados();
    // }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(MotivosMovimentoEpiVO $dados) {
        if (empty($dados->codmotivomovimentoepi)) {
            $dados->codmotivomovimentoepi = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codmotivomovimentoepi"));

        $this->alterarDadosAMF($dados);

        return $dados->codmotivomovimentoepi;

    }

    public function excluir(MotivosMovimentoEpiVO $dados) {
        $dados->mandatoryProp(array("codmotivomovimentoepi"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("motivosmovimentoepi")} WHERE codmotivomovimentoepi = {$dados->codmotivomovimentoepi} ");
    }

    public function toggleInativar(MotivosMovimentoEpiVO $dados) {
        $dados->mandatoryProp(["codmotivomovimentoepi", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("motivosmovimentoepi"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codmotivomovimentoepi", $dados->codmotivomovimentoepi, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(MotivosMovimentoEpiVO $dados = null) {
        $this->sql = "SELECT count(codmotivomovimentoepi) FROM {$this->getSchema("motivosmovimentoepi")} WHERE 1=1 ";

        if (!empty($dados->codmotivomovimentoepi)) {
            $this->sql .= " AND codmotivomovimentoepi = {$dados->codmotivomovimentoepi} ";
        }

        if (!empty($dados->tipomovimento)) {
            $this->sql .= " AND tipomovimento = {$dados->tipomovimento} ";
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
<?php

class GrupoCadastros extends ADAO {
	
	public function listarDadosAMF(GrupoCadastrosVO $dados = null) {

		$sql = " SELECT codgrupo as id, * ". $this->getFilter($dados);

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY descricao ASC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
	}

public function countData(GrupoCadastrosVO $dados = null)
    {

        parent::select(" SELECT count(codgrupo) ".$this->getFilter($dados));

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(GrupoCadastrosVO $dados = null)
    {

        $sql = " FROM {$this->getSchema('grupocadastros')} WHERE reciclar = false ";


         if (!empty($dados->codgrupo)) {
            $sql .= " AND codgrupo = {$dados->codgrupo} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        return $sql;

    }
	
	public function inserirDadosAMF(GrupoCadastrosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codgrupo) AS proximocodigo 
												FROM {$obQuery->getSchema('grupocadastros')}  p
												WHERE p.descricao is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('grupocadastros')} (
            									codgrupo, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codgrupo),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('grupocadastros')}  " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(GrupoCadastrosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		
		$obQuery->updateDados ( " 
									UPDATE {$obQuery->getSchema('grupocadastros')}  SET 
									descricao 	=  '{$dados->descricao}', 
									inativar 	=  '{$dados->inativar}',
									reciclar 	=  false
									WHERE codgrupo = {$dados->codgrupo}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(GrupoCadastrosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('grupocadastros')}  
									WHERE codgrupo = {$dados->codgrupo}
									" );
		return $obQuery->getObjetoDados ();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewGrupoCadastros(GrupoCadastrosVO $dados)
    {
        if (empty($dados->codgrupo)) {
            $dados->codgrupo = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupo"));

        $this->alterarDadosAMF($dados);

        return $dados->codgrupo;

    }
    public function excluir(GrupoCadastrosVO $dados)
    {
        $dados->mandatoryProp(array("codgrupo"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("grupocadastros")}
									WHERE codgrupo = {$dados->codgrupo} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(GrupoCadastrosVO $dados) {
        $dados->mandatoryProp(["codgrupo", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("grupocadastros"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupo", $dados->codgrupo, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    
}

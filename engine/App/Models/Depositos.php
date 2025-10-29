<?php
class Depositos extends ADAO {
	
	public function listarDadosAMF(DepositosVO $dados = null) {
		
        $sql = " SELECT coddeposito as id, * {$this->getFilter($dados)} ";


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


    public function countData(DepositosVO $dados = null)
    {

        parent::select(" SELECT count(coddeposito) {$this->getFilter($dados)} ");

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(DepositosVO $dados = null)
    { 

        $sql = " FROM {$this->getSchema("depositos")} WHERE reciclar = false ";

        if (!empty($dados->coddeposito)) {
            $sql .= " AND coddeposito = {$dados->coddeposito} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(descricao,'')||' '))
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

	
	public function inserirDadosAMF(DepositosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(coddeposito) AS proximocodigo 
												FROM {$obQuery->getSchema('depositos')} p
												WHERE p.descricao is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('depositos')}(
            									coddeposito, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(coddeposito),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('depositos')} " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(DepositosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->updateDados ( " 
									UPDATE {$obQuery->getSchema('depositos')} SET 
									descricao 	=  '{$dados->descricao}', 
									inativar 	=  '{$dados->inativar}',
									reciclar 	=  false
									WHERE coddeposito = {$dados->coddeposito}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(DepositosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('depositos')} 
									WHERE coddeposito = {$dados->coddeposito}
									" );
		
		return $obQuery->getObjetoDados ();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewDepositos(DepositosVO $dados)
    {
        if (empty($dados->coddeposito)) {
            $dados->coddeposito = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "coddeposito"));

        $this->alterarDadosAMF($dados);

        return $dados->coddeposito;

    }
    public function excluir(DepositosVO $dados)
    {
        $dados->mandatoryProp(array("coddeposito"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("depositos")}
									WHERE coddeposito = {$dados->coddeposito} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(DepositosVO $dados) {
        $dados->mandatoryProp(["coddeposito", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("depositos"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("coddeposito", $dados->coddeposito, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }


}
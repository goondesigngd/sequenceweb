<?php

class Indicacoes extends ADAO {
	
	public function listarDadosAMF(IndicacoesVO $dados = null) {
		$this->sql = " SELECT codindicacao as id, * FROM {$this->getSchema('indicacoes')}
				WHERE reciclar = false ";

        if (!empty($dados->codindicacao)) {
            $this->sql .= " AND codindicacao = {$dados->codindicacao} ";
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
	
	public function inserirDadosAMF(IndicacoesVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codindicacao) AS proximocodigo 
												FROM  {$obQuery->getSchema('indicacoes')} i
												WHERE i.descricao is null 
												AND reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO  {$obQuery->getSchema('indicacoes')}(
            									codindicacao, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codindicacao),0)) AS proximocodigo 
												FROM  {$obQuery->getSchema('indicacoes')} " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(IndicacoesVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		
		$obQuery->updateDados ( " 
									UPDATE  {$obQuery->getSchema('indicacoes')} SET 
									descricao 	=  '{$dados->descricao}', 
									inativar 	=  '{$dados->inativar}',
									reciclar 	=  false
									WHERE codindicacao = {$dados->codindicacao}  
				" );
		
		return $this->listarDadosAMF ( $dados );
	}
	
	public function deletarDadosAMF(IndicacoesVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM  {$obQuery->getSchema('indicacoes')}  
									WHERE codindicacao = {$dados->codindicacao}
									" );
		return $obQuery->getObjetoDados ();
	
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewIndicacoes(IndicacoesVO $dados)
    {
        if (empty($dados->codindicacao)) {
            $dados->codindicacao = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codindicacao"));

        $this->alterarDadosAMF($dados);

        return $dados->codindicacao;

    }
    public function excluir(IndicacoesVO $dados)
    {
        $dados->mandatoryProp(array("codindicacao"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("indicacoes")}
									WHERE codindicacao = {$dados->codindicacao} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(IndicacoesVO $dados) {
        $dados->mandatoryProp(["codindicacao", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("indicacoes"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codindicacao", $dados->codindicacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(IndicacoesVO $dados = null)
    {

        $this->sql = "SELECT count(codindicacao) FROM {$this->getSchema("indicacoes")} WHERE reciclar = false ";

        if (!empty($dados->codindicacao)) {
            $this->sql .= " AND codindicacao = {$dados->codindicacao} ";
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
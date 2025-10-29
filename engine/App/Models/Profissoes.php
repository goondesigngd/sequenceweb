<?php

class Profissoes extends ADAO {
	
	public function listarDadosAMF(ProfissoesVO $dados = null) {
		$this->sql = " SELECT codprofissao as id, * FROM {$this->getSchema('profissoes')}
				WHERE reciclar = false ";

        if (!empty($dados->codprofissao)) {
            $this->sql .= " AND codprofissao = {$dados->codprofissao} ";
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
	
	public function inserirDadosAMF(ProfissoesVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codprofissao) AS proximocodigo 
												FROM {$obQuery->getSchema('profissoes')} p
												WHERE p.descricao is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('profissoes')}(
            									codprofissao, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codprofissao),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('profissoes')} " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(ProfissoesVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		
		$obQuery->updateDados ( "
									UPDATE {$obQuery->getSchema('profissoes')} SET 
									descricao 	=  '{$dados->descricao}', 
									inativar 	=  '{$dados->inativar}',
									reciclar 	=  false
									WHERE codprofissao = {$dados->codprofissao}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(ProfissoesVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('profissoes')}  
									WHERE codprofissao = {$dados->codprofissao}
									" );
		return $obQuery->getObjetoDados ();
	
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewProfissoes(ProfissoesVO $dados)
    {
        if (empty($dados->codprofissao)) {
            $dados->codprofissao = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codprofissao"));

        $this->alterarDadosAMF($dados);

        return $dados->codprofissao;

    }
    public function excluir(ProfissoesVO $dados)
    {
        $dados->mandatoryProp(array("codprofissao"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("profissoes")}
									WHERE codprofissao = {$dados->codprofissao} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(ProfissoesVO $dados) {
        $dados->mandatoryProp(["codprofissao", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("profissoes"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codprofissao", $dados->codprofissao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(ProfissoesVO $dados = null)
    {

        $this->sql = "SELECT count(codprofissao) FROM {$this->getSchema("profissoes")} WHERE reciclar = false ";

        if (!empty($dados->codprofissao)) {
            $this->sql .= " AND codprofissao = {$dados->codprofissao} ";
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

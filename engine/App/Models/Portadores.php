<?php

class Portadores extends ADAO {
	
	public function listarDadosAMF(PortadoresVO $dados = null) {
		$this->sql = "SELECT 
						p.codportador as id, 
                        * FROM {$this->getSchema('portadores')}  p
						WHERE p.reciclar = false ";

		if (!empty($dados->descricao)) {
			$this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
		}

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND p.inativar = true ";
            } else {
                $this->sql .= " AND p.inativar = false ";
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
	
	public function inserirDadosAMF(PortadoresVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codportador) AS proximocodigo 
												FROM {$obQuery->getSchema('portadores')} p
												WHERE p.descricao is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('portadores')}(
            									codportador, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codportador),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('portadores')} " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(PortadoresVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		
		$obQuery->updateDados ( "
									UPDATE {$obQuery->getSchema('portadores')} SET 
									descricao 			= '{$dados->descricao}',
									inativar 			= '{$dados->inativar}',
									reciclar 			=  false
									WHERE codportador 	= {$dados->codportador}  
				" );
		
		return $this->listarDadosAMF ();
	}
	
	public function deletarDadosAMF(PortadoresVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('portadores')} 
									WHERE codportador = {$dados->codportador}
									" );
		return $obQuery->getObjetoDados ();
	
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(PortadoresVO $dados)
    {
        if (empty($dados->codportador)) {
            $dados->codportador = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codportador"));

        $this->alterarDadosAMF($dados);

        return $dados->codportador;

    }
    public function excluir(PortadoresVO $dados)
    {
        $dados->mandatoryProp(array("codportador"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("portadores")}
									WHERE codportador = {$dados->codportador} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(PortadoresVO $dados) {
        $dados->mandatoryProp(["codportador", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("portadores"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codportador", $dados->codportador, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PortadoresVO $dados = null)
    {

        $this->sql = "SELECT count(codportador) FROM {$this->getSchema("portadores")} WHERE reciclar = false ";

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

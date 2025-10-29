<?php

class Edificios extends ADAO {

    public function listarDadosAMF(EdificiosVO $dados = null)
    {

        $sql = " SELECT codedificio as id, * {$this->getFilter($dados)} ";

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY nomeedificio ASC";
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

    public function getFilter(EdificiosVO $dados = null)
    { 

        $sql = " FROM  {$this->getSchema('edificios')} WHERE reciclar = false ";

        if (!empty($dados->codedificio)) {
            $sql .= " AND codedificio = {$dados->codedificio} ";
        }

        if (!empty($dados->nomeedificio)) {
            $sql .= " AND nomeedificio ILIKE '%{$dados->nomeedificio}%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(nomeedificio,'')||' '))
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

    public function countData(EdificiosVO $dados = null)
    {

        $sql = " SELECT count(codedificio) {$this->getFilter($dados)} ";
        
        parent::select($sql);

        return parent::getObjetoDados();
    }
	
	public function inserirDadosAMF(EdificiosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codedificio) AS proximocodigo 
												FROM {$obQuery->getSchema('edificios')} e
												WHERE e.nomeedificio is null 
												AND e.codedificio is null
												AND e.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('edificios')}(
            									codedificio, nomeedificio)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codedificio),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('edificios')} " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(EdificiosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->codbairro = TrataCaracteres::controleValorZerado ( $dados->codbairro );
		$dados->codcidade = TrataCaracteres::controleValorZerado ( $dados->codcidade );
		$dados->codestado = TrataCaracteres::controleValorZerado ( $dados->codestado );
		$dados->codpais = TrataCaracteres::controleValorZerado ( $dados->codpais );
		$dados->codregiao = TrataCaracteres::controleValorZerado ( $dados->codregiao );
		
		$obQuery->updateDados ( " 
									UPDATE {$obQuery->getSchema('edificios')} SET 
									tipoedificio	= {$dados->tipoedificio},
									nomeedificio	= '{$dados->nomeedificio}',
									endereco		= '{$dados->endereco}',
									numero			= '{$dados->numero}',
									complemento		= '{$dados->complemento}',
									cep				= '{$dados->cep}',
									codpais			= {$dados->codpais},
									codestado		= {$dados->codestado},
									codcidade		= {$dados->codcidade},
									codbairro		= {$dados->codbairro},
									codregiao		= {$dados->codregiao},
									inativar 		= '{$dados->inativar}',
									reciclar 		=  false
									WHERE codedificio = {$dados->codedificio}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(EdificiosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('edificios')} 
									WHERE codedificio = {$dados->codedificio}
									" );
		return $obQuery->getObjetoDados ();
	
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewEdificios(EdificiosVO $dados)
    {
        if (empty($dados->codedificio)) {
            $dados->codedificio = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("nomeedificio", "codedificio"));

        $this->alterarDadosAMF($dados);

        return $dados->codedificio;

    }
    public function excluir(EdificiosVO $dados)
    {
        $dados->mandatoryProp(array("codedificio"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("edificios")}
									WHERE codedificio = {$dados->codedificio} ");
    }

    public function toggleInativar(EdificiosVO $dados) {
        $dados->mandatoryProp(["codedificio", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("edificios"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codedificio", $dados->codedificio, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }


}

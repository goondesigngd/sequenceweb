<?php

class PermissoesSistema extends ADAO {
	
	public function listarDadosAMF(PermissoesSistemaVO $dados = null) {
		$this->sql = " SELECT codpermissaosistema AS id, * FROM 
						{$this->getSchema("permissoessistema")} 
						WHERE 1=1 ";
		
		if (!empty($dados->codusuario)) {
			$this->sql .= " AND codusuario = {$dados->codusuario} ";
		}
		
		if (!empty($dados->codpermissaosistema)) {
			$this->sql .= " AND codpermissaosistema = {$dados->codpermissaosistema} ";
		}

        if (!empty($dados->modulo)) {
            $this->sql .= " AND modulo = {$dados->modulo} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->labelmenu)) {
            $this->sql .= " AND labelmenu ILIKE '%{$dados->labelmenu}%' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY labelmenu, descricao ASC";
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
	
	public function inserirDadosAMF(PermissoesSistemaVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codpermissaosistema) AS proximocodigo FROM {$obQuery->getSchema('permissoessistema')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('permissoessistema')}(codpermissaosistema, descricao, modulo) VALUES (null,null,1) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codpermissaosistema),0)) AS proximocodigo FROM {$obQuery->getSchema('permissoessistema')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(PermissoesSistemaVO $dados) {
		$obQuery = new QueryManager ();
		$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

		$datamanutencao = date('Y-m-d');
		
		$obQuery->updateDados(" UPDATE  {$obQuery->getSchema('permissoessistema')} SET 
                                    descricao 	    =  '{$dados->descricao}', 
								    modulo 			=  {$dados->modulo}, 
								    routemenu 		=  '{$dados->routemenu}', 
								    labelmenu 		=  '{$dados->labelmenu}', 
								    datamanutencao 	=  '{$datamanutencao}', 
								    inativar 	    =  '{$dados->inativar}'
                                    WHERE codpermissaosistema = {$dados->codpermissaosistema} ");
                                    
		return $this->listarDadosAMF($dados);
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(PermissoesSistemaVO $dados) {
        if (empty($dados->codpermissaosistema)) {
            $dados->codpermissaosistema = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codpermissaosistema"));

        $this->alterarDadosAMF($dados);

        return $dados->codpermissaosistema;

    }

    public function excluir(PermissoesSistemaVO $dados) {
        $dados->mandatoryProp(array("codpermissaosistema"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("permissoessistema")} WHERE codpermissaosistema = {$dados->codpermissaosistema} ");
    }

    public function toggleInativar(PermissoesSistemaVO $dados) {
        $dados->mandatoryProp(["codpermissaosistema", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("permissoessistema"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpermissaosistema", $dados->codpermissaosistema, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PermissoesSistemaVO $dados = null) {
        $this->sql = "SELECT count(codpermissaosistema) FROM {$this->getSchema("permissoessistema")} WHERE 1=1 ";
		
		if (!empty($dados->codusuario)) {
			$this->sql .= " AND codusuario = {$dados->codusuario} ";
		}
		
		if (!empty($dados->codpermissaosistema)) {
			$this->sql .= " AND codpermissaosistema = {$dados->codpermissaosistema} ";
		}

        if (!empty($dados->modulo)) {
            $this->sql .= " AND modulo = {$dados->modulo} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->labelmenu)) {
            $this->sql .= " AND labelmenu ILIKE '%{$dados->labelmenu}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }


    public function insertNewBlock(PermissoesSistemaVO $dados)
    {
        
        if (empty($dados->codpermissaosistema)) {   
            $dados->codpermissaosistema = (new PermissoesSistema())->inserirDadosAMF($dados)->codpermissaosistema;
        }

        $model = new PermissoesSistema();
        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;

    }

}

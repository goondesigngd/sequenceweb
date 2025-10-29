<?php

class TiposEmbalagem extends ADAO {
	
	public function listarDadosAMF(TiposEmbalagemVO $dados = null) {
		
        $sql = " SELECT codtipoembalagem as id, * {$this->getFilter($dados)} ";

        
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
	

    public function countData(TiposEmbalagemVO $dados = null) {
        
        parent::select(" SELECT count(codtipoembalagem) {$this->getFilter($dados)} ");

        return parent::getObjetoDados();
    }

    public function getFilter(TiposEmbalagemVO $dados = null)
    { 

        $sql = " FROM {$this->getSchema('tiposembalgens')} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND codtipoembalagem = {$dados->id} ";
        }

        if (!empty($dados->codtipoembalagem)) {
            $sql .= " AND codtipoembalagem = {$dados->codtipoembalagem} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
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


	public function inserirDadosAMF(TiposEmbalagemVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codtipoembalagem) AS proximocodigo FROM {$obQuery->getSchema('tiposembalgens')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('tiposembalgens')}(codtipoembalagem, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codtipoembalagem),0)) AS proximocodigo FROM {$obQuery->getSchema('tiposembalgens')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(TiposEmbalagemVO $dados) {
        $this->setTable($this->getSchema("tiposembalgens"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codtipoembalagem", $dados->codtipoembalagem, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(TiposEmbalagemVO $dados) {
        if (empty($dados->codtipoembalagem)) {
            $dados->codtipoembalagem = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(["descricao", "codtipoembalagem"]);

        $this->alterarDadosAMF($dados);

        return $dados->codtipoembalagem;

    }

    public function excluir(TiposEmbalagemVO $dados) {
        $dados->mandatoryProp(["codtipoembalagem"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("tiposembalgens")} WHERE codtipoembalagem = {$dados->codtipoembalagem} ");
    }

    public function toggleInativar(TiposEmbalagemVO $dados) {
        $dados->mandatoryProp(["codtipoembalagem", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("tiposembalgens"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codtipoembalagem", $dados->codtipoembalagem, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }



    public function listarDadosApi(TiposEmbalagemVO $dados) {
		$sql = " SELECT codtipoembalagem as id, descricao FROM {$this->getSchema('tiposembalgens')} WHERE inativar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND codtipoembalagem = {$dados->id} ";
        }

        if (!empty($dados->codtipoembalagem)) {
            $sql .= " AND codtipoembalagem = {$dados->codtipoembalagem} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        $sql .= " ORDER BY descricao ASC";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(TiposEmbalagemVO $dados = null) {
        $sql = "SELECT count(codtipoembalagem) FROM {$this->getSchema("tiposembalgens")} WHERE inativar = false ";

        if (!empty($dados->id)) {
            $sql .= " AND codtipoembalagem = {$dados->id} ";
        }

        if (!empty($dados->codtipoembalagem)) {
            $sql .= " AND codtipoembalagem = {$dados->codtipoembalagem} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

}
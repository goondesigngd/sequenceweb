<?php

class Planos extends ADAO {
	
	public function listarDadosAMF(PlanosVO $dados = null) {
		$this->sql = " SELECT pl.codplano as id, 
                        (SELECT pa.descricao FROM {$this->getSchema("pacotes")} pa WHERE pl.codpacote = pa.codpacote ) AS pacote, 
                        (SELECT pe.descricao FROM {$this->getSchema("periodicidades")} pe WHERE pl.codperiodicidade = pe.codperiodicidade ) AS periodicidade, 
                        * 
                        FROM {$this->getSchema('planos')} pl WHERE 1=1 ";

        if (!empty($dados->codplano)) {
            $this->sql .= " AND pl.codplano = {$dados->codplano} ";
        }

        if (!empty($dados->codpacote)) {
            $this->sql .= " AND pl.codpacote = {$dados->codpacote} ";
        }

        if (!empty($dados->codperiodicidade)) {
            $this->sql .= " AND pl.codperiodicidade = {$dados->codperiodicidade} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND pl.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND pl.descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY pl.descricao ASC";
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
	
	public function inserirDadosAMF(PlanosVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codplano) AS proximocodigo FROM {$obQuery->getSchema('planos')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('planos')}(codplano, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codplano),0)) AS proximocodigo FROM {$obQuery->getSchema('planos')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(PlanosVO $dados) {
        $this->setTable($this->getSchema("planos"));
        
        $this->setFieldAndValue("codpacote", $dados->codpacote, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codperiodicidade", $dados->codperiodicidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("observacoes", $dados->observacoes, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codplano", $dados->codplano, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(PlanosVO $dados) {
        if (empty($dados->codplano)) {
            $dados->codplano = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(array("descricao", "codpacote", "codperiodicidade", "codplano"));

        $this->alterarDadosAMF($dados);

        return $dados->codplano;

    }

    public function excluir(PlanosVO $dados) {
        $dados->mandatoryProp(array("codplano"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("planos")} WHERE codplano = {$dados->codplano} ");
    }

    public function toggleInativar(PlanosVO $dados) {
        $dados->mandatoryProp(["codplano", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("planos"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codplano", $dados->codplano, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PlanosVO $dados = null) {
        $this->sql = "SELECT count(codplano) FROM {$this->getSchema("planos")} WHERE 1=1 ";

        if (!empty($dados->codplano)) {
            $this->sql .= " AND codplano = {$dados->codplano} ";
        }

        if (!empty($dados->codpacote)) {
            $this->sql .= " AND codpacote = {$dados->codpacote} ";
        }

        if (!empty($dados->codperiodicidade)) {
            $this->sql .= " AND codperiodicidade = {$dados->codperiodicidade} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
	
	public function selectPacoteCliente(PlanosVO $dados) {
        $dados->mandatoryProp(array("codcliente"));

		$this->sql = " SELECT pc.* FROM {$this->getSchema("pacotes")} pc
                            LEFT JOIN {$this->getSchema('planos')} pl ON pl.codpacote = pc.codpacote 
                            LEFT JOIN {$this->getSchema('cadastros')} cd ON cd.codplano = pl.codplano 
                            WHERE cd.codcadastro = {$dados->codcliente} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
	}
}
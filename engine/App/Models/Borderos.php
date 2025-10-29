<?php

class Borderos extends ADAO {

    public function listarDadosAMF(BorderosVO $dados = null) {
		$this->sql = " SELECT codbordero as id, * FROM {$this->getSchema('borderos')} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codbordero = {$dados->id} ";
        }

        if (!empty($dados->codbordero)) {
            $this->sql .= " AND codbordero = {$dados->codbordero} ";
        }

        if (!empty($dados->hash)) {
            $this->sql .= " AND hash = '{$dados->hash}' ";
        }

        if (!empty($dados->datageradainicial)) {
            $this->sql .= " AND datagerada >= '{$dados->datageradainicial}' ";
        }

        if (!empty($dados->datageradafinal)) {
            $this->sql .= " AND datagerada <= '{$dados->datageradafinal}' ";
        }
        
        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY datagerada DESC";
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

    public function inserirDadosAMF(BorderosVO $dados = null) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codbordero) AS proximocodigo FROM {$obQuery->getSchema('borderos')} i WHERE i.hash is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('borderos')}(codbordero, hash) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codbordero),0)) AS proximocodigo FROM {$obQuery->getSchema('borderos')} ");
		return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(BorderosVO $dados) {
        $this->setTable($this->getSchema("borderos"));
        
        $this->setFieldAndValue("hash", $dados->hash, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datagerada", $dados->datagerada, QueryManager::$tipo_data, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codbordero", $dados->codbordero, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNew(BorderosVO $dados) {
        if (empty($dados->codbordero)) {
            $dados->codbordero = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(array("hash", "datagerada", "codbordero"));

        $this->alterarDados($dados);

        return $dados->codbordero;

    }

    public function excluir(BorderosVO $dados) {
        $dados->mandatoryProp(array("codbordero"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("borderos")} WHERE codbordero = {$dados->codbordero} ");
    }

    public function toggleInativar(BorderosVO $dados) {
        $dados->mandatoryProp(["codbordero", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("borderos"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codbordero", $dados->codbordero, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(BorderosVO $dados = null) {
        $this->sql = "SELECT getCounter(codbordero) FROM {$this->getSchema("borderos")} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codbordero = {$dados->id} ";
        }

        if (!empty($dados->codbordero)) {
            $this->sql .= " AND codbordero = {$dados->codbordero} ";
        }

        if (!empty($dados->hash)) {
            $this->sql .= " AND hash = '{$dados->hash}' ";
        }

        if (!empty($dados->datageradainicial)) {
            $this->sql .= " AND datagerada >= '{$dados->datageradainicial}' ";
        }

        if (!empty($dados->datageradafinal)) {
            $this->sql .= " AND datagerada <= '{$dados->datageradafinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}

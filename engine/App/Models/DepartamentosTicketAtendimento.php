<?php

class DepartamentosTicketAtendimento extends ADAO {
	
	public function listarDadosAMF(DepartamentosTicketAtendimentoVO $dados = null) {
		$this->sql = " SELECT dta.coddepartamentoticketatendimento as id, 
                            (SELECT du.descricao from {$this->getSchema("departamentosusuario")} du WHERE du.coddepartamentousuario = dta.coddepartamentousuario ) AS departamento,
                            dta.* 
                            FROM {$this->getSchema('departamentosticketatendimento')} dta WHERE 1=1 ";

        if (!empty($dados->coddepartamentoticketatendimento)) {
            $this->sql .= " AND dta.coddepartamentoticketatendimento = {$dados->coddepartamentoticketatendimento} ";
        }

        if (!empty($dados->id)) {
            $this->sql .= " AND dta.coddepartamentoticketatendimento = {$dados->id} ";
        }

        if (!empty($dados->coddepartamentousuario)) {
            $this->sql .= " AND dta.coddepartamentousuario = {$dados->coddepartamentousuario} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND dta.descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND dta.inativar = true ";
            } else {
                $this->sql .= " AND dta.inativar = false ";
            }
        }
        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY dta.descricao ASC";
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
	
	public function inserirDadosAMF(DepartamentosTicketAtendimentoVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(coddepartamentoticketatendimento) AS proximocodigo FROM {$obQuery->getSchema('departamentosticketatendimento')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('departamentosticketatendimento')}(coddepartamentoticketatendimento, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(coddepartamentoticketatendimento),0)) AS proximocodigo FROM {$obQuery->getSchema('departamentosticketatendimento')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(DepartamentosTicketAtendimentoVO $dados) {
        $this->setTable($this->getSchema("departamentosticketatendimento"));
        
        $this->setFieldAndValue("coddepartamentousuario", $dados->coddepartamentousuario, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddepartamentoticketatendimento", $dados->coddepartamentoticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(DepartamentosTicketAtendimentoVO $dados) {
        if (empty($dados->coddepartamentoticketatendimento)) {
            $dados->coddepartamentoticketatendimento = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "coddepartamentoticketatendimento"));

        $this->alterarDadosAMF($dados);

        return $dados->coddepartamentoticketatendimento;

    }

    public function excluir(DepartamentosTicketAtendimentoVO $dados) {
        $dados->mandatoryProp(array("coddepartamentoticketatendimento"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("departamentosticketatendimento")} WHERE coddepartamentoticketatendimento = {$dados->coddepartamentoticketatendimento} ");
    }

    public function toggleInativar(DepartamentosTicketAtendimentoVO $dados) {
        $dados->mandatoryProp(["coddepartamentoticketatendimento", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("departamentosticketatendimento"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddepartamentoticketatendimento", $dados->coddepartamentoticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(DepartamentosTicketAtendimentoVO $dados = null) {
        $this->sql = "SELECT count(coddepartamentoticketatendimento) FROM {$this->getSchema("departamentosticketatendimento")} WHERE 1=1 ";

        if (!empty($dados->coddepartamentoticketatendimento)) {
            $this->sql .= " AND coddepartamentoticketatendimento = {$dados->coddepartamentoticketatendimento} ";
        }

        if (!empty($dados->id)) {
            $this->sql .= " AND coddepartamentoticketatendimento = {$dados->id} ";
        }

        if (!empty($dados->coddepartamentousuario)) {
            $this->sql .= " AND coddepartamentousuario = {$dados->coddepartamentousuario} ";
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
	
	public function listarDadosApi(DepartamentosTicketAtendimentoVO $dados = null) {
		$this->sql = " SELECT coddepartamentoticketatendimento as id, descricao  
                        FROM {$this->getSchema('departamentosticketatendimento')} 
                        WHERE inativar = false 
                        ORDER BY descricao ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
	}
}
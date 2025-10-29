<?php

class StatusTicketAtendimento extends ADAO {
	
	public function listarDadosAMF(StatusTicketAtendimentoVO $dados = null) {
		$this->sql = " SELECT codstatusticketatendimento as id, * FROM {$this->getSchema('statusticketsatendimento')} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codstatusticketatendimento = {$dados->id} ";
        }

        if (!empty($dados->codstatusticketatendimento)) {
            $this->sql .= " AND codstatusticketatendimento = {$dados->codstatusticketatendimento} ";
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
	
	public function inserirDadosAMF(StatusTicketAtendimentoVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codstatusticketatendimento) AS proximocodigo FROM {$obQuery->getSchema('statusticketsatendimento')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('statusticketsatendimento')}(codstatusticketatendimento, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codstatusticketatendimento),0)) AS proximocodigo FROM {$obQuery->getSchema('statusticketsatendimento')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(StatusTicketAtendimentoVO $dados) {
        $this->setTable($this->getSchema("statusticketsatendimento"));
        
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("color", $dados->color, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codstatusticketatendimento", $dados->codstatusticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(StatusTicketAtendimentoVO $dados) {
        if (empty($dados->codstatusticketatendimento)) {
            $dados->codstatusticketatendimento = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codstatusticketatendimento"));

        $this->alterarDadosAMF($dados);

        return $dados->codstatusticketatendimento;

    }

    public function excluir(StatusTicketAtendimentoVO $dados) {
        $dados->mandatoryProp(array("codstatusticketatendimento"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("statusticketsatendimento")} WHERE codstatusticketatendimento = {$dados->codstatusticketatendimento} ");
    }

    public function toggleInativar(StatusTicketAtendimentoVO $dados) {
        $dados->mandatoryProp(["codstatusticketatendimento", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("statusticketsatendimento"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codstatusticketatendimento", $dados->codstatusticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(StatusTicketAtendimentoVO $dados = null) {
        $this->sql = "SELECT count(codstatusticketatendimento) FROM {$this->getSchema("statusticketsatendimento")} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codstatusticketatendimento = {$dados->id} ";
        }

        if (!empty($dados->codstatusticketatendimento)) {
            $this->sql .= " AND codstatusticketatendimento = {$dados->codstatusticketatendimento} ";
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
	
	public function listarDadosApi(StatusTicketAtendimentoVO $dados = null) {
		$this->sql = " SELECT codstatusticketatendimento as id, descricao  
                        FROM {$this->getSchema('statusticketsatendimento')} 
                        WHERE inativar = false 
                        ORDER BY descricao ASC";

        parent::select($this->sql);

        return parent::getObjetoDados();
	}

}
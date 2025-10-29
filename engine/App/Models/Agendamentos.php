<?php

class Agendamentos extends ADAO {
	
	public function listarDadosAMF(AgendamentosVO $dados = null) {
		$this->sql = " SELECT ag.codagendamento as id, 
                        (SELECT razao FROM {$this->getSchema('lojas')} l WHERE l.codloja = ag.codloja) AS loja, 
		 		        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = ag.codcadastro ) AS paciente, 
                        f.razao AS atendente, 
                        f.coragenda AS coratendente, 
                        ag.* 
                        FROM {$this->getSchema('agendamentos')} ag 
                        LEFT JOIN {$this->getSchema("fornecedores")} f ON f.codfornecedor = ag.codfornecedor 
                        WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND ag.codagendamento = {$dados->id} ";
        }

        if (!empty($dados->codagendamento)) {
            $this->sql .= " AND ag.codagendamento = {$dados->codagendamento} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ag.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND ag.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND ag.codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->dataagendamentoinicial)) {
            $this->sql .= " AND ag.dataagendamento >= '{$dados->dataagendamentoinicial}' ";
        }

        if (!empty($dados->dataagendamentofinal)) {
            $this->sql .= " AND ag.dataagendamento <= '{$dados->dataagendamentofinal}' ";
        }
        
        $this->sql .= " ORDER BY ag.dataagendamento ASC, ag.horainicio ASC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
	}
	
	public function inserirDadosAMF(AgendamentosVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codagendamento) AS proximocodigo FROM {$obQuery->getSchema('agendamentos')} i WHERE i.codloja is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('agendamentos')}(codagendamento, codloja) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codagendamento),0)) AS proximocodigo FROM {$obQuery->getSchema('agendamentos')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(AgendamentosVO $dados) {
        $this->setTable($this->getSchema("agendamentos"));
        
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("dataagendamento", $dados->dataagendamento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horainicio", $dados->horainicio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("horatermino", $dados->horatermino, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("observacao", $dados->observacao, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codagendamento", $dados->codagendamento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(AgendamentosVO $dados) {
        if (empty($dados->codagendamento)) {
            $dados->codagendamento = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(["codloja", "codcadastro", "codfornecedor", "dataagendamento", "horainicio", "horatermino", "codagendamento"]);

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(AgendamentosVO $dados) {
        $dados->mandatoryProp(["codagendamento"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("agendamentos")} WHERE codagendamento = {$dados->codagendamento} ");
    }

    public function countData(AgendamentosVO $dados = null) {
        $this->sql = "SELECT count(codagendamento) FROM {$this->getSchema("agendamentos")} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codagendamento = {$dados->id} ";
        }

        if (!empty($dados->codagendamento)) {
            $this->sql .= " AND codagendamento = {$dados->codagendamento} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->dataagendamentoinicial)) {
            $this->sql .= " AND dataagendamento >= '{$dados->dataagendamentoinicial}' ";
        }

        if (!empty($dados->dataagendamentofinal)) {
            $this->sql .= " AND dataagendamento <= '{$dados->dataagendamentofinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
    
}
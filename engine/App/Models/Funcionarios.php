<?php

class Funcionarios extends ADAO {
	
	public function listarDadosAMF(FuncionariosVO $dados = null) {
		$this->sql = " SELECT f.codfuncionario as id, 
                        (SELECT fu.descricao FROM {$this->getSchema("funcoes")} fu WHERE fu.codfuncao = f.codfuncao ) AS funcao,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = f.codcliente ) AS cliente,
                        * 
                        FROM {$this->getSchema('funcionarios')} f WHERE 1=1 ";

        if (!empty($dados->codfuncionario)) {
            $this->sql .= " AND f.codfuncionario = {$dados->codfuncionario} ";
        }

        if (!empty($dados->codfuncao)) {
            $this->sql .= " AND f.codfuncao = {$dados->codfuncao} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND f.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->cpf)) {
            $this->sql .= " AND f.cpf = '{$dados->cpf}' ";
        }

        if (!empty($dados->nome)) {
            //$this->sql .= " AND f.nome ILIKE '%{$dados->nome}%' ";
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||nome||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->nome}'))||'%' ";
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
            $this->sql .= " ORDER BY f.nome ASC";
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
	
	public function inserirDadosAMF(FuncionariosVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codfuncionario) AS proximocodigo FROM {$obQuery->getSchema('funcionarios')} i WHERE i.nome is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('funcionarios')}(codfuncionario, nome) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codfuncionario),0)) AS proximocodigo FROM {$obQuery->getSchema('funcionarios')} ");
		return $obQuery->getCodigoRegistro();
	}
	
	public function alterarDadosAMF(FuncionariosVO $dados) {
        $this->setTable($this->getSchema("funcionarios"));
        
        $this->setFieldAndValue("codfuncao", $dados->codfuncao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cpf", $dados->cpf, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datanascimento", $dados->datanascimento, QueryManager::$tipo_data, false);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codfuncionario", $dados->codfuncionario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}

    public function getListToDashboard(FuncionariosVO $dados = null)
    {
        $sql = " SELECT * FROM {$this->getSchema('funcionarios')} ";

        if($dados->codcliente) {
            $sql .= " WHERE codcliente = {$dados->codcliente} ";
        }

        parent::select($sql);
        return parent::getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(FuncionariosVO $dados) {
        if (empty($dados->codfuncionario)) {
            // Verifica se não está dentro do limite dos funcionários do plano
            $this->checkLimitPlano($dados);

            $dados->codfuncionario = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("nome", "codcliente", "codfuncionario"));

        $this->alterarDadosAMF($dados);

        return $dados->codfuncionario;

    }

    public function excluir(FuncionariosVO $dados) {
        $dados->mandatoryProp(array("codfuncionario"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("funcionarios")} WHERE codfuncionario = {$dados->codfuncionario} ");
    }

    public function toggleInativar(FuncionariosVO $dados) {
        $dados->mandatoryProp(["codfuncionario", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("funcionarios"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codfuncionario", $dados->codfuncionario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(FuncionariosVO $dados = null) {
        $this->sql = "SELECT count(codfuncionario) FROM {$this->getSchema("funcionarios")} WHERE 1=1 ";

        if (!empty($dados->codfuncionario)) {
            $this->sql .= " AND codfuncionario = {$dados->codfuncionario} ";
        }

        if (!empty($dados->codfuncao)) {
            $this->sql .= " AND codfuncao = {$dados->codfuncao} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->cpf)) {
            $this->sql .= " AND cpf = '{$dados->cpf}' ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND nome ILIKE '%{$dados->nome}%' ";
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

    // Verifica se não atingiu o limite de funcionários
    private function checkLimitPlano(FuncionariosVO $dados) {
        $canInsert = false;
        $qtdeFuncionarios = 0;
        $limiteFuncionarios = 0;

        // Obtem quantidade de funcionários do cliente
        $vo = new FuncionariosVO();
        $vo->codcliente = $dados->codcliente;
        $model = new Funcionarios();
        $model->listarDadosAMF($vo);
        $qtdeFuncionarios = getCounter($model->result);

        // Obtem o limite do plano
        $planosVO = new PlanosVO();
        $planosVO->codcliente = $dados->codcliente;
        $planos = new Planos();
        $planos->selectPacoteCliente($planosVO);

        if(getCounter($planos->result)) {
            $limiteFuncionarios = $planos->result[0]->maximofuncionarios;
        }
        
        // Se a quantidade de funcionários da loja for maior ou igual ao limite, lança uma exceção
        if($limiteFuncionarios > 0 && $qtdeFuncionarios >= $limiteFuncionarios) {
            throw new SequenceException("Você atingiu o limite de funcionários para o seu plano.");
        }
    }
}
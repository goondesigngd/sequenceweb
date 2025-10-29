<?php

class Funcoes extends ADAO {
	
	public function listarDadosAMF(FuncoesVO $dados = null) {
		$this->sql = " SELECT f.codfuncao as id, 
                        s.descricao AS setor,
                        c.nome AS cliente,
				        (SELECT count(codproduto) FROM {$this->getSchema("produtosfuncao")} WHERE codfuncao = f.codfuncao ) AS qtdprodutos,
                        f.*  
                        FROM {$this->getSchema('funcoes')} f 
                        LEFT JOIN {$this->getSchema("setores")} s ON f.codsetor = s.codsetor 
                        LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = s.codcliente 
                        WHERE 1=1 ";

        if (!empty($dados->codfuncao)) {
            $this->sql .= " AND f.codfuncao = {$dados->codfuncao} ";
        }

        if (!empty($dados->codsetor)) {
            $this->sql .= " AND f.codsetor = {$dados->codsetor} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND s.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND f.descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND f.inativar = true ";
            } else {
                $this->sql .= " AND f.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY f.descricao ASC";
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
	
	public function inserirDadosAMF(FuncoesVO $dados = NULL) {
		$obQuery = new QueryManager();
		$obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codfuncao) AS proximocodigo FROM {$obQuery->getSchema('funcoes')} i WHERE i.descricao is null ");
		$obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('funcoes')}(codfuncao, descricao) VALUES (null,null) " );
		$obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codfuncao),0)) AS proximocodigo FROM {$obQuery->getSchema('funcoes')} ");
		return $obQuery->getCodigoRegistro();
    }
    

	
	public function alterarDadosAMF(FuncoesVO $dados) {
        $this->setTable($this->getSchema("funcoes"));
        
        $this->setFieldAndValue("codsetor", $dados->codsetor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codfuncao", $dados->codfuncao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        // if (getCounter($dados->produtos) > 0) {

            $produtosFuncao = new ProdutosFuncao();
            $produtosFuncao->inserirDadosAMF($dados);

        // }

        return $this->getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(FuncoesVO $dados) {
        if (empty($dados->codfuncao)) {
            $dados->codfuncao = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codfuncao","codsetor"));

        $this->alterarDadosAMF($dados);

        return $dados->codfuncao;

    }

    public function excluir(FuncoesVO $dados) {
        $dados->mandatoryProp(array("codfuncao"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("funcoes")} WHERE codfuncao = {$dados->codfuncao} ");
    }

    public function toggleInativar(FuncoesVO $dados) {
        $dados->mandatoryProp(["codfuncao", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("funcoes"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codfuncao", $dados->codfuncao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(FuncoesVO $dados = null) {
        $this->sql = "SELECT count(f.codfuncao) FROM {$this->getSchema("funcoes")} f 
                        LEFT JOIN {$this->getSchema("setores")} s ON f.codsetor = s.codsetor 
                        LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = s.codcliente 
                        WHERE 1=1 ";

        if (!empty($dados->codfuncao)) {
            $this->sql .= " AND f.codfuncao = {$dados->codfuncao} ";
        }

        if (!empty($dados->codsetor)) {
            $this->sql .= " AND f.codsetor = {$dados->codsetor} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND s.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND f.descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND f.inativar = true ";
            } else {
                $this->sql .= " AND f.inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }
}
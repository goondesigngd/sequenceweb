<?php

class Pesquisas extends ADAO {
	
	public function listarDadosAMF(PesquisasVO $dados = null) {
		$this->sql = " SELECT p.codpesquisa as id, 
                                (SELECT count(*) from {$this->getSchema("perguntaspesquisa")} WHERE reciclar = false AND inativar = false AND codpesquisa = p.codpesquisa ) AS qtdperguntas,
                                (SELECT c.nome from {$this->getSchema("cadastros")} c WHERE p.codcliente = c.codcadastro ) AS cliente,
                                p.* 
                                FROM {$this->getSchema("pesquisas")}  p
                                WHERE p.reciclar = false ";

        if (!empty($dados->codpesquisa)) {
            $this->sql .= " AND p.codpesquisa = {$dados->codpesquisa} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND p.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->titulo)) {
            $this->sql .= " AND p.titulo ILIKE '%{$dados->titulo}%' ";
        }

        if (!empty($dados->datainicioinicial)) {
            $this->sql .= " AND p.datainicio >= '{$dados->datainicioinicial}' ";
        }

        if (!empty($dados->datainiciofinal)) {
            $this->sql .= " AND p.datainicio <= '{$dados->datainiciofinal}' ";
        }

        if (!empty($dados->dataterminoinicial)) {
            $this->sql .= " AND p.datatermino >= '{$dados->dataterminoinicial}' ";
        }

        if (!empty($dados->dataterminofinal)) {
            $this->sql .= " AND p.datatermino <= '{$dados->dataterminofinal}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND p.inativar = true ";
            } else {
                $this->sql .= " AND p.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY p.titulo ASC";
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

    public function inserirDadosAMF(PesquisasVO $dados = NULL) {
        $obQuery = new QueryManager();

        $obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codpesquisa) AS codpesquisa 
												FROM {$obQuery->getSchema("pesquisas")} p
												WHERE p.codloja is null 
												AND p.reciclar = true ");

        $obQuery -> setTable($obQuery -> getSchema("pesquisas"));
        $obQuery -> setFieldAndValue("titulo", null);
        $obQuery -> setFieldAndValue("texto", null);
        $obQuery -> setReturningFields(array("codpesquisa"));

        return $obQuery -> getNewCodeByInsert($obQuery -> getPreparedInsertStatement());
    }

    public function alterarDadosAMF(PesquisasVO $dados) {

        $obQuery = new QueryManager();

        $dados -> titulo = TrataCaracteres::caracteresParaBanco($dados -> titulo);
        $dados -> texto = TrataCaracteres::caracteresParaBanco($dados -> texto);
        $dados -> emailnotificacao = TrataCaracteres::caracteresParaBanco($dados -> emailnotificacao);

        $obQuery -> setTable($obQuery -> getSchema("pesquisas"));
        $obQuery -> setFieldAndValue("codloja", $dados -> codloja, QueryManager::$tipo_number);
        $obQuery -> setFieldAndValue("codcliente", $dados -> codcliente, QueryManager::$tipo_number);
        $obQuery -> setFieldAndValue("titulo", $dados -> titulo, QueryManager::$tipo_char);
        $obQuery -> setFieldAndValue("texto", $dados -> texto, QueryManager::$tipo_char);
        $obQuery -> setFieldAndValue("plataforma", $dados -> plataforma, QueryManager::$tipo_number);
        $obQuery -> setFieldAndValue("datainicio", $dados -> datainicio, QueryManager::$tipo_data);
        $obQuery -> setFieldAndValue("datatermino", $dados -> datatermino, QueryManager::$tipo_data);
        $obQuery -> setFieldAndValue("emailnotificacao", $dados -> emailnotificacao, QueryManager::$tipo_char);
        $obQuery -> setFieldAndValue("redirect", $dados -> redirect, QueryManager::$tipo_char);

        if($dados->identificada) {
            $obQuery -> setFieldAndValue("identificada", $dados -> identificada, QueryManager::$tipo_char);
        }
        
        if($dados->identificada) {
            $obQuery -> setFieldAndValue("enviaemail", $dados -> enviaemail, QueryManager::$tipo_char);
        }
        
        $obQuery -> setFieldAndValue("inativar", $dados -> inativar);
        $obQuery -> setFieldAndValue("reciclar", 'false');

        $obQuery -> setFieldAndValueWhereCondition("codpesquisa", $dados -> codpesquisa);

        $obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

        return $obQuery -> getObjetoDados();
    }

    public function deletarDadosAMF(PesquisasVO $dados = NULL) {

        $obQuery = new QueryManager();
        $obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("pesquisas")}
            					  WHERE codpesquisa = {$dados->codpesquisa}  ");

        return $obQuery -> getObjetoDados();

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(PesquisasVO $dados) {
        if (empty($dados->codpesquisa)) {
            $dados->codpesquisa = $this->inserirDadosAMF()->codpesquisa;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("titulo", "codpesquisa"));

        $this->alterarDadosAMF($dados);

        return $dados->codpesquisa;

    }

    public function excluir(PesquisasVO $dados) {
        $dados->mandatoryProp(array("codpesquisa"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("pesquisas")} WHERE codpesquisa = {$dados->codpesquisa} ");
    }

    public function toggleInativar(PesquisasVO $dados) {
        $dados->mandatoryProp(["codpesquisa", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("pesquisas"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpesquisa", $dados->codpesquisa, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(PesquisasVO $dados = null) {
        $this->sql = "SELECT count(codpesquisa) FROM {$this->getSchema("pesquisas")} WHERE 1=1 ";

        if (!empty($dados->codpesquisa)) {
            $this->sql .= " AND codpesquisa = {$dados->codpesquisa} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->titulo)) {
            $this->sql .= " AND titulo ILIKE '%{$dados->titulo}%' ";
        }

        if (!empty($dados->datainicioinicial)) {
            $this->sql .= " AND datainicio >= '{$dados->datainicioinicial}' ";
        }

        if (!empty($dados->datainiciofinal)) {
            $this->sql .= " AND datainicio <= '{$dados->datainiciofinal}' ";
        }

        if (!empty($dados->dataterminoinicial)) {
            $this->sql .= " AND datatermino >= '{$dados->dataterminoinicial}' ";
        }

        if (!empty($dados->dataterminofinal)) {
            $this->sql .= " AND datatermino <= '{$dados->dataterminofinal}' ";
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

}

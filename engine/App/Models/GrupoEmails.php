<?php

class GrupoEmails extends ADAO {

	public function listarDadosAMF(GrupoEmailsVO $dados = null) {

		$this->sql = " SELECT codgrupoemail as id, * FROM {$this->getSchema("grupoemails")} WHERE reciclar = false";

		if (!empty($dados->codgrupoemail)) {
			$this->sql .= " AND codgrupoemail = {$dados->codgrupoemail} ";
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
        };

		parent::select($this->sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(GrupoEmailsVO $dados = NULL) {

		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codgrupoemail) AS proximocodigo 
												FROM {$obQuery->getSchema("grupoemails")} p
												WHERE p.descricao is null 
												AND p.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("grupoemails")}(
            									codgrupoemail, descricao)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codgrupoemail),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("grupoemails")} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(GrupoEmailsVO $dados) {

		$obQuery = new QueryManager();

		$obQuery -> setTable("grupoemails");
		$obQuery -> setFieldAndValue("descricao", $dados -> descricao);
		$obQuery -> setFieldAndValue("inativar", $dados -> inativar);
		$obQuery -> setFieldAndValue("reciclar", 'false');

		$obQuery -> setFieldAndValueWhereCondition("codgrupoemail", $dados -> codgrupoemail);

		$obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(GrupoEmailsVO $dados = NULL) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados("
									DELETE FROM {$obQuery->getSchema("grupoemails")}
									WHERE codgrupoemail = {$dados->codgrupoemail}
									");

		return $obQuery -> getObjetoDados();

	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(GrupoEmailsVO $dados)
    {
        if (empty($dados->codgrupoemail)) {
            $dados->codgrupoemail = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupoemail"));

        $this->alterarDadosAMF($dados);

        return $dados->codgrupoemail;

    }
    public function excluir(GrupoEmailsVO $dados)
    {
        $dados->mandatoryProp(array("codgrupoemail"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("grupoemails")}
									WHERE codgrupoemail = {$dados->codgrupoemail} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(GrupoEmailsVO $dados) {
        $dados->mandatoryProp(["codgrupoemail", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("grupoemails"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupoemail", $dados->codgrupoemail, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(GrupoEmailsVO $dados = null)
    {

        $this->sql = "SELECT count(codgrupoemail) FROM {$this->getSchema("grupoemails")} WHERE reciclar = false ";

        if (!empty($dados->codgrupoemail)) {
            $this->sql .= " AND codgrupoemail = {$dados->codgrupoemail} ";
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

}

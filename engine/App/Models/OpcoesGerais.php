<?php

class OpcoesGerais extends ADAO {

	public function listarDadosAMF(OpcoesGeraisVO $dados = null) {

		$this->sql = " SELECT 
				 codopcaogeral AS id, chave as chaveCST, *
				 FROM  {$this -> getSchema('opcoesgerais')}   
				 WHERE reciclar = false ";

		if (!empty($dados->codopcaogeral)) {
			$this->sql .= " AND codopcaogeral = {$dados->codopcaogeral} ";
		}

		if (!empty($dados->descricao)) {
			$this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
		}

		if (!empty($dados->tabela)) {
			$this->sql .= " AND tabela ILIKE '%{$dados->tabela}%' ";
		}

		if (!empty($dados->chave)) {
			$this->sql .= " AND chave ILIKE '%{$dados->chave}%' ";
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

	public function inserirDadosAMF(OpcoesGeraisVO $dados = null) {

		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codopcaogeral) AS proximocodigo 
												FROM " . $obQuery -> getSchema('opcoesgerais') . " a
												WHERE a.descricao is null 
												AND a.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery -> getSchema('opcoesgerais') . "(
            									codopcaogeral, descricao)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codopcaogeral),0)) AS proximocodigo 
												FROM  " . $obQuery -> getSchema('opcoesgerais'));

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(OpcoesGeraisVO $dados) {

		$dados -> descricao = trim(TrataCaracteres::caracteresParaBanco($dados -> descricao));

		$this -> setTable($this -> getSchema("opcoesgerais"));
		$this -> setFieldAndValue("tabela", $dados -> tabela, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("chave", $dados -> chave, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("descricao", $dados -> descricao, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("observacao", $dados -> observacao, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("inativar", $dados -> inativar, QueryManager::$tipo_bool, $this -> emptyRec);
		$this -> setFieldAndValue("reciclar", 'false');

		$this -> setFieldAndValueWhereCondition("codopcaogeral", $dados -> codopcaogeral, QueryManager::$tipo_number);

		$this -> update($this -> getPreparedUpdateStatement());

		return $this -> getObjetoDados();
	}

	public function deletarDadosAMF(OpcoesGeraisVO $dados) {

		$this -> deleteDados(" DELETE FROM  {$this -> getSchema('opcoesgerais')} WHERE codopcaogeral = {$dados->codopcaogeral} ");
		return $this -> getObjetoDados();

	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewOpcoesGerais(OpcoesGeraisVO $dados)
    {
        if (empty($dados->codopcaogeral)) {
            $dados->codopcaogeral = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "tabela", "chave", "codopcaogeral"));

        $this->alterarDadosAMF($dados);

        return $dados->codopcaogeral;

    }
    public function excluir(OpcoesGeraisVO $dados)
    {
        $dados->mandatoryProp(array("codopcaogeral"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("opcoesgerais")}
									WHERE codopcaogeral = {$dados->codopcaogeral} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(OpcoesGeraisVO $dados) {
        $dados->mandatoryProp(["codopcaogeral", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("opcoesgerais"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codopcaogeral", $dados->codopcaogeral, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(OpcoesGeraisVO $dados = null)
    {

        $this->sql = "SELECT count(codopcaogeral) FROM {$this->getSchema("opcoesgerais")} WHERE reciclar = false ";

        if (!empty($dados->codopcaogeral)) {
            $this->sql .= " AND codopcaogeral = {$dados->codopcaogeral} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->tabela)) {
            $this->sql .= " AND tabela ILIKE '%{$dados->tabela}%' ";
        }

        if (!empty($dados->chave)) {
            $this->sql .= " AND chave ILIKE '%{$dados->chave}%' ";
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

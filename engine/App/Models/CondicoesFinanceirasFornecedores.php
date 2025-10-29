<?php

class CondicoesFinanceirasFornecedores extends ADAO {

	public function listarDadosAMF(CondicoesFinanceirasFornecedoresVO $dados = null) {

		$this->sql = " SELECT 
					cf.*, 
					cff.*,
					(select descricao||' '||cf.descricao from {$this->getSchema("financeiras")} WHERE codfinanceira = cf.codfinanceira ) as condicaocompleta
					FROM {$this->getSchema("condicoesfinanceirasfornecedores")} cff 
					INNER JOIN {$this->getSchema("condicoesfinanceiras")} cf  ON cf.codcondicaofinanceira = cff.codcondicaofinanceira
					WHERE cff.reciclar = false 
					AND cf.reciclar = false ";

		if (!empty($dados->codcondicaofinanceirafornecedor)) {
			$this->sql .= " AND cff.codcondicaofinanceirafornecedor = {$dados->codcondicaofinanceirafornecedor} ";
		}

		if (!empty($dados->codfornecedor)) {
			$this->sql .= " AND cff.codfornecedor = {$dados->codfornecedor} ";
		}

		if (!empty($dados->codcondicaofinanceira)) {
			$this->sql .= " AND cff.codcondicaofinanceira = {$dados->codcondicaofinanceira} ";
		}

		$this->sql .= " ORDER BY cf.descricao ASC ";

		if (!empty($dados->limite)) {
			$this->sql .= " LIMIT " . $dados->limite;
		}

		parent::select($this->sql);

		return parent::getObjetoDados();
	}

    public function inserirDadosAMF(CondicoesFinanceirasFornecedoresVO $dados = NULL) {
        $obQuery = new QueryManager();

        $obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codcondicaofinanceirafornecedor) AS codcondicaofinanceirafornecedor 
												FROM {$obQuery->getSchema("condicoesfinanceirasfornecedores")} a
												WHERE a.codfornecedor is null 
												AND a.reciclar = true ");

        $obQuery -> setTable($obQuery -> getSchema("condicoesfinanceirasfornecedores"));
        $obQuery -> setFieldAndValue("codcondicaofinanceira", null);
        $obQuery -> setFieldAndValue("codfornecedor", $dados -> codfornecedor, QueryManager::$tipo_number);
        $obQuery -> setReturningFields(array("codcondicaofinanceirafornecedor"));

        return $obQuery -> getNewCodeByInsert($obQuery -> getPreparedInsertStatement());
    }

	public function alterarDadosAMF(CondicoesFinanceirasFornecedoresVO $dados) {
		$this->setTable($this->getSchema("condicoesfinanceirasfornecedores"));
		$this->setFieldAndValue("codcondicaofinanceira", $dados->codcondicaofinanceira, QueryManager::$tipo_number, $this->emptyRec);
		$this->setFieldAndValue("codfornecedor", $dados->codfornecedor, QueryManager::$tipo_number, $this->emptyRec);
		$this->setFieldAndValue("reciclar", 'false');

		$this->setFieldAndValueWhereCondition("codcondicaofinanceirafornecedor", $dados->codcondicaofinanceirafornecedor, QueryManager::$tipo_number);
		$this->update($this->getPreparedUpdateStatement());

		return $this->getObjetoDados();
	}

	public function deletarDadosAMF(CondicoesFinanceirasFornecedoresVO $dados) {
		$obQuery = new QueryManager();
		$obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("condicoesfinanceirasfornecedores")} WHERE codcondicaofinanceirafornecedor = {$dados->codcondicaofinanceirafornecedor} ");
		return $obQuery->getObjetoDados();
	}

    public function insertNew(CondicoesFinanceirasFornecedoresVO $dados) {
        if (empty($dados->codcondicaofinanceirafornecedor)) {
            $dados->codcondicaofinanceirafornecedor = $this->inserirDadosAMF($dados)->codcondicaofinanceirafornecedor;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codcondicaofinanceirafornecedor", "codfornecedor"));

        $this->alterarDadosAMF($dados);

        return $dados->codcondicaofinanceirafornecedor;
    }

    public function excluir(CondicoesFinanceirasFornecedoresVO $dados) {
        $dados->mandatoryProp(array("codcondicaofinanceirafornecedor"));
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("condicoesfinanceirasfornecedores")} WHERE codcondicaofinanceirafornecedor = {$dados->codcondicaofinanceirafornecedor} ");
    }

}

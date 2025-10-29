<?php

class ComissoesGeradasOrdemServicos extends  ADAO {

	public function listarDadosAMF(ComissoesGeradasOrdemServicosVO $dados = null) {

		$this->sql = " SELECT 
				pp.*, 
				pp.codcomissaoordemservico AS id, 
				(SELECT razao FROM {$this->getSchema("fornecedores")} WHERE codfornecedor = pp.codcolaborador) AS colaborador, 
				(SELECT descricao FROM {$this->getSchema("produtos")} WHERE codproduto = pp.codproduto) AS produto 
				FROM {$this->getSchema("comissoesordemservicos")} pp
				WHERE pp.reciclar = false ";

		if (!empty($dados->id)) {
			$this->sql .= " AND pp.codcomissaoordemservico = {$dados->id} ";
		}

		if (!empty($dados->codcomissaoordemservico)) {
			$this->sql .= " AND pp.codcomissaoordemservico = {$dados->codcomissaoordemservico} ";
		}

		if (!empty($dados->codordemservico)) {
			$this->sql .= " AND pp.codordemservico = {$dados->codordemservico} ";
		}

		if (!empty($dados->codcolaborador)) {
			$this->sql .= " AND pp.codcolaborador = {$dados->codcolaborador} ";
		}

		if (!empty($dados->posicao)) {
			$this->sql .= " AND pp.posicao = {$dados->posicao} ";
		}

		if (!empty($dados->codproduto)) {
			$this->sql .= " AND pp.codproduto = {$dados->codproduto} ";
		}

		if (!empty($dados->codprodutoordemservico)) {
			$this->sql .= " AND pp.codprodutoordemservico = {$dados->codprodutoordemservico} ";
		}

		if (!empty($dados->emissaoInicial)) {
			$this->sql .= "AND pp.datageracao >= '{$dados->emissaoInicial}' ";
		}

		if (!empty($dados->emissaoFinal)) {
			$this->sql .= "AND pp.datageracao <= '{$dados->emissaoFinal}' ";
		}

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY pp.datageracao DESC, pp.codordemservico ASC";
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


	public function listToReport(ComissoesGeradasOrdemServicosVO $dados = null) {

		$this->sql = " SELECT 
				pp.*,
				(SELECT razao FROM {$this->getSchema("fornecedores")} WHERE codfornecedor = pp.codcolaborador) AS colaborador 
				FROM {$this->getSchema("comissoesordemservicos")} pp
				WHERE pp.reciclar = false ";

		if (!empty($dados->codordemservico)) {
			$this->sql .= " AND pp.codordemservico = {$dados->codordemservico} ";
			$this->lock = false;
		}

		if (!empty($dados->codcolaborador)) {
			$this->sql .= " AND pp.codcolaborador = {$dados->codcolaborador} ";
			$this->lock = false;
		}

		if (!empty($dados->posicao)) {
			$this->sql .= " AND pp.posicao = {$dados->posicao} ";
			$this->lock = false;
		}

		if (!empty($dados->codproduto)) {
			$this->sql .= " AND pp.codproduto = {$dados->codproduto} ";
			$this->lock = false;
		}

		if (!empty($dados->codprodutoordemservico)) {
			$this->sql .= " AND pp.codprodutoordemservico = {$dados->codprodutoordemservico} ";
			$this->lock = false;
		}

		if (!empty($dados->emissaoInicial)) {
			$this->sql .= "AND pp.datageracao >= '{$dados->emissaoInicial}' ";
			$this->lock = false;
		}

		if (!empty($dados->emissaoFinal)) {
			$this->sql .= "AND pp.datageracao <= '{$dados->emissaoFinal}' ";
			$this->lock = false;
		}

		//$this->sql .= " ORDER BY codordemservico ASC ";
		$this->sql .= " ORDER BY pp.datageracao DESC, pp.codordemservico ASC";

		parent::select($this->sql);

		return parent::getObjetoDados();
	}	

	public function inserirDadosAMF(ComissoesGeradasOrdemServicosVO $dados) {

		//$dados->mandatoryProp(array("codordemservico"));

		//throw new Exception(getCounter($dados->selects));

	}

	/**
	 * troca a posição das comissões para fechado e grava o total na tabela de conta a pagar
	 */
	public function alterarDadosAMF(ComissoesGeradasOrdemServicosVO $dados) {

		//$dados->mandatoryProp(array("codordemservico"));

		$obQuery = new QueryManager();
		$obQuery->strartTransaction(__METHOD__);

		for ($i = 0; $i < getCounter($dados->selects); $i++) {

			$comissoesGeradasOrdemServicosVO = new ComissoesGeradasOrdemServicosVO();
			$comissoesGeradasOrdemServicosVO->codcomissaoordemservico = $dados->selects[$i];

			//throw new SequenceException($comissoesGeradasOrdemServicosVO->codcomissaoordemservico);

			// $produtosOrdemServicos = new ProdutosOrdemServicos();
			// $produtosOrdemServicos->listarDadosAMF($produtosOrdemServicosVO);

			$obQuery = new QueryManager();

			$obQuery->setTable($obQuery->getSchema("comissoesordemservicos"));
			$obQuery->setFieldAndValue("posicao", 2, QueryManager::$tipo_number);
			$obQuery->setFieldAndValueWhereCondition("codcomissaoordemservico", $comissoesGeradasOrdemServicosVO->codcomissaoordemservico, QueryManager::$tipo_number);

			$obQuery->updateDados($obQuery->getPreparedUpdateStatement());

		}

		$obQuery = new QueryManager();
		$obQuery->commitTransaction(__METHOD__);
	}


    public function deletarDadosAMF(ComissoesGeradasOrdemServicosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new ComissoesGeradasOrdemServicosVO();
                $vo->codcomissaoordemservico = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(ComissoesGeradasOrdemServicosVO $dados)
    {
		$obQuery = new QueryManager();
		$obQuery->deleteDados("DELETE FROM {$obQuery->getSchema("comissoesordemservicos")} 
								 WHERE codcomissaoordemservico = {$dados->codcomissaoordemservico}");
    }



	/**
	 * @return string Aberto ou FEchado
	 */
	public function posicao($codigo) {
		
		return ($codigo==1 ? "Aberto" : "Fechado" );

	}

    public function toggleInativar(ComissoesGeradasOrdemServicosVO $dados) {
        $dados->mandatoryProp(["codcomissaoordemservico", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("comissoesordemservicos"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcomissaoordemservico", $dados->codcomissaoordemservico, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(ComissoesGeradasOrdemServicosVO $dados = null) {
        $this->sql = "SELECT count(codcomissaoordemservico) FROM {$this->getSchema("comissoesordemservicos")} pp WHERE 1=1 ";

		if (!empty($dados->id)) {
			$this->sql .= " AND pp.codcomissaoordemservico = {$dados->id} ";
		}

		if (!empty($dados->codcomissaoordemservico)) {
			$this->sql .= " AND pp.codcomissaoordemservico = {$dados->codcomissaoordemservico} ";
		}

		if (!empty($dados->codordemservico)) {
			$this->sql .= " AND pp.codordemservico = {$dados->codordemservico} ";
		}

		if (!empty($dados->codcolaborador)) {
			$this->sql .= " AND pp.codcolaborador = {$dados->codcolaborador} ";
		}

		if (!empty($dados->posicao)) {
			$this->sql .= " AND pp.posicao = {$dados->posicao} ";
		}

		if (!empty($dados->codproduto)) {
			$this->sql .= " AND pp.codproduto = {$dados->codproduto} ";
		}

		if (!empty($dados->codprodutoordemservico)) {
			$this->sql .= " AND pp.codprodutoordemservico = {$dados->codprodutoordemservico} ";
		}

		if (!empty($dados->emissaoInicial)) {
			$this->sql .= "AND pp.datageracao >= '{$dados->emissaoInicial}' ";
		}

		if (!empty($dados->emissaoFinal)) {
			$this->sql .= "AND pp.datageracao <= '{$dados->emissaoFinal}' ";
		}

        parent::select($this->sql);

        return parent::getObjetoDados();
	}
	
    public function insertNew(ComissoesGeradasOrdemServicosVO $dados) {
        $dados->mandatoryProp(array("posicao", "codcomissaoordemservico"));
        $this->alterarDados($dados);
        return $dados->codcomissaoordemservico;
    }
	
	public function alterarDados(ComissoesGeradasOrdemServicosVO $dados = NULL) {
        $this->setTable($this->getSchema("comissoesordemservicos"));
        
        $this->setFieldAndValue("posicao", $dados->posicao, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codcomissaoordemservico", $dados->codcomissaoordemservico, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
	}


}

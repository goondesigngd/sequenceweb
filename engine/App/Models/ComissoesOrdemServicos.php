<?php

class ComissoesOrdemServicos extends  ADAO {

	public function listarDadosAMF(ComissoesOrdemServicosVO $dados = null) {

		$sql = " SELECT 
				p.descricao AS descproduto,
				p.*,
				pp.*,
				os.abertura,
				(SELECT count(codprodutoordemservico) FROM {$this->getSchema("comissoesordemservicos")} WHERE codprodutoordemservico = pp.codprodutoordemservico AND reciclar = false) AS comissaogerada,
				(SELECT razao FROM {$this->getSchema("fornecedores")} WHERE codfornecedor = pp.codcolaborador) AS colaborador 
				FROM {$this->getSchema("produtosordemservicos")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				LEFT JOIN {$this->getSchema("ordemservicos")} os ON os.codordemservico = pp.codordemservico
				WHERE pp.reciclar = false  
				AND p.reciclar = false  
				AND os.reciclar = false ";

		if (!empty($dados->codordemservico)) {
			$sql .= " AND pp.codordemservico = {$dados->codordemservico} ";
			$this->lock = false;
		}

		if (!empty($dados->codcolaborador)) {
			$sql .= " AND pp.codcolaborador = {$dados->codcolaborador} ";
			$this->lock = false;
		}

		if (!empty($dados->codproduto)) {
			$sql .= " AND pp.codproduto = {$dados->codproduto} ";
			$this->lock = false;
		}

		if (!empty($dados->codprodutoordemservico)) {
			$sql .= " AND pp.codprodutoordemservico = {$dados->codprodutoordemservico} ";
			$this->lock = false;
		}

		if (!empty($dados->emissaoInicial)) {
			$sql .= "AND os.abertura >= {$dados->emissaoInicial} ";
			$this->lock = false;
		}

		if (!empty($dados->emissaoFinal)) {
			$sql .= "AND os.abertura <= {$dados->emissaoFinal} ";
			$this->lock = false;
		}

		if ($this->lock) {
			$sql .= " AND pp.codprodutoordemservico = 0";
		}

		$sql .= " ORDER BY codordemservico, item ASC ";

		parent::select($sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(ComissoesOrdemServicosVO $dados) {
		$this->gerarCommissoes($dados);
	}
	
	public function gerarCommissoes(ComissoesOrdemServicosVO $dados) {

		//dd($dados->selects);

		for ($i = 0; $i < getCounter($dados->selects); $i++) {

			$produtosOrdemServicosVO = new ProdutosOrdemServicosVO();
			$produtosOrdemServicosVO -> codprodutoordemservico = $dados->selects[$i];

			$produtosOrdemServicos = new ProdutosOrdemServicos();
			$produtosOrdemServicos -> listarDadosAMF($produtosOrdemServicosVO);

			for ($i2 = 0; $i2 < getCounter($produtosOrdemServicos -> result); $i2++) {

				// calculo de comissão
				$comissao = ($produtosOrdemServicos -> getItem($i2, 'valortotalcomdesconto') * $produtosOrdemServicos -> getItem($i2, 'perccomissao')) / 100;

				if(empty($produtosOrdemServicos -> getItem($i2, 'codcolaborador'))){
					throw new SequenceException("Não existe colaborador no item ". $produtosOrdemServicos -> getItem($i2, 'descproduto', false));
				}

				$obQuery = new QueryManager();

				// $obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codcomissaoordemservico) AS codcomissaoordemservico 
                //                                 FROM {$obQuery->getSchema("comissoesordemservicos")} 
                //                                 WHERE descricao is null AND reciclar = true ");

				$obQuery -> setTable($obQuery -> getSchema("comissoesordemservicos"));
				$obQuery -> setFieldAndValue("datageracao", $this -> getCurrentDate(), QueryManager::$tipo_data);
				$obQuery -> setFieldAndValue("codprodutoordemservico", $produtosOrdemServicos -> getItem($i2, 'codprodutoordemservico', false), QueryManager::$tipo_number);
				$obQuery -> setFieldAndValue("codcolaborador", $produtosOrdemServicos -> getItem($i2, 'codcolaborador'), QueryManager::$tipo_number);
				$obQuery -> setFieldAndValue("codproduto", $produtosOrdemServicos -> getItem($i2, 'codproduto', false), QueryManager::$tipo_number);
				$obQuery -> setFieldAndValue("codordemservico", $produtosOrdemServicos -> getItem($i2, 'codordemservico', false), QueryManager::$tipo_number);
				$obQuery -> setFieldAndValue("descricao", $produtosOrdemServicos -> getItem($i2, 'descproduto', false));
				$obQuery -> setFieldAndValue("valorcomissao", $comissao, QueryManager::$tipo_number);
				$obQuery -> setFieldAndValue("reciclar", 'false');
				$obQuery -> setReturningFields(array("codcomissaoordemservico"));

				$obQuery -> getNewCodeByInsert($obQuery -> getPreparedInsertStatement());
				
			}
		}

	}

	public function alterarDadosAMF(ComissoesOrdemServicosVO $dados) {

		/**
		 * Check item empty, end no let it go if there isn't value
		 */
		if (empty($dados->item)) {
			$this -> generateNewItem($dados);
			$dados->item = $this -> getItemNew("item");
		}

		$dados->mandatoryProp(array("item"));

		$obQuery = new QueryManager();
	
		$obQuery -> setTable($obQuery -> getSchema("produtosordemservicos"));
		$obQuery -> setFieldAndValue("codordemservico", $dados->codordemservico, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("item", $dados->item, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codcolaborador", $dados->codcolaborador, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("valorunitario", $dados->valorunitario, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("valortotalcomdesconto", $dados->valortotalcomdesconto, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("descricaoauxiliar", $dados->descricaoauxiliar, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("descricaocomplementar", $dados->descricaocomplementar, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("reciclar", 'false');

		$obQuery -> setFieldAndValueWhereCondition("codprodutoordemservico", $dados->codprodutoordemservico, QueryManager::$tipo_number);

		$obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

		$this -> insertProdutosAgregados($dados);

		return $obQuery -> getObjetoDados();
	}

	public function deletarDadosAMF(ComissoesOrdemServicosVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("produtosordemservicos")}  
								WHERE codprodutoordemservico = {$dados->codprodutoordemservico}
								AND codordemservico = {$dados->codordemservico} ");

	}


	public function getAll(ComissoesOrdemServicosVO $dados = null) {

		$sql = " SELECT p.descricao AS produto, 
						pp.codprodutoordemservico AS id, 
						p.*, 
						pp.*, 
						os.abertura,
						(SELECT count(codprodutoordemservico) FROM {$this->getSchema("comissoesordemservicos")} WHERE codprodutoordemservico = pp.codprodutoordemservico AND reciclar = false) AS comissaogerada,
						(SELECT razao FROM {$this->getSchema("fornecedores")} WHERE codfornecedor = pp.codcolaborador) AS colaborador 
						" . $this->getFilter($dados);

		if (getCounter($dados->ordem) > 0) {
			$sql .= $this->queryManager->getPreparedOrder($dados->ordem);
		}

		//$sql .= " ORDER BY codordemservico, item ASC ";

		if (!empty($dados->limite)) {
			$sql .= " LIMIT {$dados->limite}";
		}

		if (!empty($dados->offset)) {
			$sql .= " OFFSET {$dados->offset}";
		}

		parent::select($sql);

		return parent::getObjetoDados();
	}

    public function toggleInativar(ComissoesOrdemServicosVO $dados) {
        $dados->mandatoryProp(["codprodutoordemservico", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("produtosordemservicos"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codprodutoordemservico", $dados->codprodutoordemservico, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

	    /**
     * Load record just to count
     */
    public function countData(ComissoesOrdemServicosVO $dados = null)
    {

        $sql = " SELECT count(codprodutoordemservico) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(ComissoesOrdemServicosVO $dados = null)
    {

        $sql = " FROM {$this->getSchema("produtosordemservicos")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				LEFT JOIN {$this->getSchema("ordemservicos")} os ON os.codordemservico = pp.codordemservico
				WHERE pp.reciclar = false  
				AND p.reciclar = false  
				AND os.reciclar = false 
				AND pp.codcolaborador IS NOT NULL ";

		if (!empty($dados->codordemservico)) {
			$sql .= " AND pp.codordemservico = {$dados->codordemservico} ";
		}

		if (!empty($dados->codprodutoordemservico)) {
			$sql .= " AND pp.codprodutoordemservico = {$dados->codprodutoordemservico} ";
		}

		if (!empty($dados->codcolaborador)) {
			$sql .= " AND pp.codcolaborador = {$dados->codcolaborador} ";
		}

		if (!empty($dados->codproduto)) {
			$sql .= " AND pp.codproduto = {$dados->codproduto} ";
		}

		if (!empty($dados->aberturaInicial)) {
			$sql .= "AND os.abertura >= '{$dados->aberturaInicial}' ";
		}

		if (!empty($dados->aberturaFinal)) {
			$sql .= "AND os.abertura <= '{$dados->aberturaFinal}' ";
		}

        return $sql;

    }




}

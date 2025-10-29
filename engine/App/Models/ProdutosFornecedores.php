<?php

class ProdutosFornecedores extends ADAO {

	public function listarDadosAMF(ProdutosAgregadosVO $dados = null) {

		$this -> sql = " SELECT p.*  
					FROM {$this->getSchema("produtosagregados")} p 
					WHERE p.reciclar = false ";

		if (!empty($dados -> codproduto)) {
			$this -> sql .= " AND p.codproduto = {$dados->codproduto} ";
		}

		//$this -> sql .= " ORDER BY p.descricao ASC ";

		if (!empty($dados -> limite)) {
			$this -> sql .= " LIMIT " . $dados -> limite;
		}

		parent::select($this -> sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(ProdutosAgregadosVO $dados) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codprodutoagregado) AS proximocodigo
												FROM {$obQuery->getSchema("produtosagregados")} a
												WHERE a.codproduto is null 
												AND a.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("produtosagregados")} (
            									codproduto, codagregado)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codprodutoagregado),0)) AS proximocodigo
												FROM {$obQuery->getSchema("produtosagregados")}  ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(ProdutosAgregadosVO $dados) {

		$this -> setTable($this -> getSchema("produtosagregados"));
		$this -> setFieldAndValue("codproduto", $dados -> codproduto, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("codagregado", $dados -> codagregado, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("reciclar", 'false');

		$this -> setFieldAndValueWhereCondition("codprodutoagregado", $dados -> codprodutoagregado, QueryManager::$tipo_number);
		$this -> update($this -> getPreparedUpdateStatement());

		return $this -> getObjetoDados();
	}

	public function deletarDadosAMF(ProdutosAgregadosVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("produtosagregados")}  
								WHERE codprodutoagregado = {$dados->codprodutoagregado} ");

		return $obQuery -> getObjetoDados();
	}

	/**
	 * Insert new produtc just if it does not exists, else update it
	 * @param Variable type of ProdutosVO
	 *
	 */
	public function insertNew(ProdutosAgregadosVO $dados) {

		/**
		 * Mandatory field
		 */

		$this -> utils -> getValueFromArray((array)$dados, "descricao", true);

		$this -> utils -> getValueFromArray((array)$dados, "referencia", true);

		/**
		 * Do reference validade, can not exists more then one record with this reference
		 */
		$tempProd = new ProdutosVO();
		$tempProd -> referencia = trim($dados -> referencia);
		$this -> pesquisaParaImportacaoXml($tempProd);

		// verifica se já existe o produto para entrar no update
		if (getCounter($this -> result) > 0) {
			$this -> lastOperation = QueryManager::$update_op;
			// obtem o id do produto para uptade.
			$dados -> codproduto = $this -> result[0] -> codproduto;

			if ($this -> utils -> getValueFromArray((array)$dados, "keep_last_inative", true) == 'true') {
				$dados -> inativar = null;
			}

		} else {
			// verifica se produto noa existe, para entar no insert
			$this -> lastOperation = QueryManager::$insert_op;
			// obtem novo ID do produto.
			$dados -> codproduto = $this -> inserirDadosAMF() -> proximocodigo;
			$tempProd -> referencia = $dados -> codproduto;

			/**
			 * Do description validade, can not exists more then one record with this reference
			 */

			$tempProd = new ProdutosVO();
			$tempProd -> descricao = $dados -> descricao;
			$this -> pesquisaParaImportacaoXml($tempProd);
			if (getCounter($this -> result) > 0) {
				throw new SequenceException("Ja existe no Sequence esta descricao '" . $tempProd -> descricao . "' para o produto " . $this -> result[0] -> referencia);
			}

		}
		$this -> utils -> getValueFromArray((array)$dados, "codproduto", true);

		//echo $dados -> codproduto;
		$this -> emptyRec = false;
		$this -> alterarDadosAMF($dados);

	}

}

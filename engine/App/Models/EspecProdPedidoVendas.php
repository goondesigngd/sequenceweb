<?php

class EspecProdPedidoVendas extends ADAO {

    public function listarDadosAMF(EspecProdPedidoVendasVO $dados = null) {

        $this -> sql = " SELECT 
					*
					FROM {$this->getSchema("especprodpedidovendas")} 
					WHERE reciclar = false ";

        $this -> sql .= " AND codprodutopedidovenda = {$dados->codprodutopedidovenda} ";
      
        parent::select($this -> sql);

        return parent::getObjetoDados();
    }

    /**
     * Listage das especificacoes do pedido de vendas
     */
    public function listToServices(EspecProdPedidoVendasVO $dados = null){

        $dados -> mandatoryProp(array('codprodutopedidovenda','codproduto'));

        $this->sql  = " SELECT 
                        {$this->getSchema("especprodpedidovendas")}.*,
                        {$this->getSchema("especificacoesproduto")}.*
                        FROM {$this->getSchema("especprodpedidovendas")} 
                        INNER JOIN {$this->getSchema("especificacoesproduto")} 
                            ON {$this->getSchema("especprodpedidovendas")}.codespecificacaoproduto = {$this->getSchema("especificacoesproduto")}.codespecificacaoproduto 
                        WHERE {$this->getSchema("especprodpedidovendas")}.reciclar = false  
                        AND {$this->getSchema("especprodpedidovendas")}.codprodutopedidovenda = {$dados->codprodutopedidovenda} 
                        AND {$this->getSchema("especprodpedidovendas")}.codproduto = {$dados->codproduto} 
                        ORDER BY {$this->getSchema("especificacoesproduto")}.codgrupoespecificacao ASC";


        parent::select($this -> sql);

        return parent::getObjetoDados();

    }

	// Ser houver um registro igual retorna true
	public function checkExistentRow(EspecProdPedidoVendasVO $dados) {

		$dados -> mandatoryProp(array('codespecificacaoproduto','codprodutopedidovenda','codproduto'));

		$this -> select(" SELECT * FROM {$this->getSchema('especprodpedidovendas')} 
                            WHERE codproduto = {$dados->codproduto} 
                            AND  codprodutopedidovenda = {$dados->codprodutopedidovenda} 
                            AND  codespecificacaoproduto = {$dados->codespecificacaoproduto} ");

		return ($this -> countResults > 0);
	}


    public function inserirDadosAMF(EspecProdPedidoVendasVO $dados) {

        $dados -> mandatoryProp(array('codespecificacaoproduto','codprodutopedidovenda','codproduto'));

        if (!$this -> checkExistentRow($dados)) {
        
            $this -> setTable($this -> getSchema("especprodpedidovendas"));
            $this -> setFieldAndValue("codprodutopedidovenda", $dados->codprodutopedidovenda, QueryManager::$tipo_number);
            $this -> setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
            $this -> setFieldAndValue("codespecificacaoproduto", $dados->codespecificacaoproduto, QueryManager::$tipo_number);
                    
            $this -> setReturningFields(array("codespecprodpedidovenda"));

            return $this -> getNewCodeByInsert($this -> getPreparedInsertStatement());

        }
    }

    public function alterarDadosAMF(EspecProdPedidoVendasVO $dados) {

        $dados -> mandatoryProp(array('codespecificacaoproduto'));

        $dados -> descricao = TrataCaracteres::caracteresParaBanco($dados -> descricao);

        $this -> setTable($this -> getSchema("especprodpedidovendas"));
        //$this -> setFieldAndValue("descricao", $dados -> descricao,QueryManager::$tipo_char);
        $this -> setFieldAndValue("reciclar", 'false');

        $this -> setFieldAndValueWhereCondition("codespecprodpedidovenda", $dados -> codespecprodpedidovenda, QueryManager::$tipo_number);

        $this -> update($this -> getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(EspecProdPedidoVendasVO $dados) {

        $this -> deleteDados(" DELETE FROM {$obQuery->getSchema('especprodpedidovendas')}
            					  WHERE codespecprodpedidovenda = {$dados->codespecprodpedidovenda} ");

    }

    /**
	 * Insert EspecProdPedidoVendas ou update if ready exist
	 * @param Variable type of ProdutosPedidoVendas
	 */
	public function insertNewBlock(EspecProdPedidoVendasVO $dados) {
		
		$this -> lastOperation = QueryManager::$update_op;
    
		if (empty($dados -> codespecprodpedidovenda)) {
            
			$dados -> codespecprodpedidovenda = $this -> inserirDadosAMF($dados) -> codespecprodpedidovenda;
            
            $this -> lastOperation = QueryManager::$insert_op;
            
        }

		//echo $dados -> codproduto;
		$this -> emptyRec = false;
        $this -> alterarDadosAMF($dados);

		// // RESGATA O REGISTRO
		// $EspecProdPedidoVendasVO = new EspecProdPedidoVendasVO();
		// $EspecProdPedidoVendasVO -> codespecprodpedidovenda = $dados -> codespecprodpedidovenda;

		// $this -> listToServices($EspecProdPedidoVendasVO);

		 return $dados;

    }
    
    // Métodos Sequence Angular

    public function listarDados(EspecProdPedidoVendasVO $dados = null)
    {
        $this->sql = " SELECT
		eppv.*,
		p.descricao AS produto,
		e.descricao AS especificacao, 
        g.relacao AS relacaoespecificacao, 
        g.descricao AS grupo,
        g.codgrupoespecificacaoproduto AS codgrupo 
		FROM 
		{$this->getSchema("especprodpedidovendas")} eppv
		LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = eppv.codproduto
		LEFT JOIN {$this->getSchema("especificacoesproduto")} e ON e.codespecificacaoproduto = eppv.codespecificacaoproduto
		LEFT JOIN {$this->getSchema("grupoespecificacoesproduto")} g ON g.codgrupoespecificacaoproduto = e.codgrupoespecificacao
		WHERE 1=1 ";

        if (!empty($dados->codprodutopedidovenda)) {
            $this->sql .= " AND eppv.codprodutopedidovenda =  {$dados->codprodutopedidovenda} ";
        }

        $this->sql .= " ORDER BY produto, g.codgrupoespecificacaoproduto ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDados(ProdutosPedidoVendasVO $dados)
    {
        $this->deleteByCodprodutopedidovenda($dados);

        if (isset($dados->especificacoes) && getCounter($dados->especificacoes) > 0) {

            $obQuery = new QueryManager();
            $values = "";

            foreach($dados->especificacoes as $espec) {
                if(!empty($values)) {
                    $values .= ", ";
                }

                $values .= "({$espec}, {$dados->codproduto}, {$dados->codprodutopedidovenda})";
            }

            $obQuery->insertDados(" INSERT INTO {$obQuery->getSchema("especprodpedidovendas")}(codespecificacaoproduto, codproduto, codprodutopedidovenda) VALUES {$values} ");
        }

    }

    public function deleteByCodprodutopedidovenda(ProdutosPedidoVendasVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("especprodpedidovendas")} WHERE codprodutopedidovenda = {$dados->codprodutopedidovenda} ");

    }

}

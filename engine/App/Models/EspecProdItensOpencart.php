<?php

class EspecProdItensOpencart extends ADAO {

    public function listarDadosAMF(EspecProdItensOpencartVO $dados = null) {

        $this -> sql = " SELECT 
					*
					FROM {$this->getSchema("especproditensopencart")} 
					WHERE reciclar = false ";

        $this -> sql .= " AND coditenopencart = {$dados->coditenopencart} ";
      
        parent::select($this -> sql);

        return parent::getObjetoDados();
    }

    /**
     * Listage das especificacoes do Item dos opencart
     */
    public function listToServices(EspecProdItensOpencartVO $dados = null){

        $dados -> mandatoryProp(array('coditenopencart','codproduto'));

        $this->sql  = " SELECT 
                        {$this->getSchema("especproditensopencart")}.*,
                        {$this->getSchema("especificacoesproduto")}.*
                        FROM {$this->getSchema("especproditensopencart")} 
                        INNER JOIN {$this->getSchema("especificacoesproduto")} 
                            ON {$this->getSchema("especproditensopencart")}.codespecificacaoproduto = {$this->getSchema("especificacoesproduto")}.codespecificacaoproduto 
                        WHERE {$this->getSchema("especproditensopencart")}.reciclar = false  
                        AND {$this->getSchema("especproditensopencart")}.coditenopencart = {$dados->coditenopencart} 
                        AND {$this->getSchema("especproditensopencart")}.codproduto = {$dados->codproduto} 
                        
                        ORDER BY {$this->getSchema("especificacoesproduto")}.codgrupoespecificacao ASC";


        parent::select($this -> sql);

        return parent::getObjetoDados();

    }

    	// Ser houver um registro igual retorna true
	public function checkExistentRow(EspecProdItensOpencartVO $dados) {

		$dados -> mandatoryProp(array('codespecificacaoproduto','coditenopencart','codproduto'));

		$this -> select(" SELECT * FROM {$this->getSchema('especproditensopencart')} 
                            WHERE codproduto = {$dados->codproduto} 
                            AND  coditenopencart = {$dados->coditenopencart} 
                            AND  codespecificacaoproduto = {$dados->codespecificacaoproduto} ");

		return ($this -> countResults > 0);
	}

    public function inserirDadosAMF(EspecProdItensOpencartVO $dados) {

        $dados -> mandatoryProp(array('codespecificacaoproduto','coditenopencart','codproduto'));

        if (!$this -> checkExistentRow($dados)) {

            $this -> setTable($this -> getSchema("especproditensopencart"));
            $this -> setFieldAndValue("coditenopencart", $dados->coditenopencart, QueryManager::$tipo_number);
            $this -> setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
            $this -> setFieldAndValue("codespecificacaoproduto", $dados->codespecificacaoproduto, QueryManager::$tipo_number);

            $this -> setReturningFields(array("codespecproditenopencart"));

            return $this -> getNewCodeByInsert($this -> getPreparedInsertStatement());
        
        }
    }

    public function alterarDadosAMF(EspecProdItensOpencartVO $dados) {

        $dados -> mandatoryProp(array('codespecificacaoproduto'));

        $this -> setTable($this -> getSchema("especproditensopencart"));
        //$this -> setFieldAndValue("descricao", $dados -> descricao,QueryManager::$tipo_char);
        $this -> setFieldAndValue("reciclar", 'false');

        $this -> setFieldAndValueWhereCondition("codespecproditenopencart", $dados -> codespecproditenopencart, QueryManager::$tipo_number);

        $this -> update($this -> getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(EspecProdItensOpencartVO $dados) {

        $this -> deleteDados(" DELETE FROM {$obQuery->getSchema('especproditensopencart')}
            					  WHERE codespecproditenopencart = {$dados->codespecproditenopencart} ");

    }

    /**
	 * Insert EspecProdItensOpencart ou update if ready exist
	 * @param Variable type of ItensOpenCartVO
	 */
	public function insertNewBlock(EspecProdItensOpencartVO $dados) {
		
		$this -> lastOperation = QueryManager::$update_op;
    
		if (empty($dados -> codespecproditenopencart)) {
            
			$dados -> codespecproditenopencart = $this -> inserirDadosAMF($dados) -> codespecproditenopencart;
            
            $this -> lastOperation = QueryManager::$insert_op;
            
        }

		//echo $dados -> codproduto;
		$this -> emptyRec = false;
        $this -> alterarDadosAMF($dados);

		// // RESGATA O REGISTRO
		// $especProdItensOpencartVO = new EspecProdItensOpencartVO();
		// $especProdItensOpencartVO -> codespecproditenopencart = $dados -> codespecproditenopencart;

		// $this -> listToServices($especProdItensOpencartVO);

        // return $this -> result;
        return $dados;

	}

}

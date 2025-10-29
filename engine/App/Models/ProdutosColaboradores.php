<?php

class ProdutosColaboradores extends ADAO {

	public function listarDadosAMF(ProdutosColaboradoresVO $dados = null) {

		$this -> sql = " SELECT 
					p.*, 
					pa.*
					FROM {$this->getSchema("produtoscolaboradores")} pa 
					INNER JOIN {$this->getSchema("fornecedores")} p  ON p.codfornecedor = pa.codfornecedor
					WHERE pa.reciclar = false 
					AND p.reciclar = false ";

		if (!empty($dados -> codprodutocolaborador)) {
			$this -> sql .= " AND pa.codprodutocolaborador = {$dados->codprodutocolaborador} ";
		}

		if (!empty($dados -> codproduto)) {
			$this -> sql .= " AND pa.codproduto = {$dados->codproduto} ";
		}

		if (!empty($dados -> codfornecedor)) {
			$this -> sql .= " AND pa.codfornecedor = {$dados->codfornecedor} ";
		}

		$this -> sql .= " ORDER BY p.razao ASC ";

		if (!empty($dados -> limite)) {
			$this -> sql .= " LIMIT " . $dados -> limite;
		}
		// /throw new SequenceException($this -> sql);

		parent::select($this -> sql);

		return parent::getObjetoDados();
	}

	public function listToServices(ProdutosColaboradoresVO $dados = null) {

		$this -> sql = " SELECT 
					p.*, 
					pa.*
					FROM {$this->getSchema("produtoscolaboradores")} pa 
					INNER JOIN {$this->getSchema("produtos")} p  ON p.codproduto = pa.codfornecedor
					WHERE pa.reciclar = false 
					AND p.reciclar = false ";

		if (!empty($dados -> codproduto)) {
			$this -> sql .= " AND pa.codproduto = {$dados->codproduto} ";
			$this -> lock = false;
		}

		if ($this -> lock) {
			$sql .= " AND p.codprodutocolaborador = 0";
		}
		//$this -> sql .= " ORDER BY p.descricao ASC ";

		if (!empty($dados -> limite)) {
			$this -> sql .= " LIMIT " . $dados -> limite;
		}

		parent::select($this -> sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(ProdutosColaboradoresVO $dados) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codprodutocolaborador) AS proximocodigo
												FROM {$obQuery->getSchema("produtoscolaboradores")} a
												WHERE a.codproduto is null 
												AND a.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("produtoscolaboradores")} (
            									codproduto, codfornecedor)
    											VALUES ($dados->codproduto,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codprodutocolaborador),0)) AS proximocodigo
												FROM {$obQuery->getSchema("produtoscolaboradores")}  ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(ProdutosColaboradoresVO $dados) {

		$this -> setTable($this -> getSchema("produtoscolaboradores"));
		$this -> setFieldAndValue("codproduto", $dados -> codproduto, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("codfornecedor", $dados -> codfornecedor, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("reciclar", 'false');

		$this -> setFieldAndValueWhereCondition("codprodutocolaborador", $dados -> codprodutocolaborador, QueryManager::$tipo_number);
		$this -> update($this -> getPreparedUpdateStatement());

		return $this -> getObjetoDados();
	}

	public function deletarDadosAMF(ProdutosColaboradoresVO $dados) {

		$obQuery = new QueryManager();
		$obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("produtoscolaboradores")}  
								WHERE codprodutocolaborador = {$dados->codprodutocolaborador} ");

		return $obQuery -> getObjetoDados();
	}

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ProdutosColaboradoresVO $dados) {
        if (empty($dados->codprodutocolaborador)) {
            $dados->codprodutocolaborador = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codprodutocolaborador", "codproduto"));

        $this->alterarDadosAMF($dados);

        return $dados->codprodutocolaborador;

    }
    public function excluir(ProdutosColaboradoresVO $dados) {
        $dados->mandatoryProp(array("codprodutocolaborador"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtoscolaboradores")}
									WHERE codprodutocolaborador = {$dados->codprodutocolaborador} ");
        //return $obQuery->getObjetoDados();
    }

}

<?php

class AnalizerFiles extends ADAO {

	public function validateAcesses(AnalizerFilesVO $dados) {
		// TODO Auto-generated method stub

		$sql = " SELECT 
		*, extract(hour from hora) 
		FROM {$this -> getSchema("analizerfiles")} 
		WHERE 1=1";

		if (!empty($dados -> ip)) {
			$sql .= " AND ip = '{$dados -> ip}' ";
		}

		if (!empty($dados -> codfotocadastro)) {
			$sql .= " AND codfotocadastro = {$dados -> codfotocadastro} ";
		}

		// NO MINIMO UMA HORA NO MESMO DIA
		$sql .= " AND data = {$dados->data} ";

		// NO MINIMO UMA HORA DE INTERVALO
		$sql .= " AND extract(hour from hora) = extract(hour from (  cast({$dados->hora} as time))) ";

		$sql .= " LIMIT 1  ";
		//exit();

		//echo $sql;
		parent::select($sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(AnalizerFilesVO $dados) {

		$obQuery = new QueryManager();

		$obQuery -> setTable($obQuery -> getSchema("analizerfiles"));
		$obQuery -> setFieldAndValue("ip", $dados -> ip, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("codfotocadastro", $dados -> codfotocadastro, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codfile", $dados -> codfile, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("data", $dados -> data, QueryManager::$tipo_data);
		$obQuery -> setFieldAndValue("hora", $dados -> hora, QueryManager::$tipo_time);
		$obQuery -> setFieldAndValue("source", $dados -> source, QueryManager::$tipo_char);

		$obQuery -> insertDados($obQuery -> getPreparedInsertStatement());

		return $obQuery -> getObjetoDados();
	}

	public function insertNewAnalizer(AnalizerFilesVO $dados) {

		$utils = new Utils();

		if (empty($dados -> data)) {
			$dados -> data = $utils -> setQuotationMarkToDb($utils -> getCurrentDate());
		}

		if (empty($dados -> hora)) {
			$dados -> hora = $utils -> setQuotationMarkToDb($utils -> getCurrentTime());
		}

		$this -> utils -> getValueFromArray((array)$dados, "ip", true);
		/**
		 * Mandatory field
		 */

		// validate rules befores new insert
		$this -> validateAcesses($dados);

		if (getCounter($this -> result) == 0) {

			if ($dados -> codfotocadastro > 0 || $dados -> codfile > 0) {
				$this -> inserirDadosAMF($dados);
			} else {
				$sequenceException = new SequenceException("codfotocadastro ou codfile nao encontrado");
				//$sequenceException -> setErros(__CLASS__, __FUNCTION__);
				throw $sequenceException;
			}
		}

	}

}

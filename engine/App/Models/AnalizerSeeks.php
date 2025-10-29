<?php

class AnalizerSeeks extends ADAO {

	public static $SOURCE_PRODUCT = 'PRODUCTS';

	// sem o uso do analizer
	public static $SOURCE_PUBLISHES = 'PUBLISHES';

	public function validateAcesses(AnalizerSeeksVO $dados) {
		// TODO Auto-generated method stub

		$sql = " SELECT 
		*, extract(hour from hora) 
		FROM {$this -> getSchema("analizerseeks")} 
		WHERE  ip = '{$dados -> ip}'  
		AND seek = '{$dados -> seek}' ";
		
		// NO MINIMO UMA HORA NO MESMO DIA
		$sql .= " AND data = {$dados->data} ";

		// NO MINIMO UMA HORA DE INTERVALO
		$sql .= " AND extract(hour from hora) = extract(hour from (cast({$dados->hora} as time))) ";

		$sql .= " LIMIT 1 ";

		parent::select($sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(AnalizerSeeksVO $dados) {

		$obQuery = new QueryManager();

		$obQuery -> setTable($obQuery -> getSchema("analizerseeks"));
		$obQuery -> setFieldAndValue("ip", $dados -> ip, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("seek", $dados -> seek, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("rowresult", $dados -> rowresult, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("data", $dados -> data, QueryManager::$tipo_data);
		$obQuery -> setFieldAndValue("hora", $dados -> hora, QueryManager::$tipo_time);
		$obQuery -> setFieldAndValue("source", $dados -> source, QueryManager::$tipo_char);

		$obQuery -> insertDados($obQuery -> getPreparedInsertStatement());

		return $obQuery -> getObjetoDados();
	}

	public function insertNewAnalizer(AnalizerSeeksVO $dados) {

		$utils = new Utils();

		if (empty($dados -> data)) {
			$dados -> data = $utils -> setQuotationMarkToDb($utils -> getCurrentDate());
		}

		if (empty($dados -> hora)) {
			$dados -> hora = $utils -> setQuotationMarkToDb($utils -> getCurrentTime());
		}

		$this -> utils -> getValueFromArray((array)$dados, "ip", true);
		$this -> utils -> getValueFromArray((array)$dados, "seek", true);
		$this -> utils -> getValueFromArray((array)$dados, "source", true);
		/**
		 * Mandatory field
		 */

		// validate rules befores new insert
		$this -> validateAcesses($dados);

		if (getCounter($this -> result) == 0) {
			//if ($dados -> linkfrom != $dados -> linkto) {
				$this -> inserirDadosAMF($dados);
			//}
		}

	}

}

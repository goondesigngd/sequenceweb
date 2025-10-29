<?php

class AnalizerLinks extends ADAO {

	public static $SOURCE_ANALISER = 'ANALIZER';

	// sem o uso do analizer
	public static $SOURCE_NO_ANALISER = 'NOANALIZER';

	public function validateAcesses(AnalizerLinksVO $dados) {
		// TODO Auto-generated method stub

		$sql = " SELECT 
		*, extract(hour from hora) 
		FROM {$this -> getSchema("analizerlinks")} 
		WHERE  ip = '{$dados -> ip}'  
		AND linkfrom = '{$dados -> linkfrom}' ";
		//--AND linkto = '{$dados -> linkto}'
		// NO MINIMO UMA HORA NO MESMO DIA
		$sql .= " AND data = {$dados->data} ";

		// NO MINIMO UMA HORA DE INTERVALO
		$sql .= " AND extract(hour from hora) = extract(hour from (  cast({$dados->hora} as time))) ";

		$sql .= " LIMIT 1  ";

		parent::select($sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(AnalizerLinksVO $dados) {

		$obQuery = new QueryManager();

		$obQuery -> setTable($obQuery -> getSchema("analizerlinks"));
		$obQuery -> setFieldAndValue("ip", $dados -> ip, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("linkfrom", $dados -> linkfrom, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("linkto", $dados -> linkto, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("data", $dados -> data, QueryManager::$tipo_data);
		$obQuery -> setFieldAndValue("hora", $dados -> hora, QueryManager::$tipo_time);
		$obQuery -> setFieldAndValue("source", $dados -> source, QueryManager::$tipo_char);
		$obQuery -> setFieldAndValue("codpublicacao", $dados -> codpublicacao, QueryManager::$tipo_number);
		$obQuery -> setFieldAndValue("codproduto", $dados -> codproduto, QueryManager::$tipo_number);

		$obQuery -> insertDados($obQuery -> getPreparedInsertStatement());

		return $obQuery -> getObjetoDados();
	}

	public function insertNewAnalizer(AnalizerLinksVO $dados) {

		$utils = new Utils();

		if (empty($dados -> data)) {
			$dados -> data = $utils -> setQuotationMarkToDb($utils -> getCurrentDate());
		}

		if (empty($dados -> hora)) {
			$dados -> hora = $utils -> setQuotationMarkToDb($utils -> getCurrentTime());
		}

		if (empty($dados -> source)) {
			$dados -> source = AnalizerLinks::$SOURCE_NO_ANALISER;
		}

		$this -> utils -> getValueFromArray((array)$dados, "ip", true);
		$this -> utils -> getValueFromArray((array)$dados, "linkfrom", true);
		$this -> utils -> getValueFromArray((array)$dados, "linkto", true);
		$this -> utils -> getValueFromArray((array)$dados, "source", true);
		/**
		 * Mandatory field
		 */

		// validate rules befores new insert
		$this -> validateAcesses($dados);

		if (getCounter($this -> result) == 0) {
			if ($dados -> linkfrom != $dados -> linkto) {
				$this -> inserirDadosAMF($dados);
			}
		}

	}

}

<?php

class AcessosRegistros extends ADAO {

	public function listarDadosAMF(AcessosRegistrosVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " select 
					* 
					from {$obQuery->getSchema("analizerlinks")} 
					where 1=1";

		//if (!empty($dados -> datainicio)) {
		$sqlFiltro .= " AND data >= {$dados->datainicio} ";
		//}

		//if (!empty($dados -> datafinal)) {
		$sqlFiltro .= " AND data <= {$dados->datafinal}  ";
		//}

		if (!empty($dados -> ip)) {
			$sqlFiltro .= " AND ip = '{$dados->ip}' ";
		}

		$sqlFiltro .= " order by data DESC, hora DESC ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

	public function inserirDadosAMF(AcessosRegistrosVO $dados = null) {

		$this -> setTable($this -> getSchema("analizerlinks"));
		$this -> setFieldAndValue('ip', $dados -> ip, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue('linkfrom', $dados -> linkfrom, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue('linkto', $dados -> linkto, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue('data', $dados -> data, QueryManager::$tipo_data, $this -> emptyRec);
		$this -> setFieldAndValue('hora', $dados -> hora, QueryManager::$tipo_time, $this -> emptyRec);
		$this -> setFieldAndValue('source', $dados -> source, QueryManager::$tipo_char, $this -> emptyRec);

		//echo $this -> getPreparedInsertStatement();
		parent::insert($this -> getPreparedInsertStatement());

		return parent::getObjetoDados();
	}

	public function alterarDadosAMF(AcessosRegistrosVO $dados) {

		$this -> setTable($this -> getSchema("analizerlinks"));

		$this -> setFieldAndValue('ip', $dados -> ip, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue('linkfrom', $dados -> linkfrom, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue('linkto', $dados -> linkto, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue('data', $dados -> data, QueryManager::$tipo_data, $this -> emptyRec);
		$this -> setFieldAndValue('hora', $dados -> hora, QueryManager::$tipo_time, $this -> emptyRec);
		$this -> setFieldAndValue('source', $dados -> source, QueryManager::$tipo_char, $this -> emptyRec);
		$this -> setFieldAndValue("reciclar", 'false');

		parent::setFieldAndValueWhereCondition("codanalizerlink", $dados -> codanalizerlink, QueryManager::$tipo_number);

		parent::update($this -> getPreparedUpdateStatement());

		return parent::getObjetoDados();
	}

	public function deletarDadosAMF(AcessosRegistrosVO $dados) {

		if ($dados -> fonte != 1) {
			throw new SequenceException("Fonte incorreta utilizada para deletar registro de imagens");
		}

		$obQuery = new QueryManager();

		$sqlFiltro = "DELETE FROM {$obQuery->getSchema("analizerlinks")} 
                                    WHERE data >= {$dados->datainicio}
                                    AND  data <= {$dados->datafinal}";

		if (!empty($dados -> ip)) {
			$sqlFiltro .= " AND ip = '{$dados->ip}' ";
		}

		$obQuery -> deleteDados($sqlFiltro);

		return $obQuery -> getObjetoDados();

	}

	//** METODO RESPOSÁVEL PELA VALIDAÇAO DO IP E LINK CORRENTE
	public function getValidateIpAndUri(AcessosRegistrosVO $dados) {

		$obQuery = new QueryManager();

		$sql = "
		SELECT 
		* 
		FROM {$obQuery->getSchema("analizerlinks")}
		WHERE reciclar = false ";

		//if (!empty($dados -> ip)) {
		$sql .= " AND ip = '{$dados ->ip}' ";
		//}

		//if (!empty($dados -> linkfrom)) {
		$sql .= " AND linkto = '{$dados -> linkto}' ";
		//}

		// NO MINIMO UMA HORA NO MESMO DIA
		$sql .= " AND data = {$dados->data} ";

		// NO MINIMO UMA HORA DE INTERVALO
		$sql .= " AND extract(hour from hora) = {$this->utils->getOnlyHourFromTime($dados->hora)} ";

		$obQuery -> selectDados($sql);

		if (getCounter($obQuery -> getObjetoDados()) > 0) {

			return false;
		}

		return true;

	}

	//******************************************
	//*** CADASTRO DE ACESSOS LEVANDO EM CONSIDERACAO
	//*** A REGRA COM DIFERENÇA DE 1 HORA PARA O MESMO LINK
	//******************************************
	public function insertNewAccess(AcessosRegistrosVO $dados) {

		if ($this -> getValidateIpAndUri($dados)) {

			$arrIpInvalid = array('::1', 'localhost');
			if (array_search($dados -> ip, $arrIpInvalid) === false) {

				if (empty($dados -> ip)) {
					throw new SequenceException("nao foi informado ip ");
				}

				if (empty($dados -> linkfrom)) {
					throw new SequenceException("nao foi informado link from");
				}

				if (empty($dados -> linkto)) {
					throw new SequenceException("nao foi informado link to");
				}

				$this -> inserirDadosAMF($dados);
			}
		}

	}

}

<?php

class AcessosPorDatas {

	public function listarDadosAMF(AcessosPorDatasVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " select 
					max(ip) as ip, 
					max(data) as data, 
					count(ip) as qtd 
					from {$obQuery->getSchema("analizerlinks")} WHERE 1=1 ";

		if (!empty($dados -> datainicio)) {
			$sqlFiltro .= " AND data >= {$dados->datainicio} ";
		}

		if (!empty($dados -> datafinal)) {
			$sqlFiltro .= " AND data <= {$dados->datafinal} ";
		}

		if (!empty($dados -> ip)) {
			$sqlFiltro .= " AND ip = '{$dados->ip}' ";
		}

		$sqlFiltro .= "
					group by data 
					order by data ASC ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

}

<?php

class AcessosPorPaginas {

	public function listarDadosAMF(AcessosPorPaginasVO $dados = null) {

		$obQuery = new QueryManager();

		$sqlFiltro = " select 
					count(ip) as qtd , 
					linkto  
					from {$obQuery->getSchema("analizerlinks")} 
					where source = 'NOANALIZER' ";

		if (!empty($dados -> datainicio)) {
			$sqlFiltro .= " AND data >= {$dados->datainicio} ";
		}

		if (!empty($dados -> datafinal)) {
			$sqlFiltro .= " AND data <= {$dados->datafinal}  ";
		}
		
		if (!empty($dados -> ip)) {
			$sqlFiltro .= " AND ip = '{$dados->ip}' ";
		}		

		$sqlFiltro .= " 
					group by linkto 
					order by qtd DESC ";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

}

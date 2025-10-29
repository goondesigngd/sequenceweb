<?php

class RankingVendas {
	
	public function listarDadosAMF(RankingVendasVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = "
			SELECT
			max((SELECT razao FROM fornecedores WHERE codfornecedor = envproj.codcolaborador)) AS colaborador,
			envproj.codcolaborador,
			SUM(proj.valortotalambientes) AS valortotalambientes,
			SUM(proj.valortotalprodutos) AS valortotalprodutos,
			COUNT(proj.codprojeto) AS quantprojetos
			FROM envolvidosprojetos envproj
			LEFT JOIN projetos proj ON envproj.codprojeto = proj.codprojeto 
			WHERE 1=1
		 ";
		
		if (! empty ( $dados->codigoscolaboradores )) {
			$sqlFiltro .= " AND envproj.codcolaborador in ({$dados->codigoscolaboradores}) ";
		}
		
		if (! empty ( $dados->datainicio )) {
			$sqlFiltro .= " AND proj.datainclusao > {$dados->datainicio}";
		}
		
		if (! empty ( $dados->datafinal )) {
			$sqlFiltro .= " AND proj.datainclusao < {$dados->datafinal}";
		}
		
		$sqlFiltro .= " GROUP BY envproj.codcolaborador ";
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}

}

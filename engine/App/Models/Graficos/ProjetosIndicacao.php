<?php

class ProjetosIndicacao {
	
	public function listarDadosAMF(ProjetoIndicacaoVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = "
			SELECT 
			MAX(i.descricao) AS descricao,
			COUNT(p.codprojeto) AS quantidade
			FROM indicacoes i
			LEFT JOIN projetos p ON p.codindicacao = i.codindicacao
			WHERE 1=1
		 ";
		
		if (! empty ( $dados->codigosindicacoes )) {
			$sqlFiltro .= " AND i.codindicacao IN ({$dados->codigosindicacoes}) ";
		}
		
		if (! empty ( $dados->datainicio )) {
			$sqlFiltro .= " AND p.datainclusao > {$dados->datainicio}";
		}
		
		if (! empty ( $dados->datafinal )) {
			$sqlFiltro .= " AND p.datainclusao < {$dados->datafinal}";
		}
		
		$sqlFiltro .= " GROUP BY i.codindicacao,p.codindicacao 
						ORDER BY quantidade DESC";
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}

}

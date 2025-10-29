<?php

class RankingLojas {
	
	public function listarDadosAMF(RankingLojasVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = "
			SELECT 
			c.codloja,
			MAX(l.razao) AS razao,			
			SUM(COALESCE(c.valortotalambientes,0)+COALESCE(c.valortotalprodutos,0)) AS totalporloja,			
			SUM((COALESCE(c.valortotalambientes,0)+COALESCE(c.valortotalprodutos,0))/
				(SELECT (SUM(valortotalambientes)+SUM(valortotalprodutos)) 
					FROM contratos WHERE 1=1 ";
		
		if (! empty ( $dados->datainicio )) {
			$sqlFiltro .= " AND datacontrato >= {$dados->datainicio} ";
		}
		
		if (! empty ( $dados->datafinal )) {
			$sqlFiltro .= " AND datacontrato <= {$dados->datafinal} ";
		}
		
		$sqlFiltro .= "	)*100) AS percentual,
			(SELECT (SUM(valortotalambientes)+SUM(valortotalprodutos)) FROM contratos WHERE 1=1 ";
		
		if (! empty ( $dados->datainicio )) {
			$sqlFiltro .= " AND datacontrato >= {$dados->datainicio} ";
		}
		
		if (! empty ( $dados->datafinal )) {
			$sqlFiltro .= " AND datacontrato <= {$dados->datafinal} ";
		}
		
		$sqlFiltro .= ") AS totallojas
							FROM lojas l
							LEFT JOIN contratos c ON l.codloja = c.codloja
							WHERE 1=1 ";
		
		if (! empty ( $dados->codigoslojas )) {
			$sqlFiltro .= " AND c.codloja IN ({$dados->codigoslojas}) ";
		}
		
		if (! empty ( $dados->datainicio )) {
			$sqlFiltro .= " AND c.datacontrato >= {$dados->datainicio} ";
		}
		
		if (! empty ( $dados->datafinal )) {
			$sqlFiltro .= " AND c.datacontrato <= {$dados->datafinal} ";
		}
		
		$sqlFiltro .= " GROUP BY c.codloja
						ORDER BY totalporloja DESC ";
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}

}

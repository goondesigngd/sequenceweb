<?php

class AmbientesProdutosVendidos {
	
	public function listarDadosAMF(AmbProdVendVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = "
			SELECT 
			COUNT(c.codcontrato) AS quantcontratos,
			MAX(c.datacontrato) AS datacontrato,
			MAX(ac.codambiente) AS codambiente,
			SUM(ac.valortotalcomdesconto) AS ambientes,
			MAX(pc.codproduto) AS codproduto,
			SUM(pc.valortotalcomdesconto) AS produtos
			FROM contratos c
			LEFT JOIN ambientescontratos ac ON c.codcontrato = ac.codcontrato
			LEFT JOIN produtoscontratos pc ON c.codcontrato = pc.codcontrato
			WHERE 1=1
		 ";
		
		if (! empty ( $dados->codigosambientes )) {
			$sqlFiltro .= " AND ac.codambiente IN ({$dados->codigosambientes}) ";
		}
		
		if (! empty ( $dados->datainicio )) {
			$sqlFiltro .= " AND c.datacontrato > {$dados->datainicio}";
		}
		
		if (! empty ( $dados->datafinal )) {
			$sqlFiltro .= " AND c.datacontrato < {$dados->datafinal}";
		}
		
		$sqlFiltro .= " GROUP BY c.datacontrato	";
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}

}

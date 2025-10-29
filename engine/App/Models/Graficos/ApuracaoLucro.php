<?php

class ApuracaoLucro {
	
	public function listarDadosAMF(ApuracaoLucroVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = " SELECT
        1 as \"ordem\",
        'Lucro' as \"descricao\",
        (SELECT (SUM(valortotalambientes)+SUM(valortotalprodutos))
        FROM contratos WHERE datacontrato between {$dados->datainicio} AND {$dados->datafinal}";
		
		if (! empty ( $dados->codigoslojas )) {
			$sqlFiltro .= " AND codloja IN ({$dados->codigoslojas})";
		}
		
		$sqlFiltro .= " AND reciclar = false
        ) AS valores
        UNION(
        SELECT 2, 'Custo Variavel', SUM(valorconta) FROM contaspagar cp
        LEFT JOIN planocontas p ON cp.codplanoconta = p.codplanoconta
        WHERE p.tipoconta = 2
        AND cp.posicao = 1
        AND cp.emissao between {$dados->datainicio} AND {$dados->datafinal}";
		
		if (! empty ( $dados->codigoslojas )) {
			$sqlFiltro .= " AND codloja IN ({$dados->codigoslojas})";
		}
		
		$sqlFiltro .= " AND cp.reciclar = false
        )UNION(
        SELECT 3, 'Custo Fixo', SUM(valorconta) FROM contaspagar cp
        LEFT JOIN planocontas p ON cp.codplanoconta = p.codplanoconta
        WHERE p.tipoconta = 1
        AND cp.posicao = 1
        AND cp.emissao between {$dados->datainicio} AND {$dados->datafinal}";
		
		if (! empty ( $dados->codigoslojas )) {
			$sqlFiltro .= " AND codloja IN ({$dados->codigoslojas})";
		}
		
		$sqlFiltro .= " AND cp.reciclar = false)
        ORDER BY ordem ASC 
		 ";
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}

}

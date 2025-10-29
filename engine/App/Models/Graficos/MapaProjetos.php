<?php

class MapaProjetos {
	
	public function listarDadosAMF(RankingLojasVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = "
				SELECT 
				COUNT(e.*) 			  AS contaprojeto,
				MAX(e.endereco) 	  AS endereco,
				MAX(e.numero)		  AS numero,
				MAX(e.latitude)		  AS latitude,
				MAX(e.longitude)      AS longitude,
				MAX(p.codprojeto)	  AS codprojeto,
				MAX(p.datainclusao)	  AS datainclusao,
				MAX(p.valortotalambientes)AS valortotalambientes,
				MAX(p.valortotalprodutos) AS valortotalprodutos,
				MAX(c.nome) 	  	  AS nome,
				MAX(p.datainclusao)   AS datainclusao				
				FROM enderecos e
				INNER JOIN projetos p ON e.codendereco  = p.codendereco
				INNER JOIN cadastros c ON c.codcadastro = p.codcliente
				GROUP BY e.codendereco 
				ORDER BY 4 ";
		/*
		if(!empty($dados->datainicio)){
			$sqlFiltro .= " AND datacontrato >= {$dados->datainicio} ";
		}
		
		if(!empty($dados->datafinal)){
			$sqlFiltro .= " AND datacontrato <= {$dados->datafinal} ";
		}			

			$sqlFiltro .= "	)*100) AS percentual,
			(SELECT (SUM(valortotalambientes)+SUM(valortotalprodutos)) FROM contratos WHERE 1=1 ";

		if(!empty($dados->datainicio)){
			$sqlFiltro .= " AND datacontrato >= {$dados->datainicio} ";
		}
		
		if(!empty($dados->datafinal)){
			$sqlFiltro .= " AND datacontrato <= {$dados->datafinal} ";
		}
				
		 $sqlFiltro .= ") AS totallojas
							FROM lojas l
							LEFT JOIN contratos c ON l.codloja = c.codloja
							WHERE 1=1 ";
		
		if(!empty($dados->codigoslojas)){
			$sqlFiltro .= " AND c.codloja IN ({$dados->codigoslojas}) ";
		}
		
		if(!empty($dados->datainicio)){
			$sqlFiltro .= " AND c.datacontrato >= {$dados->datainicio} ";
		}
		
		if(!empty($dados->datafinal)){
			$sqlFiltro .= " AND c.datacontrato <= {$dados->datafinal} ";
		}		
		
		$sqlFiltro .= " GROUP BY c.codloja
						ORDER BY totalporloja DESC ";
					*/
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}

}

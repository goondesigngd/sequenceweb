<?php

class ProdutosContratos {
	
	public function listarDadosAMF(ProdutosContratosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		$obQuery->selectDados ( " 
				SELECT 
				p.descricao AS descproduto,
				pc.*
				FROM produtoscontratos pc
				LEFT JOIN produtos p ON p.codproduto = pc.codproduto
				WHERE pc.reciclar = false
				AND pc.codcontrato = {$dados->codcontrato}
				ORDER BY 1 " );
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(ProdutosContratosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codprodutocontrato) AS proximocodigo 
												FROM produtoscontratos a
												WHERE a.descricaoauxiliar is null 
												AND a.codprodutocontrato is null
												AND a.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO produtoscontratos (
            									codprodutocontrato, descricaoauxiliar)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codprodutocontrato),0)) AS proximocodigo 
												FROM produtoscontratos  " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(ProdutosContratosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricaoauxiliar = TrataCaracteres::caracteresParaBanco ( $dados->descricaoauxiliar );
		$dados->descricaocomplementar = TrataCaracteres::caracteresParaBanco ( $dados->descricaocomplementar );
		
		$dados->codproduto = TrataCaracteres::controleValorZerado ( $dados->codproduto );
		$dados->codcontrato = TrataCaracteres::controleValorZerado ( $dados->codcontrato );
		$dados->codfornecedor = TrataCaracteres::controleValorZerado ( $dados->codfornecedor );
		
		$obQuery->updateDados ( "
								UPDATE produtoscontratos  SET 
								codproduto				= {$dados->codproduto},
								codcontrato				= {$dados->codcontrato}, 
								codfornecedor			= {$dados->codfornecedor}, 
								quantidade				= {$dados->quantidade}, 
								valorunitario			= {$dados->valorunitario}, 
								valortotal				= {$dados->valortotal}, 
								percdesconto			= {$dados->percentual},
								valordesconto			= {$dados->valordesconto}, 
								valortotalcomdesconto 	= {$dados->valortotalcomdesconto}, 
								posicao					= {$dados->posicao}, 
								incluso					= {$dados->incluso}, 
								descricaoauxiliar		= '{$dados->descricaoauxiliar}',
								descricaocomplementar 	= '{$dados->descricaocomplementar}',
								reciclar				= false
								WHERE codprodutocontrato ={$dados->codprodutocontrato}
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(ProdutosContratosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM produtoscontratos  
									WHERE codprodutocontrato ={$dados->codprodutocontrato}
									AND codcontrato = {$dados->codcontrato}
									" );
		
		return $obQuery->getObjetoDados ();
	}
}

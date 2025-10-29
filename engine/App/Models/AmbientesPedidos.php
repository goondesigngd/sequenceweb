<?php

class AmbientesPedidos {
	
	public function listarDadosAMF(AmbientesPedidosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " 
						SELECT 
						a.descricao AS descambiente,
						(SELECT razao FROM fornecedores WHERE codfornecedor = ap.codfornecedor) AS fornecedor,
						(SELECT descricao FROM posicaopedidos WHERE codposicaopedido = ap.codposicaopedido) AS posicaopedido,
						ap.*
						FROM ambientespedidos ap
						LEFT JOIN ambientes a ON a.codambiente = ap.codambiente
						WHERE ap.reciclar = false
						AND ap.codpedido = {$dados->codpedido}
						ORDER BY 1 " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(AmbientesPedidosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codambientepedido) AS proximocodigo 
												FROM ambientespedidos a
												WHERE a.descricaoauxiliar is null 
												AND codambientepedido is null 
												AND a.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO ambientespedidos(
            									codambientepedido, descricaoauxiliar)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codambientepedido),0)) AS proximocodigo 
												FROM ambientespedidos " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(AmbientesPedidosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricaoauxiliar = TrataCaracteres::caracteresParaBanco ( $dados->descricaoauxiliar );
		$dados->descricaocomplementar = TrataCaracteres::caracteresParaBanco ( $dados->descricaocomplementar );
		
		$dados->codambiente = TrataCaracteres::controleValorZerado ( $dados->codambiente );
		$dados->codfornecedor = TrataCaracteres::controleValorZerado ( $dados->codfornecedor );
		$dados->codposicaopedido = TrataCaracteres::controleValorZerado ( $dados->codposicaopedido );
		
		$obQuery->updateDados ( "
								UPDATE ambientespedidos SET 
								codambiente				= {$dados->codambiente}, 
								codpedido				= {$dados->codpedido}, 
								codfornecedor			= {$dados->codfornecedor}, 
								quantidade				= {$dados->quantidade}, 
								valorprojeto 			= {$dados->valorprojeto},
								valornegociado 			= {$dados->valornegociado},
								valorconferido 			= {$dados->valorconferido},
								codposicaopedido		= {$dados->codposicaopedido},
								descricaoauxiliar		= '{$dados->descricaoauxiliar}',
								descricaocomplementar 	= '{$dados->descricaocomplementar}',
								porta					= '{$dados->porta}',
								modeloporta 			= '{$dados->modeloporta}',
								caixa 					= '{$dados->caixa}',
								modelocaixa			 	= '{$dados->modelocaixa}',
								puxador				 	= '{$dados->puxador}',
								tampo					= '{$dados->tampo}',
								aramado					= '{$dados->aramado}',
								reciclar				= false
								WHERE codambientepedido={$dados->codambientepedido}
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(AmbientesPedidosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM ambientespedidos 
									WHERE codambientepedido ={$dados->codambientepedido}
									AND codpedido = {$dados->codpedido}
									" );
		return $obQuery->getObjetoDados ();
	
	}
}

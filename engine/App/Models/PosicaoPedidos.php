<?php

class PosicaoPedidos {
	
	public function listarDadosAMF(PosicaoPedidosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " SELECT *FROM {$obQuery->getSchema("posicaopedidos")} 
								WHERE reciclar = false
								ORDER BY descricao ASC " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(BairrosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codposicaopedido) AS proximocodigo 
												FROM {$obQuery->getSchema("posicaopedidos")} p
												WHERE p.descricao is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema("posicaopedidos")}(
            									codposicaopedido, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codposicaopedido),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("posicaopedidos")} " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(PosicaoPedidosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		
		$obQuery->updateDados ( " 
									UPDATE {$obQuery->getSchema("posicaopedidos")} SET 
									descricao 	=  '{$dados->descricao}', 
									inativar 	=  {$dados->inativar},
									reciclar 	=  false
									WHERE codposicaopedido = {$dados->codposicaopedido}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(PosicaoPedidosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema("posicaopedidos")} 
									WHERE codposicaopedido = {$dados->codposicaopedido}
									" );
		
		return $obQuery->getObjetoDados ();
	
	}
}

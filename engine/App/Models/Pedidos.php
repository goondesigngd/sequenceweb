<?php

class Pedidos {
	
	public function listarDadosAMF(PedidosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = " SELECT p.*,
				(SELECT SUM(valorconferido) FROM {$obQuery->getSchema('ambientespedidos')} WHERE codpedido = p.codpedido) AS valorambientes,
				(SELECT SUM(valorconferido) FROM {$obQuery->getSchema('produtospedidos')} WHERE codpedido = p.codpedido) AS valorprodutos,
				(SELECT razao FROM {$obQuery->getSchema('lojas')} WHERE codloja = p.codloja LIMIT 1) AS loja,
				(SELECT nome FROM {$obQuery->getSchema('cadastros')} WHERE codcadastro = p.codcliente LIMIT 1) AS cliente
				FROM {$obQuery->getSchema('pedidos')} p
				WHERE reciclar = false ";
		
		// FILTROS
		if (! empty ( $dados->codpedido )) {
			$sqlFiltro .= " AND p.codpedido = {$dados->codpedido } ";
		}
		
		if (! empty ( $dados->codprojeto )) {
			$sqlFiltro .= "AND p.codprojeto = {$dados->codprojeto } ";
		}
		
		if (! empty ( $dados->codcontrato )) {
			$sqlFiltro .= "AND p.codcontrato = {$dados->codcontrato} ";
		}
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(PedidosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codpedido) AS proximocodigo 
												FROM {$obQuery->getSchema('pedidos')} p
												WHERE p.codloja is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('pedidos')} (
            									codpedido, codloja)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( " SELECT (COALESCE(MAX(codpedido),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('pedidos')} " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(PedidosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->codloja = TrataCaracteres::controleValorZerado ( $dados->codloja );
		$dados->codcliente = TrataCaracteres::controleValorZerado ( $dados->codcliente );
		$dados->codendereco = TrataCaracteres::controleValorZerado ( $dados->codendereco );
		$dados->codcontrato = TrataCaracteres::controleValorZerado ( $dados->codcontrato );
		$dados->codprojeto = TrataCaracteres::controleValorZerado ( $dados->codprojeto );
		
		$obQuery->updateDados ( " 
							   UPDATE {$obQuery->getSchema('pedidos')} SET  
							   codcontrato		= {$dados->codcontrato}, 
							   codprojeto		= {$dados->codprojeto}, 
							   codcliente		= {$dados->codcliente}, 
							   codendereco		= {$dados->codendereco}, 
							   codloja			= {$dados->codloja}, 
							   emissao			= {$dados->emissao}, 
							   liberadocumento	= {$dados->liberadocumento}, 
							   reciclar			= false
							   WHERE codpedido 	= {$dados->codpedido}
			
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(PedidosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('pedidos')} 
									WHERE codpedido = {$dados->codpedido}
									" );
		
		return $obQuery->getObjetoDados ();
	
	}
}
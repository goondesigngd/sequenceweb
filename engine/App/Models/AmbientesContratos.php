<?php

class AmbientesContratos {
	
	public function listarDadosAMF(AmbientesContratosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " 
						SELECT 
						a.descricao AS descambiente,
						ap.*
						FROM {$obQuery->getSchema('ambientescontratos')}  ap
						LEFT JOIN {$obQuery->getSchema('ambientes')} a ON a.codambiente = ap.codambiente
						WHERE ap.reciclar = false
						AND ap.codcontrato = {$dados->codcontrato}
						ORDER BY 1 " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(AmbientesContratosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codambientecontrato) AS proximocodigo 
												FROM {$obQuery->getSchema('ambientescontratos')} a
												WHERE a.descricaoauxiliar is null 
												AND a.codambientecontrato is null 
												AND a.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('ambientescontratos')}(
            									codambientecontrato, descricaoauxiliar)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codambientecontrato),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('ambientescontratos')}" );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(AmbientesContratosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->updateDados ( " 
								UPDATE {$obQuery->getSchema('ambientescontratos')} SET 
								codambiente				= {$dados->codambiente}, 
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
								porta					= '{$dados->porta}',
								modeloporta 			= '{$dados->modeloporta}',
								caixa 					= '{$dados->caixa}',
								modelocaixa			 	= '{$dados->modelocaixa}',
								puxador				 	= '{$dados->puxador}',
								tampo					= '{$dados->tampo}',
								aramado					= '{$dados->aramado}',								
								reciclar				= false
								WHERE codambientecontrato={$dados->codambientecontrato}
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(AmbientesContratosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('ambientescontratos')} 
									WHERE codambientecontrato ={$dados->codambientecontrato}
									AND codcontrato = {$dados->codcontrato}
									" );
		
		return $obQuery->getObjetoDados ();
	
	}
}

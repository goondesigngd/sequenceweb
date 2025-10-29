<?php
class EventosBancoHoras {
	
	public function listarDadosAMF(EventosBancoHorasVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " SELECT *FROM {$obQuery->getSchema('eventosbancohoras')} 
								WHERE reciclar = false
								ORDER BY descricao ASC " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(DepositosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codevento) AS proximocodigo 
												FROM {$obQuery->getSchema('eventosbancohoras')}  p
												WHERE p.descricao is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('eventosbancohoras')} (
            									codevento, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codevento),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('eventosbancohoras')}  " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(EventosBancoHorasVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		$dados->codevento = TrataCaracteres::controleValorZerado ( $dados->codevento );
		
		$obQuery->updateDados ( " 
									UPDATE {$obQuery->getSchema('eventosbancohoras')}  SET 
									descricao 		=  '{$dados->descricao}', 
									movimentabanco 	=  {$dados->movimentabanco},
									inativar 		=  {$dados->inativar},
									reciclar 		=  false
									WHERE codevento = {$dados->codevento}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(EventosBancoHorasVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('eventosbancohoras')}  
									WHERE codevento = {$dados->coddeposito}
									" );
		
		return $obQuery->getObjetoDados ();
	}
}
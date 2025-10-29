<?php

class Motivos {
	
	public function listarDadosAMF(MotivosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " SELECT *FROM motivos 
								WHERE reciclar = false
								ORDER BY descricao ASC " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(MotivosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codmotivo) AS proximocodigo 
												FROM motivos  ga
												WHERE ga.descricao is null 
												AND ga.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO motivos(
            									codmotivo, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codmotivo),0)) AS proximocodigo 
												FROM motivos " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(MotivosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		
		$obQuery->updateDados ( "
									UPDATE motivos SET 
									descricao 		= '{$dados->descricao}',
									inativar 		= {$dados->inativar},
									reciclar 		=  false
									WHERE codmotivo = {$dados->codmotivo}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(MotivosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM motivos 
									WHERE codmotivo = {$dados->codgrupoambiente} " );
		
		return $obQuery->getObjetoDados ();
	}
}

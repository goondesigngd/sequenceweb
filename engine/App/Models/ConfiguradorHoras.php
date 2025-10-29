<?php
class ConfiguradorHoras {
	
	public function listarDadosAMF(ConfiguradorHorasVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " SELECT cfghr.*,
								(SELECT razao FROM fornecedores WHERE codfornecedor = cfghr.codcolaborador) as razao
								FROM configuradorhoras cfghr
								WHERE codcolaborador = {$dados->codcolaborador}
								ORDER BY diasemana ASC	" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(ConfiguradorHorasVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codconfhora) AS proximocodigo 
												FROM configuradorhoras p
												WHERE p.codcolaborador is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO configuradorhoras(
            									codconfhora, codcolaborador)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codconfhora),0)) AS proximocodigo 
												FROM configuradorhoras " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(ConfiguradorHorasVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->updateDados ( " 
					UPDATE configuradorhoras SET 
					codcolaborador	= {$dados->codcolaborador}, 
					codevento		= {$dados->codevento}, 
					diasemana		= {$dados->diasemana}, 
					entrada1		= {$dados->entrada1}, 
					saida1			= {$dados->saida1}, 
					entrada2		= {$dados->entrada2}, 
					saida2			= {$dados->saida2}, 
					totalminuto		= {$dados->totalminuto},
					totalhora		= {$dados->totalhora}, 
					inativar		= {$dados->inativar}, 
					reciclar		= false
					WHERE codconfhora = {$dados->codconfhora}			 
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(ConfiguradorHorasVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( " DELETE FROM configuradorhoras 
									WHERE codconfhora = {$dados->codconfhora} 
									" );
		
		return $obQuery->getObjetoDados ();
	}
}
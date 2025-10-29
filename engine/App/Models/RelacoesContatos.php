<?php

class RelacoesContatos {
	
	public function listarDadosAMF(RelacoesContatosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " SELECT *FROM {$obQuery->getSchema('relacoescontatos')}  
								WHERE reciclar = false
								ORDER BY descricao ASC " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(RelacoesContatosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codrelacaocontato) AS proximocodigo 
												FROM {$obQuery->getSchema('relacoescontatos')}   p
												WHERE p.descricao is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('relacoescontatos')}  (
            									codrelacaocontato, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codrelacaocontato),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('relacoescontatos')}   " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(RelacoesContatosVO $dados) {
		
		$obQuery = new QueryManager ();
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		$obQuery->updateDados ( "
									UPDATE {$obQuery->getSchema('relacoescontatos')}   SET 
									descricao 	=  '{$dados->descricao}', 
									inativar 	=  	{$dados->inativar},
									reciclar 	=  false
									WHERE codrelacaocontato = {$dados->codrelacaocontato}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(RelacoesContatosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('relacoescontatos')}   
									WHERE codrelacaocontato = {$dados->codrelacaocontato}
									" );
		return $obQuery->getObjetoDados ();
	
	}
}

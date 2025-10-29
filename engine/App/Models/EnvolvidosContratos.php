<?php

class EnvolvidosContratos {
	
	public function listarDadosAMF(EnvolvidosContratosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( "
								SELECT
								f.razao,
								ec.*
								FROM envolvidoscontratos ec, fornecedores f
								WHERE ec.codcolaborador = f.codfornecedor
								AND ec.codcontrato = {$dados->codcontrato} 
								" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(EnvolvidosContratosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codenvolvidocontrato) AS proximocodigo 
												FROM envolvidoscontratos a
												WHERE a.descricao is null 
												AND a.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO envolvidoscontratos(
            									codenvolvidocontrato, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codenvolvidocontrato),0)) AS proximocodigo 
												FROM envolvidoscontratos " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(EnvolvidosContratosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		
		$obQuery->updateDados ( " 		
									UPDATE envolvidoscontratos SET 
									codcontrato			={$dados->codcontrato}, 
									codcolaborador		={$dados->codcolaborador}, 
									valorbasecomissao	={$dados->valorbasecomissao},
									valorcomissao		={$dados->valorcomissao}, 
									perccomissao		={$dados->perccomissao}, 
									descricao			='{$dados->descricao}', 
									reciclar			= false
									WHERE codenvolvidocontrato = {$dados->codenvolvidocontrato}

				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(EnvolvidosContratosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM envolvidoscontratos 
									WHERE codenvolvidocontrato = {$dados->codenvolvidocontrato}
									AND codcontrato = {$dados->codcontrato}
									" );
		return $obQuery->getObjetoDados ();
	
	}
}

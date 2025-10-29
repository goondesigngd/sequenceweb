<?php

class Impressoras {
	
	public function listarDadosAMF(ImpressorasVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " SELECT *FROM impressoras
								WHERE reciclar = false
								ORDER BY descricao ASC " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(ImpressorasVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codimpressora) AS proximocodigo 
												FROM impressoras i
												WHERE i.descricao is null 
												AND i.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO impressoras(
            									codimpressora, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codimpressora),0)) AS proximocodigo 
												FROM impressoras " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(ImpressorasVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		$dados->ipmicro = TrataCaracteres::caracteresParaBanco ( $dados->ipmicro );
		$dados->compartilhamento = TrataCaracteres::caracteresParaBanco ( $dados->compartilhamento );
		
		$obQuery->selectDados ( " 
						UPDATE impressoras SET 
								tipo			= {$dados->tipo},
								modelo			= {$dados->modelo},
								descricao		= '{$dados->descricao}',
								ipmicro			= '{$dados->ipmicro}',
								portaserial		= '{$dados->portaserial}',
					       		compartilhamento= '{$dados->compartilhamento}',
					       		inativar		= {$dados->inativar},
					       		reciclar		= false
					       		WHERE codimpressora	= {$dados->codimpressora}
			 
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(ImpressorasVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM impressoras
									WHERE codimpressora	= {$dados->codimpressora}
									" );
	
	}
}

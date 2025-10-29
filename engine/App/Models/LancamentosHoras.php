<?php
class LancamentosHoras {
	
	public function listarDadosAMF(LancamentosHorasVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " SELECT 
								(extract(day from datalancamento)) as dia,
								l.*,
								(SELECT razao FROM fornecedores WHERE codfornecedor = l.codcolaborador) as razao
								FROM lancamentoshoras l
								WHERE codcolaborador = {$dados->codcolaborador}
								AND extract(month from datalancamento) = {$dados->mes}
								AND extract(YEAR from datalancamento) = {$dados->ano} 
								ORDER BY datalancamento ASC " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(LancamentosHorasVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codlanchora) AS proximocodigo 
												FROM lancamentoshoras p
												WHERE p.codcolaborador is null 
												AND p.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO lancamentoshoras(
            									codlanchora, codcolaborador)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codlanchora),0)) AS proximocodigo 
												FROM lancamentoshoras " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(LancamentosHorasVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->codevento = TrataCaracteres::controleValorZerado ( $dados->codevento );
		
		$obQuery->updateDados ( " 
					UPDATE lancamentoshoras SET 
					codcolaborador	= {$dados->codcolaborador}, 
					codevento		= {$dados->codevento}, 
					datalancamento	= {$dados->datalancamento}, 
					diasemana		= {$dados->diasemana}, 
					entrada1		= {$dados->entrada1}, 
					saida1			= {$dados->saida1}, 
					entrada2		= {$dados->entrada2}, 
					saida2			= {$dados->saida2}, 
					totalminuto		= {$dados->totalminuto},
					totalhora		= {$dados->totalhora},
					mes				= {$dados->mes},
					ano				= {$dados->ano},
					observacao		= '{$dados->observacao}', 
					movimentabanco	= {$dados->movimentabanco},
					reciclar		= false
					WHERE codlanchora = {$dados->codlanchora}			 
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(LancamentosHorasVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( " DELETE FROM lancamentoshoras
									WHERE codlanchora = {$dados->codlanchora} 
									" );
		
		return $obQuery->getObjetoDados ();
	}
}
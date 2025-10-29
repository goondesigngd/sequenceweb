<?php
class GerarHorasMes {
	
	public function listarDadosAMF(LancamentosHorasVO $dados = null) {
		
		$l = new LancamentosHoras ();
		return $l->listarDadosAMF ( $dados );
	}
	
	public function alterarDadosAMF(LancamentosHorasVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$arrDate = explode ( "-", $dados->datalancamento );
		
		echo $stmp = mktime ( 0, 0, 0, $arrDate [1], $arrDate [2], $arrDate [0] );
		exit ();
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(DepositosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM depositos 
									WHERE coddeposito = {$dados->coddeposito}
									" );
		
		return $obQuery->getObjetoDados ();
	}
}
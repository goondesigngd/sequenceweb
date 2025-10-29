<?php

class ProgramacoesContratos {
	
	public function listarDadosAMF(ProgramacoesContratosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " 
					SELECT 
					pc.*,
					c.nome
					FROM programacoescontratos pc
					LEFT JOIN cadastros c ON c.codcadastro = pc.codcolaborador
					WHERE pc.codcontrato = {$dados->codcontrato}
					ORDER BY pc.codprogramacaocontrato " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(ProgramacoesContratosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codprogramacaocontrato) AS proximocodigo 
												FROM programacoescontratos a
												WHERE a.codcolaborador is null 
												AND a.codprogramacaocontrato is null 
												AND a.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO programacoescontratos(
            									codprogramacaocontrato, codcolaborador)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codprogramacaocontrato),0)) AS proximocodigo 
												FROM programacoescontratos " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(ProgramacoesContratosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->solicitante = TrataCaracteres::caracteresParaBanco ( $dados->solicitante );
		$dados->observacoes = TrataCaracteres::caracteresParaBanco ( $dados->observacoes );
		
		$obQuery->updateDados ( "								
					UPDATE programacoescontratos SET 
					codcontrato				= {$dados->codcontrato}, 
					codcolaborador			= {$dados->codcolaborador}, 
					tipoprogramacao			= {$dados->tipoprogramacao}, 
		       		datavencimento			= {$dados->datavencimento}, 
		       		datacompra				= {$dados->datacompra}, 
		       		dataentrega				= {$dados->dataentrega}, 
		       		datamontagem			= {$dados->datamontagem}, 
		       		situacao				=  {$dados->situacao}, 
		       		solicitante				= '{$dados->solicitante}', 
		       		observacoes				= '{$dados->observacoes}', 
		       		reciclar				= false
		 			WHERE codprogramacaocontrato = {$dados->codprogramacaocontrato} " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(ProgramacoesContratosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
					DELETE FROM programacoescontratos 
					WHERE codambientecontrato ={$dados->codambientecontrato}
					AND codcontrato = {$dados->codcontrato} " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function listaProgramacaoTermo(ProgramacoesContratosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " 
					SELECT 
					pc.*
					FROM programacoescontratos pc			
					WHERE pc.codcontrato = {$dados->codcontrato} " );
		
		return $obQuery->getObjetoDados ();
	}
}
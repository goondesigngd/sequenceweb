<?php

class EmpresasCadastros {
	
	public function listarDadosAMF(CadastrosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->selectDados ( " SELECT 
								c.*
								FROM {$obQuery->getSchema('cadastros')} c
								WHERE c.tipopessoa = 2
								ORDER BY c.nome ASC " );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(CadastrosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "" );
		
		$obQuery->setSqlGeraProximoCodigo ( "" );
		
		$obQuery->setSqlRecuperaProximoCodigo ( " " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(CadastrosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$dados->refcomercial = addslashes ( $dados->refcomercial );
		$dados->refpessoal = addslashes ( $dados->refpessoal );
		$dados->observacoes = addslashes ( $dados->observacoes );
		
		$obQuery->selectDados ( " UPDATE {$obQuery->getSchema('cadastros')} SET 
									codindicacao		=  {$dados->codindicacao},
									codprofissao		=  {$dados->codprofissao},
									codempresa			=  {$dados->codempresa},
									codcargo			=  {$dados->codcargo},
									codgrupo			=  {$dados->codgrupo},
									codlojacadastro 	=  {$dados->codlojacadastro},
									codrelacao			=  {$dados->codrelacao},
									tipopessoa  		=  {$dados->tipopessoa},
									tipocadastro 		=  {$dados->tipocadastro},
									estadocivil			=  {$dados->estadocivil},
									sexo				=  {$dados->sexo},
									perfil				=  {$dados->perfil},
									nome 				=  '{$dados->nome}',
									fantasia 			=  '{$dados->fantasia}',
									periodotrabalho 	=  '{$dados->periodotrabalho}',
									nascionalidade 		=  '{$dados->nascionalidade}',
									naturalidade 		=  '{$dados->naturalidade}',
									rendaextra 			=  {$dados->rendaextra},
									rendafixa 			=  {$dados->rendafixa},
									refcomercial 		=  '{$dados->refcomercial}',
									refpessoal 			=  '{$dados->refpessoal}',
									observacoes 		=  '{$dados->observacoes}',
									datacadastro 		=  {$dados->datacadastro},
									datanascimento 		=  {$dados->datanascimento},
									tipocliente 		=  {$dados->tipocliente},
									tipofornecedor 		=  {$dados->tipofornecedor},
									tipocolaborador 	=  {$dados->tipocolaborador},
									tipotransportadora 	=  {$dados->tipotransportadora},
									contato 			=  {$dados->contato},
									reciclar 			=  	false
									WHERE codcadastro = {$dados->codcadastro}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(CadastrosVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('cadastros')}  
									WHERE codcadastro = {$dados->codcadastro}
									" );
	}
}

<?php

class Contatos {
	
	public function listarDadosAMF(CadastrosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sql = "
				SELECT 
				c.*,
				COALESCE(r.descricao,'Nao Informado') AS descrelacao,
				COALESCE(p.descricao,'Nao Informado') AS descprofissao
				FROM {$obQuery->getSchema('cadastros')}  c
				LEFT JOIN {$obQuery->getSchema('profissoes')} p ON c.codprofissao = p.codprofissao
				LEFT JOIN {$obQuery->getSchema('relacoescontatos')} r ON r.codrelacaocontato = c.codrelacaocontato";
		
		if (! empty ( $dados->codcadastro )) {
			$sql .= " WHERE c.reciclar = false AND c.codrelacaocadastro = {$dados->codcadastro} ";
		}
		
		$sql .= " ORDER BY c.nome ASC ";
		
		$obQuery->selectDados ( $sql );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(CadastrosVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codcadastro) AS proximocodigo 
												 FROM {$obQuery->getSchema('cadastros')} c
												 WHERE c.nome is null 
												 AND codcadastro is null
												 AND c.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	 INSERT INTO {$obQuery->getSchema('cadastros')}(codcadastro)
    											 VALUES (null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	 SELECT (COALESCE(MAX(codcadastro),0)) AS proximocodigo 
												 FROM {$obQuery->getSchema('cadastros')}  " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(CadastrosVO $dados) {
		
		$obQuery = new QueryManager ();
		
		$obQuery->updateDados ( " UPDATE {$obQuery->getSchema('cadastros')}  SET 
									codindicacao		=  {$dados->codindicacao},
									codrelacaocadastro	=  {$dados->codrelacaocadastro},
									codprofissao		=  {$dados->codprofissao},
									codcargo			=  {$dados->codcargo},
									codgrupo			=  {$dados->codgrupo},
									codlojacadastro 	=  {$dados->codlojacadastro},
									codrelacaocontato	=  {$dados->codrelacao},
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
		
		return $obQuery->getObjetoDados ();
	
	}
}

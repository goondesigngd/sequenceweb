<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'avaliacoesindividuais';
$campoChave = 'codavaliacaoindividual';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 					INTEGER NOT NULL PRIMARY KEY,
			codloja							INTEGER NULL,
			codfornecedor					INTEGER NULL,
			codobjetivoavaliacaoindividual	INTEGER NULL,
			codatleta						INTEGER NULL,
			codavaliacaocoletiva			INTEGER NULL,
			dataabertura					DATE NULL,
			horaabertura					TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			notadescritiva	 				TEXT NULL,
			inativar						BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "objetivosavaliacaoindividual", "codobjetivoavaliacaoindividual", "codobjetivoavaliacaoindividual", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codatleta", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "avaliacoescoletivas", "codavaliacaocoletiva", "codavaliacaocoletiva", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN dataefetivacao DATE NULL ");

//
sqlExecute(" UPDATE {$obQuery->getSchema($nomeTabela)} SET dataefetivacao=(current_date-10) WHERE dataefetivacao IS NULL ");

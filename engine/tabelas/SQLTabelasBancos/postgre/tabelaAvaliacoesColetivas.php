<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'avaliacoescoletivas';
$campoChave = 'codavaliacaocoletiva';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 					INTEGER NOT NULL PRIMARY KEY,
			codloja							INTEGER NULL,
			codfornecedor					INTEGER NULL,
			codfinalidadeavaliacaocoletiva	INTEGER NULL,
			codcategoriaatleta				INTEGER NULL,
			codturmaatleta					INTEGER NULL,
			codlocalavaliacao				INTEGER NULL,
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

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "finalidadesavaliacaocoletiva", "codfinalidadeavaliacaocoletiva", "codfinalidadeavaliacaocoletiva", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "categoriasatleta", "codcategoriaatleta", "codcategoriaatleta", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "turmasatleta", "codturmaatleta", "codturmaatleta", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "locaisavaliacao", "codlocalavaliacao", "codlocalavaliacao", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN dataefetivacao DATE NULL ");

//
sqlExecute(" UPDATE {$obQuery->getSchema($nomeTabela)} SET dataefetivacao=(current_date-10) WHERE dataefetivacao IS NULL ");

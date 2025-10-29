<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'dadosatleta';
$campoChave = 'coddadoatleta';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codcadastro			INTEGER NULL,
			codposicaoatleta	INTEGER NULL,
			codturmaatleta		INTEGER NULL,
			codcategoriaatleta	INTEGER NULL,
			nomeresponsavel	 	CHARACTER VARYING NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "posicoesatleta", "codposicaoatleta", "codposicaoatleta", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "turmasatleta", "codturmaatleta", "codturmaatleta", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "categoriasatleta", "codcategoriaatleta", "codcategoriaatleta", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN nomeresponsavel2 CHARACTER VARYING NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN escola CHARACTER VARYING NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN telefoneescola CHARACTER VARYING NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN turnoescola SMALLINT NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN peso DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN altura DOUBLE PRECISION NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codnucleoesportivo INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "nucleosesportivos", "codnucleoesportivo", "codnucleoesportivo", "RESTRICT", "RESTRICT", $obQuery);


<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'analizerseeks';
//$campoChave = 'codanalizerlink';
//$campoChave 	INTEGER NOT NULL PRIMARY KEY,
$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			ip	 		    CHARACTER VARYING(50) NULL,
			seek 			CHARACTER VARYING NULL,
			rowresult 		INTEGER NULL,
			data		    date NULL,
			hora            TIME WITHOUT TIME ZONE NULL,
			source          CHARACTER VARYING(50) NULL,
			reciclar 		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

//$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
//$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
//$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "linksanalizing", "codlinkanalizing", "codlinkanalizing", "CASCADE", "CASCADE", $obQuery);

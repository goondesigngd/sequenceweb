<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'analizerfiles';
//$campoChave = 'codanalizerfiles';
//$campoChave 	INTEGER NOT NULL PRIMARY KEY,

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(		
			ip	 		    CHARACTER VARYING(50) NULL,
			codfotocadastro	INTEGER NULL,
			codfile	 		INTEGER NULL,
			data		    date NULL,
			hora            TIME WITHOUT TIME ZONE NULL,
			source          CHARACTER VARYING(50) NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

//$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
//$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

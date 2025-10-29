<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'cachecontrol';
$campoChave = 'codcachecontrol';

//$campoChave 	INTEGER NOT NULL PRIMARY KEY,

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(			
			keycache 		CHARACTER VARYING(250) NULL,
			timecreated  	TIME WITHOUT TIME ZONE NOT NULL ,
			datecreated    	DATE NULL DEFAULT current_date,
			compactsql      TEXT NULL,
			fullsql	 		TEXT NULL,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

//$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
//$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_keycache
		ON {$obQuery->getSchema($nomeTabela)}(keycache);");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN cachetype CHARACTER VARYING(50) NULL
	");

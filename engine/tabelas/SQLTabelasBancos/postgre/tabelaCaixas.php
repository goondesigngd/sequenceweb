<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'caixas';
$campoChave = 'codcaixa';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codusuario      INTEGER NULL,
			codloja      	INTEGER NULL,
			dataabertura	DATE NULL DEFAULT current_date,
			horaabertura	TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			datafechamento	DATE NULL,
			horafechamento	TIME WITHOUT TIME ZONE NULL DEFAULT NULL,
			situacao 		SMALLINT NOT NULL DEFAULT 1,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );


$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);
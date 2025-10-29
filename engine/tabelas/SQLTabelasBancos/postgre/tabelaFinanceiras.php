<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'financeiras';
$campoChave = 'codfinanceira';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING(100) NULL,
			tipo 			SMALLINT NULL,
			calculo 		SMALLINT NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);

$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);


$sqlInsert = ( boolean ) criaTabelas ( "
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD COLUMN visivelapi BOOLEAN NOT NULL DEFAULT false 
	" );
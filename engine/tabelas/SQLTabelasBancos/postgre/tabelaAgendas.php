<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'agendas';
$campoChave = 'codagenda';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codprojeto	 	INTEGER NULL,
			codcolaborador  INTEGER NULL,
			datacadastro	DATE NULL,
			dataagenda		DATE NULL,
			hora			TIME WITHOUT TIME ZONE NULL,
			tipoagenda		SMALLINT NULL,
			situacao		SMALLINT NULL,			
			descricao	 	TEXT NULL,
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
			ADD COLUMN codcontrato INTEGER NULL 
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			RENAME codprojeto TO codmodulo 
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			DROP COLUMN codcontrato
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN modulo INTEGER NULL
	" );
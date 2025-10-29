<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'ambientesperdidosprojetos';
$campoChave = 'codambperdidoprojeto';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codambienteprojeto		INTEGER NULL,
			codprojeto 				INTEGER NULL,
			codmotivo				INTEGER NULL,
			datamotivo				DATE NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );
$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN descricao TEXT NULL
	" );
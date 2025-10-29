<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'posicaopedidos';
$campoChave = 'codposicaopedido';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}( 
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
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
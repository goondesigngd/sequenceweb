<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'chequesparcelasorcamentos';
$campoChave = 'codchequeparcelaorcamento';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 				INTEGER NOT NULL PRIMARY KEY,
			codparcelaorcamento			INTEGER NULL,
			codbanco					INTEGER NULL,
			numeroparcela				SMALLINT NULL,
			titular						CHARACTER VARYING(100) NULL,
			agencia						CHARACTER VARYING(50) NULL,
			conta						CHARACTER VARYING(50) NULL,
			previsaocomp				DATE NULL,
			numerocheque				CHARACTER VARYING(50) NULL,
			valor						DOUBLE PRECISION NULL,
			reciclar					BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );
		
$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);
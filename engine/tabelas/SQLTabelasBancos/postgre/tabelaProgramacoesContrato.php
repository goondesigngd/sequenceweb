<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'programacoescontratos';
$campoChave = 'codprogramacaocontrato';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)} (
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codcontrato 		INTEGER NULL,
			codcolaborador 		INTEGER NULL,
			tipoprogramacao		SMALLINT NULL,
			datavencimento		DATE NULL,
			datacompra			DATE NULL,
			dataentrega			DATE NULL,
			datamontagem		DATE NULL,
			situacao			SMALLINT NULL,			
			solicitante	 		CHARACTER VARYING(100) NULL,
			observacoes	 		TEXT NULL,
			reciclar			BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

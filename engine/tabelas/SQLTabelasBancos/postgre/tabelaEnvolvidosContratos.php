<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'envolvidoscontratos';
$campoChave = 'codenvolvidocontrato';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codcontrato 		INTEGER NULL,
			codcolaborador 		INTEGER NULL,
			valorbasecomissao	DOUBLE PRECISION NULL,
			valorcomissao		DOUBLE PRECISION NULL,
			perccomissao		DOUBLE PRECISION NULL,
			responsavel			BOOLEAN NULL DEFAULT false,
			descricao	 		TEXT NULL,
			reciclar			BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);
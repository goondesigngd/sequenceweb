<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'seriesnotas';
$campoChave = 'codserienota';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			numserie      			CHARACTER VARYING(10) NULL,
			codloja 			    INTEGER NULL,
			tipo 			        SMALLINT NOT NULL DEFAULT 1,			
			lotede			        INTEGER NULL,
			loteate                 INTEGER NULL,
		    proximanota             INTEGER NULL,
		    inativar                BOOLEAN NOT NULL DEFAULT false,	
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas("  
        ALTER TABLE {$obQuery->getSchema($nomeTabela)}
        ADD COLUMN modelonf CHARACTER VARYING(10) NULL ");

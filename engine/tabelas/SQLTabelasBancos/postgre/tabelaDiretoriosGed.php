<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'diretoriosged';
$campoChave = 'coddiretorioged';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave		INTEGER NOT NULL PRIMARY KEY,
			coddiretoriopai	INTEGER NULL,
			nome			CHARACTER VARYING NULL, 
			inativar		BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "diretoriosged", "coddiretoriopai", "coddiretorioged", "RESTRICT", "RESTRICT", $obQuery);
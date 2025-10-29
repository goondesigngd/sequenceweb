<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'certificados';
$campoChave = 'codcertificado';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja	 		INTEGER NULL,
			descricao	 	CHARACTER VARYING NULL,
			tipocert	 	SMALLINT NULL DEFAULT 1,
			tipoarmazenamento SMALLINT NULL DEFAULT 1,
			pin	 			CHARACTER VARYING NULL,
			path	 		CHARACTER VARYING NULL,
			certname		CHARACTER VARYING NULL,
			datavalidade    DATE NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

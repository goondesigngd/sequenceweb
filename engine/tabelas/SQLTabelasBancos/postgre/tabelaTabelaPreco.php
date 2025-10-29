<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'tabelasprecos';
$campoChave = 'codtabelapreco';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codloja      			INTEGER NULL,
			codusuario      		INTEGER NULL,
			datainicial				DATE NULL,
			horainicial				TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			datafinal				DATE NULL,
			horafinal				TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			descricao				CHARACTER VARYING(250) NULL,
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT","RESTRICT",$obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "RESTRICT","RESTRICT",$obQuery);


$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codloja", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codusuario", $obQuery);
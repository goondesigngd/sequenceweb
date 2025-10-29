<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'movimentosepi';
$campoChave = 'codmovimentoepi';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja			INTEGER NULL,
			codcliente		INTEGER NULL,
			codfuncionario	INTEGER NULL,
			tipomovimento	SMALLINT NULL,
			datamovimento	DATE NULL,
			horamovimento	TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			datarecibo	DATE NULL,
			horarecibo	TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			datacomprovante	DATE NULL,
			horacomprovante	TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcliente", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "funcionarios", "codfuncionario", "codfuncionario", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN dataentrega DATE NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN horaentrega TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00' ");

inputDadosIniciaisPG(" UPDATE {$obQuery->getSchema($nomeTabela)} SET dataentrega = datacomprovante, horaentrega = horacomprovante WHERE dataentrega IS NULL ");
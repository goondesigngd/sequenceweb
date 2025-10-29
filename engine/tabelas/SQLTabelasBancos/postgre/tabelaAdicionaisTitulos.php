<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'adicionaistitulos';
//procedimentos de entrada ou saida
$campoChave = 'codadicionaltitulo';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codcontapagar        INTEGER NULL,
			codcontareceber      INTEGER NULL,
            codplanocontacredito    INTEGER NULL,
            codplanocontadebito     INTEGER NULL,
            data                    DATE NULL,
            descricao               CHARACTER VARYING(250) NULL,
			valor	                DOUBLE PRECISION NULL,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "contaspagar", "codcontapagar", "codcontapagar", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "contasreceber", "codcontareceber", "codcontareceber", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "planocontas", "codplanocontacredito", "codplanoconta", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "planocontas", "codplanocontadebito", "codplanoconta", "RESTRICT", "RESTRICT", $obQuery);

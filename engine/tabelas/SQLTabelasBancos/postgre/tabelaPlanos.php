<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'planos';
$campoChave = 'codplano';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codpacote			INTEGER NULL,
			codperiodicidade	INTEGER NULL,
			descricao			CHARACTER VARYING NULL,
			valor				DOUBLE PRECISION NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "pacotes", "codpacote", "codpacote", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "periodicidades", "codperiodicidade", "codperiodicidade", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codloja INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN observacoes TEXT NULL ");
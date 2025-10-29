<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'concessoespermissoesmarketplace';
$campoChave = 'codconcessaopermissaomarketplace';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave				INTEGER NOT NULL PRIMARY KEY,
			codpermissaomarketplace	INTEGER NULL,
			codgatewaymarketplace	INTEGER NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "permissoesmarketplace", "codpermissaomarketplace", "codpermissaomarketplace", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "gatewaymarketplace", "codgatewaymarketplace", "codgatewaymarketplace", "CASCADE", "CASCADE", $obQuery);
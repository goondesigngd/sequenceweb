<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'relacaodashboarddados';
$campoChave = 'codrelacaodashboarddado';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			coddashboard		INTEGER NULL,
			coddadodashboard	INTEGER NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "dashboards", "coddashboard", "coddashboard", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "dadosdashboard", "coddadodashboard", "coddadodashboard", "CASCADE", "CASCADE", $obQuery);

if (count(sqlExecute("SELECT * FROM {$obQuery->getSchema($nomeTabela)} ")) === 0) {
	
	inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codrelacaodashboarddado, coddashboard, coddadodashboard)
			VALUES
			(null, 1, 1),
			(null, 1, 2),
			(null, 1, 3),
			(null, 1, 4),
			(null, 1, 5),
			(null, 1, 6),
			(null, 1, 7),
			(null, 1, 8),
			(null, 1, 9),
			(null, 1, 10),
			(null, 1, 11),
			(null, 1, 12),
			(null, 1, 13),
			(null, 1, 14),
			(null, 1, 15),
			(null, 1, 16)
	");

}
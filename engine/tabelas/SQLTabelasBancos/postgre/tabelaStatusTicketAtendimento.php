<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'statusticketsatendimento';
$campoChave = 'codstatusticketatendimento';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave				INTEGER NOT NULL PRIMARY KEY,
			descricao				CHARACTER VARYING NULL, 
			inativar				BOOLEAN NOT NULL DEFAULT false 
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN color CHARACTER VARYING NULL ");

if (count(sqlExecute(" SELECT * FROM {$obQuery->getSchema($nomeTabela)} WHERE codstatusticketatendimento = 1 ")) === 0) {
	inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codstatusticketatendimento, descricao, color) VALUES (1, 'Aberto', '0000FF') ");
}

if (count(sqlExecute(" SELECT * FROM {$obQuery->getSchema($nomeTabela)} WHERE codstatusticketatendimento = 2 ")) === 0) {
	inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codstatusticketatendimento, descricao, color) VALUES (2, 'Aguardando suporte', 'FFFF00') ");
}

if (count(sqlExecute(" SELECT * FROM {$obQuery->getSchema($nomeTabela)} WHERE codstatusticketatendimento = 3 ")) === 0) {
	inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codstatusticketatendimento, descricao, color) VALUES (3, 'Aguardando cliente', 'FF8000') ");
}

if (count(sqlExecute(" SELECT * FROM {$obQuery->getSchema($nomeTabela)} WHERE codstatusticketatendimento = 4 ")) === 0) {
	inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codstatusticketatendimento, descricao, color) VALUES (4, 'Concluído', '00FF00') ");
}

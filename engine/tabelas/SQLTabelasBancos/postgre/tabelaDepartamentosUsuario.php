<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'departamentosusuario';
$campoChave = 'coddepartamentousuario';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave	INTEGER NOT NULL PRIMARY KEY,
			descricao	CHARACTER VARYING NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN inativar BOOLEAN NOT NULL DEFAULT false ");

if ($sqlCriaTabela) {
	
	inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} ($campoChave, descricao)
			VALUES 
			(1, 'Administrativo'),
			(2, 'Marketing') 
	");

}
<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'adicionaisorcamentopainelenergia';
$campoChave = 'codadicionalorcamentopainelenergia';

// $sqlInsert = ( boolean ) criaTabelas("
// 			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
// 			$campoChave					INTEGER NOT NULL PRIMARY KEY,
// 			codorcamentopainelenergia	INTEGER NULL,
// 			codproduto					INTEGER NULL,
// 			valortotal					DOUBLE PRECISION NULL
// 			)
// 			WITH (
// 			  OIDS=FALSE
// 			);
// 			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
// 	");

// $sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
// $sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// $sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "orcamentospaineisenergia", "codorcamentopainelenergia", "codorcamentopainelenergia", "CASCADE", "CASCADE", $obQuery);
// $sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) criaTabelas(" DROP TABLE IF EXISTS {$obQuery->getSchema($nomeTabela)} ");

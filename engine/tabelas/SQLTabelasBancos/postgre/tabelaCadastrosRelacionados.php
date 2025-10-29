<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'cadadastrosrelacionados';
$campoChave = 'codcadastrorelacionado';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codcadastro 			INTEGER NULL,
			codrelacionado 			INTEGER NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codrelacionado", "codcadastro", "CASCADE", "CASCADE", $obQuery);

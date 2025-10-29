<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'horariosfornecedor';
$campoChave = 'codhorariofornecedor';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave     		INTEGER NOT NULL PRIMARY KEY,
			codfornecedor           INTEGER NOT NULL,
			diasemana               SMALLINT NULL,
			horarioinicial          TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			horariofinal            TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			inativar				BOOLEAN NOT NULL DEFAULT false 
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "CASCADE", "CASCADE", $obQuery);
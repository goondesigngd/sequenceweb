<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'eventospesquisas';
$campoChave = 'codeventospesquisa';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codinterno      CHARACTER VARYING(100) NULL,
			nome	 		CHARACTER VARYING(100) NULL,
			email			TEXT NULL,
			codpesquisa 	INTEGER NULL,
			dataenvio		DATE NULL,
			datainteracao   DATE NULL,
			tipoevento		SMALLINT NULL,
			dataprevisao	DATE NULL,
			inativar	 	BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");


$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "pesquisas", "codpesquisa", "codpesquisa", "RESTRICT", "RESTRICT", $obQuery);

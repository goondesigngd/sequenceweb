<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'lotesproducao';
$campoChave = 'codloteproducao';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
				$campoChave 	  		INTEGER NOT NULL PRIMARY KEY,
				codordemproducao   		INTEGER NULL,
				numerolote 				CHARACTER VARYING NULL,
				datacriacao				DATE NULL,
				horacriacao				TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
				observacoes				TEXT NULL
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "ordensproducao", "codordemproducao", "codordemproducao", "CASCADE", "CASCADE", $obQuery);
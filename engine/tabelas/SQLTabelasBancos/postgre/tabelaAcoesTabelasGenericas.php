<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'acoestabelasgenericas';
$campoChave = 'codacaotabelagenerica';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codtabelagenerica       INTEGER NOT NULL,
			descricao               CHARACTER VARYING,
            comando                 TEXT NULL,
			localacao               SMALLINT NULL,
            funcaoacao              SMALLINT NULL,
            ordem                   SMALLINT NOT NULL DEFAULT 1,
            datacriacao             DATE NOT NULL default current_date,
            dataalteracao           DATE NULL,
			inativar				BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "tabelasgenericas", "codtabelagenerica", "codtabelagenerica", "CASCADE", "CASCADE", $obQuery);

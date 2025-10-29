<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'avaliacoespublicacoes';
$campoChave = 'codavaliacaopublicacao';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			    $campoChave 	INTEGER NOT NULL PRIMARY KEY,
          codpublicacao INTEGER NULL,
          avaliacao		  SMALLINT NULL,
          avaliador	    CHARACTER VARYING (200),
          dataavaliacao DATE NULL,
          horaavaliacao TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
          inativar	 	  BOOLEAN NOT NULL DEFAULT false,
          reciclar		  BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codloja INTEGER NULL
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "publicacoes", "codpublicacao", "codpublicacao", "RESTRICT", "RESTRICT", $obQuery);

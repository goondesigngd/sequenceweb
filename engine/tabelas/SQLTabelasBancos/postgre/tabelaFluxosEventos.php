<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'fluxoseventos';
$campoChave = 'codfluxoevento';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	  INTEGER NOT NULL PRIMARY KEY,
			codevento	 	  INTEGER NULL,
			codtabelagenerica INTEGER NULL,
			permitemultiplos  BOOLEAN NOT NULL DEFAULT FALSE,
			inativar		  BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "eventos", "codevento", "codevento", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas("
        ALTER TABLE {$obQuery->getSchema($nomeTabela)}
        ADD COLUMN registrominimo SMALLINT NOT NULL DEFAULT 1
    ");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN registromaximo SMALLINT NOT NULL DEFAULT 10
");

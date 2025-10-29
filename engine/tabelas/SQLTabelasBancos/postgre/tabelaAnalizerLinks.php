<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'analizerlinks';
//$campoChave = 'codanalizerlink';
//$campoChave 	INTEGER NOT NULL PRIMARY KEY,
$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			ip	 		    CHARACTER VARYING(50) NULL,
			linkfrom	 	TEXT NULL,
			linkto	 		TEXT NULL,
			data		    date NULL,
			hora            TIME WITHOUT TIME ZONE NULL,
			source          CHARACTER VARYING(50) NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

//$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
//$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
//$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "linksanalizing", "codlinkanalizing", "codlinkanalizing", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codlinkanalizing INTEGER NULL
            ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN reciclar BOOLEAN NOT NULL DEFAULT true
            ");

$sqlInsert = ( boolean ) criaTabelas("
 			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 			ADD COLUMN codpublicacao INTEGER NULL
 ");

$sqlInsert = ( boolean ) criaTabelas("
 			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 			ADD COLUMN codproduto INTEGER NULL
 ");

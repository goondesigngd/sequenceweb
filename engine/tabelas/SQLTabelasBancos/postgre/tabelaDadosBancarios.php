<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'dadosbancarios';
$campoChave = 'coddadobancario';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codbanco		INTEGER NULL,
			tipoconta		SMALLINT NULL,
			agencia			CHARACTER VARYING(50) NULL,
			numeroconta		CHARACTER VARYING(50) NULL,
			dataabertura	DATE NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "bancos", "codbanco", "codbanco", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD COLUMN carteira CHARACTER VARYING(10) NULL,
		ADD COLUMN tabela CHARACTER VARYING(5) NULL,
		ADD COLUMN instrucoes TEXT NULL,
		ADD COLUMN extencao CHARACTER VARYING(10) NULL
	");

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD COLUMN dv CHARACTER VARYING(2) NULL
	");

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD COLUMN dvagencia CHARACTER VARYING(2) NULL
	");
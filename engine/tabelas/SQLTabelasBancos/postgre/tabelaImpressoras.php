<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'impressoras';
$campoChave = 'codimpressora';

$sqlInsert = ( boolean ) criaTabelas ( "
            CREATE TABLE {$obQuery->getSchema($nomeTabela)}(    
			$campoChave 	 INTEGER NOT NULL PRIMARY KEY,
			tipo			 SMALLINT NULL,
			modelo			 SMALLINT NULL,
			descricao	 	 CHARACTER VARYING(100) NULL,
			ipmicro 		 CHARACTER VARYING(20) NULL,
			portaserial		 CHARACTER VARYING(10) NULL,
			compartilhamento CHARACTER VARYING(100) NULL,
			inativar		 BOOLEAN NOT NULL DEFAULT false,	
			reciclar		 BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);
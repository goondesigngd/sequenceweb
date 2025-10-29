<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'documentosimpressoes';
$campoChave = 'coddocumentoimpressao';

$sqlCriaTabela = ( boolean ) criaTabelas ( "	
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codloja 			INTEGER NULL,
			modulo 				SMALLINT NULL,
			titulo	 			CHARACTER VARYING(100) NULL,
			corpodocumento	 	TEXT NULL,
			inativar			BOOLEAN NOT NULL DEFAULT false,
			reciclar			BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );
		
$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

/* FUTURAMENTE CRIAR O BANCO COM UMA MODELO PADRAO.
	if($sqlCriaTabela){		
		inputDadosIniciaisPG("
		");			
	}
	*/

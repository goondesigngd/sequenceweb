<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'itensambientespedidos';
$campoChave = 'coditemambiente';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			item	 		SMALLINT NULL,
			codambientepedido INTEGER NULL,
			codproduto		INTEGER NULL,
			quantidade		DOUBLE PRECISION NULL,
			dimenssao		CHARACTER VARYING(50) NULL,
			altura			DOUBLE PRECISION NULL,
			largura			DOUBLE PRECISION NULL,
			profundidade	DOUBLE PRECISION NULL,
			valorunitario	DOUBLE PRECISION NULL,
			valortotal		DOUBLE PRECISION NULL,		
			reciclar		BOOLEAN NOT NULL DEFAULT true		
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

		
$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);
<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'materiaisprodutoordemproducao';
$campoChave = 'codmaterialprodutoordemproducao';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}( 
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codprodutoordemproducao	INTEGER NULL,
			codproduto 				INTEGER NULL,
			descricao		 		CHARACTER VARYING NULL,
			observacoes          	TEXT NULL,
			quantidade 				DOUBLE PRECISION NULL
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "produtosordemproducao", "codprodutoordemproducao", "codprodutoordemproducao", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codprodutoordemproducao", $obQuery);
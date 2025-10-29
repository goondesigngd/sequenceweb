<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtosordemproducao';
$campoChave = 'codprodutoordemproducao';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}( 
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codproduto 				INTEGER NULL,
			codordemproducao		INTEGER NULL,
			descricaoauxiliar 		CHARACTER VARYING NULL,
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
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "ordensproducao", "codordemproducao", "codordemproducao", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codordemproducao", $obQuery);
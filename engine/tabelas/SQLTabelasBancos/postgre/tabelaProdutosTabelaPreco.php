<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtostabelasprecos';
$campoChave = 'codprodutotabelapreco';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codloja      			INTEGER NULL,
			codusuario      		INTEGER NULL,
			codtabelapreco			INTEGER NULL,
			codproduto      		INTEGER NULL,
			precovenda				DOUBLE PRECISION NULL,
			percdesconto			DOUBLE PRECISION NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT","RESTRICT",$obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "RESTRICT","RESTRICT",$obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT","RESTRICT",$obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "tabelasprecos", "codtabelapreco", "codtabelapreco", "CASCADE","CASCADE",$obQuery);


$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codloja", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codusuario", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codtabelapreco", $obQuery);
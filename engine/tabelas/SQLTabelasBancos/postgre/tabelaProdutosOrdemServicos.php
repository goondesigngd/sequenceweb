<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtosordemservicos';
$campoChave = 'codprodutoordemservico';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}( 
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codordemservico  		INTEGER NULL,
			item					INTEGER NULL,
			codproduto 				INTEGER NULL,
			codcolaborador 			INTEGER NULL,
			quantidade 				DOUBLE PRECISION NULL,
			valorunitario			DOUBLE PRECISION NULL,
			valortotal 				DOUBLE PRECISION NULL,
			percdesconto 			DOUBLE PRECISION NULL,
			valordesconto 			DOUBLE PRECISION NULL,
			valortotalcomdesconto 	DOUBLE PRECISION NULL,
			descricaoauxiliar 		CHARACTER VARYING(100) NULL,
			descricaocomplementar 	TEXT NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "ordemservicos", "codordemservico", "codordemservico", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codcolaborador", "codfornecedor", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codordemservico", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);

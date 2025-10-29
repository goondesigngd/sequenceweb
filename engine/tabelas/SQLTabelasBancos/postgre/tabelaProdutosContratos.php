<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'produtoscontratos';
$campoChave = 'codprodutocontrato';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)} (
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codproduto 				INTEGER NULL,
			codcontrato 			INTEGER NULL,
			codfornecedor 			INTEGER NULL,
			quantidade 				DOUBLE PRECISION NULL,
			valorunitario			DOUBLE PRECISION NULL,
			valortotal 				DOUBLE PRECISION NULL,
			percdesconto 			DOUBLE PRECISION NULL,
			valordesconto 			DOUBLE PRECISION NULL,
			valortotalcomdesconto 	DOUBLE PRECISION NULL,
			posicao					SMALLINT NULL,
			incluso					BOOLEAN NOT NULL DEFAULT TRUE,
			descricaoauxiliar 		CHARACTER VARYING(100) NULL,
			descricaocomplementar 	TEXT NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);
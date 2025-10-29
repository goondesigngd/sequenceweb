<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'itensfavoritos';
$campoChave = 'coditenfavorito';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}( 
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			identifiernumber 		CHARACTER VARYING(200) NULL,
			codproduto 				INTEGER NULL,
			quantidade 				DOUBLE PRECISION NULL,
			descricao 				CHARACTER VARYING(250) NULL,
			referencia 				CHARACTER VARYING(50) NULL,
			datainclusao    		DATE NULL,
			horainclusao 			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			ip 						CHARACTER VARYING(50) NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codpedidovenda", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);

<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'linksanalizing';
$campoChave = 'codlinkanalizing';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codloja                 INTEGER NULL,
			codcliente              INTEGER NULL,
			titulo	      			CHARACTER VARYING NULL,
			linkto                  TEXT NULL,
            emailnotificacao        CHARACTER VARYING NULL,
            enviaemail              BOOLEAN NOT NULL DEFAULT false,
			datacriacao             DATE NULL,
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );
		

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT","RESTRICT",$obQuery);


// cria o index da tabela
//$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);
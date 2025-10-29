<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'paginasusuarios';
$campoChave = 'codpaginausuario';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
            codusuario      INTEGER NOT NULL,
            codpagina       INTEGER NOT NULL,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "paginas", "codpagina", "codpagina", "RESTRICT", "RESTRICT", $obQuery);

<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'centroacessosusuarios';
$campoChave = 'codcentroacessousuario';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codusuario       		INTEGER NOT NULL,
			hash	      			CHARACTER VARYING NULL,
			ipacesso	      		CHARACTER VARYING NULL,
			dispositivo	      		CHARACTER VARYING NULL,
			dataacesso    		    DATE NULL,
			horaacesso 				TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			inativar 				BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "CASCADE", "CASCADE", $obQuery);

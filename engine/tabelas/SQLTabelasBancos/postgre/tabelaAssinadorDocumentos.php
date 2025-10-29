<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'assinadordocumentos';
$campoChave = 'id';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		CHARACTER VARYING NOT NULL PRIMARY KEY,
			datacriacao    		DATE NULL,
			horacriacao			TIME WITHOUT TIME ZONE NULL,
			codfileoriginal     INTEGER NULL,
			codfileassinado     INTEGER NULL,
			descricao	 		CHARACTER VARYING NULL,
			modulo	 			CHARACTER VARYING NULL,
			codmodulo			INTEGER NULL,
			protocolo	 		CHARACTER VARYING NULL,
			mensagem	 		TEXT NULL,
			estrutura			TEXT NULL,
			dataconfirmacao    	DATE NULL,
			horaconfirmacao		TIME WITHOUT TIME ZONE NULL,
			codusuario			INTEGER NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "files", "codfile", "codfileoriginal", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "files", "codfile", "codfileassinado", "RESTRICT", "RESTRICT", $obQuery);

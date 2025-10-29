<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'auditoria';
$campoChave = 'id';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}( 
			$campoChave 	CHARACTER VARYING NOT NULL PRIMARY KEY,
			codusuario	 	SMALLINT NULL,
			contexto		CHARACTER VARYING NULL,
			operacao		CHARACTER VARYING NULL,
			informacao		TEXT NULL,
			dataoperacao    DATE NULL,
			horaoperacao    TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");


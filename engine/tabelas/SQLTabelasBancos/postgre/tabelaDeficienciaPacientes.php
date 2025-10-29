<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'deficienciapacientes';
$campoChave = 'coddeficienciapaciente';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

if (count(sqlExecute("SELECT * FROM {$obQuery->getSchema($nomeTabela)} ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} ({$campoChave}, descricao)
			VALUES
			(null, 'Auditiva'),
			(null, 'Visual'),
			(null, 'Paraplegia'),
			(null, 'Paraparesia'),
			(null, 'Monoplegia'),
			(null, 'Tetraplegia'),
			(null, 'Ostomia'),
			(null, 'Mental')
	");

}

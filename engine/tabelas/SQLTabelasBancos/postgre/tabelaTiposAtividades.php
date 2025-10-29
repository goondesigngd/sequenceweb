<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'tiposatividades';
$campoChave = 'codtipoatividade';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			descricao	 		CHARACTER VARYING NULL,
			inativar			BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

if ($sqlCriaTabela) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} ({$campoChave}, descricao)
			VALUES
			(null, 'Tarefa'),
			(null, 'Telefonar'),
			(null, 'Enviar E-mail'),
			(null, 'Compromisso'),
			(null, 'Visitar'),
			(null, 'Agendar')
	");

}

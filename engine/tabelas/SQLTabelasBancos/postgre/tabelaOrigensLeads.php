<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'origensleads';
$campoChave = 'codorigemlead';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);


if ($sqlCriaTabela) {
	inputDadosIniciaisPG (" 
			INSERT INTO {$obQuery->getSchema($nomeTabela)}(
			{$campoChave}, 
			descricao, 
			reciclar
			)VALUES
			(null,'Parceiro',false),
			(null,'Indicação de Amigo',false),
			(null,'Feiras e Eventos',false),
			(null,'Rede Social',false),
			(null,'Web Site',false), 
			(null,'Insight',false) " );
}
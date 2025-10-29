<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'indicacoes';
$campoChave = 'codindicacao';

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
	inputDadosIniciaisPG ( "
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao, reciclar)
			VALUES ('Indicacao de Amigos',false),
				   ('vitrine',false),
				   ('Midia impressa',false),
				   ('Outdoores',false),
				   ('Sites/Blogs/Internet',false),
				   ('Propaganda de TV',false),
				   ('Propaganda de Rádio',false),
				   ('Apartamentos decorados',false),
				   ('Ja e cliente',false),
				   ('Indicacao de Arquitetos',false),
				   ('Indicacao de Projetistas ',false),	
				   ('Feiras e Eventos',false)			   
		" );
}
<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'departamentosticketatendimento';
$campoChave = 'coddepartamentoticketatendimento';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave				INTEGER NOT NULL PRIMARY KEY,
			coddepartamentousuario	INTEGER NULL,
			descricao				CHARACTER VARYING NULL, 
			inativar				BOOLEAN NOT NULL DEFAULT false 
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "departamentosusuario", "coddepartamentousuario", "coddepartamentousuario", "RESTRICT", "RESTRICT", $obQuery);


// cadastra uma nova loja, e vincula ao codigo no foca;
if ($sqlCriaTabela) {


	inputDadosIniciaisPG ( "					
				INSERT INTO {$obQuery->getSchema($nomeTabela)}(
				coddepartamentoticketatendimento,
            	coddepartamentousuario,
            	descricao,
            	reciclar
				)VALUES(	
				null,
            	1,
            	'Suporte',
            	false
            	);
			");
}
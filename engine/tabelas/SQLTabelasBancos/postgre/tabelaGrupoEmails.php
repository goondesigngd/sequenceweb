<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'grupoemails';
$campoChave = 'codgrupoemail';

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
				INSERT INTO {$obQuery->getSchema($nomeTabela)}(
            	codgrupoemail, 
            	descricao, 
            	reciclar
            	)VALUES
            	(null,'Visitantes',false),
            	(null,'Internos',false),
            	(null,'Outros',false)
            	" );
}
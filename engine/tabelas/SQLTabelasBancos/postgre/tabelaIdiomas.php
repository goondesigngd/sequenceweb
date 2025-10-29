<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'idiomas';
$campoChave = 'codidioma';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
			sigla	 		CHARACTER VARYING(5) NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);



// cria registros padrões
if ($sqlCriaTabela) {
	inputDadosIniciaisPG("					
				INSERT INTO {$obQuery->getSchema($nomeTabela)}(
            	codidioma, 
            	descricao,
            	sigla, 
				reciclar)
				VALUES
            	(null,'Portugues Brasil','pt',false)
	");
	
	// (null,'Ingles','en',false),
	// (null,'Espanhol','es',false)
}
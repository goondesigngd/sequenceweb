<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'gruposambientes';
$campoChave = 'codgrupoambiente';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)} (
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING(100) NULL,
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

if ($sqlCriaTabela) {
	inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codgrupoambiente, descricao,reciclar)
			VALUES (1000, 'Cozinhas',false),				  
				   (1001, 'Dormitorios',false),
				   (1002, 'Banheiros',false),
				   (1003, 'Salas',false),
				   (1004, 'Escritorios',false),
				   (1005, 'Areas de Servico',false)
		");
}

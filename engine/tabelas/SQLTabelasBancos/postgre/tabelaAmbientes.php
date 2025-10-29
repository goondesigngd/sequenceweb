<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'ambientes';
$campoChave = 'codambiente';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codgrupoambiente INTEGER NULL,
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
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codgrupoambiente, descricao, reciclar)
			VALUES (1000, 'Cozinha',false),
				   (1000, 'Cozinha Industrial',false),
				   (1000, 'Cozinha Externa',false),
				   (1000, 'Copa',false),
				   (1001, 'Dormitorio',false),
				   (1001, 'Dormitorio Casal',false),
				   (1001, 'Dormitorio Solteiro',false),
				   (1001, 'Dormitorio Infantil',false),
				   (1001, 'Closet',false),
				   (1001, 'Bercario',false),
				   (1002, 'Banheiros',false),
				   (1002, 'Fraldario',false),
				   (1002, 'Banheiro Social',false),
				   (1002, 'Suite',false),				   
			   	   (1002, 'Loft',false),		
				   (1003, 'Sala ',false),
				   (1003, 'Home',false),				   	   		   
				   (1003, 'Sala Jantar',false),
			   	   (1003, 'Sala Star',false),
				   (1003, 'Bar',false),
				   (1003, 'Adega',false),
				   (1003, 'Bistro',false),
				   (1003, 'Hall',false),
				   (1003, 'Recepcao',false),
				   (1004, 'Escritorio',false),
				   (1004, 'Home Office',false),
				   (1004, 'Sala Reuniao',false),
				   (1004, 'Biblioteca',false),
				   (1004, 'Consultorio',false),
				   (1005, 'Area de Servico',false)
		");
}

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "gruposambientes", "codgrupoambiente", "codgrupoambiente", "RESTRICT", "RESTRICT", $obQuery);

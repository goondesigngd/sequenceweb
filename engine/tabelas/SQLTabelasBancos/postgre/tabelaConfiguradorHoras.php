<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'configuradorhoras';
$campoChave = 'codconfhora';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codcolaborador	INTEGER NULL,
			codevento		INTEGER NULL,
			diasemana		SMALLINT NULL,
			entrada1		TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			saida1			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			entrada2		TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			saida2			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			totalminuto 	DOUBLE PRECISION NULL,
			totalhora		DOUBLE PRECISION NULL,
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

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}  
		ADD CONSTRAINT configuradorhoras_codcolaborador_fkey FOREIGN KEY (codcolaborador)
		REFERENCES {$obQuery->getSchema('fornecedores')} (codfornecedor) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}  
		ADD CONSTRAINT configuradorhoras_codevento_fkey FOREIGN KEY (codevento)
		REFERENCES {$obQuery->getSchema('eventosbancohoras')} (codevento) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");
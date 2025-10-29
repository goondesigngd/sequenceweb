<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'condicoesfinanceiras';
$campoChave = 'codcondicaofinanceira';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codfinanceira 	INTEGER NULL, 
			parcela	 		SMALLINT NULL,
			tipopercentual	SMALLINT NULL,
			percentual		DOUBLE PRECISION NULL,
			coeficiente		DOUBLE PRECISION NULL,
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

$sqlInsert = ( boolean ) criaTabelas ( "
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD COLUMN prazo SMALLINT NULL
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD COLUMN retencao DOUBLE PRECISION NULL
	" );


$sqlInsert = ( boolean ) criaTabelas ( "
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD COLUMN descricao CHARACTER VARYING NULL
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD COLUMN visivelapi BOOLEAN NOT NULL DEFAULT false 
	" );
<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'imagensambientesprojetos';
$campoChave = 'codimagemambienteprojeto';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}( 
			$campoChave 	   INTEGER NOT NULL PRIMARY KEY,
			codambienteprojeto INTEGER NULL,
			descricao	 		CHARACTER VARYING(100) NULL,
			imagem 				CHARACTER VARYING(250) NULL,
			reciclar		   BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}  OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT imagensambientesprojetos_codambienteprojeto_fkey FOREIGN KEY (codambienteprojeto)
		REFERENCES ambientesprojetos (codambienteprojeto) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );
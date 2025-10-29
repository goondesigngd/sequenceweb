<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'itensmedidaambprojeto';
$campoChave = 'coditenmedidaambprojeto';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
            CREATE TABLE {$obQuery->getSchema($nomeTabela)}(   
			$campoChave 	   INTEGER NOT NULL PRIMARY KEY,
			codambienteprojeto INTEGER NULL,
			codobjetomedida		INTEGER NULL,
			quantidade 			DOUBLE PRECISION NULL,
			reciclar		   BOOLEAN NOT NULL DEFAULT true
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
		ADD CONSTRAINT itensmedidaambprojeto_codobjetomedida_fkey FOREIGN KEY (codobjetomedida)
		REFERENCES objetosmedidaambientes (codobjetomedida) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT itensmedidaambprojeto_codambienteprojeto_fkey FOREIGN KEY (codambienteprojeto)
		REFERENCES ambientesprojetos (codambienteprojeto) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );
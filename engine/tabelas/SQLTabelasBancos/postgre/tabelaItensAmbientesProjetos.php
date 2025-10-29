<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'itensambientesprojetos';
$campoChave = 'coditemambiente';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)} (
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			item	 		SMALLINT NULL,
			codambienteprojeto INTEGER NULL,
			codproduto		INTEGER NULL,
			quantidade		DOUBLE PRECISION NULL,
			dimenssao		CHARACTER VARYING(50) NULL,
			altura			DOUBLE PRECISION NULL,
			largura			DOUBLE PRECISION NULL,
			profundidade	DOUBLE PRECISION NULL,
			valorunitario	DOUBLE PRECISION NULL,
			valortotal		DOUBLE PRECISION NULL,		
			reciclar		BOOLEAN NOT NULL DEFAULT true		
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}  OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_codambienteprojeto
		ON {$obQuery->getSchema($nomeTabela)} (codambienteprojeto); 
" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT {$obQuery->getSchema($nomeTabela)}_codproduto_fkey FOREIGN KEY (codproduto)
		REFERENCES {$obQuery->getSchema('produtos')} (codproduto) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT ");
<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'lancamentoshoras';
$campoChave = 'codlanchora';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
            CREATE TABLE {$obQuery->getSchema($nomeTabela)}(    
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codcolaborador	INTEGER NULL,
			codevento		INTEGER NULL,
			datalancamento	DATE NULL,
			diasemana		SMALLINT NULL,
			entrada1		TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			saida1			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			entrada2		TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			saida2			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			totalminuto 	DOUBLE PRECISION NULL,
			totalhora		DOUBLE PRECISION NULL,
			mes				SMALLINT NULL,
			ano				SMALLINT NULL,
			observacao		TEXT NULL,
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
		ADD CONSTRAINT lancamentoshoras_codcolaborador_fkey FOREIGN KEY (codcolaborador)
		REFERENCES fornecedores (codfornecedor) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN movimentabanco BOOLEAN NULL DEFAULT false;
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE $nomeTabela 
		ADD CONSTRAINT lancamentoshoras_codevento_fkey FOREIGN KEY (codevento)
		REFERENCES eventosbancohoras (codevento) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );
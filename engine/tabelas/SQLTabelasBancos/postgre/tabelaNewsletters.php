<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'newsletters';
$campoChave = 'codnewsletter';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			assunto	 		CHARACTER VARYING NULL,
			emailremetente	CHARACTER VARYING NULL,
			nomeremetente	CHARACTER VARYING NULL,
			linkimagem	 	TEXT NULL,
			codloja			INTEGER NULL,
			imagepath 		CHARACTER VARYING NULL,
			tipo			SMALLINT NULL,
			datacriacao  	DATE NULL,
			dataenvio    	DATE NULL,
			datatermino    	DATE NULL,
			texto 			TEXT NULL,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN dataagenda date NULL ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN agenda BOOLEAN NOT NULL DEFAULT false ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codpublicacao INTEGER NULL ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codgrupoemail INTEGER NULL ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codpagina INTEGER NULL ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN modeloenviado TEXT NULL ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN coddiretivaconversao INTEGER NULL ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN prioridade SMALLINT DEFAULT 3 ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN emailresposta CHARACTER VARYING NULL ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN inativar	BOOLEAN NOT NULL DEFAULT false ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horaagenda TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00' ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ALTER COLUMN horaagenda DROP NOT NULL");


//Estatísticas
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN totalemails INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN totalvisto INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN totalenviado INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN totalpendente INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN totaldescadastrado INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN totalacessolink INTEGER NULL ");


<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'notificacoes';
$campoChave = 'codnotificacao';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codloja					INTEGER NULL,
			codpagina				INTEGER NULL,
			titulo	 				CHARACTER VARYING NULL,
			mensagem	 			TEXT NULL,
			url	 					TEXT NULL,
			icon	 				CHARACTER VARYING NULL,
			dataenvio	 			DATE NULL,
			horaenvio 				TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			dataagenda	 			DATE NULL,
			horaagenda 				TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			subject					CHARACTER VARYING NULL,
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "paginas", "codpagina", "codpagina", "RESTRICT", "RESTRICT", $obQuery);

//
$sqlInsert = (boolean) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD COLUMN codpushsubscription  INTEGER NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "notificacoes", "codpushsubscription", "codpushsubscription", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD COLUMN destino SMALLINT NULL
 ");

$sqlInsert = (boolean) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD COLUMN hashcontrol CHARACTER VARYING NULL
 ");

//
$sqlInsert = (boolean) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD COLUMN channel SMALLINT DEFAULT 1
 ");

//
$sqlInsert = (boolean) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD COLUMN emailnotificationto CHARACTER VARYING NULL
 ");

$sqlInsert = (boolean) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD COLUMN datatermino DATE NULL
 ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN prioridade SMALLINT DEFAULT 3 ");

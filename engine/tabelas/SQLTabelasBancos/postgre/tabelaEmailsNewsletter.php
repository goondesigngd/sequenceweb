<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'emailsnewsletters';
$campoChave = 'codemailnewsletter';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codemail	 	INTEGER NULL,
			codnewsletter	INTEGER NULL,
			status			SMALLINT NULL DEFAULT 1,
			ativo	 		BOOLEAN NOT NULL DEFAULT true,
			descadastro		BOOLEAN NOT NULL DEFAULT false,
			confirmacao		BOOLEAN NOT NULL DEFAULT false,
			dataconfirmacao DATE NULL,
			horaconfirmacao TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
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
	ADD CONSTRAINT emailsnewsletters_codemail_fkey FOREIGN KEY (codemail)
	REFERENCES {$obQuery->getSchema('emails')} (codemail) MATCH SIMPLE
	ON UPDATE RESTRICT ON DELETE RESTRICT
");

// detela os registros sem referencias
$sqlInsert = (boolean) criaTabelas("
	DELETE FROM {$obQuery->getSchema('emailsnewsletters')} WHERE codnewsletter NOT IN (
	SELECT codnewsletter FROM {$obQuery->getSchema('newsletters')}  GROUP BY codnewsletter);
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD CONSTRAINT emailsnewsletters_codnewsletter_fkey FOREIGN KEY (codnewsletter)
	REFERENCES {$obQuery->getSchema('newsletters')} (codnewsletter) MATCH SIMPLE
	ON UPDATE RESTRICT ON DELETE CASCADE;
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN dataenvio DATE NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN mensagem text NULL
    ");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horaenvio TIME WITHOUT TIME ZONE NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN hash  CHARACTER VARYING NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN datainsert DATE NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN dataacessolink DATE NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horaacessolink TIME WITHOUT TIME ZONE NULL
	");

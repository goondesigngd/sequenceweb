<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'emails';
$campoChave = 'codemail';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codgrupoemail 	INTEGER NULL,
			descricao	 	CHARACTER VARYING(100) NULL,
			email			CHARACTER VARYING(100) NULL,
			status			SMALLINT NULL,
			inativar	 	BOOLEAN NOT NULL DEFAULT false,
			descadastro		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

// campos adicinados
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN bouncecode CHARACTER VARYING(10) NULL,
            ADD COLUMN bouncedate date NULL,
            ADD COLUMN bouncemsg  TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN bouncefrom  CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN bouncesubject  CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN bounceheader  TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN prazosuspensao  DATE NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN hash  CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codmotivounsubscribemail INTEGER NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN motivounsubscribe  TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN datacadastro DATE NULL
    ");

$sqlInsert = (boolean) criaTabelas("
    ALTER TABLE {$obQuery->getSchema($nomeTabela)}
    ADD COLUMN dataalteracao DATE NULL
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codloja  INTEGER NULL
    ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "grupoemails", "codgrupoemail", "codgrupoemail", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "motivosunsubscribeemail", "codmotivounsubscribemail", "codmotivounsubscribemail", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN observacoes  TEXT NULL
");

$sqlInsert = (boolean) criaTabelas("
    ALTER TABLE {$obQuery->getSchema($nomeTabela)}
    ADD COLUMN datainteracao DATE NULL
");

$sqlInsert = (boolean) criaTabelas("
    ALTER TABLE {$obQuery->getSchema($nomeTabela)}
    ADD COLUMN horainteracao TIME WITHOUT TIME ZONE NULL DEFAULT '00:00:00'
");

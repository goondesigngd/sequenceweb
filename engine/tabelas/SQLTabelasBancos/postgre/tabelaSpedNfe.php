<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'spednfe';
$campoChave = 'codspednfe';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	  INTEGER NOT NULL PRIMARY KEY,
			codloja		      INTEGER NULL,
			codfaturamento	INTEGER NULL,
			numeronf		    INTEGER NULL,
			serie			      CHARACTER VARYING(5) NULL,
			datacriacao	    DATE NULL,
			horacriacao     TIME WITHOUT TIME ZONE NULL DEFAULT '00:00:00',
			xmlremessa      TEXT NULL,
      dataretorno     DATE NULL,
      horaretorno     TIME WITHOUT TIME ZONE NULL DEFAULT '00:00:00',
      xmlretorno      TEXT NULL,
      chavenfe      	TEXT NULL,
      codusuario 		  INTEGER NULL,
      protocolo       CHARACTER VARYING NULL,
      ambiente        SMALLINT NULL,
      emaildest       CHARACTER VARYING NULL,
      modelo          CHARACTER VARYING(5) NULL,
			reciclar		    BOOLEAN NOT NULL DEFAULT true )
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "faturamento", "codfaturamento", "codfaturamento", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN autorizatransmissao BOOLEAN NOT NULL DEFAULT false
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN operacaofiscal CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN autorizacao CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ALTER COLUMN numeronf TYPE CHARACTER VARYING(50)
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN acessonf TEXT NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN xmlassinado 	  TEXT NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN xmlautorizado 	  TEXT NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN dataautorizado  DATE NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN horaautorizado  TIME WITHOUT TIME ZONE NULL DEFAULT '00:00:00'
");

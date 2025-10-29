<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'campostabelasgenericas';
$campoChave = 'codcampotabelagenerica';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codtabelagenerica       INTEGER NOT NULL,
			nome	      			CHARACTER VARYING NULL,
			descricao               TEXT NULL,
			tipo                    SMALLINT NULL,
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
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "tabelasgenericas", "codtabelagenerica", "codtabelagenerica", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN datacriacao DATE NOT NULL default current_date
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN dataalteracao DATE NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN pertence smallint not null default 1
    ");
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN titulo CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN formatacao smallint not null default 1
    ");

/**
 * Opcoes de selecao separados por virgula
 */
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN opcoes TEXT NULL;
");

/**
 * Ocultar, para campos que devem existir oculto nos formularios
 */
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN ocultar BOOLEAN NOT NULL DEFAULT false
");

/**
 * determina se o campo e obrigatorio o nao
 */
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN obrigatorio BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN ordem smallint not null default 1
");

/**
 * determina se o campo e obrigatorio o nao
 */
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN referenciaapi BOOLEAN NOT NULL DEFAULT false
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN valorpadrao CHARACTER VARYING NULL
    ");

/**
 * Ocultar, para campos que devem existir oculto nos formularios
 */
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN editavel BOOLEAN NOT NULL DEFAULT true
");

/**
 * Ocultar, para campos que devem existir oculto nos formularios
 */
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codtabelarelacional INTEGER NULL
");

/**
 * Ocultar, para campos que devem existir oculto nos formularios
 */
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codcamporelacional INTEGER NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codgrupocampotabelagenerica INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "gruposcampostabelasgenericas", "codgrupocampotabelagenerica", "codgrupocampotabelagenerica", "RESTRICT", "RESTRICT", $obQuery);

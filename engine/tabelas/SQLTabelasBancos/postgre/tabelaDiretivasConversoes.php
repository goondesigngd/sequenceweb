<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'diretivasconversoes';
$campoChave = 'coddiretivaconversao';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

           // Assunto a ser utilizado nos conteúdos
$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN assunto	CHARACTER VARYING NULL ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN codpagina INTEGER NULL ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN moduloorigem SMALLINT NOT NULL DEFAULT 1");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN canaldestino SMALLINT NOT NULL DEFAULT 1");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN codgrupoemail INTEGER NULL ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN codtabelagenerica INTEGER NULL ");

// nome do que será usado no cadastro de emails
$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN codcamponome INTEGER NULL ");

           // Email do destinatário
$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN codcampoemail INTEGER NULL ");

           // Fone do destinatário
$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN codcampofone INTEGER NULL ");

           // Data para filtro, podendo ser data de nascimento/cadastro/alterações
$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN codfiltrodata INTEGER NULL ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN envioautomatico BOOLEAN NOT NULL DEFAULT false ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN cronminute SMALLINT NULL ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN  cronhour SMALLINT NULL ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN  cronday SMALLINT NULL ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN  cronmonth SMALLINT NULL ");

$sqlInsert = ( boolean ) criaTabelas("
		   ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		   ADD COLUMN  crondayweek SMALLINT NULL ");

// filters
$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN  filterday SMALLINT NULL ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN  filtermonth SMALLINT NULL ");

$sqlInsert = ( boolean ) criaTabelas("
           ALTER TABLE {$obQuery->getSchema($nomeTabela)}
           ADD COLUMN  filteryear SMALLINT NULL ");

//
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN lastexecuteddate DATE ");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN lastexecutedtime TIME WITHOUT TIME ZONE NULL ");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "paginas", "codpagina", "codpagina", "RESTRICT", "RESTRICT", $obQuery);

//
$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN codloja INTEGER NULL 
	");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "codloja", "lojas", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN nextexecutedate DATE ");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN nextexecutetime TIME WITHOUT TIME ZONE NULL ");
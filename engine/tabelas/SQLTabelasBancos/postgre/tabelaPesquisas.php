<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'pesquisas';
$campoChave = 'codpesquisa';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codloja                 INTEGER NULL,
			titulo	      			CHARACTER VARYING NULL,
			texto                   CHARACTER VARYING NULL,
			datainicio           	DATE NULL,
            datatermino             DATE NULL,
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

// cria o index da tabela
//$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN plataforma SMALLINT NOT NULL DEFAULT 1 ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN identificada BOOLEAN NOT NULL DEFAULT false ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codcliente INTEGER NULL ");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcliente", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN emailnotificacao CHARACTER VARYING(250) NULL 
");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN enviaemail BOOLEAN NOT NULL DEFAULT false 
            ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN redirect TEXT NULL 
            ");

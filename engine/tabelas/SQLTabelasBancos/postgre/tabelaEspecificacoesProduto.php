<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'especificacoesproduto';
$campoChave = 'codespecificacaoproduto';

// Rodrigo Werlin
// Campo removido pois não se vincula mais diretamente com produtos, mas
// através de grade de produto
//codproduto 				INTEGER NULL,
$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			descricao	 			CHARACTER VARYING NULL,
			codgrupoespecificacao 	INTEGER NULL,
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
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "CASCADE", "CASCADE", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "grupoespecificacoesproduto", "codgrupoespecificacao", "codgrupoespecificacaoproduto", "CASCADE", "CASCADE", $obQuery);

// cria o index da tabela
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  tipoadicional  SMALLINT NULL DEFAULT 1,
            ADD COLUMN  valoradicional DOUBLE PRECISION NULL ");

/**
 * Define se o grupo de especificação é cor
 */
$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN color CHARACTER VARYING NULL ");
			
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN sku CHARACTER VARYING NULL
");

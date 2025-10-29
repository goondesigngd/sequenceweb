<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'gradeprodutos';
$campoChave = 'codgradeproduto';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codespecificacaoproduto INTEGER NULL,
			codproduto 				INTEGER NULL,
            tipoadicional  			SMALLINT NULL DEFAULT 1,
            valoradicional 			DOUBLE PRECISION NULL,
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
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "CASCADE", "CASCADE", $obQuery);
// cria o index da tabela
$sqlInsert = (boolean) createIndexPG($nomeTabela, "codproduto", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "especificacoesproduto", "codespecificacaoproduto", "codespecificacaoproduto", "CASCADE", "CASCADE", $obQuery);

// Para isntalações antigas que tenha NOT NULL
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN inativar BOOLEAN NOT NULL DEFAULT false
");

// $sqlInsert = ( boolean ) criaTabelas("
//             ALTER TABLE {$obQuery->getSchema($nomeTabela)}
//             ADD COLUMN sku CHARACTER VARYING NULL
// ");

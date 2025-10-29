<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'checkinmercadorias';
$campoChave = 'codcheckinmercadoria';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
				$campoChave		INTEGER NOT NULL PRIMARY KEY,
				codloja			INTEGER NULL,
				codcadastro		INTEGER NULL,
				codproduto		INTEGER NULL,
				datacadastro	DATE NULL,
				observacao		CHARACTER VARYING NULL, 
				referencia		CHARACTER VARYING NULL, 
				peso 			DOUBLE PRECISION NULL,
				quantidade		DOUBLE PRECISION NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN unidadesrecebidas DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN inativar BOOLEAN NOT NULL DEFAULT false ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codtipoembalagem INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "tiposembalgens", "codtipoembalagem", "codtipoembalagem", "RESTRICT", "RESTRICT", $obQuery);
<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'arquivosged';
$campoChave = 'codarquivoged';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave		INTEGER NOT NULL PRIMARY KEY,
			coddiretoriopai	INTEGER NULL,
			codcadastro		INTEGER NULL,
			titulo			CHARACTER VARYING NULL,
			resumo			TEXT NULL,
			datacadastro	DATE NULL,
			datavencimento	DATE NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "diretoriosged", "coddiretoriopai", "coddiretorioged", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} RENAME COLUMN coddiretoriopai TO coddiretorioged ");

/**
 * Código da loja
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codloja INTEGER NULL
");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

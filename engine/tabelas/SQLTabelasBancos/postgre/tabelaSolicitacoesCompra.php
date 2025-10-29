<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'solicitacoescompra';
$campoChave = 'codsolicitacaocompra';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja			INTEGER NULL,
			codcliente		INTEGER NULL,
			descricao		CHARACTER VARYING NULL,
			datasolicitacao	DATE NULL,
			cor				CHARACTER VARYING NULL,
			tamanho			CHARACTER VARYING NULL,
			quantidade		DOUBLE PRECISION NULL,
			valorunitario	DOUBLE PRECISION NULL,
			valortotal		DOUBLE PRECISION NULL,
			observacoes		TEXT NULL,
			marca			CHARACTER VARYING NULL,
			linkreferencia 	TEXT NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcliente", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);
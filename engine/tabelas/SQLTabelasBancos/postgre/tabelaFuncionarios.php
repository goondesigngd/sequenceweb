<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'funcionarios';
$campoChave = 'codfuncionario';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codfuncao		INTEGER NULL,
			codcliente		INTEGER NULL,
			nome	 		CHARACTER VARYING NULL,
			datanascimento	DATE NULL,
			cpf	 			CHARACTER VARYING NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "funcoes", "codfuncao", "codfuncao", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcliente", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);
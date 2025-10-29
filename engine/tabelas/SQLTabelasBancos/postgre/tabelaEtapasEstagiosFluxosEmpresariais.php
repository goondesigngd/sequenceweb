<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'etapasestagiosfluxosempresariais';
$campoChave = 'codetapaestagiofluxoempresarial';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 				INTEGER NOT NULL PRIMARY KEY,
			codestagiofluxoempresarial 	INTEGER NULL,
			descricao	 				CHARACTER VARYING NULL,
			inativar					BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "estagiosfluxosempresariais", "codestagiofluxoempresarial", "codestagiofluxoempresarial", "RESTRICT", "RESTRICT", $obQuery);

if ($sqlCriaTabela) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} ({$campoChave}, descricao, codestagiofluxoempresarial)
			VALUES
			(null, 'Identificar Cadastro', 1),
			(null, 'Identificar Contato', 1),
			(null, 'Identificar Tomador de Decisão', 1),
			(null, 'Realizar Primeiro Contato', 1),
			(null, 'Envio de material', 1),
			(null, 'Orçamento Estimado', 2),
			(null, 'Representante Identificado', 2),
			(null, 'Envio do Orçamento', 2),
			(null, 'Questionar sobre orçamento', 2),
			(null, 'Conferência dos dados do cliente', 3),
			(null, 'Conferência dos produtos', 3),
			(null, 'Conferência do prazo de entrega', 3),
	");

}

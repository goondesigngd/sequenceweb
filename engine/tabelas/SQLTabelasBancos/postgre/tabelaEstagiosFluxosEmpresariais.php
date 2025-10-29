<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'estagiosfluxosempresariais';
$campoChave = 'codestagiofluxoempresarial';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codfluxoempresarial INTEGER NULL,
			descricao	 		CHARACTER VARYING NULL,
			datacriacao    		DATE NULL,
			inativar			BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fluxosempresariais", "codfluxoempresarial", "codfluxoempresarial", "RESTRICT", "RESTRICT", $obQuery);

if ($sqlCriaTabela) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} ({$campoChave},descricao, codfluxoempresarial)
			VALUES
			(1, 'Qualificar', 1),
			(2, 'Consolidar', 1),
			(3, 'Desenvolver', 1),
			(4, 'Propôr', 1),
			(5, 'Efetivar', 1),
			(6, 'Validar', 1),
			(7, 'Aprovar', 1),
			(8, 'Negociar', 1),
			(9, 'Fechar', 1),
			(10, 'Emitir', 1)
	");

}

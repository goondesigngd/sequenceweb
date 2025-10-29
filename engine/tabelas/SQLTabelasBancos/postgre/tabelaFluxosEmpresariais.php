<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'fluxosempresariais';
$campoChave = 'codfluxoempresarial';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			descricao	 		CHARACTER VARYING NULL,
			modulo	 			CHARACTER VARYING NULL,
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

if ($sqlCriaTabela) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} ({$campoChave}, descricao, modulo)
			VALUES
			(null, 'Força de Vendas Completo', 'leads'),
			(null, 'Fluxo de Vendas Básico', 'orcamentovendas'),
			(null, 'Fluxo de Efetivação de Pedidos', 'pedidovendas')
	");

}
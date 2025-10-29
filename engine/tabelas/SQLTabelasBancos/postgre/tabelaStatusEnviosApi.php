<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'statusenviosapi';
$campoChave = 'codstatusenvioapi';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codgatewaymarketplace	INTEGER NULL,
			protocolo		 		CHARACTER VARYING NULL,
			destino	 				CHARACTER VARYING NULL,
			dataenvio				DATE NULL,
			horaenvio				TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			mensagem		 		CHARACTER VARYING NULL,
			status					CHARACTER VARYING NULL,
			codpedidocompra			INTEGER NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "gatewaymarketplace", "codgatewaymarketplace", "codgatewaymarketplace", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "pedidocompras", "codpedidocompra", "codpedidocompra", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codfaturamento INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "faturamentos", "codfaturamento", "codfaturamento", "CASCADE", "CASCADE", $obQuery);
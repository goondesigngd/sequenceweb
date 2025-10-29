<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'etapaspedidosgatewaymarketplace';
$campoChave = 'codetapapedidogatewaymarketplace';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	  		INTEGER NOT NULL PRIMARY KEY,
			codetapapedido			INTEGER NULL,
			codgatewaymarketplace	INTEGER NULL,
			valor	 	  			CHARACTER VARYING NULL
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "etapaspedidos", "codetapapedido", "codetapapedido", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "gatewaymarketplace", "codgatewaymarketplace", "codgatewaymarketplace", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codetapapedidocompra INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "etapaspedidoscompra", "codetapapedidocompra", "codetapapedidocompra", "RESTRICT", "RESTRICT", $obQuery);
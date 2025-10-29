<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'relacaoetapaspedidoscompra';
$campoChave = 'codrelacaoetapapedidocompra';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave				INTEGER NOT NULL PRIMARY KEY,
			codetapapedidocompra	INTEGER NULL,
			codpedidocompra			INTEGER NULL
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "pedidocompras", "codpedidocompra", "codpedidocompra", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "etapaspedidoscompra", "codetapapedidocompra", "codetapapedidocompra", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN datainclusao DATE NULL
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horainclusao TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
");

$sqlInsert = ( boolean ) criaTabelas("
 			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 			ADD COLUMN enviaemaillojped BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = ( boolean ) criaTabelas("
 			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 			ADD COLUMN enviaemailfornped BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN enviaemailcliped BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN enviaanexopedido BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN mensagem TEXT NULL
");



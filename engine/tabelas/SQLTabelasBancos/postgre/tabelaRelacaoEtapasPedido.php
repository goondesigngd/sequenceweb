<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'relacaoetapaspedidos';
$campoChave = 'codrelacaoetapapedido';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	  INTEGER NOT NULL PRIMARY KEY,
			codetapapedido    INTEGER NULL,
			codpedidovenda    INTEGER NULL,
			enviaemailcliped  BOOLEAN NOT NULL DEFAULT true,
			enviaemaillojped  BOOLEAN NOT NULL DEFAULT true,
			reciclar          BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "etapaspedidos", "codetapapedido", "codetapapedido", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "pedidovendas", "codpedidovenda", "codpedidovenda", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN datainclusao DATE NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horainclusao TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codigopostagem CHARACTER VARYING(250) NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN mensagemcomprador TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN listarprodutos BOOLEAN NOT NULL DEFAULT true
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN enviaanexopedido BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN enviaemailvendped BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN diasprazo SMALLINT NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN datalimite DATE NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horalimite TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
	");

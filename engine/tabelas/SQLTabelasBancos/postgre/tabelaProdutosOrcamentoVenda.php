<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtosorcamentovenda';
$campoChave = 'codprodutoorcamentovenda';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codorcamentovenda		INTEGER NULL,
			codproduto				INTEGER NULL,
			item					INTEGER NULL,
			referencia				CHARACTER VARYING(50),
			especificacaoproduto	CHARACTER VARYING(200),
			quantidade 				DOUBLE PRECISION NULL,
			valorunitario			DOUBLE PRECISION NULL,
			valortotal 				DOUBLE PRECISION NULL,
			percdesconto 			DOUBLE PRECISION NULL,
			valordesconto 			DOUBLE PRECISION NULL,
			valortotalcomdesconto 	DOUBLE PRECISION NULL,
			observacoes 			TEXT NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "orcamentovendas", "codorcamentovenda", "codorcamentovenda", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  descricaoauxiliar CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  codpes INTEGER NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  skuitem CHARACTER VARYING(200) NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  valorfrete DOUBLE PRECISION NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  valorseguro DOUBLE PRECISION NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  baseipi DOUBLE PRECISION NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  percipi DOUBLE PRECISION NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  valoripi DOUBLE PRECISION NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  percicms DOUBLE PRECISION NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  baseicms DOUBLE PRECISION NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  valoricms DOUBLE PRECISION NULL
");

// total com impostos
$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  valortotalfinal DOUBLE PRECISION NULL
");

//
$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN inclusoorcamento BOOLEAN NOT NULL DEFAULT true
");

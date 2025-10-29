<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'workerprodutosmarketplaces';
$campoChave = '';

//$campoChave             INTEGER NOT NULL PRIMARY KEY,
$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);

			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

//$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
//$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

/**
 * Código da loja
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codloja INTEGER NULL
");

/**
 * Código da loja
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codprodutomarketplace INTEGER NULL
");

/**
 * Código do produto
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codproduto INTEGER NULL
");

/**
 * Código do da categoria do marketplace
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codgatewaymarketplace INTEGER NULL
");

/**
 * Código do da categoria do marketplace
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codcategoriamarketplace INTEGER  NULL
");

/**
 * ID do da categoria do marketplace
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN idcategoriamarketplace CHARACTER VARYING NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN preco DOUBLE PRECISION NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN precopromocional DOUBLE PRECISION NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN quantidade DOUBLE PRECISION NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN dataenvio DATE NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horaenvio TIME WITHOUT TIME ZONE  NULL DEFAULT '00:00:00'
");

/**
 * Data da alteração do registro pelo usuário
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN dataalteracao DATE NULL
");

/**
 *
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horaalteracao TIME WITHOUT TIME ZONE NULL DEFAULT '00:00:00'
");

/**
 * Status
 * 1 Enabled, 2 Disabled
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN status SMALLINT NOT NULL DEFAULT 1
");

/**
 * Status
 * 1 Enabled, 2 Disabled
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN mensagem TEXT NULL
");

/**
 * ID DO ANUNCION  QUE VEM DA API
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN idanuncio CHARACTER VARYING NULL
");

/**
 * ID DO VIDEO DO YOUTUBE
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN idvideo CHARACTER VARYING NULL
");

/**
 * LINK DO PRODUTO QUE VEM DA API
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN linkproduto TEXT NULL
");

/**
 * DESCRIÇÃO
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN descricao CHARACTER VARYING NULL
");

/**
 * OBSERVAÇÕES
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN observacoes TEXT NULL
");

/**
 * Código do produto
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codfornecedor INTEGER NULL
");

/**
 * nome api
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN api CHARACTER VARYING NULL
");

/**
 * token da api
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN token CHARACTER VARYING NULL
");

/**
 * token da api
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN lg CHARACTER VARYING NULL
");

/**
 * SKU do produto
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN sku CHARACTER VARYING NULL
");

/**
 * Codigo do retorno da API
 */
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codretornoapi CHARACTER VARYING NULL
");

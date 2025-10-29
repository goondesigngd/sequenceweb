<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'permissoesmarketplace';
$campoChave = 'codpermissaomarketplace';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave	INTEGER NOT NULL PRIMARY KEY,
			descricao	CHARACTER VARYING NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// Inserir itens que ainda não existem
if (count(sqlExecute(" SELECT descricao FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaomarketplace=1 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaomarketplace, descricao)
	VALUES (1, 'Permite importação de Pedido de Venda') ");
}

if (count(sqlExecute(" SELECT descricao FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaomarketplace=2 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaomarketplace, descricao)
							VALUES (2, 'Permite exportação de Pedido de Compra') ");
}

if (count(sqlExecute(" SELECT descricao FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaomarketplace=3 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaomarketplace, descricao)
							VALUES (3, 'Permite importação de Faturamento') ");
}

if (count(sqlExecute(" SELECT descricao FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaomarketplace=4 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaomarketplace, descricao)
							VALUES (4, 'Não replicar para Produtos do Marketplace') ");

}

if (count(sqlExecute(" SELECT descricao FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaomarketplace=5 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaomarketplace, descricao)
							VALUES (5, 'Permite sincronização de status de Pedido de Compra') ");

}

if (count(sqlExecute(" SELECT descricao FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaomarketplace=6 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaomarketplace, descricao)
							VALUES (6, 'Permite exportação de Faturamento') ");

}

if (count(sqlExecute(" SELECT descricao FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaomarketplace=7 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaomarketplace, descricao)
							VALUES (7, 'Permite importação de Estoque') ");

}

if (count(sqlExecute(" SELECT descricao FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaomarketplace=8 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaomarketplace, descricao)
							VALUES (8, 'Permite exportação de Pedido de Venda') ");
}

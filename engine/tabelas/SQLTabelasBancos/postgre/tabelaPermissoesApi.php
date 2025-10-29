<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'permissoesapi';
$campoChave = 'codpermissaoapi';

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
if (count(sqlExecute(" SELECT codpermissaoapi FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaoapi=1 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaoapi, descricao)
	VALUES (1, 'Exigir identificador do fornecedor na requisição da API de Pedidos de Compra') ");

}

if (count(sqlExecute(" SELECT codpermissaoapi FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaoapi=2 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaoapi, descricao) 
							VALUES (2, 'Exigir identificador do fornecedor na requisição da API de Faturamento') ");

}

if (count(sqlExecute(" SELECT codpermissaoapi FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaoapi=3 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaoapi, descricao) 
							VALUES (3, 'Exigir identificador do fornecedor na requisição da API de Produtos do Marketplace') ");

}

if (count(sqlExecute(" SELECT codpermissaoapi FROM {$obQuery->getSchema($nomeTabela)} WHERE codpermissaoapi=4 ")) === 0) {

    inputDadosIniciaisPG(" INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpermissaoapi, descricao)
							VALUES (4, 'Exigir identificador do fornecedor/representante na requisição da API de Pedido de Vendas.') ");

}
